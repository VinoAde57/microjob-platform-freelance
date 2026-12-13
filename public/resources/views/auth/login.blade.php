<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - Microjob</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="min-h-screen bg-[#F5F7FA] flex items-center justify-center px-4 py-10">

    <div class="w-full max-w-md">

        <a href="{{ url('/') }}" class="flex justify-center items-center gap-2 mb-8">
            <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-[#142C4E] text-white font-bold text-xl">M</span>
            <span class="text-2xl font-extrabold text-[#142C4E]">Microjob</span>
        </a>

        <div class="bg-white rounded-2xl shadow-xl shadow-slate-200/60 border border-slate-100 p-7 sm:p-9">

            <div class="text-center mb-8">
                <h1 class="text-2xl font-extrabold text-[#142C4E]">Selamat Datang Kembali!</h1>
                <p class="text-sm text-slate-500 mt-2">Masuk ke akun Microjob Anda.</p>
            </div>

            @if ($errors->any())
                <div class="mb-5 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form action="{{ route('login.store') }}" method="POST" class="space-y-5">
                @csrf

                <div>
                    <label for="phone" class="block text-sm font-semibold text-slate-700 mb-2">Nomor HP</label>
                    <input
                        type="text"
                        id="phone"
                        name="phone"
                        value="{{ old('phone') }}"
                        placeholder="Masukkan nomor HP"
                        autocomplete="tel"
                        required
                        class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3.5 text-sm outline-none transition focus:border-[#3478F6] focus:bg-white focus:ring-4 focus:ring-blue-100"
                    >
                </div>

                <div>
                    <label for="password" class="block text-sm font-semibold text-slate-700 mb-2">Kata Sandi</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Masukkan kata sandi"
                        autocomplete="current-password"
                        required
                        class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3.5 text-sm outline-none transition focus:border-[#3478F6] focus:bg-white focus:ring-4 focus:ring-blue-100"
                    >
                </div>

                <div class="flex items-center justify-between">
                    <label class="flex items-center gap-2 text-sm text-slate-600 cursor-pointer">
                        <input type="checkbox" name="remember" value="1" class="h-4 w-4 rounded border-slate-300 text-[#3478F6] focus:ring-[#3478F6]">
                        Ingat saya
                    </label>
                </div>

                <button type="submit" class="w-full rounded-xl bg-[#3478F6] py-3.5 text-sm font-bold text-white shadow-lg shadow-blue-200 transition hover:bg-[#245FCE] hover:-translate-y-0.5">
                    Masuk ke Akun
                </button>
            </form>

            <div class="mt-7 text-center text-sm text-slate-500">
                Belum punya akun?
                <a href="{{ route('register') }}" class="font-bold text-[#3478F6] hover:underline">Daftar sekarang</a>
            </div>
        </div>

        <p class="mt-6 text-center text-sm">
            <a href="{{ url('/') }}" class="text-slate-500 hover:text-[#3478F6]">← Kembali ke Beranda</a>
        </p>

        <p class="mt-8 text-center text-xs text-slate-400">
            © {{ date('Y') }} Microjob. Semua hak dilindungi.
        </p>
    </div>

</body>
</html>