<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\User as SocialiteUser;
use Tests\TestCase;

class AccountLinkingTest extends TestCase
{
    use RefreshDatabase;

    private function fakeGoogle(string $id, string $email): void
    {
        $google = \Mockery::mock(SocialiteUser::class);
        $google->shouldReceive('getId')->andReturn($id);
        $google->shouldReceive('getName')->andReturn('Pemilik Asli');
        $google->shouldReceive('getEmail')->andReturn($email);
        $google->shouldReceive('getRaw')->andReturn(['email_verified' => true]);
        Socialite::shouldReceive('driver->user')->andReturn($google);
    }

    public function test_akun_email_belum_terverifikasi_disambungkan_ke_google_dan_sandi_lama_dihapus(): void
    {
        $user = User::factory()->create([
            'email' => 'budi@gmail.com',
            'email_verified_at' => null,
            'password' => Hash::make('rahasia123'),
            'google_id' => null,
        ]);
        $this->fakeGoogle('google-777', 'Budi@Gmail.com');

        $this->get(route('auth.google.callback'))->assertRedirect('/');

        $fresh = $user->fresh();
        $this->assertSame('google-777', $fresh->google_id);
        $this->assertNull($fresh->password);
        $this->assertNotNull($fresh->email_verified_at);
        $this->assertDatabaseCount('users', 1);
        $this->assertAuthenticatedAs($fresh);
    }

    public function test_akun_dengan_email_terverifikasi_tetap_menyimpan_sandinya(): void
    {
        $user = User::factory()->create([
            'email' => 'budi@gmail.com',
            'email_verified_at' => now(),
            'password' => Hash::make('rahasia123'),
            'google_id' => null,
        ]);
        $this->fakeGoogle('google-777', 'budi@gmail.com');

        $this->get(route('auth.google.callback'))->assertRedirect('/');

        $fresh = $user->fresh();
        $this->assertSame('google-777', $fresh->google_id);
        $this->assertTrue(Hash::check('rahasia123', $fresh->password));
        $this->assertDatabaseCount('users', 1);
    }
}
