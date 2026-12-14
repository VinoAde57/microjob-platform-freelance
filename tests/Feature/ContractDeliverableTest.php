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

class ContractDeliverableTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Membuat kontrak melalui proses penerimaan lamaran.
     */
    private function createContract(User $owner, User $worker): Contract
    {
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

        return Contract::where('application_id', $application->id)
            ->firstOrFail();
    }

    /**
     * Worker dapat mengirim catatan hasil pekerjaan.
     */
    public function test_worker_dapat_mengirim_catatan_hasil_pekerjaan(): void
    {
        $owner = User::factory()->create();
        $worker = User::factory()->create();

        $contract = $this->createContract($owner, $worker);

        $this->actingAs($worker)
            ->post(route('contracts.deliverables.store', $contract), [
                'deliverable_notes' => 'Hasil pekerjaan sudah selesai.',
            ])
            ->assertRedirect(route('contracts.show', $contract));

        $this->assertDatabaseHas('contracts', [
            'id' => $contract->id,
            'deliverable_notes' => 'Hasil pekerjaan sudah selesai.',
            'status' => Contract::STATUS_SUBMITTED,
            'review_status' => 'pending_review',
        ]);

        $this->assertNotNull($contract->fresh()->submitted_at);
    }

    /**
     * Worker dapat mengirim tautan hasil pekerjaan.
     */
    public function test_worker_dapat_mengirim_tautan_hasil_pekerjaan(): void
    {
        $owner = User::factory()->create();
        $worker = User::factory()->create();

        $contract = $this->createContract($owner, $worker);

        $this->actingAs($worker)
            ->post(route('contracts.deliverables.store', $contract), [
                'deliverable_url' => 'https://example.com/hasil-pekerjaan',
            ])
            ->assertRedirect(route('contracts.show', $contract));

        $this->assertDatabaseHas('contracts', [
            'id' => $contract->id,
            'deliverable_url' => 'https://example.com/hasil-pekerjaan',
            'status' => Contract::STATUS_SUBMITTED,
        ]);
    }

    /**
     * Worker dapat mengunggah file hasil pekerjaan.
     */
    public function test_worker_dapat_mengunggah_file_hasil_pekerjaan(): void
    {
        Storage::fake('public');

        $owner = User::factory()->create();
        $worker = User::factory()->create();

        $contract = $this->createContract($owner, $worker);

        $file = UploadedFile::fake()->create('hasil-pekerjaan.pdf', 100);

        $this->actingAs($worker)
            ->post(route('contracts.deliverables.store', $contract), [
                'deliverable_file' => $file,
            ])
            ->assertRedirect(route('contracts.show', $contract));

        $updatedContract = $contract->fresh();

        Storage::disk('public')->assertExists(
            $updatedContract->deliverable_file_path
        );

        $this->assertSame(
            'hasil-pekerjaan.pdf',
            $updatedContract->deliverable_file_name
        );

        $this->assertSame(
            Contract::STATUS_SUBMITTED,
            $updatedContract->status
        );
    }

    /**
     * Owner tidak boleh mengirim hasil sebagai worker.
     */
    public function test_owner_tidak_dapat_mengirim_hasil_pekerjaan(): void
    {
        $owner = User::factory()->create();
        $worker = User::factory()->create();

        $contract = $this->createContract($owner, $worker);

        $this->actingAs($owner)
            ->post(route('contracts.deliverables.store', $contract), [
                'deliverable_notes' => 'Percobaan pengiriman oleh owner.',
            ])
            ->assertForbidden();

        $this->assertSame(
            Contract::STATUS_ACTIVE,
            $contract->fresh()->status
        );
    }

    /**
     * Pengguna lain tidak boleh mengirim hasil pekerjaan.
     */
    public function test_pengguna_lain_tidak_dapat_mengirim_hasil_pekerjaan(): void
    {
        $owner = User::factory()->create();
        $worker = User::factory()->create();
        $otherUser = User::factory()->create();

        $contract = $this->createContract($owner, $worker);

        $this->actingAs($otherUser)
            ->post(route('contracts.deliverables.store', $contract), [
                'deliverable_notes' => 'Percobaan pengiriman pengguna lain.',
            ])
            ->assertForbidden();
    }

    /**
     * Hasil pekerjaan tidak boleh dikirim jika semua input kosong.
     */
    public function test_pengiriman_hasil_pekerjaan_tidak_boleh_kosong(): void
    {
        $owner = User::factory()->create();
        $worker = User::factory()->create();

        $contract = $this->createContract($owner, $worker);

        $this->actingAs($worker)
            ->post(route('contracts.deliverables.store', $contract), [])
            ->assertSessionHasErrors('deliverable');

        $this->assertSame(
            Contract::STATUS_ACTIVE,
            $contract->fresh()->status
        );
    }
}
