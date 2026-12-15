<x-app-layout title="Keahlian Saya — Microjob">
    <div class="mx-auto max-w-3xl">
        <div class="mb-8">
            <h1 class="text-2xl font-bold text-[#142C4E] sm:text-3xl">Keahlian Saya</h1>
            <p class="mt-2 text-sm text-[#64748B]">Tambahkan keahlian agar kemampuan Anda tercatat di profil worker.</p>
        </div>

        @if (! $user)
            <div role="alert" class="mb-6 rounded-xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-800">
                Sesi worker tidak ditemukan. Silakan masuk untuk mengelola keahlian Anda.
            </div>
        @else
            <form action="{{ route('worker.skills.store') }}" method="POST" class="rounded-xl border border-[#E2E8F0] bg-white p-5 sm:p-6">
                @csrf
                <label for="name" class="block text-sm font-semibold text-[#142C4E]">Keahlian baru</label>
                <p id="name-help" class="mt-1 text-sm text-[#64748B]">Contoh: Desain Grafis, Laravel, atau Excel. Maksimal 50 karakter.</p>
                <div class="mt-4 space-y-4">
                    <div>
                        <input id="name" name="name" type="text" value="{{ old('name') }}" required minlength="2" maxlength="50"
                           aria-describedby="name-help @error('name') name-error @enderror"
                           class="min-h-[44px] w-full rounded-lg border border-[#CBD5E1] px-4 text-base text-[#172B4D] focus:border-[#3478F6] focus:outline-none focus:ring-2 focus:ring-[#3478F6]/20"
                           placeholder="Masukkan nama keahlian">
                        @error('name')
                            <p id="name-error" role="alert" class="mt-2 text-sm text-red-700">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="portfolio_url" class="block text-sm font-semibold text-[#142C4E]">Tautan portofolio atau bukti (opsional)</label>
                        <p id="portfolio-url-help" class="mt-1 text-sm text-[#64748B]">Cantumkan URL yang menunjukkan contoh hasil atau bukti keahlian.</p>
                        <input id="portfolio_url" name="portfolio_url" type="url" value="{{ old('portfolio_url') }}" maxlength="2048"
                               aria-describedby="portfolio-url-help @error('portfolio_url') portfolio-url-error @enderror"
                               placeholder="https://contoh.com/portofolio"
                               class="mt-2 min-h-[44px] w-full rounded-lg border border-[#CBD5E1] px-4 text-base text-[#172B4D] focus:border-[#3478F6] focus:outline-none focus:ring-2 focus:ring-[#3478F6]/20">
                        @error('portfolio_url')
                            <p id="portfolio-url-error" role="alert" class="mt-2 text-sm text-red-700">{{ $message }}</p>
                        @enderror
                    </div>
                    <button type="submit" class="inline-flex min-h-[44px] items-center justify-center rounded-lg bg-[#3478F6] px-5 py-2.5 text-sm font-semibold text-white hover:bg-[#2A66DB] focus:outline-none focus:ring-2 focus:ring-[#3478F6] focus:ring-offset-2">
                        Tambah Keahlian
                    </button>
                </div>
            </form>

            <section class="mt-8" aria-labelledby="skills-heading">
                <h2 id="skills-heading" class="text-lg font-semibold text-[#142C4E]">Daftar Keahlian</h2>
                <p class="mt-1 text-sm text-[#64748B]">{{ $skills->count() }} keahlian</p>

                @if ($skills->isEmpty())
                    <div class="mt-4 rounded-xl border border-dashed border-[#CBD5E1] bg-white p-8 text-center">
                        <p class="font-medium text-[#142C4E]">Belum ada keahlian</p>
                        <p class="mt-1 text-sm text-[#64748B]">Keahlian yang ditambahkan akan tampil di sini.</p>
                    </div>
                @else
                    <ul class="mt-4 space-y-3">
                        @foreach ($skills as $skill)
                            <li class="flex flex-col gap-3 rounded-xl border border-[#E2E8F0] bg-white p-4 sm:flex-row sm:items-center sm:justify-between">
                                <div>
                                    <p class="font-medium text-[#142C4E]">{{ $skill->name }}</p>
                                    @if ($skill->portfolio_url)
                                        <a href="{{ $skill->portfolio_url }}" target="_blank" rel="noopener noreferrer" class="mt-1 inline-block break-all text-sm text-[#3478F6] hover:underline">
                                            Lihat portofolio atau bukti
                                        </a>
                                    @endif
                                </div>
                                <div class="flex items-center gap-2">
                                    <a href="{{ route('worker.skills.edit', $skill) }}" class="inline-flex min-h-[40px] items-center justify-center rounded-lg border border-[#CBD5E1] px-4 text-sm font-semibold text-[#142C4E] hover:bg-[#F1F5F9] focus:outline-none focus:ring-2 focus:ring-[#3478F6]">
                                        Edit
                                    </a>
                                    <form action="{{ route('worker.skills.destroy', $skill) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus keahlian ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="inline-flex min-h-[40px] items-center justify-center rounded-lg border border-red-200 px-4 text-sm font-semibold text-red-700 hover:bg-red-50 focus:outline-none focus:ring-2 focus:ring-red-600">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </section>
        @endif
    </div>
</x-app-layout>
