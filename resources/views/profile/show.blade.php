<x-app-layout :title="'Profil Saya — Microjob'">
    <div class="mb-6">
        <nav aria-label="Breadcrumb" class="mb-2 flex items-center gap-2 text-xs font-medium text-[#64748B]">
            <span>Akun</span>
            <span>/</span>
            <span class="font-semibold text-[#142C4E]">Profil Saya</span>
        </nav>
        <h1 class="text-2xl font-bold text-[#142C4E] sm:text-3xl">Profil Saya</h1>
    </div>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
        {{-- Kolom 1: Foto Profil & Data Diri --}}
        <section class="lg:col-span-4">
            <h2 class="mb-3 text-base font-semibold text-[#142C4E]">Foto Profil &amp; Data Diri</h2>

            <div class="rounded-2xl border border-[#E2E8F0] bg-white p-5 sm:p-6">
                <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                    @csrf
                    @method('PATCH')

                    <div>
                        <p class="mb-3 text-sm font-semibold text-[#142C4E]">Foto Profil (PP)</p>
                        <div class="flex flex-col items-center gap-4 sm:flex-row">
                            <div class="relative shrink-0">
                                <img id="avatar-preview-img"
                                     src="{{ $user->avatarUrl() ?? '' }}"
                                     alt="{{ $user->name }}"
                                     class="{{ $user->avatarUrl() ? '' : 'hidden' }} h-24 w-24 rounded-full object-cover ring-4 ring-[#F1F5F9]">
                                <div id="avatar-preview-fallback"
                                     class="{{ $user->avatarUrl() ? 'hidden' : 'flex' }} h-24 w-24 items-center justify-center rounded-full bg-[#142C4E] text-2xl font-bold text-white ring-4 ring-[#F1F5F9]">
                                    {{ $user->initials() }}
                                </div>
                                <label for="avatar" class="absolute -bottom-1 left-1/2 -translate-x-1/2 cursor-pointer whitespace-nowrap rounded-full bg-[#3478F6] px-2.5 py-1 text-[11px] font-semibold text-white shadow hover:bg-[#2A66DB]">
                                    Ubah Foto
                                </label>
                            </div>

                            <div class="w-full flex-1 rounded-xl border border-dashed border-[#CBD5E1] bg-[#F8FAFC] p-3.5 text-center">
                                <p class="text-xs font-semibold text-[#142C4E]">Unggah Foto Baru</p>
                                <p class="mt-0.5 text-[11px] text-[#64748B]">Maks. 2 MB (JPG, PNG, WEBP)</p>
                                <input id="avatar" name="avatar" type="file" accept="image/png,image/jpeg,image/webp" class="sr-only">
                                <div class="mt-2.5 flex items-center justify-center gap-2">
                                    <label for="avatar" class="cursor-pointer rounded-lg bg-[#3478F6] px-3 py-1.5 text-xs font-semibold text-white hover:bg-[#2A66DB]">
                                        Pilih Foto
                                    </label>
                                    @if ($user->avatarUrl())
                                        <button type="submit" form="delete-avatar-form" class="rounded-lg border border-[#CBD5E1] bg-white px-3 py-1.5 text-xs font-semibold text-[#475569] hover:bg-[#F1F5F9]">
                                            Hapus
                                        </button>
                                    @endif
                                </div>
                                <p id="avatar-filename" class="mt-1.5 hidden truncate text-[11px] font-medium text-[#2563EB]"></p>
                            </div>
                        </div>
                        @if ($errors->profile->has('avatar'))
                            <p role="alert" class="mt-2 text-xs text-red-600">{{ $errors->profile->first('avatar') }}</p>
                        @endif
                    </div>

                    <div class="space-y-4 border-t border-[#F1F5F9] pt-4">
                        <p class="text-sm font-semibold text-[#142C4E]">Data Pribadi</p>

                        <div>
                            <label for="full_name" class="block text-xs font-medium text-[#64748B]">Nama Lengkap</label>
                            <input id="full_name" name="full_name" type="text" value="{{ old('full_name', $user->name) }}" required
                                   class="mt-1 w-full rounded-lg border border-[#CBD5E1] px-3.5 py-2.5 text-sm text-[#172B4D] focus:border-[#3478F6] focus:outline-none focus:ring-2 focus:ring-[#3478F6]/20">
                            @if ($errors->profile->has('full_name'))
                                <p role="alert" class="mt-1 text-xs text-red-600">{{ $errors->profile->first('full_name') }}</p>
                            @endif
                        </div>

                        <div>
                            <div class="flex items-center justify-between">
                                <label class="block text-xs font-medium text-[#64748B]">Email</label>
                                @if ($user->email_verified_at)
                                    <span class="text-xs font-medium text-emerald-600">&#10003; Terverifikasi</span>
                                @endif
                            </div>
                            <input type="email" value="{{ $user->email }}" disabled
                                   class="mt-1 w-full cursor-not-allowed rounded-lg border border-[#E2E8F0] bg-[#F8FAFC] px-3.5 py-2.5 text-sm text-[#64748B]">
                        </div>

                        <div>
                            <label for="phone" class="block text-xs font-medium text-[#64748B]">No. Telepon / WhatsApp</label>
                            <input id="phone" name="phone" type="text" value="{{ old('phone', $user->phone) }}" placeholder="0812-xxxx-xxxx"
                                   class="mt-1 w-full rounded-lg border border-[#CBD5E1] px-3.5 py-2.5 text-sm text-[#172B4D] focus:border-[#3478F6] focus:outline-none focus:ring-2 focus:ring-[#3478F6]/20">
                            @if ($errors->profile->has('phone'))
                                <p role="alert" class="mt-1 text-xs text-red-600">{{ $errors->profile->first('phone') }}</p>
                            @endif
                        </div>

                        <div>
                            <label for="bio" class="block text-xs font-medium text-[#64748B]">Bio / Deskripsi Singkat</label>
                            <textarea id="bio" name="bio" rows="3" maxlength="500"
                                      placeholder="Contoh: Mahasiswa siap bantu rapikan PPT, format makalah, atau jasa print kampus."
                                      class="mt-1 w-full rounded-lg border border-[#CBD5E1] px-3.5 py-2.5 text-sm text-[#172B4D] focus:border-[#3478F6] focus:outline-none focus:ring-2 focus:ring-[#3478F6]/20">{{ old('bio', $user->bio) }}</textarea>
                            @if ($errors->profile->has('bio'))
                                <p role="alert" class="mt-1 text-xs text-red-600">{{ $errors->profile->first('bio') }}</p>
                            @endif
                        </div>

                        <div class="flex items-center gap-2 pt-1">
                            <button type="submit" class="inline-flex min-h-[42px] flex-1 items-center justify-center rounded-lg bg-[#3478F6] px-4 py-2 text-sm font-semibold text-white transition-colors hover:bg-[#2A66DB]">
                                Simpan Perubahan
                            </button>
                            <a href="{{ route('workers.show', $user) }}" class="inline-flex min-h-[42px] items-center justify-center rounded-lg border border-[#E2E8F0] bg-white px-3.5 py-2 text-xs font-semibold text-[#142C4E] hover:bg-[#F1F5F9]">
                                Lihat Publik
                            </a>
                        </div>
                    </div>
                </form>

                @if ($user->avatarUrl())
                    <form id="delete-avatar-form" action="{{ route('profile.avatar.destroy') }}" method="POST" class="hidden" onsubmit="return confirm('Hapus foto profil ini?')">
                        @csrf
                        @method('DELETE')
                    </form>
                @endif
            </div>
        </section>

        {{-- Kolom 2: Keahlian & Portofolio --}}
        <section class="lg:col-span-4">
            <h2 class="mb-3 text-base font-semibold text-[#142C4E]">Keahlian &amp; Portofolio</h2>

            <div class="rounded-2xl border border-[#E2E8F0] bg-white p-5 sm:p-6">
                <div class="flex items-center justify-between gap-2">
                    <p class="text-sm font-semibold text-[#142C4E]">Keahlian Saya</p>
                    <span class="rounded-full bg-[#F1F5F9] px-2.5 py-0.5 text-xs font-semibold text-[#475569]">{{ $skills->count() }} skill</span>
                </div>

                @if ($skills->isEmpty())
                    <div class="mt-4 rounded-xl border border-dashed border-[#CBD5E1] bg-[#F8FAFC] p-5 text-center">
                        <p class="text-sm font-medium text-[#142C4E]">Belum ada keahlian</p>
                        <p class="mt-1 text-xs text-[#64748B]">Tambahkan keahlian seperti Pembuatan PPT, Format Makalah, atau Print &amp; Jilid.</p>
                    </div>
                @else
                    <div class="mt-4 flex flex-wrap gap-2">
                        @foreach ($skills as $skill)
                            <div class="inline-flex items-center gap-1.5 rounded-full border border-[#E2E8F0] bg-[#F8FAFC] py-1.5 pl-3 pr-2 text-xs font-medium text-[#142C4E]">
                                <span>{{ $skill->name }}</span>
                                <a href="{{ route('worker.skills.edit', $skill) }}" title="Edit keahlian" class="rounded p-0.5 text-[#64748B] hover:text-[#2563EB]">
                                    <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 20h9"/><path d="M16.5 3.5a2.12 2.12 0 1 1 3 3L7 19l-4 1 1-4Z"/></svg>
                                </a>
                                <form action="{{ route('worker.skills.destroy', $skill) }}" method="POST" class="inline" onsubmit="return confirm('Hapus keahlian ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <input type="hidden" name="from" value="profile">
                                    <button type="submit" title="Hapus keahlian" class="rounded p-0.5 text-[#94A3B8] hover:text-red-600">&times;</button>
                                </form>
                            </div>
                        @endforeach
                    </div>

                    @php
                        $portfolioSkills = $skills->filter(fn ($s) => filled($s->portfolio_url));
                    @endphp
                    @if ($portfolioSkills->isNotEmpty())
                        <div class="mt-5 border-t border-[#F1F5F9] pt-4">
                            <p class="mb-2 text-xs font-semibold text-[#142C4E]">Tautan Portofolio</p>
                            <ul class="space-y-1.5">
                                @foreach ($portfolioSkills as $skill)
                                    <li class="flex items-center justify-between gap-2 rounded-lg bg-[#F8FAFC] px-3 py-2 text-xs">
                                        <span class="font-medium text-[#142C4E]">{{ $skill->name }}</span>
                                        <a href="{{ $skill->portfolio_url }}" target="_blank" rel="noopener noreferrer" class="truncate text-[#2563EB] hover:underline">
                                            Lihat tautan &rarr;
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                @endif

                <div class="mt-5 border-t border-[#F1F5F9] pt-4">
                    <details {{ $errors->has('name') || $errors->has('portfolio_url') || $skills->isEmpty() ? 'open' : '' }}>
                        <summary class="inline-flex cursor-pointer list-none items-center gap-1.5 rounded-lg border border-[#CBD5E1] bg-white px-3.5 py-2 text-xs font-semibold text-[#2563EB] transition-colors hover:bg-[#EFF6FF] [&::-webkit-details-marker]:hidden">
                            <span>+ Tambah Keahlian</span>
                        </summary>

                        <form action="{{ route('worker.skills.store') }}" method="POST" class="mt-4 space-y-3 rounded-xl bg-[#F8FAFC] p-4">
                            @csrf
                            <input type="hidden" name="from" value="profile">

                            <div>
                                <label for="skill_name" class="block text-xs font-medium text-[#142C4E]">Nama Keahlian</label>
                                <input id="skill_name" name="name" type="text" value="{{ old('name') }}" required minlength="2" maxlength="50"
                                       placeholder="Mis. Pembuatan PPT, Format Makalah"
                                       class="mt-1 w-full rounded-lg border border-[#CBD5E1] bg-white px-3 py-2 text-sm text-[#172B4D] focus:border-[#3478F6] focus:outline-none focus:ring-2 focus:ring-[#3478F6]/20">
                                @error('name')
                                    <p role="alert" class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="skill_portfolio_url" class="block text-xs font-medium text-[#142C4E]">Tautan Portofolio (opsional)</label>
                                <input id="skill_portfolio_url" name="portfolio_url" type="url" value="{{ old('portfolio_url') }}" maxlength="2048"
                                       placeholder="https://drive.google.com/..."
                                       class="mt-1 w-full rounded-lg border border-[#CBD5E1] bg-white px-3 py-2 text-sm text-[#172B4D] focus:border-[#3478F6] focus:outline-none focus:ring-2 focus:ring-[#3478F6]/20">
                                @error('portfolio_url')
                                    <p role="alert" class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <button type="submit" class="inline-flex min-h-[38px] w-full items-center justify-center rounded-lg bg-[#3478F6] px-4 py-2 text-xs font-semibold text-white hover:bg-[#2A66DB]">
                                Simpan Keahlian
                            </button>
                        </form>
                    </details>
                </div>
            </div>
        </section>

        {{-- Kolom 3: Ringkasan & Aktivitas --}}
        <section class="lg:col-span-4 space-y-5">
            <div>
                <h2 class="mb-3 text-base font-semibold text-[#142C4E]">Ringkasan &amp; Aktivitas</h2>

                <div class="rounded-2xl border border-[#E2E8F0] bg-white p-5 sm:p-6">
                    <p class="mb-4 text-sm font-semibold text-[#142C4E]">Statistik Akun</p>
                    <dl class="space-y-3 text-sm">
                        <div class="flex items-center justify-between">
                            <dt class="text-[#64748B]">Keahlian Terdaftar</dt>
                            <dd class="font-semibold text-[#142C4E]">{{ $skills->count() }} Keahlian</dd>
                        </div>
                        <div class="flex items-center justify-between">
                            <dt class="text-[#64748B]">Total Kontrak Selesai</dt>
                            <dd class="font-semibold text-[#142C4E]">{{ $completedCount }} Selesai</dd>
                        </div>
                        <div class="flex items-center justify-between">
                            <dt class="text-[#64748B]">Kontrak Berjalan</dt>
                            <dd class="font-semibold text-[#142C4E]">{{ $activeCount }} Berjalan</dd>
                        </div>
                    </dl>
                </div>
            </div>

            <div class="rounded-2xl border border-[#E2E8F0] bg-white p-5 sm:p-6">
                <div class="mb-4 flex items-center justify-between">
                    <p class="text-sm font-semibold text-[#142C4E]">Kontrak Terbaru</p>
                    <a href="{{ route('contracts.index') }}" class="text-xs font-semibold text-[#2563EB] hover:underline">Lihat semua</a>
                </div>

                @if ($recentContracts->isEmpty())
                    <p class="rounded-xl bg-[#F8FAFC] p-4 text-center text-xs text-[#64748B]">Belum ada kontrak pekerjaan.</p>
                @else
                    <div class="space-y-3">
                        @foreach ($recentContracts as $contract)
                            @php
                                $isWorker = (int) $contract->worker_id === (int) $user->id;
                                $isPaid = $contract->status === \App\Models\Contract::STATUS_PAID;
                            @endphp
                            <a href="{{ route('contracts.show', $contract) }}" class="block rounded-xl border border-[#F1F5F9] bg-[#F8FAFC] p-3.5 transition-colors hover:border-[#CBD5E1]">
                                <div class="flex items-start justify-between gap-2">
                                    <div class="min-w-0">
                                        <p class="truncate text-sm font-semibold text-[#142C4E]">
                                            {{ $contract->jobListing->title ?? 'Kontrak #' . $contract->id }}
                                        </p>
                                        <p class="mt-0.5 text-xs text-[#64748B]">
                                            {{ $isWorker ? 'Pekerja' : 'Pemberi Kerja' }} &bull; Rp {{ number_format((float) $contract->amount, 0, ',', '.') }}
                                        </p>
                                    </div>
                                    <span @class([
                                        'shrink-0 rounded-md px-2 py-0.5 text-[10px] font-bold uppercase tracking-wide',
                                        'bg-emerald-100 text-emerald-700' => $isPaid,
                                        'bg-slate-200 text-slate-700' => ! $isPaid,
                                    ])>
                                        {{ strtoupper(str_replace('_', ' ', (string) $contract->status)) }}
                                    </span>
                                </div>
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>
        </section>
    </div>

    <script>
        document.getElementById('avatar')?.addEventListener('change', function (event) {
            var file = event.target.files && event.target.files[0];
            if (!file) return;

            var nameEl = document.getElementById('avatar-filename');
            if (nameEl) {
                nameEl.textContent = 'Terpilih: ' + file.name;
                nameEl.classList.remove('hidden');
            }

            var reader = new FileReader();
            reader.onload = function (e) {
                var img = document.getElementById('avatar-preview-img');
                var fallback = document.getElementById('avatar-preview-fallback');
                if (img) {
                    img.src = e.target.result;
                    img.classList.remove('hidden');
                }
                if (fallback) {
                    fallback.classList.add('hidden');
                }
            };
            reader.readAsDataURL(file);
        });
    </script>
</x-app-layout>
