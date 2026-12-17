<x-app-layout :title="$job->title . ' — Microjob'">
    <div class="mb-6">
        <x-buttons.back-link :href="route('jobs.index')">Kembali ke Daftar Lowongan</x-buttons.back-link>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 rounded-xl border border-[#E2E8F0] bg-white p-6">
            <div class="flex flex-wrap items-center justify-between gap-3 pb-4 border-b border-[#E2E8F0]">
                <div class="flex items-center gap-3">
                    <x-badges.job-status :status="$job->status" />
                    <span class="text-xs font-medium text-[#64748B] bg-[#F1F5F9] px-3 py-1 rounded-md">
                        {{ $job->category }}
                    </span>
                </div>
                <span class="text-xs text-[#64748B]">
                    Dipublikasikan {{ $job->created_at->format('d M Y') }}
                </span>
            </div>

            <h1 class="mt-5 text-2xl sm:text-3xl font-bold text-[#142C4E]">
                {{ $job->title }}
            </h1>

            <div class="mt-6">
                <h2 class="text-base font-semibold text-[#142C4E] mb-2">Deskripsi Pekerjaan</h2>
                <div class="text-sm sm:text-base text-[#172B4D] leading-relaxed whitespace-pre-line">
                    {{ $job->description }}
                </div>
            </div>

            @can('update', $job)
                <div class="mt-8 pt-6 border-t border-[#E2E8F0]">
                    <h2 class="text-sm font-semibold text-[#142C4E] mb-3">Kelola Lowongan (Pemilik)</h2>
                    <div class="flex flex-wrap items-center gap-3">
                        <a href="{{ route('jobs.edit', $job) }}"
                           class="inline-flex items-center justify-center rounded-lg border border-[#E2E8F0] bg-white px-4 py-2.5 text-sm font-medium text-[#142C4E] hover:bg-[#F1F5F9] focus:outline-none focus:ring-2 focus:ring-[#3478F6] min-h-[44px]">
                            Edit Lowongan
                        </a>

                        <a href="{{ route('jobs.applicants', $job) }}"
                           class="inline-flex items-center justify-center rounded-lg border border-[#E2E8F0] bg-white px-4 py-2.5 text-sm font-medium text-[#142C4E] hover:bg-[#F1F5F9] focus:outline-none focus:ring-2 focus:ring-[#3478F6] min-h-[44px]">
                            Lihat Pelamar
                        </a>

                        @if ($job->status !== 'open')
                            <form action="{{ route('jobs.status', $job) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="open">
                                <button type="submit"
                                        class="inline-flex items-center justify-center rounded-lg bg-[#16A078] px-4 py-2.5 text-sm font-medium text-white hover:opacity-90 focus:outline-none focus:ring-2 focus:ring-[#16A078] focus:ring-offset-2 min-h-[44px]">
                                    Buka Lowongan
                                </button>
                            </form>
                        @endif

                        @if ($job->status === 'open')
                            <form action="{{ route('jobs.status', $job) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="closed">
                                <button type="submit"
                                        class="inline-flex items-center justify-center rounded-lg border border-[#E2E8F0] bg-white px-4 py-2.5 text-sm font-medium text-[#142C4E] hover:bg-[#F1F5F9] focus:outline-none focus:ring-2 focus:ring-[#3478F6] min-h-[44px]">
                                    Tutup Lowongan
                                </button>
                            </form>
                        @endif

                        <form action="{{ route('jobs.archive', $job) }}" method="POST"
                              onsubmit="return confirm('Apakah Anda yakin ingin mengarsipkan lowongan ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="inline-flex items-center justify-center rounded-lg bg-red-600 px-4 py-2.5 text-sm font-medium text-white hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-600 focus:ring-offset-2 min-h-[44px]">
                                Arsipkan Lowongan
                            </button>
                        </form>
                    </div>
                </div>
            @endcan
        </div>

        <aside class="rounded-xl border border-[#E2E8F0] bg-white p-6 h-fit">
            <h2 class="text-base font-semibold text-[#142C4E] mb-4">Ringkasan Pekerjaan</h2>

            <dl class="space-y-4 text-sm">
                <div class="flex justify-between gap-2">
                    <dt class="text-[#64748B]">Budget</dt>
                    <dd class="font-semibold text-[#172B4D]">Rp {{ number_format($job->budget, 0, ',', '.') }}</dd>
                </div>
                <div class="flex justify-between gap-2">
                    <dt class="text-[#64748B]">Batas Waktu</dt>
                    <dd class="font-medium text-[#172B4D]">{{ $job->deadline->format('d M Y') }}</dd>
                </div>
                <div class="flex justify-between gap-2">
                    <dt class="text-[#64748B]">Pemilik</dt>
                    <dd class="font-medium text-[#172B4D]">{{ $job->user->name }}</dd>
                </div>
            </dl>

            @cannot('update', $job)
            <div class="mt-6 pt-6 border-t border-[#E2E8F0]">
                @if ($job->canAcceptApplications())
                    <form action="{{ route('jobs.apply', $job) }}" method="POST">
                        @csrf
                        <button type="submit"
                                class="w-full inline-flex items-center justify-center rounded-lg bg-[#3478F6] px-5 py-3 text-sm font-medium text-white hover:bg-blue-600 focus:outline-none focus:ring-2 focus:ring-[#3478F6] focus:ring-offset-2 transition-colors min-h-[44px]">
                            Lamar Pekerjaan
                        </button>
                    </form>
                @else
                    <div class="rounded-lg border border-[#E2E8F0] bg-[#F1F5F9] p-4 text-sm text-[#64748B]">
                        <p class="font-medium text-[#172B4D] mb-1">Lamaran Ditutup</p>
                        <p>Lowongan ini sudah ditutup atau telah melewati batas waktu sehingga tidak menerima lamaran baru.</p>
                    </div>
                @endif
            </div>
            @endcannot
        </aside>
    </div>
</x-app-layout>
