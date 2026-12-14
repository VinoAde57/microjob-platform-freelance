<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\User as SocialiteUser;
use Tests\TestCase;

class GoogleAuthTest extends TestCase
{
    use RefreshDatabase;

    private function fakeGoogle(string $id, string $name, ?string $email, bool $verified = true): void
    {
        $google = \Mockery::mock(SocialiteUser::class);
        $google->shouldReceive('getId')->andReturn($id);
        $google->shouldReceive('getName')->andReturn($name);
        $google->shouldReceive('getEmail')->andReturn($email);
        $google->shouldReceive('getRaw')->andReturn(['email_verified' => $verified]);

        Socialite::shouldReceive('driver->user')->andReturn($google);
    }

    public function test_halaman_login_dan_daftar_menampilkan_tombol_google(): void
    {
        $this->get(route('login'))->assertOk()->assertSee('Masuk dengan Google');
        $this->get(route('register'))->assertOk()->assertSee('Daftar dengan Google');
    }

    public function test_tombol_google_mengarahkan_ke_google(): void
    {
        Socialite::shouldReceive('driver->redirect')
            ->andReturn(redirect('https://accounts.google.com/o/oauth2/auth'));

        $this->get(route('auth.google'))->assertRedirect('https://accounts.google.com/o/oauth2/auth');
    }

    public function test_pertama_kali_masuk_dengan_google_membuat_akun_baru(): void
    {
        $this->fakeGoogle('google-123', 'Budi Santoso', 'budi@gmail.com');

        $this->get(route('auth.google.callback'))->assertRedirect('/');

        $this->assertDatabaseHas('users', [
            'google_id' => 'google-123',
            'name' => 'Budi Santoso',
            'email' => 'budi@gmail.com',
        ]);

        $user = User::where('google_id', 'google-123')->first();
        $this->assertNull($user->password);
        $this->assertNotNull($user->email_verified_at);
        $this->assertAuthenticatedAs($user);
    }

    public function test_masuk_lagi_dengan_google_tidak_membuat_akun_ganda(): void
    {
        $existing = User::factory()->create(['google_id' => 'google-123', 'email' => 'budi@gmail.com']);
        $this->fakeGoogle('google-123', 'Budi Santoso', 'budi@gmail.com');

        $this->get(route('auth.google.callback'))->assertRedirect('/');

        $this->assertDatabaseCount('users', 1);
        $this->assertAuthenticatedAs($existing);
    }

    public function test_akun_dengan_email_yang_sama_disambungkan_ke_google(): void
    {
        $existing = User::factory()->create(['email' => 'budi@gmail.com', 'google_id' => null]);
        $this->fakeGoogle('google-123', 'Budi Santoso', 'budi@gmail.com');

        $this->get(route('auth.google.callback'))->assertRedirect('/');

        $this->assertDatabaseCount('users', 1);
        $this->assertSame('google-123', $existing->fresh()->google_id);
        $this->assertAuthenticatedAs($existing);
    }

    public function test_email_google_yang_belum_terverifikasi_ditolak(): void
    {
        $existing = User::factory()->create(['email' => 'budi@gmail.com', 'google_id' => null]);
        $this->fakeGoogle('google-999', 'Penyerang', 'budi@gmail.com', false);

        $this->get(route('auth.google.callback'))->assertSessionHasErrors('google');

        $this->assertGuest();
        $this->assertNull($existing->fresh()->google_id);
    }

    public function test_google_gagal_atau_dibatalkan_kembali_ke_login_dengan_pesan(): void
    {
        Socialite::shouldReceive('driver->user')->andThrow(new \Exception('dibatalkan'));

        $this->get(route('auth.google.callback'))
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('google');

        $this->assertGuest();
    }
}
