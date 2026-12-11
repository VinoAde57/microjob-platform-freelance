<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - Microjob</title>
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
                <h1 class="text-2xl font-extrabold text-[#142C4E]">Buat Akun Baru</h1>
                <p class="text-sm text-slate-500 mt-2">Bergabung dan mulai perjalanan Anda bersama Microjob.</p>
            </div>

            @if ($errors->any())
                <div class="mb-5 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form action="{{ route('register.store') }}" method="POST" class="space-y-5">
                @csrf

                <div>
                    <label for="name" class="block text-sm font-semibold text-slate-700 mb-2">Nama Lengkap</label>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name') }}"
                        placeholder="Masukkan nama lengkap"
                        autocomplete="name"
                        required
                        class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3.5 text-sm outline-none transition focus:border-[#3478F6] focus:bg-white focus:ring-4 focus:ring-blue-100"
                    >
                </div>

                <div>
                    <label for="phone" class="block text-sm font-semibold text-slate-700 mb-2">Nomor HP</label>
                    <input
                        type="text"
                        id="phone"
                        name="phone"
                        value="{{ old('phone') }}"
                        placeholder="08xxxxxxxxxx"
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
                        placeholder="Buat kata sandi"
                        autocomplete="new-password"
                        required
                        class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3.5 text-sm outline-none transition focus:border-[#3478F6] focus:bg-white focus:ring-4 focus:ring-blue-100"
                    >
                </div>

                <div>
                    <label for="password_confirmation" class="block text-sm font-semibold text-slate-700 mb-2">Konfirmasi Kata Sandi</label>
                    <input
                        type="password"
                        id="password_confirmation"
                        name="password_confirmation"
                        placeholder="Ulangi kata sandi"
                        autocomplete="new-password"
                        required
                        class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3.5 text-sm outline-none transition focus:border-[#3478F6] focus:bg-white focus:ring-4 focus:ring-blue-100"
                    >
                </div>

                <button type="submit" class="w-full rounded-xl bg-[#3478F6] py-3.5 text-sm font-bold text-white shadow-lg shadow-blue-200 transition hover:bg-[#245FCE] hover:-translate-y-0.5">
                    Buat Akun Sekarang
                </button>
            </form>

            <div class="mt-7 text-center text-sm text-slate-500">
                Sudah punya akun?
                <a href="{{ route('login') }}" class="font-bold text-[#3478F6] hover:underline">Masuk</a>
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