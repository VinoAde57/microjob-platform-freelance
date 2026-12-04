<x-app-layout :title="'Lamaran Saya — Microjob'">
    <div class="mb-8">
        <h1 class="text-2xl sm:text-3xl font-bold text-[#142C4E]">Lamaran Saya</h1>
        <p class="mt-1 text-sm text-[#64748B]">Pantau status semua lamaran pekerjaan yang pernah Anda kirim.</p>
    </div>

    @if ($applications->isEmpty())
        <x-feedback.empty-state
            title="Belum ada lamaran"
            description="Anda belum melamar pekerjaan apa pun. Cari lowongan yang cocok lalu kirim lamaran pertama Anda."
            actionLabel="Cari Pekerjaan"
            :actionUrl="route('jobs.index')"
        />
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @foreach ($applications as $application)
                @php $job = $application->jobListing; @endphp

                <article class="rounded-xl border border-[#E2E8F0] bg-white p-6 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between gap-2 mb-4">
                            <span class="text-xs font-medium text-[#64748B] bg-[#F1F5F9] px-3 py-1 rounded-md">
                                {{ $job->category }}
                            </span>
                            <x-badges.application-status :status="$application->status" />
                        </div>

                        <h2 class="text-lg font-semibold text-[#142C4E] leading-snug">
                            @if ($job->trashed())
                                {{ $job->title }}
                            @else
                                <a href="{{ route('jobs.show', $job) }}" class="hover:text-[#3478F6] focus:outline-none focus:underline">
                                    {{ $job->title }}
                                </a>
                            @endif
                        </h2>

                        @if ($application->message)
                            <p class="mt-2 text-sm text-[#64748B] line-clamp-3">
                                {{ $application->message }}
                            </p>
                        @endif
                    </div>

                    <div class="mt-6 pt-4 border-t border-[#E2E8F0] space-y-2 text-sm">
                        <div class="flex items-center justify-between">
                            <span class="text-[#64748B]">Budget</span>
                            <span class="font-semibold text-[#172B4D]">Rp {{ number_format($job->budget, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex items-center justify-between text-xs text-[#64748B]">
                            <span>Dilamar {{ $application->created_at->format('d M Y') }}</span>
                            @if ($job->trashed())
                                <span>Lowongan diarsipkan</span>
                            @endif
                        </div>
                    </div>

                    @if ($application->status === \App\Models\Application::STATUS_PENDING)
                        <form action="{{ route('applications.withdraw', $application) }}" method="POST" class="mt-4"
                              onsubmit="return confirm('Yakin ingin menarik lamaran ini?')">
                            @csrf
                            @method('PATCH')
                            <button type="submit"
                                    class="w-full inline-flex items-center justify-center rounded-lg border border-red-200 bg-white px-4 py-2.5 text-sm font-medium text-red-700 hover:bg-red-50 focus:outline-none focus:ring-2 focus:ring-red-600 focus:ring-offset-2 transition-colors min-h-[44px]">
                                Tarik Lamaran
                            </button>
                        </form>
                    @endif
                </article>
            @endforeach
        </div>

        <div class="mt-8">
            {{ $applications->links() }}
        </div>
    @endif
</x-app-layout>
