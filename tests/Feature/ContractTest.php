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

    private function job(User $owner): JobListing
    {
        return JobListing::create([
            'user_id' => $owner->id, 'title' => 'Desain Poster', 'description' => 'Poster A3',
            'category' => 'Desain', 'budget' => 150000,
            'deadline' => now()->addDays(7)->toDateString(), 'status' => 'open',
        ]);
    }

    private function app(JobListing $job, string $status): Application
    {
        return Application::create(['job_listing_id' => $job->id, 'user_id' => User::factory()->create()->id, 'status' => $status]);
    }

    private function payload(): array
    {
        return ['title' => 'Kontrak Poster', 'scope' => 'Buat 1 poster', 'amount' => 150000,
            'deadline' => now()->addDays(5)->toDateString()];
    }

    public function test_kontrak_dibuat_dan_lamaran_lain_ditolak(): void
    {
        $owner = User::factory()->create();
        $job = $this->job($owner);
        $accepted = $this->app($job, 'accepted');
        $pending = $this->app($job, 'pending');
        $withdrawn = $this->app($job, 'withdrawn');
        $otherPending = $this->app($this->job($owner), 'pending');

        $this->actingAs($owner)->post(route('contracts.store', $accepted), $this->payload())
            ->assertRedirect(route('contracts.show', Contract::first()));

        $this->assertSame('accepted', $accepted->fresh()->status);
        $this->assertSame('rejected', $pending->fresh()->status);
        $this->assertSame('withdrawn', $withdrawn->fresh()->status);
        $this->assertSame('pending', $otherPending->fresh()->status);
        $this->assertSame('closed', $job->fresh()->status);
    }

    public function test_hanya_pemilik_dan_hanya_lamaran_accepted(): void
    {
        $owner = User::factory()->create();
        $job = $this->job($owner);
        $accepted = $this->app($job, 'accepted');
        $pending = $this->app($job, 'pending');

        $this->actingAs(User::factory()->create())->post(route('contracts.store', $accepted), $this->payload())->assertForbidden();
        $this->actingAs($owner)->post(route('contracts.store', $pending), $this->payload())->assertForbidden();
        $this->assertDatabaseCount('contracts', 0);
    }

    public function test_tidak_bisa_dua_kontrak_dan_validasi(): void
    {
        $owner = User::factory()->create();
        $job = $this->job($owner);
        $a = $this->app($job, 'accepted');
        $b = $this->app($job, 'accepted');

        $this->actingAs($owner)->post(route('contracts.store', $a), ['title' => ''])->assertSessionHasErrors(['title', 'scope', 'amount', 'deadline']);
        $this->actingAs($owner)->post(route('contracts.store', $a), $this->payload());
        $this->actingAs($owner)->post(route('contracts.store', $b), $this->payload())->assertForbidden();
        $this->assertDatabaseCount('contracts', 1);
    }

    public function test_akses_halaman_kontrak(): void
    {
        $owner = User::factory()->create();
        $job = $this->job($owner);
        $a = $this->app($job, 'accepted');
        $this->actingAs($owner)->get(route('jobs.applicants', $job))->assertSee(route('contracts.create', $a));
        $this->actingAs($owner)->post(route('contracts.store', $a), $this->payload());
        $c = Contract::first();

        $this->actingAs($a->user)->get(route('contracts.show', $c))->assertOk()->assertSee('Kontrak Poster');
        $this->actingAs(User::factory()->create())->get(route('contracts.show', $c))->assertForbidden();
    }
}