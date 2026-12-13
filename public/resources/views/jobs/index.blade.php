<x-app-layout :title="'Daftar Lowongan — Microjob'">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
        <div>
            <h1 class="text-2xl sm:text-3xl font-bold text-[#142C4E]">Daftar Lowongan</h1>
            <p class="mt-1 text-sm text-[#64748B]">Temukan pekerjaan digital atau kelola lowongan yang Anda buka.</p>
        </div>

        <a href="{{ route('jobs.create') }}"
           class="inline-flex items-center justify-center rounded-lg bg-[#3478F6] px-5 py-3 text-sm font-medium text-white hover:bg-blue-600 focus:outline-none focus:ring-2 focus:ring-[#3478F6] focus:ring-offset-2 transition-colors min-h-[44px]">
            Buat Pekerjaan
        </a>
    </div>

    @if ($jobs->isEmpty())
        <x-feedback.empty-state
            title="Belum ada lowongan tersedia"
            description="Mulai pasang lowongan pekerjaan pertama Anda untuk menghubungkan kebutuhan dengan talenta yang tepat."
            actionLabel="Pasang Pekerjaan"
            :actionUrl="route('jobs.create')"
        />
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach ($jobs as $job)
                <article class="rounded-xl border border-[#E2E8F0] bg-white p-6 flex flex-col justify-between transition-colors hover:border-[#3478F6]/50">
                    <div>
                        <div class="flex items-center justify-between gap-2 mb-4">
                            <span class="text-xs font-medium text-[#64748B] bg-[#F1F5F9] px-3 py-1 rounded-md">
                                {{ $job->category }}
                            </span>
                            <x-badges.job-status :status="$job->status" />
                        </div>

                        <h2 class="text-lg font-semibold text-[#142C4E] leading-snug">
                            <a href="{{ route('jobs.show', $job) }}" class="hover:text-[#3478F6] focus:outline-none focus:underline">
                                {{ $job->title }}
                            </a>
                        </h2>

                        <p class="mt-2 text-sm text-[#64748B] line-clamp-3">
                            {{ $job->description }}
                        </p>
                    </div>

                    <div class="mt-6 pt-4 border-t border-[#E2E8F0]">
                        <div class="flex items-center justify-between text-sm mb-3">
                            <span class="text-[#64748B]">Budget</span>
                            <span class="font-semibold text-[#172B4D]">Rp {{ number_format($job->budget, 0, ',', '.') }}</span>
                        </div>

                        <div class="flex items-center justify-between text-xs text-[#64748B] mb-4">
                            <span>Oleh {{ $job->user->name }}</span>
                            <span>Deadline {{ $job->deadline->format('d M Y') }}</span>
                        </div>

                        <a href="{{ route('jobs.show', $job) }}"
                           class="w-full inline-flex items-center justify-center rounded-lg border border-[#E2E8F0] bg-white px-4 py-2.5 text-sm font-medium text-[#142C4E] hover:bg-[#F1F5F9] focus:outline-none focus:ring-2 focus:ring-[#3478F6] transition-colors min-h-[44px]">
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