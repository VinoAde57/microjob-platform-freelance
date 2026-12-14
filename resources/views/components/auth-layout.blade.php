@props([
    'title' => 'Microjob',
    'switchText' => 'Belum punya akun?',
    'switchLabel' => 'Daftar',
    'switchUrl' => '#',
])

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: { extend: { fontFamily: { sans: ['Inter', 'ui-sans-serif', 'system-ui', 'sans-serif'] } } }
        }
    </script>
</head>
<body class="bg-white font-sans text-[#172B4D] antialiased">
    <div class="flex min-h-screen flex-col">

        <header class="hidden min-h-[72px] items-center gap-8 border-b border-[#E2E8F0] px-12 md:flex">
            <a href="{{ route('home') }}" class="flex items-center gap-2 rounded text-xl font-bold text-[#142C4E] focus:outline-none focus:ring-2 focus:ring-[#3478F6]">
                <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-[#142C4E] text-white">
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect width="20" height="14" x="2" y="7" rx="2" ry="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/></svg>
                </span>
                Microjob
            </a>
            <nav aria-label="Navigasi utama" class="mr-auto flex gap-8 text-sm font-medium">
                <a href="{{ route('home') }}" class="text-[#64748B] hover:text-[#142C4E]">Beranda</a>
                <a href="{{ route('jobs.index') }}" class="text-[#64748B] hover:text-[#142C4E]">Cari Pekerjaan</a>
                <a href="{{ route('home') }}#cara-kerja" class="text-[#64748B] hover:text-[#142C4E]">Cara Kerja</a>
            </nav>
            <p class="text-sm text-[#64748B]">{{ $switchText }} <a href="{{ $switchUrl }}" class="font-semibold text-[#2A66DB] hover:underline">{{ $switchLabel }}</a></p>
        </header>

        <div class="grid flex-1 md:grid-cols-2">
            <aside class="relative flex min-h-[150px] flex-col items-center justify-center gap-8 overflow-hidden bg-[#142C4E] md:min-h-0 md:px-16 md:py-12">
                <span aria-hidden="true" class="absolute left-1/2 top-[44%] hidden h-[560px] w-[560px] -translate-x-1/2 -translate-y-1/2 rounded-full bg-[#1B365D] md:block"></span>
                <div class="relative hidden aspect-square w-full max-w-[340px] overflow-hidden rounded-3xl border border-white/25 bg-white md:block">
                    <img src="{{ asset('images/login-illustration.png') }}" alt="Ilustrasi seseorang bekerja dengan laptop"
                         class="h-full w-full object-cover" onerror="this.parentElement.style.display='none'">
                </div>
                <div class="relative hidden text-center text-white md:block">
                    <h2 class="text-4xl font-bold leading-tight">Selamat datang di Microjob</h2>
                    <p class="mx-auto mt-3 max-w-sm text-base text-[#CBD5E1]">Akses pekerjaan mikro dan hubungkan talenta Anda sebagai Owner atau Worker.</p>
                </div>
                <svg class="absolute -bottom-px left-0 h-9 w-full md:hidden" viewBox="0 0 390 36" preserveAspectRatio="none" aria-hidden="true"><path d="M0 36V20C90 -8 200 40 390 4V36Z" fill="#FFFFFF"/></svg>
            </aside>

            <main class="flex px-6 py-6 md:py-12">
                <div class="m-auto w-full max-w-[440px]">
                    <a href="{{ route('home') }}" class="mb-6 flex items-center gap-2 rounded text-xl font-bold text-[#142C4E] md:hidden">
                        <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-[#142C4E] text-white">
                            <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect width="20" height="14" x="2" y="7" rx="2" ry="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/></svg>
                        </span>
                        Microjob
                    </a>

                    @if ($errors->has('google'))
                        <div role="alert" class="mb-6 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                            {{ $errors->first('google') }}
                        </div>
                    @endif

                    @if (session('status'))
                        <div role="status" class="mb-6 rounded-lg border border-[#BDE5D9] bg-[#E7F6F1] px-4 py-3 text-sm text-[#0E7A5C]">
                            {{ session('status') }}
                        </div>
                    @endif

                    {{ $slot }}
                </div>
            </main>
        </div>
    </div>
</body>
</html>
