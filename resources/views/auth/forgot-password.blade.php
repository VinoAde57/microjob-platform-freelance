@php
    $field = 'block min-h-[48px] w-full rounded-[10px] border bg-white px-4 py-2 text-base text-[#172B4D] placeholder:text-[#94A3B8] focus:border-[#3478F6] focus:outline-none focus:ring-2 focus:ring-[#3478F6]';
@endphp

<x-auth-layout title="Lupa kata sandi — Microjob" switch-text="Sudah ingat kata sandi?" switch-label="Masuk" :switch-url="route('login')">
    <h1 class="text-3xl font-bold text-[#142C4E]">Lupa kata sandi?</h1>
    <p class="mt-2 text-sm text-[#64748B]">Masukkan email yang Anda daftarkan. Kami akan mengirim tautan untuk mengatur ulang kata sandi.</p>

    <form method="POST" action="{{ route('password.email') }}" novalidate
          onsubmit="var b=this.querySelector('button[type=submit]');b.disabled=true;b.textContent='Memproses...'"
          class="mt-8 space-y-6">
        @csrf

        <div>
            <label for="email" class="text-sm font-semibold text-[#142C4E]">Email</label>
            <input id="email" name="email" type="email" autocomplete="email" required value="{{ old('email') }}" placeholder="nama@email.com"
                   class="mt-2 {{ $field }} {{ $errors->has('email') ? 'border-red-500' : 'border-[#E2E8F0]' }}"
                   @error('email') aria-invalid="true" aria-describedby="email-error" @enderror>
            @error('email')
                <p id="email-error" class="mt-1 text-sm text-red-700">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit"
                class="inline-flex min-h-[48px] w-full items-center justify-center rounded-[10px] bg-[#3478F6] px-5 py-2.5 text-base font-semibold text-white transition-colors hover:bg-[#2A66DB] focus:outline-none focus:ring-2 focus:ring-[#3478F6] focus:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-60">
            Kirim tautan
        </button>
    </form>

    <p class="mt-6 rounded-lg bg-[#F1F5F9] px-4 py-3 text-sm text-[#64748B]">Akun yang masuk dengan Google tidak memakai kata sandi, jadi tidak perlu diatur ulang.</p>

    <p class="mt-6 text-center text-sm">
        <a href="{{ route('login') }}" class="font-semibold text-[#2A66DB] hover:underline">Kembali ke halaman masuk</a>
    </p>
</x-auth-layout>
