<x-app-layout :title="'Pelamar — ' . $job->title . ' — Microjob'">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
        <div>
            <p class="text-sm font-medium text-[#64748B]">Pelamar untuk lowongan</p>
            <h1 class="mt-1 text-2xl sm:text-3xl font-bold text-[#142C4E]">{{ $job->title }}</h1>
            <p class="mt-1 text-sm text-[#64748B]">{{ $applications->total() }} pelamar</p>
        </div>

        <a href="{{ route('jobs.show', $job) }}"
           class="inline-flex items-center justify-center rounded-lg border border-[#E2E8F0] bg-white px-4 py-2.5 text-sm font-medium text-[#142C4E] hover:bg-[#F1F5F9] focus:outline-none focus:ring-2 focus:ring-[#3478F6] min-h-[44px]">
            Lihat Lowongan
        </a>
    </div>

    @if ($applications->isEmpty())
        <x-feedback.empty-state
            title="Belum ada pelamar"
            description="Belum ada Worker yang melamar lowongan ini. Pelamar akan muncul di sini begitu ada yang mengirim lamaran."
            actionLabel="Lihat Lowongan"
            :actionUrl="route('jobs.show', $job)"
        />
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @foreach ($applications as $application)
                <article class="rounded-xl border border-[#E2E8F0] bg-white p-6">
                    <div class="flex items-start justify-between gap-3">
                        <div class="flex items-center gap-3 min-w-0">
                            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-[#F1F5F9] text-sm font-semibold text-[#142C4E]">
                                {{ strtoupper(mb_substr($application->user->name, 0, 1)) }}
                            </div>
                            <div class="min-w-0">
                                <h2 class="truncate text-base font-semibold text-[#142C4E]">{{ $application->user->name }}</h2>
                                <p class="text-xs text-[#64748B]">Melamar {{ $application->created_at->format('d M Y') }}</p>
                            </div>
                        </div>
                        <x-badges.application-status :status="$application->status" />
                    </div>

                    <div class="mt-4 pt-4 border-t border-[#E2E8F0]">
                        @if ($application->message)
                            <p class="text-sm text-[#172B4D] whitespace-pre-line">{{ $application->message }}</p>
                        @else
                            <p class="text-sm text-[#64748B]">Pelamar tidak menyertakan pesan.</p>
                        @endif
                    </div>
                </article>
            @endforeach
        </div>

        <div class="mt-8">
            {{ $applications->links() }}
        </div>
    @endif
</x-app-layout>
