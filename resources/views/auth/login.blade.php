@php
    $field = 'block min-h-[48px] w-full rounded-[10px] border bg-white px-4 py-2 text-base text-[#172B4D] placeholder:text-[#94A3B8] focus:border-[#3478F6] focus:outline-none focus:ring-2 focus:ring-[#3478F6]';
    $hasGoogle = \Illuminate\Support\Facades\Route::has('auth.google');
@endphp

<x-auth-layout title="Masuk - Microjob" switch-text="Belum punya akun?" switch-label="Daftar" :switch-url="route('register')">
    <h1 class="text-3xl font-bold text-[#142C4E]">Masuk ke Microjob</h1>
    <p class="mt-2 text-sm text-[#64748B]">Akses akun Anda menggunakan email atau Google</p>

    @if ($errors->any())
        <div class="mt-5 rounded-lg border border-red-200 bg-red-50 p-3 text-sm text-red-700">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('login.store') }}" class="mt-8 space-y-6">
        @csrf

        <div>
            <label for="login" class="text-sm font-semibold text-[#142C4E]">
                Email atau Nomor HP
            </label>
            <input
                id="login"
                name="login"
                type="text"
                autocomplete="username"
                required
                value="{{ old('login') }}"
                placeholder="nama@email.com atau 08xxxxxxxxxx"
                class="mt-2 {{ $field }} {{ $errors->has('login') ? 'border-red-500' : 'border-[#E2E8F0]' }}"
            >
        </div>

        <x-forms.password-input
            id="password"
            name="password"
            label="Kata sandi"
            autocomplete="current-password"
        />

        <div class="flex items-center justify-between gap-4">
            <label class="flex min-h-[44px] items-center gap-2 text-sm text-[#172B4D]">
                <input type="checkbox" name="remember" value="1"
                    class="h-[18px] w-[18px] rounded border-[#E2E8F0] text-[#3478F6]">
                Ingat saya
            </label>

            <a href="{{ route('password.request') }}"
                class="text-sm font-semibold text-[#2A66DB] hover:underline">
                Lupa kata sandi?
            </a>
        </div>

        <button type="submit"
            class="inline-flex min-h-[48px] w-full items-center justify-center rounded-[10px] bg-[#3478F6] px-5 py-2.5 text-base font-semibold text-white hover:bg-[#2A66DB]">
            Masuk
        </button>
    </form>

    @if ($hasGoogle)
        <div class="my-6 flex items-center gap-3 text-sm text-[#64748B]">
            <span class="h-px flex-1 bg-[#E2E8F0]"></span>
            atau pilih metode lain
            <span class="h-px flex-1 bg-[#E2E8F0]"></span>
        </div>

        <x-auth.google-button label="Masuk dengan Google" />
    @endif

    <p class="mt-6 text-center text-sm text-[#64748B]">
        Belum punya akun?
        <a href="{{ route('register') }}" class="font-semibold text-[#2A66DB] hover:underline">
            Daftar
        </a>
    </p>
</x-auth-layout>
