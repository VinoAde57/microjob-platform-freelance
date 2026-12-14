<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthUiTest extends TestCase
{
    use RefreshDatabase;

    public function test_halaman_masuk_menampilkan_sapaan_dan_tautan_daftar(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('Selamat datang di Microjob')
            ->assertSee('Akses akun Anda menggunakan email atau Google')
            ->assertSee(route('register'), false);
    }

    public function test_halaman_daftar_menampilkan_tautan_masuk(): void
    {
        $this->get(route('register'))
            ->assertOk()
            ->assertSee('Sudah punya akun?')
            ->assertSee(route('login'), false);
    }
}
