<?php

namespace Tests\Feature;

use App\Models\Application;
use App\Models\Contract;
use App\Models\JobListing;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ContractResubmitTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Membuat kontrak yang sudah diminta revisi oleh owner.
     */
    private function createRevisionRequestedContract(
        User $owner,
        User $worker
    ): Contract {
        $job = JobListing::create([
            'user_id' => $owner->id,
            'title' => 'Desain Poster Acara',
            'description' => 'Membuat poster acara.',
            'category' => 'Desain',
            'budget' => 150000,
            'deadline' => now()->addDays(7)->toDateString(),
            'status' => 'open',
        ]);

        $application = Application::create([
            'job_listing_id' => $job->id,
            'user_id' => $worker->id,
            'message' => 'Saya siap mengerjakan pekerjaan ini.',
            'status' => Application::STATUS_PENDING,
        ]);

        $this->actingAs($owner)
            ->patch(route('applications.decide', $application), [
                'status' => 'accepted',
            ])
            ->assertSessionHas('success');

        $contract = Contract::where('application_id', $application->id)
            ->firstOrFail();

        // Worker mengirim hasil pekerjaan pertama.
        $this->actingAs($worker)
            ->post(route('contracts.deliverables.store', $contract), [
                'deliverable_notes' => 'Hasil pekerjaan pertama.',
            ])
            ->assertRedirect(route('contracts.show', $contract));

        // Owner meminta revisi.
        $this->actingAs($owner)
            ->patch(route('contracts.deliverables.review', $contract), [
                'decision' => 'revise',
                'revision_notes' => 'Mohon perbaiki desain dan warna.',
            ])
            ->assertRedirect(route('contracts.show', $contract));

        return $contract->fresh();
    }

    /**
     * Worker dapat mengirim ulang catatan hasil revisi.
     */
    public function test_worker_dapat_mengirim_ulang_catatan_hasil_revisi(): void
    {
        $owner = User::factory()->create();
        $worker = User::factory()->create();

        $contract = $this->createRevisionRequestedContract($owner, $worker);

        $this->actingAs($worker)
            ->put(route('contracts.deliverables.resubmit', $contract), [
                'deliverable_notes' => 'Desain sudah diperbaiki sesuai permintaan owner.',
            ])
            ->assertRedirect(route('contracts.show', $contract));

        $updatedContract = $contract->fresh();

        $this->assertSame(
            'Desain sudah diperbaiki sesuai permintaan owner.',
            $updatedContract->deliverable_notes
        );

        $this->assertSame(
            Contract::STATUS_SUBMITTED,
            $updatedContract->status
        );

        $this->assertSame(
            'pending_review',
            $updatedContract->review_status
        );

        $this->assertNotNull($updatedContract->submitted_at);
    }

    /**
     * Worker dapat memperbarui tautan hasil revisi.
     */
    public function test_worker_dapat_memperbarui_tautan_hasil_revisi(): void
    {
        $owner = User::factory()->create();
        $worker = User::factory()->create();

        $contract = $this->createRevisionRequestedContract($owner, $worker);

        $this->actingAs($worker)
            ->put(route('contracts.deliverables.resubmit', $contract), [
                'deliverable_url' => 'https://example.com/hasil-revisi',
                'deliverable_notes' => 'Tautan hasil revisi terbaru.',
            ])
            ->assertRedirect(route('contracts.show', $contract));

        $this->assertDatabaseHas('contracts', [
            'id' => $contract->id,
            'deliverable_url' => 'https://example.com/hasil-revisi',
            'deliverable_notes' => 'Tautan hasil revisi terbaru.',
            'status' => Contract::STATUS_SUBMITTED,
            'review_status' => 'pending_review',
        ]);
    }

    /**
     * Worker dapat mengunggah file hasil revisi.
     */
    public function test_worker_dapat_mengunggah_file_hasil_revisi(): void
    {
        Storage::fake('public');

        $owner = User::factory()->create();
        $worker = User::factory()->create();

        $contract = $this->createRevisionRequestedContract($owner, $worker);

        $file = UploadedFile::fake()->create('hasil-revisi.pdf', 100);

        $this->actingAs($worker)
            ->put(route('contracts.deliverables.resubmit', $contract), [
                'deliverable_file' => $file,
                'deliverable_notes' => 'File sudah diperbaiki.',
            ])
            ->assertRedirect(route('contracts.show', $contract));

        $updatedContract = $contract->fresh();

        Storage::disk('public')->assertExists(
            $updatedContract->deliverable_file_path
        );

        $this->assertSame(
            'hasil-revisi.pdf',
            $updatedContract->deliverable_file_name
        );

        $this->assertSame(
            Contract::STATUS_SUBMITTED,
            $updatedContract->status
        );

        $this->assertSame(
            'pending_review',
            $updatedContract->review_status
        );
    }

    /**
     * Owner tidak boleh mengirim ulang hasil revisi sebagai worker.
     */
    public function test_owner_tidak_dapat_mengirim_ulang_hasil_revisi(): void
    {
        $owner = User::factory()->create();
        $worker = User::factory()->create();

        $contract = $this->createRevisionRequestedContract($owner, $worker);

        $this->actingAs($owner)
            ->put(route('contracts.deliverables.resubmit', $contract), [
                'deliverable_notes' => 'Percobaan pengiriman oleh owner.',
            ])
            ->assertForbidden();

        $this->assertSame(
            Contract::STATUS_REVISION_REQUESTED,
            $contract->fresh()->status
        );
    }

    /**
     * Pengguna lain tidak boleh mengirim ulang hasil revisi.
     */
    public function test_pengguna_lain_tidak_dapat_mengirim_ulang_hasil_revisi(): void
    {
        $owner = User::factory()->create();
        $worker = User::factory()->create();
        $otherUser = User::factory()->create();

        $contract = $this->createRevisionRequestedContract($owner, $worker);

        $this->actingAs($otherUser)
            ->put(route('contracts.deliverables.resubmit', $contract), [
                'deliverable_notes' => 'Percobaan pengguna lain.',
            ])
            ->assertForbidden();

        $this->assertSame(
            Contract::STATUS_REVISION_REQUESTED,
            $contract->fresh()->status
        );
    }

    /**
     * Worker tidak dapat mengirim ulang jika belum diminta revisi.
     */
    public function test_worker_tidak_dapat_mengirim_ulang_jika_belum_diminta_revisi(): void
    {
        $owner = User::factory()->create();
        $worker = User::factory()->create();

        $job = JobListing::create([
            'user_id' => $owner->id,
            'title' => 'Desain Poster Acara',
            'description' => 'Membuat poster acara.',
            'category' => 'Desain',
            'budget' => 150000,
            'deadline' => now()->addDays(7)->toDateString(),
            'status' => 'open',
        ]);

        $application = Application::create([
            'job_listing_id' => $job->id,
            'user_id' => $worker->id,
            'message' => 'Saya siap mengerjakan pekerjaan ini.',
            'status' => Application::STATUS_PENDING,
        ]);

        $this->actingAs($owner)
            ->patch(route('applications.decide', $application), [
                'status' => 'accepted',
            ])
            ->assertSessionHas('success');

        $contract = Contract::where('application_id', $application->id)
            ->firstOrFail();

        $this->actingAs($worker)
            ->put(route('contracts.deliverables.resubmit', $contract), [
                'deliverable_notes' => 'Percobaan mengirim ulang tanpa revisi.',
            ])
            ->assertStatus(422);

        $this->assertSame(
            Contract::STATUS_ACTIVE,
            $contract->fresh()->status
        );
    }
}
