@php
    $field = 'block min-h-[48px] w-full rounded-[10px] border bg-white px-4 py-2 text-base text-[#172B4D] placeholder:text-[#94A3B8] focus:border-[#3478F6] focus:outline-none focus:ring-2 focus:ring-[#3478F6]';
    $hasGoogle = \Illuminate\Support\Facades\Route::has('auth.google');
@endphp

<x-auth-layout title="Daftar — Microjob" switch-text="Sudah punya akun?" switch-label="Masuk" :switch-url="route('login')">
    <h1 class="text-3xl font-bold text-[#142C4E]">Buat akun Microjob</h1>
    <p class="mt-2 text-sm text-[#64748B]">Satu akun bisa dipakai sebagai Owner maupun Worker.</p>

    <form method="POST" action="{{ route('register.store') }}" novalidate
          onsubmit="var b=this.querySelector('button[type=submit]');b.disabled=true;b.textContent='Memproses...'"
          class="mt-8 space-y-6">
        @csrf

        <div>
            <label for="name" class="text-sm font-semibold text-[#142C4E]">Nama lengkap</label>
            <input id="name" name="name" type="text" autocomplete="name" required value="{{ old('name') }}"
                   class="mt-2 {{ $field }} {{ $errors->has('name') ? 'border-red-500' : 'border-[#E2E8F0]' }}"
                   @error('name') aria-invalid="true" aria-describedby="name-error" @enderror>
            @error('name')
                <p id="name-error" class="mt-1 text-sm text-red-700">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="phone" class="text-sm font-semibold text-[#142C4E]">Nomor HP</label>
            <input id="phone" name="phone" type="tel" inputmode="tel" autocomplete="tel" required
                   value="{{ old('phone') }}" placeholder="08xxxxxxxxxx"
                   class="mt-2 {{ $field }} {{ $errors->has('phone') ? 'border-red-500' : 'border-[#E2E8F0]' }}"
                   @error('phone') aria-invalid="true" aria-describedby="phone-error" @enderror>
            @error('phone')
                <p id="phone-error" class="mt-1 text-sm text-red-700">{{ $message }}</p>
            @else
                <p class="mt-1 text-xs text-[#64748B]">Tulis 08xxxxxxxxxx atau +62xxxxxxxxxx.</p>
            @enderror
        </div>

        <div>
            <label for="email" class="text-sm font-semibold text-[#142C4E]">Email <span class="font-normal text-[#64748B]">(opsional)</span></label>
            <input id="email" name="email" type="email" autocomplete="email" value="{{ old('email') }}" placeholder="nama@email.com"
                   class="mt-2 {{ $field }} {{ $errors->has('email') ? 'border-red-500' : 'border-[#E2E8F0]' }}"
                   @error('email') aria-invalid="true" aria-describedby="email-error" @enderror>
            @error('email')
                <p id="email-error" class="mt-1 text-sm text-red-700">{{ $message }}</p>
            @else
                <p class="mt-1 text-xs text-[#64748B]">Dipakai untuk mengatur ulang kata sandi jika Anda lupa.</p>
            @enderror
        </div>

        <x-forms.password-input id="password" name="password" label="Kata sandi" autocomplete="new-password" hint="Minimal 8 karakter." />
        <x-forms.password-input id="password_confirmation" name="password_confirmation" label="Ulangi kata sandi" autocomplete="new-password" />

        <button type="submit"
                class="inline-flex min-h-[48px] w-full items-center justify-center gap-2 rounded-[10px] bg-[#3478F6] px-5 py-2.5 text-base font-semibold text-white transition-colors hover:bg-[#2A66DB] focus:outline-none focus:ring-2 focus:ring-[#3478F6] focus:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-60">
            Daftar
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
        </button>
    </form>

    @if ($hasGoogle)
        <div class="my-6 flex items-center gap-3 text-sm text-[#64748B]">
            <span class="h-px flex-1 bg-[#E2E8F0]"></span>atau pilih metode lain<span class="h-px flex-1 bg-[#E2E8F0]"></span>
        </div>
        <x-auth.google-button label="Daftar dengan Google" />
    @endif

    <p class="mt-6 text-center text-sm text-[#64748B]">
        Sudah punya akun?
        <a href="{{ route('login') }}" class="font-semibold text-[#2A66DB] hover:underline">Masuk</a>
    </p>
</x-auth-layout>
