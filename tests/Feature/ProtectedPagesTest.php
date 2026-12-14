<?php

namespace Tests\Feature;

use App\Models\Application;
use App\Models\JobListing;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ProtectedPagesTest extends TestCase
{
    use RefreshDatabase;

    private function makeJob(User $owner): JobListing
    {
        return JobListing::create([
            'user_id' => $owner->id,
            'title' => 'Desain Poster Acara',
            'description' => 'Butuh desain poster untuk acara kampus.',
            'category' => 'Desain',
            'budget' => 150000,
            'deadline' => now()->addDays(7)->toDateString(),
            'status' => 'open',
        ]);
    }

    public function test_tamu_dialihkan_ke_login_dari_halaman_yang_butuh_login(): void
    {
        $owner = User::factory()->create();
        $worker = User::factory()->create();
        $job = $this->makeJob($owner);
        $application = Application::create([
            'job_listing_id' => $job->id,
            'user_id' => $worker->id,
            'status' => 'pending',
        ]);

        $this->get(route('jobs.create'))->assertRedirect(route('login'));
        $this->post(route('jobs.store'))->assertRedirect(route('login'));
        $this->get(route('jobs.edit', $job))->assertRedirect(route('login'));
        $this->put(route('jobs.update', $job))->assertRedirect(route('login'));
        $this->patch(route('jobs.status', $job))->assertRedirect(route('login'));
        $this->delete(route('jobs.archive', $job))->assertRedirect(route('login'));
        $this->post(route('jobs.apply', $job))->assertRedirect(route('login'));
        $this->get(route('applications.index'))->assertRedirect(route('login'));
        $this->get(route('jobs.applicants', $job))->assertRedirect(route('login'));
        $this->patch(route('applications.withdraw', $application))->assertRedirect(route('login'));
        $this->patch(route('applications.decide', $application))->assertRedirect(route('login'));
    }

    public function test_tamu_masih_bisa_melihat_daftar_dan_detail_lowongan(): void
    {
        $job = $this->makeJob(User::factory()->create());

        $this->get(route('jobs.index'))->assertOk();
        $this->get(route('jobs.show', $job))->assertOk();
    }

    public function test_pengguna_login_bisa_membuka_halaman_pasang_pekerjaan(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('jobs.create'))
            ->assertOk();
    }

    public function test_setelah_login_pengguna_kembali_ke_halaman_yang_dituju(): void
    {
        User::factory()->create(['phone' => '081234567890', 'password' => Hash::make('rahasia123')]);

        $this->get(route('applications.index'))->assertRedirect(route('login'));

        $this->post(route('login.store'), ['phone' => '081234567890', 'password' => 'rahasia123'])
            ->assertRedirect(route('applications.index'));
    }
}
