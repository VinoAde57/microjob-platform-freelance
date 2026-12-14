<?php

namespace Tests\Feature;

use App\Models\Application;
use App\Models\Contract;
use App\Models\JobListing;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContractReviewTest extends TestCase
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
     * Worker mengirim hasil pekerjaan agar siap direview.
     */
    private function submitDeliverable(Contract $contract, User $worker): void
    {
        $this->actingAs($worker)
            ->post(route('contracts.deliverables.store', $contract), [
                'deliverable_notes' => 'Hasil pekerjaan sudah selesai.',
            ])
            ->assertRedirect(route('contracts.show', $contract));
    }

    /**
     * Owner dapat menyetujui hasil pekerjaan.
     */
    public function test_owner_dapat_menyetujui_hasil_pekerjaan(): void
    {
        $owner = User::factory()->create();
        $worker = User::factory()->create();

        $contract = $this->createContract($owner, $worker);

        $this->submitDeliverable($contract, $worker);

        $this->actingAs($owner)
            ->patch(route('contracts.deliverables.review', $contract), [
                'decision' => 'approve',
            ])
            ->assertRedirect(route('contracts.show', $contract));

        $updatedContract = $contract->fresh();

        $this->assertSame(
            Contract::STATUS_APPROVED,
            $updatedContract->status
        );

        $this->assertSame('approved', $updatedContract->review_status);

        $this->assertNotNull($updatedContract->reviewed_at);
        $this->assertNotNull($updatedContract->approved_at);
        $this->assertNotNull($updatedContract->completed_at);
    }

    /**
     * Owner dapat meminta revisi hasil pekerjaan.
     */
    public function test_owner_dapat_meminta_revisi_hasil_pekerjaan(): void
    {
        $owner = User::factory()->create();
        $worker = User::factory()->create();

        $contract = $this->createContract($owner, $worker);

        $this->submitDeliverable($contract, $worker);

        $this->actingAs($owner)
            ->patch(route('contracts.deliverables.review', $contract), [
                'decision' => 'revise',
                'revision_notes' => 'Perbaiki bagian desain dan warna.',
            ])
            ->assertRedirect(route('contracts.show', $contract));

        $updatedContract = $contract->fresh();

        $this->assertSame(
            Contract::STATUS_REVISION_REQUESTED,
            $updatedContract->status
        );

        $this->assertSame(
            'revision_requested',
            $updatedContract->review_status
        );

        $this->assertSame(
            'Perbaiki bagian desain dan warna.',
            $updatedContract->revision_notes
        );

        $this->assertNotNull($updatedContract->reviewed_at);
    }

    /**
     * Catatan wajib diisi ketika owner meminta revisi.
     */
    public function test_catatan_revisi_wajib_diisi(): void
    {
        $owner = User::factory()->create();
        $worker = User::factory()->create();

        $contract = $this->createContract($owner, $worker);

        $this->submitDeliverable($contract, $worker);

        $this->actingAs($owner)
            ->patch(route('contracts.deliverables.review', $contract), [
                'decision' => 'revise',
                'revision_notes' => '',
            ])
            ->assertSessionHasErrors('revision_notes');

        $this->assertSame(
            Contract::STATUS_SUBMITTED,
            $contract->fresh()->status
        );
    }

    /**
     * Worker tidak boleh melakukan review.
     */
    public function test_worker_tidak_dapat_melakukan_review(): void
    {
        $owner = User::factory()->create();
        $worker = User::factory()->create();

        $contract = $this->createContract($owner, $worker);

        $this->submitDeliverable($contract, $worker);

        $this->actingAs($worker)
            ->patch(route('contracts.deliverables.review', $contract), [
                'decision' => 'approve',
            ])
            ->assertForbidden();

        $this->assertSame(
            Contract::STATUS_SUBMITTED,
            $contract->fresh()->status
        );
    }

    /**
     * Pengguna lain tidak boleh melakukan review.
     */
    public function test_pengguna_lain_tidak_dapat_melakukan_review(): void
    {
        $owner = User::factory()->create();
        $worker = User::factory()->create();
        $otherUser = User::factory()->create();

        $contract = $this->createContract($owner, $worker);

        $this->submitDeliverable($contract, $worker);

        $this->actingAs($otherUser)
            ->patch(route('contracts.deliverables.review', $contract), [
                'decision' => 'approve',
            ])
            ->assertForbidden();

        $this->assertSame(
            Contract::STATUS_SUBMITTED,
            $contract->fresh()->status
        );
    }

    /**
     * Hasil yang belum dikirim tidak dapat direview.
     */
    public function test_owner_tidak_dapat_mereview_hasil_yang_belum_dikirim(): void
    {
        $owner = User::factory()->create();
        $worker = User::factory()->create();

        $contract = $this->createContract($owner, $worker);

        $this->actingAs($owner)
            ->patch(route('contracts.deliverables.review', $contract), [
                'decision' => 'approve',
            ])
            ->assertStatus(422);

        $this->assertSame(
            Contract::STATUS_ACTIVE,
            $contract->fresh()->status
        );
    }
}
