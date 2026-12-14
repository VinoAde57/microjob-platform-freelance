<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class NavbarAuthTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        if (! Route::has('home')) {
            $this->markTestSkipped('Route home belum ada di branch ini.');
        }
    }

    public function test_tamu_melihat_tautan_masuk_dan_daftar_di_navbar(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee(route('login'), false)
            ->assertSee(route('register'), false);
    }

    public function test_pengguna_login_melihat_nama_dan_tombol_keluar(): void
    {
        $user = User::factory()->create(['name' => 'Budi Santoso']);

        $this->actingAs($user)
            ->get(route('home'))
            ->assertOk()
            ->assertSee('Budi Santoso')
            ->assertSee('Keluar')
            ->assertDontSee(route('register'), false);
    }

    public function test_kolom_kata_sandi_punya_tombol_tampilkan_dan_sembunyikan(): void
    {
        $this->get(route('login'))->assertOk()->assertSee('Tampilkan kata sandi');
        $this->get(route('register'))->assertOk()->assertSee('Tampilkan kata sandi');
    }
}
