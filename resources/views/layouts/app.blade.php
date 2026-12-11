<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Microjob' }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-[#F5F7FA] text-[#172B4D] font-['Inter',ui-sans-serif,system-ui,sans-serif] antialiased min-h-screen flex flex-col">

    <header class="bg-white border-b border-[#E2E8F0]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 min-h-16 flex flex-wrap items-center justify-between gap-4 py-3">

            <a href="{{ route('jobs.index') }}"
               class="text-xl font-bold text-[#142C4E] tracking-tight focus:outline-none focus:ring-2 focus:ring-[#3478F6] rounded">
                Microjob
            </a>

            <nav aria-label="Navigasi Utama"
                 class="flex flex-wrap items-center gap-4 sm:gap-6 text-sm font-medium">

                <a href="{{ route('jobs.index') }}"
                   class="text-[#142C4E] hover:text-[#3478F6] transition-colors">
                    Cari Pekerjaan
                </a>

                <a href="{{ route('jobs.create') }}"
                   class="text-[#64748B] hover:text-[#142C4E] transition-colors">
                    Pasang Pekerjaan
                </a>

                <a href="{{ route('worker.skills.index') }}"
                   class="text-[#64748B] hover:text-[#142C4E] transition-colors">
                    Keahlian Saya
                </a>

                <a href="{{ route('workers.skills.index') }}"
                   class="text-[#64748B] hover:text-[#142C4E] transition-colors">
                    Keahlian Worker
                </a>

                @guest
                    <a href="{{ route('login') }}"
                       class="px-4 py-2 rounded-lg border border-[#3478F6] text-[#3478F6] hover:bg-blue-50 transition-colors">
                        Masuk
                    </a>

                    <a href="{{ route('register') }}"
                       class="px-4 py-2 rounded-lg bg-[#3478F6] text-white hover:bg-blue-700 transition-colors">
                        Daftar
                    </a>
                @endguest

                @auth
                    <span class="text-[#142C4E]">
                        Halo, {{ Auth::user()->name }}
                    </span>

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit"
                                class="px-4 py-2 rounded-lg bg-red-500 text-white hover:bg-red-600 transition-colors">
                            Keluar
                        </button>
                    </form>
                @endauth

            </nav>
        </div>
    </header>

    <main class="flex-1 py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            @include('components.feedback.alerts')

            {{ $slot }}

        </div>
    </main>

    <footer class="bg-white border-t border-[#E2E8F0] py-6 mt-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row justify-between items-center gap-4 text-sm text-[#64748B]">

            <p>Microjob — Platform Pekerjaan Digital Terpercaya.</p>

            <p>Design System v1.0</p>

        </div>
    </footer>

</body>
</html>