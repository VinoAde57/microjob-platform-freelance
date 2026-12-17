<x-app-layout :title="'Daftar Pekerjaan — Microjob'">
    <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <h1 class="text-2xl font-bold text-[#142C4E] sm:text-3xl">Daftar Pekerjaan</h1>

        <a href="{{ route('jobs.create') }}"
           class="inline-flex min-h-[44px] items-center justify-center gap-2 rounded-lg bg-[#3478F6] px-5 py-2.5 text-sm font-semibold text-white transition-colors hover:bg-[#2A66DB] focus:outline-none focus:ring-2 focus:ring-[#3478F6] focus:ring-offset-2">
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="M12 5v14"/></svg>
            Pasang Pekerjaan
        </a>
    </div>

    @if ($jobs->isEmpty())
        <x-feedback.empty-state
            title="Belum ada pekerjaan tersedia"
            description="Mulai pasang kebutuhan pekerjaan pertama Anda untuk menghubungkan tugas dengan pekerja yang tepat."
            actionLabel="Pasang Pekerjaan"
            :actionUrl="route('jobs.create')"
        />
    @else
        <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
            @foreach ($jobs as $job)
                <article class="flex flex-col justify-between rounded-xl border border-[#E2E8F0] bg-white p-6 transition-colors hover:border-[#3478F6]/50">
                    <div>
                        <div class="mb-4 flex items-center justify-between gap-2">
                            <span class="rounded-md bg-[#F1F5F9] px-3 py-1 text-xs font-medium text-[#64748B]">
                                {{ $job->category }}
                            </span>
                            <x-badges.job-status :status="$job->status" />
                        </div>

                        <h2 class="text-lg font-semibold leading-snug text-[#142C4E]">
                            <a href="{{ route('jobs.show', $job) }}" class="hover:text-[#3478F6] focus:underline focus:outline-none">
                                {{ $job->title }}
                            </a>
                        </h2>

                        <p class="mt-2 line-clamp-3 text-sm text-[#64748B]">
                            {{ $job->description }}
                        </p>
                    </div>

                    <div class="mt-6 border-t border-[#E2E8F0] pt-4">
                        <div class="mb-3 flex items-center justify-between text-sm">
                            <span class="text-[#64748B]">Budget</span>
                            <span class="font-semibold text-[#172B4D]">Rp {{ number_format($job->budget, 0, ',', '.') }}</span>
                        </div>

                        <div class="mb-4 flex items-center justify-between text-xs text-[#64748B]">
                            <span>Oleh {{ $job->user->name }}</span>
                            <span>Deadline {{ $job->deadline->format('d M Y') }}</span>
                        </div>

                        <a href="{{ route('jobs.show', $job) }}"
                           class="inline-flex min-h-[44px] w-full items-center justify-center rounded-lg border border-[#E2E8F0] bg-white px-4 py-2.5 text-sm font-medium text-[#142C4E] transition-colors hover:bg-[#F1F5F9] focus:outline-none focus:ring-2 focus:ring-[#3478F6]">
                            Lihat Detail
                        </a>
                    </div>
                </article>
            @endforeach
        </div>

        <div class="mt-8">
            {{ $jobs->links() }}
        </div>
    @endif
</x-app-layout>
