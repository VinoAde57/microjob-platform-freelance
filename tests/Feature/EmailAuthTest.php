<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class EmailAuthTest extends TestCase
{
    use RefreshDatabase;

    private function userWith(string $email = 'budi@example.com', ?string $password = 'rahasia123'): User
    {
        return User::factory()->create([
            'email' => $email,
            'password' => $password === null ? null : Hash::make($password),
        ]);
    }

    public function test_halaman_login_dan_daftar_dapat_dibuka(): void
    {
        $this->get(route('login'))->assertOk()->assertSee('Masuk ke Microjob');
        $this->get(route('register'))->assertOk()->assertSee('Buat akun Microjob');
    }

    public function test_pengguna_dapat_daftar_dengan_email_tanpa_nomor_hp_dan_langsung_masuk(): void
    {
        $this->post(route('register.store'), [
            'name' => 'Budi Santoso',
            'email' => '  Budi@Example.COM ',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ])->assertRedirect('/');

        $this->assertDatabaseHas('users', ['name' => 'Budi Santoso', 'email' => 'budi@example.com']);
        $this->assertNull(User::first()->phone);
        $this->assertAuthenticated();
    }

    public function test_email_yang_sudah_terdaftar_ditolak(): void
    {
        $this->userWith('budi@example.com');

        $this->post(route('register.store'), [
            'name' => 'Orang Lain',
            'email' => 'BUDI@example.com',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ])->assertSessionHasErrors('email');

        $this->assertDatabaseCount('users', 1);
    }

    public function test_kata_sandi_kurang_dari_8_karakter_ditolak(): void
    {
        $this->post(route('register.store'), [
            'name' => 'Budi',
            'email' => 'budi@example.com',
            'password' => 'pendek',
            'password_confirmation' => 'pendek',
        ])->assertSessionHasErrors('password');

        $this->assertDatabaseCount('users', 0);
    }

    public function test_konfirmasi_kata_sandi_harus_sama(): void
    {
        $this->post(route('register.store'), [
            'name' => 'Budi',
            'email' => 'budi@example.com',
            'password' => 'rahasia123',
            'password_confirmation' => 'berbeda123',
        ])->assertSessionHasErrors('password');

        $this->assertDatabaseCount('users', 0);
    }

    public function test_email_kosong_atau_formatnya_salah_ditolak_saat_daftar(): void
    {
        foreach (['', 'bukan-email'] as $email) {
            $this->post(route('register.store'), [
                'name' => 'Budi',
                'email' => $email,
                'password' => 'rahasia123',
                'password_confirmation' => 'rahasia123',
            ])->assertSessionHasErrors('email');
        }

        $this->assertDatabaseCount('users', 0);
    }

    public function test_pengguna_dapat_masuk_dengan_email(): void
    {
        $user = $this->userWith('budi@example.com', 'rahasia123');

        $this->post(route('login.store'), [
            'email' => ' Budi@Example.com ',
            'password' => 'rahasia123',
        ])->assertRedirect('/');

        $this->assertAuthenticatedAs($user);
    }

    public function test_masuk_gagal_dengan_kata_sandi_salah(): void
    {
        $this->userWith('budi@example.com', 'rahasia123');

        $this->post(route('login.store'), [
            'email' => 'budi@example.com',
            'password' => 'salah-total',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_akun_google_tanpa_kata_sandi_tidak_bisa_masuk_dengan_email(): void
    {
        $this->userWith('budi@example.com', null);

        $this->post(route('login.store'), [
            'email' => 'budi@example.com',
            'password' => 'apa-saja-123',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_masuk_dibatasi_setelah_5_kali_gagal(): void
    {
        $this->userWith('budi@example.com', 'rahasia123');

        for ($i = 0; $i < 5; $i++) {
            $this->post(route('login.store'), ['email' => 'budi@example.com', 'password' => 'salah']);
        }

        $this->post(route('login.store'), ['email' => 'budi@example.com', 'password' => 'rahasia123'])
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_pengguna_dapat_keluar(): void
    {
        $user = $this->userWith();

        $this->actingAs($user)->post(route('logout'))->assertRedirect('/');

        $this->assertGuest();
    }

    public function test_pengguna_yang_sudah_masuk_dialihkan_dari_halaman_login(): void
    {
        $user = $this->userWith();

        $this->actingAs($user)->get(route('login'))->assertRedirect();
    }
}
