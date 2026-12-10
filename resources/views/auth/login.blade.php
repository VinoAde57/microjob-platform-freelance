@php
    $field = 'block min-h-[48px] w-full rounded-[10px] border bg-white py-2 pl-4 pr-12 text-base text-[#172B4D] placeholder:text-[#94A3B8] focus:border-[#3478F6] focus:outline-none focus:ring-2 focus:ring-[#3478F6]';
    $hasGoogle = \Illuminate\Support\Facades\Route::has('auth.google');
@endphp

<x-auth-layout title="Masuk — Microjob" switch-text="Belum punya akun?" switch-label="Daftar" :switch-url="route('register')">
    <h1 class="text-3xl font-bold text-[#142C4E]">Masuk ke Microjob</h1>
    <p class="mt-2 text-sm text-[#64748B]">Akses akun Anda menggunakan nomor HP atau Google</p>

    <form method="POST" action="{{ route('login.store') }}" novalidate
          onsubmit="var b=this.querySelector('button[type=submit]');b.disabled=true;b.textContent='Memproses...'"
          class="mt-8 space-y-6">
        @csrf

        <div>
            <label for="phone" class="text-sm font-semibold text-[#142C4E]">Nomor HP</label>
            <div class="relative mt-2">
                <input id="phone" name="phone" type="tel" inputmode="tel" autocomplete="tel" required
                       value="{{ old('phone') }}" placeholder="08xxxxxxxxxx"
                       class="{{ $field }} {{ $errors->has('phone') ? 'border-red-500' : 'border-[#E2E8F0]' }}"
                       @error('phone') aria-invalid="true" aria-describedby="phone-error" @enderror>
                <span class="pointer-events-none absolute inset-y-0 right-0 flex w-12 items-center justify-center text-[#64748B]">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                </span>
            </div>
            @error('phone')
                <p id="phone-error" class="mt-1 text-sm text-red-700">{{ $message }}</p>
            @enderror
        </div>

        <x-forms.password-input id="password" name="password" label="Kata sandi" autocomplete="current-password" />

        <div class="flex items-center justify-between gap-4">
            <label class="flex min-h-[44px] items-center gap-2 text-sm text-[#172B4D]">
                <input type="checkbox" name="remember" class="h-[18px] w-[18px] rounded border-[#E2E8F0] text-[#3478F6] focus:ring-[#3478F6]">
                Ingat saya
            </label>
            <a href="{{ route('password.request') }}" class="text-sm font-semibold text-[#2A66DB] hover:underline">Lupa kata sandi?</a>
        </div>

        <button type="submit"
                class="inline-flex min-h-[48px] w-full items-center justify-center gap-2 rounded-[10px] bg-[#3478F6] px-5 py-2.5 text-base font-semibold text-white transition-colors hover:bg-[#2A66DB] focus:outline-none focus:ring-2 focus:ring-[#3478F6] focus:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-60">
            Masuk
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
        </button>
    </form>

    @if ($hasGoogle)
        <div class="my-6 flex items-center gap-3 text-sm text-[#64748B]">
            <span class="h-px flex-1 bg-[#E2E8F0]"></span>atau pilih metode lain<span class="h-px flex-1 bg-[#E2E8F0]"></span>
        </div>
        <x-auth.google-button label="Masuk dengan Google" />
    @endif

    <p class="mt-6 text-center text-sm text-[#64748B]">
        Belum punya akun?
        <a href="{{ route('register') }}" class="font-semibold text-[#2A66DB] hover:underline">Daftar</a>
    </p>
</x-auth-layout>
