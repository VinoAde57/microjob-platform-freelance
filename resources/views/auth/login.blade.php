@php
    $input = 'mt-1 block min-h-[44px] w-full rounded-lg border bg-white px-4 text-base text-[#172B4D] placeholder:text-[#94A3B8] focus:outline-none focus:ring-2 focus:ring-[#3478F6]';
    $hasGoogle = \Illuminate\Support\Facades\Route::has('auth.google');
@endphp

<x-auth-layout title="Masuk — Microjob">
    <h1 class="text-2xl font-bold text-[#142C4E]">Masuk ke Microjob</h1>
    <p class="mt-1 text-sm text-[#64748B]">Gunakan akun Google atau nomor HP Anda.</p>

    @if ($hasGoogle)
        <x-auth.google-button label="Masuk dengan Google" />
        <div class="my-6 flex items-center gap-3 text-xs text-[#64748B]">
            <span class="h-px flex-1 bg-[#E2E8F0]"></span>atau dengan nomor HP<span class="h-px flex-1 bg-[#E2E8F0]"></span>
        </div>
    @endif

    <form method="POST" action="{{ route('login.store') }}" novalidate
          onsubmit="var b=this.querySelector('button[type=submit]');b.disabled=true;b.textContent='Memproses...'"
          class="{{ $hasGoogle ? '' : 'mt-6' }} space-y-4">
        @csrf

        <div>
            <label for="phone" class="text-sm font-medium text-[#142C4E]">Nomor HP</label>
            <input id="phone" name="phone" type="tel" inputmode="tel" autocomplete="tel" required
                   value="{{ old('phone') }}" placeholder="08xxxxxxxxxx"
                   class="{{ $input }} {{ $errors->has('phone') ? 'border-red-500' : 'border-[#E2E8F0]' }}"
                   @error('phone') aria-invalid="true" aria-describedby="phone-error" @enderror>
            @error('phone')
                <p id="phone-error" class="mt-1 text-sm text-red-700">{{ $message }}</p>
            @enderror
        </div>

        <x-forms.password-input id="password" name="password" label="Kata sandi" autocomplete="current-password" />

        <label class="flex min-h-[44px] items-center gap-2 text-sm text-[#64748B]">
            <input type="checkbox" name="remember" class="h-4 w-4 rounded border-[#E2E8F0] text-[#3478F6] focus:ring-[#3478F6]">
            Ingat saya
        </label>

        <button type="submit"
                class="inline-flex min-h-[44px] w-full items-center justify-center rounded-lg bg-[#3478F6] px-5 py-2.5 text-sm font-semibold text-white transition-colors hover:bg-[#2A66DB] focus:outline-none focus:ring-2 focus:ring-[#3478F6] focus:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-60">
            Masuk
        </button>
    </form>

    <p class="mt-6 text-center text-sm text-[#64748B]">
        Belum punya akun?
        <a href="{{ route('register') }}" class="font-semibold text-[#142C4E] hover:text-[#3478F6]">Daftar</a>
    </p>
</x-auth-layout>
