<?php

namespace Tests\Feature;

use App\Models\JobListing;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class JobActionsVisibilityTest extends TestCase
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

    public function test_owner_melihat_tombol_kelola_dan_tidak_melihat_tombol_lamar(): void
    {
        $owner = User::factory()->create();
        $job = $this->makeJob($owner);

        $this->actingAs($owner)
            ->get(route('jobs.show', $job))
            ->assertOk()
            ->assertSee('Kelola Lowongan (Pemilik)')
            ->assertDontSee('Lamar Pekerjaan');
    }

    public function test_worker_melihat_tombol_lamar_dan_tidak_melihat_tombol_kelola(): void
    {
        $job = $this->makeJob(User::factory()->create());

        $this->actingAs(User::factory()->create())
            ->get(route('jobs.show', $job))
            ->assertOk()
            ->assertSee('Lamar Pekerjaan')
            ->assertDontSee('Kelola Lowongan (Pemilik)');
    }

    public function test_pengunjung_tanpa_login_melihat_tombol_lamar(): void
    {
        $job = $this->makeJob(User::factory()->create());

        $this->get(route('jobs.show', $job))
            ->assertOk()
            ->assertSee('Lamar Pekerjaan');
    }
}
