<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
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
            return $this->fail('Masuk dengan Google gagal atau dibatalkan. Silakan coba lagi.');
        }

        $verified = (bool) (($google->getRaw()['email_verified'] ?? false));
        $email = $google->getEmail();

        $user = User::where('google_id', $google->getId())->first();

        if (! $user) {
            if (! $email || ! $verified) {
                return $this->fail('Email akun Google belum terverifikasi, jadi tidak bisa dipakai untuk masuk.');
            }

            $user = User::where('email', $email)->first();

            if ($user && ! $user->email_verified_at) {
                // Email di akun ini belum terbukti milik pemiliknya. Google sudah membuktikannya,
                // jadi email dilepas dari akun lama dan akun Google dibuat baru.
                $user->email = null;
                $user->save();
                $user = null;
            }

            if ($user) {
                $user->google_id = $google->getId();
                $user->save();
            } else {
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
        return redirect()->route('login')->withErrors(['google' => $message]);
    }
}
