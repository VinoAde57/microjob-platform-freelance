<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class GoogleAuthController extends Controller
{
    public function redirect(): RedirectResponse
    {
        return Socialite::driver('google')->redirect();
    }

    public function callback(Request $request): RedirectResponse
    {
        try {
            $google = Socialite::driver('google')->user();
        } catch (\Throwable $e) {
            report($e);

            return $this->fail('Masuk dengan Google gagal atau dibatalkan. Silakan coba lagi.');
        }

        $verified = (bool) (($google->getRaw()['email_verified'] ?? false));
        $email = $google->getEmail() ? strtolower($google->getEmail()) : null;

        $user = User::where('google_id', $google->getId())->first();

        if (!$user) {
            if (!$email || !$verified) {
                return $this->fail('Email akun Google belum terverifikasi, jadi tidak bisa dipakai untuk masuk.');
            }

            $existingUser = User::where('email', $email)->first();

            if ($user) {
                $user->google_id = $google->getId();

                if (! $user->email_verified_at) {
                    // Email di akun ini belum pernah dibuktikan. Google baru saja membuktikan kepemilikannya,
                    // jadi sandi lama dihapus supaya orang yang mendaftar dengan email orang lain tidak bisa masuk.
                    $user->email_verified_at = now();
                    $user->password = null;
                    $user->remember_token = Str::random(60);
                }

                $user->save();
            } elseif ($existingUser) {
                // Akun lama yang sudah terverifikasi tetap dipertahankan.
                $existingUser->google_id = $google->getId();
                $existingUser->save();

                $user = $existingUser;
            } else {
                // Buat akun baru jika email belum digunakan.
                $user = new User();
                $user->name = $google->getName() ?: 'Pengguna Google';
                $user->email = $email;
                $user->google_id = $google->getId();
                $user->email_verified_at = now();
                $user->save();
            }
        }

        Auth::login($user, true);
        $request->session()->regenerate();

        return redirect()->intended('/');
    }

    private function fail(string $message): RedirectResponse
    {
        return redirect()->route('login')->withErrors([
            'google' => $message
        ]);
    }
}
