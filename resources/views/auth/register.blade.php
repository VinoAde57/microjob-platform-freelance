@php
    $input = 'mt-1 block min-h-[44px] w-full rounded-lg border bg-white px-4 text-base text-[#172B4D] placeholder:text-[#94A3B8] focus:outline-none focus:ring-2 focus:ring-[#3478F6]';
    $hasGoogle = \Illuminate\Support\Facades\Route::has('auth.google');
@endphp

<x-auth-layout title="Daftar — Microjob">
    <h1 class="text-2xl font-bold text-[#142C4E]">Buat akun Microjob</h1>
    <p class="mt-1 text-sm text-[#64748B]">Satu akun bisa dipakai sebagai Owner maupun Worker.</p>

    @if ($hasGoogle)
        <a href="{{ route('auth.google') }}"
           class="mt-6 inline-flex min-h-[44px] w-full items-center justify-center gap-3 rounded-lg border border-[#E2E8F0] bg-white px-5 py-2.5 text-sm font-semibold text-[#142C4E] transition-colors hover:bg-[#F1F5F9] focus:outline-none focus:ring-2 focus:ring-[#3478F6] focus:ring-offset-2">
            <svg class="h-5 w-5" viewBox="0 0 24 24" aria-hidden="true"><path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92a5.06 5.06 0 0 1-2.2 3.32v2.77h3.57c2.08-1.92 3.27-4.74 3.27-8.1z" fill="#4285F4"/><path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/><path d="M5.84 14.09A6.97 6.97 0 0 1 5.47 12c0-.72.13-1.43.37-2.09V7.07H2.18A11 11 0 0 0 1 12c0 1.78.43 3.45 1.18 4.93l3.66-2.84z" fill="#FBBC05"/><path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335"/></svg>
            Daftar dengan Google
        </a>
        <div class="my-6 flex items-center gap-3 text-xs text-[#64748B]">
            <span class="h-px flex-1 bg-[#E2E8F0]"></span>atau dengan nomor HP<span class="h-px flex-1 bg-[#E2E8F0]"></span>
        </div>
    @endif

    <form method="POST" action="{{ route('register.store') }}" novalidate
          onsubmit="var b=this.querySelector('button[type=submit]');b.disabled=true;b.textContent='Memproses...'"
          class="{{ $hasGoogle ? '' : 'mt-6' }} space-y-4">
        @csrf

        <div>
            <label for="name" class="text-sm font-medium text-[#142C4E]">Nama lengkap</label>
            <input id="name" name="name" type="text" autocomplete="name" required value="{{ old('name') }}"
                   class="{{ $input }} {{ $errors->has('name') ? 'border-red-500' : 'border-[#E2E8F0]' }}"
                   @error('name') aria-invalid="true" aria-describedby="name-error" @enderror>
            @error('name')
                <p id="name-error" class="mt-1 text-sm text-red-700">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="phone" class="text-sm font-medium text-[#142C4E]">Nomor HP</label>
            <input id="phone" name="phone" type="tel" inputmode="tel" autocomplete="tel" required
                   value="{{ old('phone') }}" placeholder="08xxxxxxxxxx"
                   class="{{ $input }} {{ $errors->has('phone') ? 'border-red-500' : 'border-[#E2E8F0]' }}"
                   @error('phone') aria-invalid="true" aria-describedby="phone-error" @enderror>
            @error('phone')
                <p id="phone-error" class="mt-1 text-sm text-red-700">{{ $message }}</p>
            @else
                <p class="mt-1 text-xs text-[#64748B]">Tulis 08xxxxxxxxxx atau +62xxxxxxxxxx.</p>
            @enderror
        </div>

        <div>
            <label for="password" class="text-sm font-medium text-[#142C4E]">Kata sandi</label>
            <input id="password" name="password" type="password" autocomplete="new-password" required
                   class="{{ $input }} {{ $errors->has('password') ? 'border-red-500' : 'border-[#E2E8F0]' }}"
                   @error('password') aria-invalid="true" aria-describedby="password-error" @enderror>
            @error('password')
                <p id="password-error" class="mt-1 text-sm text-red-700">{{ $message }}</p>
            @else
                <p class="mt-1 text-xs text-[#64748B]">Minimal 8 karakter.</p>
            @enderror
        </div>

        <div>
            <label for="password_confirmation" class="text-sm font-medium text-[#142C4E]">Ulangi kata sandi</label>
            <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required
                   class="{{ $input }} border-[#E2E8F0]">
        </div>

        <button type="submit"
                class="inline-flex min-h-[44px] w-full items-center justify-center rounded-lg bg-[#3478F6] px-5 py-2.5 text-sm font-semibold text-white transition-colors hover:bg-[#2A66DB] focus:outline-none focus:ring-2 focus:ring-[#3478F6] focus:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-60">
            Daftar
        </button>
    </form>

    <p class="mt-6 text-center text-sm text-[#64748B]">
        Sudah punya akun?
        <a href="{{ route('login') }}" class="font-semibold text-[#142C4E] hover:text-[#3478F6]">Masuk</a>
    </p>
</x-auth-layout>
