<?php

namespace App\Http\Controllers;

use App\Mail\ResetCodeMail;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class PasswordResetController extends Controller
{
    private const CODE_TTL_MINUTES = 15;
    private const MAX_ATTEMPTS = 5;
    private const RESEND_SECONDS = 60;

    public function showForgot(): View
    {
        return view('auth.forgot-password');
    }

    public function sendCode(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'email' => ['required', 'email'],
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
        ]);

        $email = strtolower(trim($data['email']));

        // Jeda kirim ulang berlaku untuk semua email supaya tidak membocorkan email mana yang terdaftar.
        if (! Cache::add('reset-cooldown:' . $email, true, now()->addSeconds(self::RESEND_SECONDS))) {
            return back()
                ->withErrors(['email' => 'Tunggu sekitar 1 menit sebelum meminta kode lagi.'])
                ->onlyInput('email');
        }

        $user = User::where('email', $email)->first();

        if ($user) {
            $code = (string) random_int(100000, 999999);

            DB::table('password_reset_tokens')->updateOrInsert(
                ['email' => $email],
                ['token' => Hash::make($code), 'created_at' => now()]
            );
            Cache::forget('reset-attempts:' . $email);

            try {
                Mail::to($email)->send(new ResetCodeMail($code, self::CODE_TTL_MINUTES));
            } catch (\Throwable $e) {
                report($e);
            }
        }

        $request->session()->put('reset_email', $email);

        return redirect()->route('password.code')
            ->with('status', 'Jika email tersebut terdaftar, kode 6 digit sudah kami kirim. Periksa kotak masuk dan folder spam.');
    }

    public function showReset(Request $request): View|RedirectResponse
    {
        $email = $request->session()->get('reset_email');

        if (! $email) {
            return redirect()->route('password.request');
        }

        return view('auth.reset-password', ['email' => $email]);
    }

    public function reset(Request $request): RedirectResponse
    {
        $email = $request->session()->get('reset_email');

        if (! $email) {
            return redirect()->route('password.request');
        }

        $request->merge(['code' => preg_replace('/\D+/', '', (string) $request->input('code'))]);

        $data = $request->validate([
            'code' => ['required', 'digits:6'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'code.required' => 'Kode wajib diisi.',
            'code.digits' => 'Kode terdiri dari 6 angka.',
            'password.required' => 'Kata sandi baru wajib diisi.',
            'password.min' => 'Kata sandi minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak sama.',
        ]);

        $attemptsKey = 'reset-attempts:' . $email;
        $attempts = (int) Cache::get($attemptsKey, 0);

        if ($attempts >= self::MAX_ATTEMPTS) {
            DB::table('password_reset_tokens')->where('email', $email)->delete();

            return back()->withErrors(['code' => 'Terlalu banyak percobaan. Minta kode baru.']);
        }

        $row = DB::table('password_reset_tokens')->where('email', $email)->first();

        $valid = $row
            && ! Carbon::parse($row->created_at)->addMinutes(self::CODE_TTL_MINUTES)->isPast()
            && Hash::check($data['code'], $row->token);

        $user = $valid ? User::where('email', $email)->first() : null;

        if (! $user) {
            Cache::put($attemptsKey, $attempts + 1, now()->addMinutes(self::CODE_TTL_MINUTES));

            return back()->withErrors(['code' => 'Kode salah atau sudah kedaluwarsa. Periksa kembali atau minta kode baru.']);
        }

        $user->password = Hash::make($data['password']);
        $user->remember_token = Str::random(60);

        if (! $user->email_verified_at) {
            $user->email_verified_at = now();
        }

        $user->save();

        DB::table('password_reset_tokens')->where('email', $email)->delete();
        Cache::forget($attemptsKey);
        $request->session()->forget('reset_email');

        return redirect()->route('login')->with('status', 'Kata sandi berhasil diubah. Silakan masuk dengan kata sandi baru.');
    }
}
