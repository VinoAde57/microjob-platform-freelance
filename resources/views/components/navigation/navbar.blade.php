@php
    $navLinks = auth()->check()
        ? [
            ['route' => 'jobs.index', 'label' => 'Pekerjaan', 'active' => 'jobs.*'],
            ['route' => 'applications.index', 'label' => 'Lamaran Saya', 'active' => 'applications.*'],
            ['route' => 'contracts.index', 'label' => 'Kontrak', 'active' => ['contracts.*', 'active-jobs']],
        ]
        : [
            ['route' => 'jobs.index', 'label' => 'Pekerjaan', 'active' => 'jobs.*'],
            ['route' => 'workers.skills.index', 'label' => 'Daftar Worker', 'active' => 'workers.*'],
            ['url' => route('home') . '#cara-kerja', 'label' => 'Cara Kerja', 'active' => null],
        ];

    $user = auth()->user();
    $shortName = $user ? implode(' ', array_slice(preg_split('/\s+/', trim($user->name)) ?: [], 0, 2)) : '';
@endphp

<header class="sticky top-0 z-30 border-b border-[#E2E8F0] bg-white">
    <div class="mx-auto flex h-16 max-w-7xl items-center justify-between gap-4 px-4 sm:px-6 lg:px-8">
        <a href="{{ route('home') }}" class="flex shrink-0 items-center rounded focus:outline-none focus:ring-2 focus:ring-[#3478F6]/40" aria-label="Microjob Beranda">
            <x-brand.logo />
        </a>

        <nav aria-label="Navigasi utama" class="hidden h-full items-center gap-7 text-sm font-medium md:flex">
            @foreach ($navLinks as $link)
                @php
                    $isActive = $link['active'] && request()->routeIs(...(array) $link['active']);
                @endphp
                <a href="{{ $link['url'] ?? route($link['route']) }}"
                   @class([
                       'inline-flex h-full items-center border-b-2 px-1 transition-colors',
                       'border-[#3478F6] font-semibold text-[#142C4E]' => $isActive,
                       'border-transparent text-[#64748B] hover:text-[#142C4E]' => ! $isActive,
                   ])
                   @if ($isActive) aria-current="page" @endif>
                    {{ $link['label'] }}
                </a>
            @endforeach
        </nav>

        <div class="hidden shrink-0 items-center gap-3 md:flex">
            @auth
                <details class="relative" data-nav-dropdown>
                    <summary class="flex cursor-pointer list-none items-center gap-2.5 rounded-full py-1 pl-1 pr-2.5 transition-colors hover:bg-[#F1F5F9] [&::-webkit-details-marker]:hidden">
                        <span class="relative inline-flex h-9 w-9 shrink-0">
                            @if ($user->avatarUrl())
                                <img src="{{ $user->avatarUrl() }}" alt="{{ $user->name }}" class="h-9 w-9 rounded-full object-cover ring-2 ring-[#E2E8F0]">
                            @else
                                <span class="flex h-9 w-9 items-center justify-center rounded-full bg-[#142C4E] text-xs font-bold text-white ring-2 ring-[#E2E8F0]">
                                    {{ $user->initials() }}
                                </span>
                            @endif
                            <span class="absolute bottom-0 right-0 h-2.5 w-2.5 rounded-full bg-emerald-500 ring-2 ring-white"></span>
                        </span>
                        <span class="max-w-[140px] truncate text-sm font-semibold text-[#142C4E]">{{ $shortName }}</span>
                        <svg class="h-4 w-4 text-[#64748B]" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                            <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 0 1 1.06.02L10 11.168l3.71-3.938a.75.75 0 1 1 1.08 1.04l-4.25 4.5a.75.75 0 0 1-1.08 0l-4.25-4.5a.75.75 0 0 1 .02-1.06Z" clip-rule="evenodd"/>
                        </svg>
                    </summary>

                    <div class="absolute right-0 top-full z-50 mt-2 w-64 overflow-hidden rounded-xl border border-[#E2E8F0] bg-white py-2 shadow-lg">
                        <div class="border-b border-[#F1F5F9] px-4 py-2.5">
                            <p class="truncate text-sm font-semibold text-[#142C4E]">{{ $user->name }}</p>
                            <p class="truncate text-xs text-[#64748B]">{{ $user->email }}</p>
                        </div>

                        <div class="py-1">
                            <a href="{{ route('profile.show') }}"
                               @class([
                                   'flex items-center gap-2.5 px-4 py-2.5 text-sm font-medium transition-colors',
                                   'bg-[#EFF6FF] text-[#2563EB]' => request()->routeIs('profile.*'),
                                   'text-[#172B4D] hover:bg-[#F8FAFC]' => ! request()->routeIs('profile.*'),
                               ])>
                                <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                                Profil Saya
                            </a>
                            <a href="{{ route('workers.skills.index') }}"
                               @class([
                                   'flex items-center gap-2.5 px-4 py-2.5 text-sm font-medium transition-colors',
                                   'bg-[#EFF6FF] text-[#2563EB]' => request()->routeIs('workers.*'),
                                   'text-[#172B4D] hover:bg-[#F8FAFC]' => ! request()->routeIs('workers.*'),
                               ])>
                                <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                                Daftar Worker
                            </a>
                        </div>

                        <div class="border-t border-[#F1F5F9] pt-1">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="flex w-full items-center gap-2.5 px-4 py-2.5 text-left text-sm font-medium text-red-600 transition-colors hover:bg-red-50">
                                    <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" x2="9" y1="12" y2="12"/></svg>
                                    Keluar
                                </button>
                            </form>
                        </div>
                    </div>
                </details>
            @else
                <a href="{{ route('login') }}" class="inline-flex min-h-[40px] items-center justify-center rounded-lg border border-[#E2E8F0] bg-white px-4 py-2 text-sm font-semibold text-[#142C4E] hover:bg-[#F1F5F9]">Masuk</a>
                <a href="{{ route('register') }}" class="inline-flex min-h-[40px] items-center justify-center rounded-lg bg-[#3478F6] px-4 py-2 text-sm font-semibold text-white hover:bg-[#2A66DB]">Daftar</a>
            @endauth
        </div>

        <div class="flex items-center gap-2 md:hidden">
            @guest
                <a href="{{ route('register') }}" class="inline-flex min-h-[38px] items-center justify-center rounded-lg bg-[#3478F6] px-3.5 py-2 text-sm font-semibold text-white">Daftar</a>
            @else
                <a href="{{ route('profile.show') }}" aria-label="Profil Saya" class="inline-flex h-9 w-9 items-center justify-center rounded-full">
                    @if ($user->avatarUrl())
                        <img src="{{ $user->avatarUrl() }}" alt="{{ $user->name }}" class="h-9 w-9 rounded-full object-cover ring-2 ring-[#E2E8F0]">
                    @else
                        <span class="flex h-9 w-9 items-center justify-center rounded-full bg-[#142C4E] text-xs font-bold text-white ring-2 ring-[#E2E8F0]">
                            {{ $user->initials() }}
                        </span>
                    @endif
                </a>
            @endguest

            <details class="relative" data-nav-dropdown>
                <summary aria-label="Buka menu" class="flex h-10 w-10 cursor-pointer list-none items-center justify-center rounded-lg border border-[#E2E8F0] bg-white text-[#142C4E] [&::-webkit-details-marker]:hidden">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 6h16"/><path d="M4 12h16"/><path d="M4 18h16"/></svg>
                </summary>

                <div class="absolute right-0 top-full z-40 mt-2 flex max-h-[80vh] w-[min(20rem,calc(100vw-2rem))] flex-col overflow-y-auto rounded-xl border border-[#E2E8F0] bg-white py-2 shadow-lg">
                    @auth
                        <div class="border-b border-[#F1F5F9] px-4 py-2.5">
                            <p class="truncate text-sm font-semibold text-[#142C4E]">{{ $user->name }}</p>
                            <p class="truncate text-xs text-[#64748B]">{{ $user->email }}</p>
                        </div>
                    @endauth

                    @foreach ($navLinks as $link)
                        @php
                            $isActive = $link['active'] && request()->routeIs(...(array) $link['active']);
                        @endphp
                        <a href="{{ $link['url'] ?? route($link['route']) }}"
                           @class([
                               'px-4 py-2.5 text-sm font-medium',
                               'bg-[#EFF6FF] font-semibold text-[#2563EB]' => $isActive,
                               'text-[#172B4D] hover:bg-[#F8FAFC]' => ! $isActive,
                           ])>
                            {{ $link['label'] }}
                        </a>
                    @endforeach

                    @auth
                        <div class="my-1 border-t border-[#F1F5F9]"></div>
                        <a href="{{ route('profile.show') }}" @class(['px-4 py-2.5 text-sm font-medium', 'bg-[#EFF6FF] font-semibold text-[#2563EB]' => request()->routeIs('profile.*'), 'text-[#172B4D] hover:bg-[#F8FAFC]' => ! request()->routeIs('profile.*')])>Profil Saya</a>
                        <a href="{{ route('workers.skills.index') }}" @class(['px-4 py-2.5 text-sm font-medium', 'bg-[#EFF6FF] font-semibold text-[#2563EB]' => request()->routeIs('workers.*'), 'text-[#172B4D] hover:bg-[#F8FAFC]' => ! request()->routeIs('workers.*')])>Daftar Worker</a>
                        <div class="my-1 border-t border-[#F1F5F9]"></div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="w-full px-4 py-2.5 text-left text-sm font-medium text-red-600 hover:bg-red-50">Keluar</button>
                        </form>
                    @else
                        <div class="my-1 border-t border-[#F1F5F9]"></div>
                        <a href="{{ route('login') }}" class="px-4 py-2.5 text-sm font-medium text-[#142C4E] hover:bg-[#F8FAFC]">Masuk</a>
                    @endauth
                </div>
            </details>
        </div>
    </div>
</header>

<script>
    document.addEventListener('click', function (event) {
        document.querySelectorAll('details[data-nav-dropdown][open]').forEach(function (dropdown) {
            if (!dropdown.contains(event.target)) {
                dropdown.removeAttribute('open');
            }
        });
    });
</script>
