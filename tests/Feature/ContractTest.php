<?php

namespace Tests\Feature;

use App\Models\Application;
use App\Models\Contract;
use App\Models\JobListing;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContractTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Membuat kontrak melalui proses owner menerima lamaran.
     */
    private function createContract(User $owner, User $worker): Contract
    {
        $job = JobListing::create([
            'user_id' => $owner->id,
            'title' => 'Desain Poster Acara',
            'description' => 'Membutuhkan desain poster acara.',
            'category' => 'Desain',
            'budget' => 150000,
            'deadline' => now()->addDays(7)->toDateString(),
            'status' => 'open',
        ]);

        $application = Application::create([
            'job_listing_id' => $job->id,
            'user_id' => $worker->id,
            'message' => 'Saya siap mengerjakan desain poster.',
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
     * Owner yang terlibat boleh membuka kontraknya.
     */
    public function test_owner_dapat_membuka_kontrak_miliknya(): void
    {
        $owner = User::factory()->create();
        $worker = User::factory()->create();

        $contract = $this->createContract($owner, $worker);

        $this->actingAs($owner)
            ->get(route('contracts.show', $contract))
            ->assertOk();
    }

    /**
     * Worker yang terlibat boleh membuka kontraknya.
     */
    public function test_worker_dapat_membuka_kontrak_yang_melibatkannya(): void
    {
        $owner = User::factory()->create();
        $worker = User::factory()->create();

        $contract = $this->createContract($owner, $worker);

        $this->actingAs($worker)
            ->get(route('contracts.show', $contract))
            ->assertOk();
    }

    /**
     * Pengguna lain tidak boleh membuka kontrak.
     */
    public function test_pengguna_lain_tidak_dapat_membuka_kontrak(): void
    {
        $owner = User::factory()->create();
        $worker = User::factory()->create();
        $otherUser = User::factory()->create();

        $contract = $this->createContract($owner, $worker);

        $this->actingAs($otherUser)
            ->get(route('contracts.show', $contract))
            ->assertForbidden();
    }

    /**
     * Pengunjung tanpa login diarahkan ke halaman login.
     */
    public function test_pengunjung_tanpa_login_diarahkan_ke_login(): void
    {
        $owner = User::factory()->create();
        $worker = User::factory()->create();

        $contract = $this->createContract($owner, $worker);

        auth()->logout();

        $this->get(route('contracts.show', $contract))
            ->assertRedirect(route('login'));
    }
}
