<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class PhoneAuthTest extends TestCase
{
    use RefreshDatabase;

    private function userWithPhone(string $phone = '081234567890', ?string $password = 'rahasia123'): User
    {
        return User::factory()->create([
            'phone' => $phone,
            'password' => $password === null ? null : Hash::make($password),
        ]);
    }

    public function test_halaman_login_dan_daftar_dapat_dibuka(): void
    {
        $this->get(route('login'))->assertOk()->assertSee('Masuk ke Microjob');
        $this->get(route('register'))->assertOk()->assertSee('Buat akun Microjob');
    }

    public function test_pengguna_dapat_daftar_dengan_nomor_hp_dan_langsung_masuk(): void
    {
        $this->post(route('register.store'), [
            'name' => 'Budi Santoso',
            'phone' => '+62 812-3456-7890',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ])->assertRedirect('/');

        $this->assertDatabaseHas('users', ['name' => 'Budi Santoso', 'phone' => '081234567890']);
        $this->assertAuthenticated();
    }

    public function test_nomor_hp_yang_sudah_terdaftar_ditolak(): void
    {
        $this->userWithPhone('081234567890');

        $this->post(route('register.store'), [
            'name' => 'Orang Lain',
            'phone' => '0812 3456 7890',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ])->assertSessionHasErrors('phone');

        $this->assertDatabaseCount('users', 1);
    }

    public function test_kata_sandi_kurang_dari_8_karakter_ditolak(): void
    {
        $this->post(route('register.store'), [
            'name' => 'Budi',
            'phone' => '081234567890',
            'password' => 'pendek',
            'password_confirmation' => 'pendek',
        ])->assertSessionHasErrors('password');

        $this->assertDatabaseCount('users', 0);
    }

    public function test_konfirmasi_kata_sandi_harus_sama(): void
    {
        $this->post(route('register.store'), [
            'name' => 'Budi',
            'phone' => '081234567890',
            'password' => 'rahasia123',
            'password_confirmation' => 'berbeda123',
        ])->assertSessionHasErrors('password');

        $this->assertDatabaseCount('users', 0);
    }

    public function test_format_nomor_hp_yang_salah_ditolak(): void
    {
        $this->post(route('register.store'), [
            'name' => 'Budi',
            'phone' => '12345',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ])->assertSessionHasErrors('phone');
    }

    public function test_pengguna_dapat_masuk_dengan_nomor_hp(): void
    {
        $user = $this->userWithPhone('081234567890', 'rahasia123');

        $this->post(route('login.store'), [
            'phone' => '0812 3456 7890',
            'password' => 'rahasia123',
        ])->assertRedirect('/');

        $this->assertAuthenticatedAs($user);
    }

    public function test_masuk_gagal_dengan_kata_sandi_salah(): void
    {
        $this->userWithPhone('081234567890', 'rahasia123');

        $this->post(route('login.store'), [
            'phone' => '081234567890',
            'password' => 'salah-total',
        ])->assertSessionHasErrors('phone');

        $this->assertGuest();
    }

    public function test_akun_tanpa_kata_sandi_tidak_bisa_masuk_dengan_nomor_hp(): void
    {
        $this->userWithPhone('081234567890', null);

        $this->post(route('login.store'), [
            'phone' => '081234567890',
            'password' => 'apa-saja-123',
        ])->assertSessionHasErrors('phone');

        $this->assertGuest();
    }

    public function test_masuk_dibatasi_setelah_5_kali_gagal(): void
    {
        $this->userWithPhone('081234567890', 'rahasia123');

        for ($i = 0; $i < 5; $i++) {
            $this->post(route('login.store'), ['phone' => '081234567890', 'password' => 'salah']);
        }

        $this->post(route('login.store'), ['phone' => '081234567890', 'password' => 'rahasia123'])
            ->assertSessionHasErrors('phone');

        $this->assertGuest();
    }

    public function test_pengguna_dapat_keluar(): void
    {
        $user = $this->userWithPhone();

        $this->actingAs($user)->post(route('logout'))->assertRedirect('/');

        $this->assertGuest();
    }

    public function test_pengguna_yang_sudah_masuk_dialihkan_dari_halaman_login(): void
    {
        $user = $this->userWithPhone();

        $this->actingAs($user)->get(route('login'))->assertRedirect();
    }
}
