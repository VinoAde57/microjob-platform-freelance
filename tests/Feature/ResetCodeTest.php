<?php

namespace Tests\Feature;

use App\Mail\ResetCodeMail;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class ResetCodeTest extends TestCase
{
    use RefreshDatabase;

    private function user(array $overrides = []): User
    {
        return User::factory()->create(array_merge([
            'email' => 'budi@example.com',
            'password' => Hash::make('rahasia123'),
        ], $overrides));
    }

    private function requestCode(string $email = 'budi@example.com'): string
    {
        Mail::fake();

        $this->post(route('password.email'), ['email' => $email])->assertRedirect(route('password.code'));

        $code = null;
        Mail::assertSent(ResetCodeMail::class, function ($mail) use (&$code) {
            $code = $mail->code;

            return true;
        });

        return $code;
    }

    private function submit(string $code, string $password = 'sandibaru123', string $email = 'budi@example.com')
    {
        return $this->withSession(['reset_email' => $email])->post(route('password.update'), [
            'code' => $code,
            'password' => $password,
            'password_confirmation' => $password,
        ]);
    }

    public function test_halaman_lupa_kata_sandi_dan_tautannya_di_halaman_masuk(): void
    {
        $this->get(route('login'))->assertOk()->assertSee('Lupa kata sandi?')->assertSee(route('password.request'), false);
        $this->get(route('password.request'))->assertOk()->assertSee('Kirim kode');
    }

    public function test_kode_6_digit_dikirim_ke_email_dan_disimpan_terenkripsi(): void
    {
        $this->user();

        $code = $this->requestCode('  Budi@Example.com ');

        $this->assertMatchesRegularExpression('/^[0-9]{6}$/', $code);
        Mail::assertSent(ResetCodeMail::class, fn ($mail) => $mail->hasTo('budi@example.com'));

        $stored = DB::table('password_reset_tokens')->where('email', 'budi@example.com')->value('token');
        $this->assertNotSame($code, $stored);
        $this->assertTrue(Hash::check($code, $stored));
    }

    public function test_email_tidak_terdaftar_mendapat_jawaban_sama_tanpa_email_terkirim(): void
    {
        Mail::fake();

        $this->post(route('password.email'), ['email' => 'tidak-ada@example.com'])
            ->assertRedirect(route('password.code'))
            ->assertSessionHas('status');

        Mail::assertNothingSent();
        $this->assertDatabaseCount('password_reset_tokens', 0);
    }

    public function test_akun_google_tanpa_kata_sandi_juga_menerima_kode(): void
    {
        $this->user(['password' => null, 'google_id' => 'g-1']);

        $code = $this->requestCode();

        $this->assertNotEmpty($code);
    }

    public function test_format_email_salah_ditolak(): void
    {
        $this->post(route('password.email'), ['email' => 'bukan-email'])->assertSessionHasErrors('email');
    }

    public function test_meminta_kode_lagi_harus_menunggu_satu_menit(): void
    {
        $this->user();
        Mail::fake();

        $this->post(route('password.email'), ['email' => 'budi@example.com'])->assertRedirect(route('password.code'));
        $this->post(route('password.email'), ['email' => 'budi@example.com'])->assertSessionHasErrors('email');

        Mail::assertSentCount(1);
    }

    public function test_halaman_kode_tanpa_email_dialihkan_ke_halaman_lupa_kata_sandi(): void
    {
        $this->get(route('password.code'))->assertRedirect(route('password.request'));
    }

    public function test_kata_sandi_diatur_ulang_dengan_kode_benar_dan_email_ditandai_terverifikasi(): void
    {
        $user = $this->user(['email_verified_at' => null]);
        $code = $this->requestCode();

        $this->submit($code)->assertRedirect(route('login'));

        $this->assertTrue(Hash::check('sandibaru123', $user->fresh()->password));
        $this->assertNotNull($user->fresh()->email_verified_at);
        $this->assertDatabaseCount('password_reset_tokens', 0);
    }

    public function test_kode_salah_ditolak_dan_kata_sandi_tidak_berubah(): void
    {
        $user = $this->user();
        $this->requestCode();

        $this->submit('000000')->assertSessionHasErrors('code');

        $this->assertTrue(Hash::check('rahasia123', $user->fresh()->password));
    }

    public function test_kode_yang_lewat_15_menit_ditolak(): void
    {
        $user = $this->user();
        $code = $this->requestCode();

        DB::table('password_reset_tokens')->where('email', 'budi@example.com')->update(['created_at' => now()->subMinutes(16)]);

        $this->submit($code)->assertSessionHasErrors('code');

        $this->assertTrue(Hash::check('rahasia123', $user->fresh()->password));
    }

    public function test_setelah_5_kali_salah_kode_benar_pun_ditolak(): void
    {
        $user = $this->user();
        $code = $this->requestCode();

        for ($i = 0; $i < 5; $i++) {
            $this->submit('000000');
        }

        $this->submit($code)->assertSessionHasErrors('code');

        $this->assertTrue(Hash::check('rahasia123', $user->fresh()->password));
    }

    public function test_kode_hanya_bisa_dipakai_sekali(): void
    {
        $user = $this->user();
        $code = $this->requestCode();

        $this->submit($code, 'sandibaru123')->assertRedirect(route('login'));
        $this->submit($code, 'sandilain456')->assertSessionHasErrors('code');

        $this->assertTrue(Hash::check('sandibaru123', $user->fresh()->password));
    }

    public function test_kode_yang_bukan_6_angka_ditolak(): void
    {
        $this->user();
        $this->requestCode();

        $this->submit('abcdef')->assertSessionHasErrors('code');
    }

    public function test_kata_sandi_baru_kurang_dari_8_karakter_ditolak_dan_kode_masih_berlaku(): void
    {
        $user = $this->user();
        $code = $this->requestCode();

        $this->submit($code, 'pendek')->assertSessionHasErrors('password');

        $this->assertTrue(Hash::check('rahasia123', $user->fresh()->password));
        $this->submit($code)->assertRedirect(route('login'));
    }
}
