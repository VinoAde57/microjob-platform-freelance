@php
    $field = 'block min-h-[48px] w-full rounded-[10px] border bg-white px-4 py-2 text-base text-[#172B4D] placeholder:text-[#94A3B8] focus:border-[#3478F6] focus:outline-none focus:ring-2 focus:ring-[#3478F6]';
@endphp

<x-auth-layout title="Atur ulang kata sandi — Microjob" switch-text="Sudah ingat kata sandi?" switch-label="Masuk" :switch-url="route('login')">
    <h1 class="text-3xl font-bold text-[#142C4E]">Atur ulang kata sandi</h1>
    <p class="mt-2 text-sm text-[#64748B]">Buat kata sandi baru untuk akun Anda.</p>

    <form method="POST" action="{{ route('password.update') }}" novalidate
          onsubmit="var b=this.querySelector('button[type=submit]');b.disabled=true;b.textContent='Memproses...'"
          class="mt-8 space-y-6">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">

        <div>
            <label for="email" class="text-sm font-semibold text-[#142C4E]">Email</label>
            <input id="email" name="email" type="email" autocomplete="email" required value="{{ old('email', $email) }}"
                   class="mt-2 {{ $field }} {{ $errors->has('email') ? 'border-red-500' : 'border-[#E2E8F0]' }}"
                   @error('email') aria-invalid="true" aria-describedby="email-error" @enderror>
            @error('email')
                <p id="email-error" class="mt-1 text-sm text-red-700">{{ $message }}</p>
            @enderror
        </div>

        <x-forms.password-input id="password" name="password" label="Kata sandi baru" autocomplete="new-password" hint="Minimal 8 karakter." />
        <x-forms.password-input id="password_confirmation" name="password_confirmation" label="Ulangi kata sandi baru" autocomplete="new-password" />

        <button type="submit"
                class="inline-flex min-h-[48px] w-full items-center justify-center rounded-[10px] bg-[#3478F6] px-5 py-2.5 text-base font-semibold text-white transition-colors hover:bg-[#2A66DB] focus:outline-none focus:ring-2 focus:ring-[#3478F6] focus:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-60">
            Simpan kata sandi baru
        </button>
    </form>
</x-auth-layout>
