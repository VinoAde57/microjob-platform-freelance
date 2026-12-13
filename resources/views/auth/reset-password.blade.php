@php
    $field = 'block min-h-[48px] w-full rounded-[10px] border bg-white px-4 py-2 text-base text-[#172B4D] placeholder:text-[#94A3B8] focus:border-[#3478F6] focus:outline-none focus:ring-2 focus:ring-[#3478F6]';
@endphp

<x-auth-layout title="Masukkan kode — Microjob" switch-text="Sudah ingat kata sandi?" switch-label="Masuk" :switch-url="route('login')">
    <h1 class="text-3xl font-bold text-[#142C4E]">Masukkan kode</h1>
    <p class="mt-2 text-sm text-[#64748B]">Kode 6 digit dikirim ke <span class="font-semibold text-[#142C4E]">{{ $email }}</span> dan berlaku 15 menit.</p>

    <form method="POST" action="{{ route('password.update') }}" novalidate
          onsubmit="var b=this.querySelector('button[type=submit]');b.disabled=true;b.textContent='Memproses...'"
          class="mt-8 space-y-6">
        @csrf

        <div>
            <label for="code" class="text-sm font-semibold text-[#142C4E]">Kode 6 digit</label>
            <input id="code" name="code" type="text" inputmode="numeric" autocomplete="one-time-code" maxlength="7" required placeholder="123456"
                   class="mt-2 text-center font-mono text-2xl tracking-[0.4em] {{ $field }} {{ $errors->has('code') ? 'border-red-500' : 'border-[#E2E8F0]' }}"
                   @error('code') aria-invalid="true" aria-describedby="code-error" @enderror>
            @error('code')
                <p id="code-error" class="mt-1 text-sm text-red-700">{{ $message }}</p>
            @enderror
        </div>

        <x-forms.password-input id="password" name="password" label="Kata sandi baru" autocomplete="new-password" hint="Minimal 8 karakter." />
        <x-forms.password-input id="password_confirmation" name="password_confirmation" label="Ulangi kata sandi baru" autocomplete="new-password" />

        <button type="submit"
                class="inline-flex min-h-[48px] w-full items-center justify-center rounded-[10px] bg-[#3478F6] px-5 py-2.5 text-base font-semibold text-white transition-colors hover:bg-[#2A66DB] focus:outline-none focus:ring-2 focus:ring-[#3478F6] focus:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-60">
            Simpan kata sandi baru
        </button>
    </form>

    <p class="mt-6 text-center text-sm text-[#64748B]">
        Belum menerima kode?
        <a href="{{ route('password.request') }}" class="font-semibold text-[#2A66DB] hover:underline">Kirim ulang</a>
    </p>
</x-auth-layout>
