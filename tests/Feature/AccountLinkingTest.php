<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\User as SocialiteUser;
use Tests\TestCase;

class AccountLinkingTest extends TestCase
{
    use RefreshDatabase;

    public function test_email_belum_terverifikasi_dilepas_dari_akun_lama_saat_google_membuktikan_kepemilikan(): void
    {
        $old = User::factory()->create([
            'email' => 'korban@gmail.com',
            'email_verified_at' => null,
            'phone' => '081234567890',
            'google_id' => null,
        ]);

        $google = \Mockery::mock(SocialiteUser::class);
        $google->shouldReceive('getId')->andReturn('google-777');
        $google->shouldReceive('getName')->andReturn('Pemilik Asli');
        $google->shouldReceive('getEmail')->andReturn('korban@gmail.com');
        $google->shouldReceive('getRaw')->andReturn(['email_verified' => true]);
        Socialite::shouldReceive('driver->user')->andReturn($google);

        $this->get(route('auth.google.callback'))->assertRedirect('/');

        $this->assertNull($old->fresh()->email);
        $this->assertNull($old->fresh()->google_id);

        $new = User::where('google_id', 'google-777')->first();
        $this->assertNotNull($new);
        $this->assertSame('korban@gmail.com', $new->email);
        $this->assertAuthenticatedAs($new);
    }
}
