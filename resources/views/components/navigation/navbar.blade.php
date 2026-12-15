@php
    $mainLinks = [
        ['route' => 'home', 'label' => 'Beranda', 'active' => 'home'],
        ['route' => 'jobs.index', 'label' => 'Cari Pekerjaan', 'active' => 'jobs.*'],
        ['route' => 'workers.skills.index', 'label' => 'Keahlian Worker', 'active' => 'workers.*'],
        ['url' => route('home') . '#cara-kerja', 'label' => 'Cara Kerja', 'active' => null],
    ];

    $accountLinks = auth()->check() ? [
        ['route' => 'jobs.create', 'label' => 'Pasang Pekerjaan', 'active' => 'jobs.create'],
        ['route' => 'worker.skills.index', 'label' => 'Keahlian Saya', 'active' => 'worker.skills.*'],
        ['route' => 'applications.index', 'label' => 'Lamaran Saya', 'active' => 'applications.*'],
        ['route' => 'contracts.index', 'label' => 'Kontrak', 'active' => ['contracts.*', 'active-jobs']],
        ['route' => 'workers.show', 'parameters' => auth()->id(), 'label' => 'Profil Saya', 'active' => 'workers.show'],
    ] : [];

    $linkClass = fn ($patterns) => request()->routeIs(...(array) $patterns)
        ? 'font-semibold text-[#142C4E]'
        : 'text-[#64748B] hover:text-[#142C4E]';
@endphp

<header class="sticky top-0 z-30 border-b border-[#E2E8F0] bg-white">
    <div class="mx-auto flex min-h-14 max-w-7xl items-center justify-between gap-3 px-4 py-1.5 sm:px-6 md:min-h-16 md:gap-4 md:py-2 lg:px-8">
        <a href="{{ route('home') }}" class="flex shrink-0 items-center gap-2 rounded text-lg font-bold text-[#142C4E] md:text-xl">
            <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-[#142C4E] text-white md:h-9 md:w-9">
                <svg class="h-5 w-5 md:h-6 md:w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect width="20" height="14" x="2" y="7" rx="2" ry="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/></svg>
            </span>
            Microjob
        </a>

        <nav aria-label="Navigasi utama" class="hidden flex-wrap items-center justify-center gap-x-4 gap-y-2 text-sm font-medium xl:flex">
            @foreach (array_merge($mainLinks, $accountLinks) as $link)
                <a href="{{ $link['url'] ?? route($link['route'], $link['parameters'] ?? []) }}" @class([$link['active'] ? $linkClass($link['active']) : 'text-[#64748B] hover:text-[#142C4E]']) @if ($link['active'] && request()->routeIs(...(array) $link['active'])) aria-current="page" @endif>{{ $link['label'] }}</a>
            @endforeach
        </nav>

        <div class="hidden shrink-0 items-center gap-3 xl:flex">
            @auth
                <span class="max-w-[160px] truncate text-sm font-medium text-[#142C4E]">{{ auth()->user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="inline-flex min-h-[44px] items-center justify-center rounded-lg border border-[#E2E8F0] bg-white px-5 py-2.5 text-sm font-semibold text-[#142C4E] hover:bg-[#F1F5F9]">Keluar</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="inline-flex min-h-[44px] items-center justify-center rounded-lg border border-[#E2E8F0] bg-white px-5 py-2.5 text-sm font-semibold text-[#142C4E] hover:bg-[#F1F5F9]">Masuk</a>
                <a href="{{ route('register') }}" class="inline-flex min-h-[44px] items-center justify-center rounded-lg bg-[#3478F6] px-5 py-2.5 text-sm font-semibold text-white hover:bg-[#2A66DB]">Daftar</a>
            @endauth
        </div>

        <div class="flex items-center gap-2 xl:hidden">
            @guest
                <a href="{{ route('register') }}" class="inline-flex min-h-[40px] items-center justify-center rounded-lg bg-[#3478F6] px-4 py-2 text-sm font-semibold text-white">Daftar</a>
            @endguest
            <details class="relative">
                <summary aria-label="Buka menu" class="flex h-10 w-10 cursor-pointer list-none items-center justify-center rounded-lg border border-[#E2E8F0] bg-white text-[#142C4E] [&::-webkit-details-marker]:hidden">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 6h16"/><path d="M4 12h16"/><path d="M4 18h16"/></svg>
                </summary>
                <div class="absolute right-0 top-full z-40 mt-2 flex max-h-[80vh] w-[min(22rem,calc(100vw-2rem))] flex-col overflow-y-auto rounded-xl border border-[#E2E8F0] bg-white px-4 pb-3 pt-1 shadow-lg">
                    @auth
                        <p class="truncate border-b border-[#F1F5F9] py-3 text-sm text-[#64748B]">Masuk sebagai <span class="font-semibold text-[#142C4E]">{{ auth()->user()->name }}</span></p>
                    @endauth
                    @foreach (array_merge($mainLinks, $accountLinks) as $link)
                        <a href="{{ $link['url'] ?? route($link['route'], $link['parameters'] ?? []) }}" @class(['border-b border-[#F1F5F9] py-3 text-base font-medium', $link['active'] ? $linkClass($link['active']) : 'text-[#64748B] hover:text-[#142C4E]']) @if ($link['active'] && request()->routeIs(...(array) $link['active'])) aria-current="page" @endif>{{ $link['label'] }}</a>
                    @endforeach
                    @auth
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="w-full py-3 text-left text-base font-medium text-[#142C4E]">Keluar</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="py-3 text-base font-medium text-[#142C4E]">Masuk</a>
                    @endauth
                </div>
            </details>
        </div>
    </div>
</header>
