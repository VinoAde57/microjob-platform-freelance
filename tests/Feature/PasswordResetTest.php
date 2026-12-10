<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Tests\TestCase;

class PasswordResetTest extends TestCase
{
    use RefreshDatabase;

    private function phoneUser(array $overrides = []): User
    {
        return User::factory()->create(array_merge([
            'phone' => '081234567890',
            'email' => 'budi@example.com',
            'password' => Hash::make('rahasia123'),
        ], $overrides));
    }

    public function test_halaman_lupa_kata_sandi_dan_tautannya_di_halaman_masuk(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('Lupa kata sandi?')
            ->assertSee(route('password.request'), false);

        $this->get(route('password.request'))->assertOk()->assertSee('Kirim tautan');
    }

    public function test_tautan_reset_dikirim_ke_email_akun_nomor_hp(): void
    {
        Notification::fake();
        $user = $this->phoneUser();

        $this->post(route('password.email'), ['email' => 'Budi@Example.com'])
            ->assertSessionHas('status');

        Notification::assertSentTo($user, ResetPassword::class);
    }

    public function test_email_tidak_terdaftar_mendapat_pesan_sama_dan_tidak_ada_email_terkirim(): void
    {
        Notification::fake();

        $this->post(route('password.email'), ['email' => 'tidak-ada@example.com'])
            ->assertSessionHas('status');

        Notification::assertNothingSent();
    }

    public function test_akun_google_tanpa_nomor_hp_tidak_dikirimi_tautan(): void
    {
        Notification::fake();
        User::factory()->create(['email' => 'g@example.com', 'phone' => null, 'google_id' => 'g-1', 'password' => null]);

        $this->post(route('password.email'), ['email' => 'g@example.com'])
            ->assertSessionHas('status');

        Notification::assertNothingSent();
    }

    public function test_format_email_salah_ditolak_pada_form_lupa_kata_sandi(): void
    {
        $this->post(route('password.email'), ['email' => 'bukan-email'])
            ->assertSessionHasErrors('email');
    }

    public function test_kata_sandi_dapat_diatur_ulang_dengan_tautan_valid(): void
    {
        $user = $this->phoneUser();
        $token = Password::createToken($user);

        $this->get(route('password.reset', ['token' => $token, 'email' => $user->email]))->assertOk();

        $this->post(route('password.update'), [
            'token' => $token,
            'email' => $user->email,
            'password' => 'sandibaru123',
            'password_confirmation' => 'sandibaru123',
        ])->assertRedirect(route('login'));

        $this->assertTrue(Hash::check('sandibaru123', $user->fresh()->password));
    }

    public function test_email_ditandai_terverifikasi_setelah_reset_berhasil(): void
    {
        $user = $this->phoneUser(['email_verified_at' => null]);
        $token = Password::createToken($user);

        $this->post(route('password.update'), [
            'token' => $token,
            'email' => $user->email,
            'password' => 'sandibaru123',
            'password_confirmation' => 'sandibaru123',
        ]);

        $this->assertNotNull($user->fresh()->email_verified_at);
    }

    public function test_token_salah_ditolak_dan_kata_sandi_tidak_berubah(): void
    {
        $user = $this->phoneUser();

        $this->post(route('password.update'), [
            'token' => 'token-palsu',
            'email' => $user->email,
            'password' => 'sandibaru123',
            'password_confirmation' => 'sandibaru123',
        ])->assertSessionHasErrors('email');

        $this->assertTrue(Hash::check('rahasia123', $user->fresh()->password));
    }

    public function test_kata_sandi_baru_kurang_dari_8_karakter_ditolak(): void
    {
        $user = $this->phoneUser();
        $token = Password::createToken($user);

        $this->post(route('password.update'), [
            'token' => $token,
            'email' => $user->email,
            'password' => 'pendek',
            'password_confirmation' => 'pendek',
        ])->assertSessionHasErrors('password');

        $this->assertTrue(Hash::check('rahasia123', $user->fresh()->password));
    }

    public function test_tautan_yang_sudah_dipakai_tidak_bisa_dipakai_lagi(): void
    {
        $user = $this->phoneUser();
        $token = Password::createToken($user);
        $payload = [
            'token' => $token,
            'email' => $user->email,
            'password' => 'sandibaru123',
            'password_confirmation' => 'sandibaru123',
        ];

        $this->post(route('password.update'), $payload)->assertRedirect(route('login'));

        $payload['password'] = $payload['password_confirmation'] = 'sandilain456';
        $this->post(route('password.update'), $payload)->assertSessionHasErrors('email');

        $this->assertTrue(Hash::check('sandibaru123', $user->fresh()->password));
    }

    public function test_daftar_dengan_email_opsional_disimpan_dalam_huruf_kecil(): void
    {
        $this->post(route('register.store'), [
            'name' => 'Budi',
            'phone' => '081234567890',
            'email' => '  Budi@Example.COM ',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ])->assertRedirect('/');

        $this->assertDatabaseHas('users', ['phone' => '081234567890', 'email' => 'budi@example.com']);
    }

    public function test_email_yang_sudah_dipakai_ditolak_saat_daftar(): void
    {
        $this->phoneUser();

        $this->post(route('register.store'), [
            'name' => 'Orang Lain',
            'phone' => '081111111111',
            'email' => 'budi@example.com',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ])->assertSessionHasErrors('email');

        $this->assertDatabaseCount('users', 1);
    }

    public function test_format_email_salah_ditolak_saat_daftar(): void
    {
        $this->post(route('register.store'), [
            'name' => 'Budi',
            'phone' => '081234567890',
            'email' => 'bukan-email',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ])->assertSessionHasErrors('email');

        $this->assertDatabaseCount('users', 0);
    }
}
