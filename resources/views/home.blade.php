@php
    $btn = 'inline-flex min-h-[44px] items-center justify-center gap-2 rounded-lg border px-5 py-2.5 text-sm font-semibold transition duration-200 hover:-translate-y-px active:scale-[0.98] focus:outline-none focus:ring-2 focus:ring-[#3478F6] focus:ring-offset-2 motion-reduce:transition-none motion-reduce:hover:transform-none motion-reduce:active:transform-none';
    $primary = 'border-transparent bg-[#3478F6] text-white hover:bg-[#2A66DB]';
    $secondary = 'border-[#E2E8F0] bg-white text-[#142C4E] hover:bg-[#F1F5F9]';
    $ghost = 'border-[#94A3B8] text-white hover:bg-[#1E3A63]';
    $card = 'group h-full rounded-xl border border-[#E2E8F0] bg-white transition duration-200 hover:-translate-y-1 hover:border-[#3478F6]/40 hover:shadow-[0_8px_24px_rgba(20,44,78,0.08)] motion-reduce:transition-none motion-reduce:hover:transform-none';
    $tile = 'flex h-11 w-11 items-center justify-center rounded-[10px] bg-[#EEF4FE] text-[#3478F6] transition-transform duration-200 group-hover:scale-110 motion-reduce:transition-none motion-reduce:group-hover:transform-none';

    $values = [
        ['Pilih pelamar sendiri', 'Lihat semua lamaran yang masuk, lalu terima atau tolak sesuai kebutuhan pekerjaanmu.', '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>'],
        ['Bayar setelah selesai', 'Pembayaran QRIS dilakukan setelah hasil pekerjaan kamu setujui.', '<path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"/><path d="m9 12 2 2 4-4"/>'],
        ['Revisi sesuai kesepakatan', 'Revisi tidak dibatasi selama masih dalam ruang lingkup pekerjaan yang disepakati.', '<path d="M3 12a9 9 0 0 1 9-9 9.75 9.75 0 0 1 6.74 2.74L21 8"/><path d="M21 3v5h-5"/><path d="M21 12a9 9 0 0 1-9 9 9.75 9.75 0 0 1-6.74-2.74L3 16"/><path d="M8 16H3v5"/>'],
    ];

    $categories = [
        ['Desain Grafis', 'Poster, logo, banner', '<path d="m12 19 7-7 3 3-7 7-3-3z"/><path d="m18 13-1.5-7.5L2 2l3.5 14.5L13 18l5-5z"/><path d="m2 2 7.586 7.586"/><circle cx="11" cy="11" r="2"/>'],
        ['Presentasi', 'Desain dan rapikan PPT', '<path d="M2 3h20"/><path d="M21 3v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V3"/><path d="m7 21 5-5 5 5"/>'],
        ['Website Sederhana', 'Landing page, profil usaha', '<circle cx="12" cy="12" r="10"/><path d="M12 2a14.5 14.5 0 0 0 0 20 14.5 14.5 0 0 0 0-20"/><path d="M2 12h20"/>'],
        ['Excel & Data', 'Rekap, rumus, laporan', '<path d="M3 3v18h18"/><path d="M18 17V9"/><path d="M13 17V5"/><path d="M8 17v-3"/>'],
        ['Editing', 'Video dan foto', '<circle cx="6" cy="6" r="3"/><path d="M8.12 8.12 12 12"/><path d="M20 4 8.12 15.88"/><circle cx="6" cy="18" r="3"/><path d="M14.8 14.8 20 20"/>'],
        ['Pengetikan', 'Transkrip dan dokumen', '<path d="M10 8h.01"/><path d="M12 12h.01"/><path d="M14 8h.01"/><path d="M16 12h.01"/><path d="M18 8h.01"/><path d="M6 8h.01"/><path d="M7 16h10"/><path d="M8 12h.01"/><rect width="20" height="16" x="2" y="4" rx="2"/>'],
    ];

    $steps = [
        ['Pasang pekerjaan', 'Owner menulis detail, budget, dan batas waktu.', '<path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7z"/><path d="M14 2v4a2 2 0 0 0 2 2h4"/><path d="M9 15h6"/><path d="M12 18v-6"/>'],
        ['Worker melamar', 'Worker mengirim lamaran dan Owner memilih pelamar.', '<path d="m22 2-7 20-4-9-9-4z"/><path d="M22 2 11 13"/>'],
        ['Kerjakan dan kirim hasil', 'Worker mengerjakan, Owner memeriksa atau meminta revisi.', '<rect width="8" height="4" x="8" y="2" rx="1" ry="1"/><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/><path d="m9 14 2 2 4-4"/>'],
        ['Setujui dan bayar', 'Hasil disetujui, pembayaran QRIS diproses.', '<path d="M21.801 10A10 10 0 1 1 17 3.335"/><path d="m9 11 3 3L22 4"/>'],
    ];
@endphp

<x-home-layout title="Microjob — Temukan Pekerjaan Digital">

    {{-- Hero --}}
    <section class="bg-[#142C4E] bg-cover bg-center"
             style="background-image: linear-gradient(rgba(20,44,78,0.9), rgba(20,44,78,0.9)), url('{{ asset('images/hero-office.jpg') }}')">
        <div class="mx-auto grid max-w-7xl items-center gap-12 px-4 py-20 sm:px-6 md:grid-cols-2 lg:px-8">
            <div class="reveal">
                <h1 class="text-4xl font-bold leading-tight text-white md:text-5xl">Temukan Pekerjaan Digital atau Pekerja Terbaik.</h1>
                <p class="mt-5 max-w-xl text-lg text-[#CBD5E1]">Hubungkan kebutuhan pekerjaanmu dengan talenta yang tepat. Mulai dari tugas sederhana hingga proyek digital.</p>
                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="{{ route('jobs.index') }}" class="{{ $btn }} {{ $primary }}">Cari Pekerjaan</a>
                    <a href="{{ route('jobs.create') }}" class="{{ $btn }} {{ $ghost }}">Pasang Pekerjaan</a>
                </div>
            </div>
            <div class="reveal mx-auto w-full max-w-[460px] overflow-hidden rounded-2xl border border-white/25" style="--d: 150ms">
                <img src="{{ asset('images/hero-desk.jpg') }}" alt="Ilustrasi meja kerja dengan laptop, buku catatan, dan secangkir kopi"
                     class="block h-auto w-full" onerror="this.parentElement.classList.add('hidden')">
            </div>
        </div>
    </section>

    {{-- Pencarian --}}
    <section class="pt-14">
        <div class="reveal mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <h2 class="mb-4 text-2xl font-semibold text-[#142C4E]">Cari pekerjaan yang cocok</h2>
            <form action="{{ route('jobs.index') }}" method="GET" role="search"
                  class="flex flex-col gap-3 rounded-xl border border-[#E2E8F0] bg-white p-3 md:flex-row md:items-center">
                <label for="category" class="sr-only">Kategori</label>
                <select id="category" name="category" class="min-h-[44px] rounded-lg bg-[#F1F5F9] px-3 text-base text-[#172B4D] md:w-52">
                    <option value="">Semua kategori</option>
                    @foreach ($categories as $c)
                        <option value="{{ $c[0] }}">{{ $c[0] }}</option>
                    @endforeach
                </select>
                <label for="q" class="sr-only">Cari pekerjaan</label>
                <input id="q" name="q" type="text" placeholder="Cari pekerjaan, mis. desain poster"
                       class="min-h-[44px] flex-1 rounded-lg border border-[#E2E8F0] bg-white px-4 text-base text-[#172B4D] transition focus:outline-none focus:ring-2 focus:ring-[#3478F6]">
                <button type="submit" class="{{ $btn }} {{ $primary }}">
                    <svg class="h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                    Cari
                </button>
            </form>
            <div class="mt-4 flex flex-wrap items-center gap-2 text-sm text-[#64748B]">
                Populer:
                @foreach (array_slice($categories, 0, 4) as $c)
                    <a href="{{ route('jobs.index', ['category' => $c[0]]) }}" class="rounded-md bg-[#F1F5F9] px-4 py-2 text-sm font-medium text-[#64748B] transition-colors hover:text-[#142C4E]">{{ $c[0] }}</a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Kenapa Microjob --}}
    <section class="pb-10 pt-16">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <h2 class="reveal text-center text-3xl font-bold text-[#142C4E]">Kenapa Microjob</h2>
            <p class="reveal mx-auto mt-2 max-w-xl text-center text-base text-[#64748B]">Pekerjaan kecil dikerjakan dengan alur yang jelas untuk Owner maupun Worker.</p>
            <div class="mt-10 grid gap-6 md:grid-cols-3">
                @foreach ($values as $v)
                    <div class="reveal" style="--d: {{ $loop->index * 80 }}ms">
                        <div class="{{ $card }} p-6">
                            <span class="{{ $tile }}">
                                <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! $v[2] !!}</svg>
                            </span>
                            <h3 class="mt-4 text-xl font-semibold text-[#142C4E]">{{ $v[0] }}</h3>
                            <p class="mt-2 text-sm text-[#64748B]">{{ $v[1] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Kategori --}}
    <section class="py-10">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <h2 class="reveal text-center text-3xl font-bold text-[#142C4E]">Kategori pekerjaan</h2>
            <div class="mt-8 grid grid-cols-2 gap-4 md:grid-cols-3 lg:grid-cols-6">
                @foreach ($categories as $c)
                    <div class="reveal" style="--d: {{ ($loop->index % 3) * 80 }}ms">
                        <a href="{{ route('jobs.index', ['category' => $c[0]]) }}"
                           class="{{ $card }} flex flex-col items-center p-5 text-center focus:outline-none focus:ring-2 focus:ring-[#3478F6]">
                            <span class="{{ $tile }} mb-3">
                                <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! $c[2] !!}</svg>
                            </span>
                            <span class="text-base font-semibold text-[#142C4E]">{{ $c[0] }}</span>
                            <span class="mt-1 text-sm text-[#64748B]">{{ $c[1] }}</span>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Lowongan pilihan --}}
    <section class="py-10">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="reveal flex flex-wrap items-end justify-between gap-4">
                <h2 class="text-3xl font-bold text-[#142C4E]">Lowongan pilihan</h2>
                <a href="{{ route('jobs.index') }}" class="{{ $btn }} {{ $secondary }}">Lihat Semua Pekerjaan</a>
            </div>

            @if ($jobs->isEmpty())
                <div class="reveal mt-8">
                    <x-feedback.empty-state
                        title="Belum ada lowongan"
                        description="Belum ada pekerjaan yang dibuka saat ini. Jadilah yang pertama memasang pekerjaan."
                        actionLabel="Pasang Pekerjaan"
                        :actionUrl="route('jobs.create')"
                    />
                </div>
            @else
                <div class="mt-8 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($jobs as $job)
                        <div class="reveal" style="--d: {{ $loop->index * 80 }}ms">
                            <article class="{{ $card }} flex flex-col gap-4 p-6">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="rounded-md bg-[#F1F5F9] px-3 py-1 text-xs font-medium text-[#64748B]">{{ $job->category }}</span>
                                    <x-badges.job-status :status="$job->status" />
                                </div>
                                <div>
                                    <h3 class="text-xl font-semibold leading-snug text-[#142C4E]">{{ $job->title }}</h3>
                                    <p class="mt-2 text-sm text-[#64748B]">{{ \Illuminate\Support\Str::limit($job->description, 100) }}</p>
                                </div>
                                <div class="mt-auto flex items-center justify-between border-t border-[#E2E8F0] pt-4 text-sm">
                                    <span class="text-[#64748B]">Budget</span>
                                    <strong class="text-[#172B4D]">Rp {{ number_format($job->budget, 0, ',', '.') }}</strong>
                                </div>
                                <a href="{{ route('jobs.show', $job) }}" class="{{ $btn }} {{ $secondary }}">Lihat Detail</a>
                            </article>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    {{-- Cara kerja --}}
    <section id="cara-kerja" class="scroll-mt-20 py-16">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <h2 class="reveal text-center text-3xl font-bold text-[#142C4E]">Cara kerja Microjob</h2>
            <ol class="mt-10 grid gap-0 md:grid-cols-4 md:gap-8">
                @foreach ($steps as $s)
                    <li class="reveal relative flex gap-4 pb-8 last:pb-0 md:block md:pb-0" style="--d: {{ $loop->index * 100 }}ms">
                        @if (! $loop->last)
                            <span aria-hidden="true" class="absolute bottom-2 left-6 top-14 -ml-px border-l-2 border-dashed border-[#94A3B8] md:hidden"></span>
                            <span aria-hidden="true" class="absolute left-[calc(50%_+_32px)] top-6 hidden w-[calc(100%_-_32px)] border-t-2 border-dashed border-[#94A3B8] md:block"></span>
                        @endif
                        <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full text-white md:mx-auto {{ $loop->last ? 'bg-[#16A078]' : 'bg-[#142C4E]' }}">
                            <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! $s[2] !!}</svg>
                        </div>
                        <div class="md:mt-4 md:text-center">
                            <p class="text-xs text-[#64748B]">Langkah {{ $loop->iteration }}</p>
                            <h3 class="mt-1 text-xl font-semibold text-[#142C4E]">{{ $s[0] }}</h3>
                            <p class="mt-2 text-sm text-[#64748B]">{{ $s[1] }}</p>
                        </div>
                    </li>
                @endforeach
            </ol>
        </div>
    </section>

    {{-- Ajakan mulai --}}
    <section class="pb-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="reveal rounded-xl border border-[#E2E8F0] bg-white px-6 py-12 text-center">
                <span class="mx-auto mb-4 flex h-12 w-12 items-center justify-center rounded-xl bg-[#142C4E] text-white">
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect width="20" height="14" x="2" y="7" rx="2" ry="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/></svg>
                </span>
                <h2 class="text-3xl font-bold text-[#142C4E]">Siap mulai dengan Microjob?</h2>
                <p class="mx-auto mt-3 max-w-md text-base text-[#64748B]">Pasang pekerjaan pertamamu atau cari pekerjaan yang cocok dengan keahlianmu.</p>
                <div class="mt-8 flex flex-wrap justify-center gap-3">
                    <a href="{{ route('jobs.create') }}" class="{{ $btn }} {{ $primary }}">Pasang Pekerjaan</a>
                    <a href="{{ route('jobs.index') }}" class="{{ $btn }} {{ $secondary }}">Cari Pekerjaan</a>
                </div>
            </div>
        </div>
    </section>

</x-home-layout>
