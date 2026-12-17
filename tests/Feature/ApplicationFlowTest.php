<?php

namespace Tests\Feature;

use App\Models\Application;
use App\Models\JobListing;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApplicationFlowTest extends TestCase
{
    use RefreshDatabase;

    private function jobOf(User $owner, array $overrides = []): JobListing
    {
        return JobListing::create(array_merge([
            'user_id' => $owner->id,
            'title' => 'Desain Poster Acara',
            'description' => 'Butuh desain poster untuk acara kampus.',
            'category' => 'Desain',
            'budget' => 150000,
            'deadline' => now()->addDays(7)->toDateString(),
            'status' => 'open',
        ], $overrides));
    }

    private function applicationOf(JobListing $job, User $worker, string $status = Application::STATUS_PENDING, ?string $message = null): Application
    {
        return Application::create([
            'job_listing_id' => $job->id,
            'user_id' => $worker->id,
            'message' => $message,
            'status' => $status,
        ]);
    }

    // ---------- Worker mengirim lamaran ----------

    public function test_worker_dapat_mengirim_lamaran(): void
    {
        $owner = User::factory()->create();
        $worker = User::factory()->create();
        $job = $this->jobOf($owner);

        $this->actingAs($worker)
            ->post(route('jobs.apply', $job), ['message' => 'Saya bisa mengerjakan dalam 3 hari.'])
            ->assertSessionHas('success');

        $this->assertDatabaseHas('applications', [
            'job_listing_id' => $job->id,
            'user_id' => $worker->id,
            'status' => Application::STATUS_PENDING,
        ]);
    }

    public function test_lamaran_ganda_ke_lowongan_yang_sama_ditolak(): void
    {
        $owner = User::factory()->create();
        $worker = User::factory()->create();
        $job = $this->jobOf($owner);

        $this->actingAs($worker)->post(route('jobs.apply', $job));
        $this->actingAs($worker)
            ->post(route('jobs.apply', $job))
            ->assertSessionHasErrors('application');

        $this->assertDatabaseCount('applications', 1);
    }

    
    public function test_lowongan_yang_ditutup_tidak_menerima_lamaran(): void
    {
        $owner = User::factory()->create();
        $worker = User::factory()->create();
        $job = $this->jobOf($owner, ['status' => 'closed']);

        $this->actingAs($worker)
            ->post(route('jobs.apply', $job))
            ->assertSessionHasErrors('status');

        $this->assertDatabaseCount('applications', 0);
    }

    public function test_lowongan_yang_melewati_deadline_tidak_menerima_lamaran(): void
    {
        $owner = User::factory()->create();
        $worker = User::factory()->create();
        $job = $this->jobOf($owner, [
            'deadline' => now()->subDay()->toDateString()
        ]);

        $this->actingAs($worker)
            ->post(route('jobs.apply', $job))
            ->assertSessionHasErrors('status');

        $this->assertDatabaseCount('applications', 0);
    }

    public function test_pengguna_tanpa_login_tidak_bisa_melamar(): void
    {
        $job = $this->jobOf(User::factory()->create());

        $this->post(route('jobs.apply', $job))
            ->assertRedirect(route('login'));

        $this->assertDatabaseCount('applications', 0);
    }

    public function test_pesan_lamaran_lebih_dari_1000_karakter_ditolak(): void
    {
        $owner = User::factory()->create();
        $worker = User::factory()->create();
        $job = $this->jobOf($owner);

        $this->actingAs($worker)
            ->post(route('jobs.apply', $job), [
                'message' => str_repeat('a', 1001)
            ])
            ->assertSessionHasErrors('message');

        $this->assertDatabaseCount('applications', 0);
    }


    public function test_lamaran_yang_sudah_ditarik_tidak_bisa_dikirim_ulang(): void
    {
        // Aturan saat ini: satu Worker hanya boleh punya satu lamaran per lowongan, apa pun statusnya.
        $owner = User::factory()->create();
        $worker = User::factory()->create();
        $job = $this->jobOf($owner);
        $this->applicationOf($job, $worker, Application::STATUS_WITHDRAWN);

        $this->actingAs($worker)
            ->post(route('jobs.apply', $job))
            ->assertSessionHasErrors('application');

        $this->assertDatabaseCount('applications', 1);
    }

    // ---------- Worker melihat lamarannya ----------

    public function test_worker_hanya_melihat_lamaran_miliknya_beserta_status(): void
    {
        $owner = User::factory()->create();
        $worker = User::factory()->create();
        $other = User::factory()->create();

        $myJob = $this->jobOf($owner, ['title' => 'Desain Poster Acara']);
        $otherJob = $this->jobOf($owner, ['title' => 'Rekap Data Penjualan']);

        $this->applicationOf($myJob, $worker);
        $this->applicationOf($otherJob, $other);

        $this->actingAs($worker)
            ->get(route('applications.index'))
            ->assertOk()
            ->assertSee('Desain Poster Acara')
            ->assertSee('Menunggu')
            ->assertDontSee('Rekap Data Penjualan');
    }

    public function test_halaman_lamaran_kosong_menampilkan_pesan_belum_ada_lamaran(): void
    {
        $worker = User::factory()->create();

        $this->actingAs($worker)
            ->get(route('applications.index'))
            ->assertOk()
            ->assertSee('Belum ada lamaran');
    }

    public function test_lamaran_ke_lowongan_yang_diarsipkan_tetap_tampil(): void
    {
        $owner = User::factory()->create();
        $worker = User::factory()->create();
        $job = $this->jobOf($owner, ['title' => 'Desain Poster Acara']);
        $this->applicationOf($job, $worker);

        $job->delete();

        $this->actingAs($worker)
            ->get(route('applications.index'))
            ->assertOk()
            ->assertSee('Desain Poster Acara')
            ->assertSee('Lowongan diarsipkan');
    }

    // ---------- Worker menarik lamaran ----------

    public function test_worker_dapat_menarik_lamaran_pending_miliknya(): void
    {
        $owner = User::factory()->create();
        $worker = User::factory()->create();
        $application = $this->applicationOf($this->jobOf($owner), $worker);

        $this->actingAs($worker)
            ->patch(route('applications.withdraw', $application))
            ->assertSessionHas('success');

        $this->assertSame(Application::STATUS_WITHDRAWN, $application->fresh()->status);
    }

    public function test_worker_tidak_bisa_menarik_lamaran_orang_lain(): void
    {
        $owner = User::factory()->create();
        $worker = User::factory()->create();
        $other = User::factory()->create();
        $application = $this->applicationOf($this->jobOf($owner), $worker);

        $this->actingAs($other)
            ->patch(route('applications.withdraw', $application))
            ->assertForbidden();

        $this->assertSame(Application::STATUS_PENDING, $application->fresh()->status);
    }

    public function test_lamaran_yang_sudah_diterima_tidak_bisa_ditarik(): void
    {
        $owner = User::factory()->create();
        $worker = User::factory()->create();
        $application = $this->applicationOf($this->jobOf($owner), $worker, Application::STATUS_ACCEPTED);

        $this->actingAs($worker)
            ->patch(route('applications.withdraw', $application))
            ->assertForbidden();

        $this->assertSame(Application::STATUS_ACCEPTED, $application->fresh()->status);
    }

    // ---------- Owner melihat pelamar ----------

    public function test_owner_melihat_pelamar_pada_lowongannya(): void
    {
        $owner = User::factory()->create();
        $worker = User::factory()->create(['name' => 'Pelamar Satu']);
        $job = $this->jobOf($owner);
        $this->applicationOf($job, $worker, Application::STATUS_PENDING, 'Saya biasa mendesain poster.');

        $this->actingAs($owner)
            ->get(route('jobs.applicants', $job))
            ->assertOk()
            ->assertSee('Pelamar Satu')
            ->assertSee('Saya biasa mendesain poster.');
    }

    public function test_halaman_pelamar_kosong_menampilkan_pesan_belum_ada_pelamar(): void
    {
        $owner = User::factory()->create();
        $job = $this->jobOf($owner);

        $this->actingAs($owner)
            ->get(route('jobs.applicants', $job))
            ->assertOk()
            ->assertSee('Belum ada pelamar');
    }

    public function test_bukan_pemilik_tidak_bisa_melihat_pelamar(): void
    {
        $owner = User::factory()->create();
        $worker = User::factory()->create();
        $job = $this->jobOf($owner);
        $this->applicationOf($job, $worker);

        $this->actingAs($worker)
            ->get(route('jobs.applicants', $job))
            ->assertForbidden();
    }

    // ---------- Owner menerima atau menolak ----------

    public function test_owner_dapat_menerima_lamaran(): void
    {
        $owner = User::factory()->create();
        $worker = User::factory()->create();
        $otherWorker = User::factory()->create();

        $job = $this->jobOf($owner);

        $application = $this->applicationOf($job, $worker);
        $otherApplication = $this->applicationOf($job, $otherWorker);

        $this->actingAs($owner)
            ->patch(route('applications.decide', $application), [
                'status' => 'accepted',
            ])
            ->assertSessionHas('success');

        $this->assertSame(
            Application::STATUS_ACCEPTED,
            $application->fresh()->status
        );

        $this->assertDatabaseHas('contracts', [
            'application_id' => $application->id,
            'job_listing_id' => $job->id,
            'owner_id' => $owner->id,
            'worker_id' => $worker->id,
            'status' => 'active',
        ]);

        $this->assertDatabaseCount('contracts', 1);

        $this->assertSame(
            Application::STATUS_REJECTED,
            $otherApplication->fresh()->status
        );
    }

    public function test_owner_dapat_menolak_lamaran(): void
    {
        $owner = User::factory()->create();
        $worker = User::factory()->create();
        $application = $this->applicationOf($this->jobOf($owner), $worker);

        $this->actingAs($owner)
            ->patch(route('applications.decide', $application), ['status' => 'rejected'])
            ->assertSessionHas('success');

        $this->assertSame(Application::STATUS_REJECTED, $application->fresh()->status);
    }

    public function test_status_keputusan_selain_accepted_atau_rejected_ditolak(): void
    {
        $owner = User::factory()->create();
        $worker = User::factory()->create();
        $application = $this->applicationOf($this->jobOf($owner), $worker);

        $this->actingAs($owner)
            ->patch(route('applications.decide', $application), ['status' => 'withdrawn'])
            ->assertSessionHasErrors('status');

        $this->assertSame(Application::STATUS_PENDING, $application->fresh()->status);
    }

    public function test_pelamar_tidak_bisa_memutuskan_lamarannya_sendiri(): void
    {
        $owner = User::factory()->create();
        $worker = User::factory()->create();
        $application = $this->applicationOf($this->jobOf($owner), $worker);

        $this->actingAs($worker)
            ->patch(route('applications.decide', $application), ['status' => 'accepted'])
            ->assertForbidden();

        $this->assertSame(Application::STATUS_PENDING, $application->fresh()->status);
    }

    public function test_owner_lain_tidak_bisa_memutuskan_lamaran(): void
    {
        $owner = User::factory()->create();
        $worker = User::factory()->create();
        $stranger = User::factory()->create();
        $application = $this->applicationOf($this->jobOf($owner), $worker);

        $this->actingAs($stranger)
            ->patch(route('applications.decide', $application), ['status' => 'accepted'])
            ->assertForbidden();

        $this->assertSame(Application::STATUS_PENDING, $application->fresh()->status);
    }

    public function test_keputusan_yang_sudah_dibuat_tidak_bisa_diubah_lagi(): void
    {
        $owner = User::factory()->create();
        $worker = User::factory()->create();
        $application = $this->applicationOf($this->jobOf($owner), $worker, Application::STATUS_ACCEPTED);

        $this->actingAs($owner)
            ->patch(route('applications.decide', $application), ['status' => 'rejected'])
            ->assertForbidden();

        $this->assertSame(Application::STATUS_ACCEPTED, $application->fresh()->status);
    }

    public function test_owner_tidak_bisa_melamar_lowongannya_sendiri(): void
    {
        $owner = User::factory()->create();
        $job = $this->jobOf($owner);

        $this->actingAs($owner)
            ->post(route('jobs.apply', $job))
            ->assertSessionHasErrors('owner');

        $this->assertDatabaseCount('applications', 0);
    }

    public function test_owner_tetap_bisa_melamar_lowongan_milik_orang_lain(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $job = $this->jobOf($other);

        $this->actingAs($owner)
            ->post(route('jobs.apply', $job))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('applications', ['job_listing_id' => $job->id, 'user_id' => $owner->id]);
    }
}
