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
                        <a href="{{ route('jobs.applicants.worker-profile', [$job, $application]) }}"
                           class="inline-flex min-h-[40px] items-center text-sm font-semibold text-[#3478F6] hover:underline focus:outline-none focus:ring-2 focus:ring-[#3478F6]">
                            Lihat profil dan keahlian worker
                        </a>
                        @if ($application->message)
                            <p class="mt-3 text-sm text-[#172B4D] whitespace-pre-line">{{ $application->message }}</p>
                        @else
                            <p class="text-sm text-[#64748B]">Pelamar tidak menyertakan pesan.</p>
                        @endif
                    </div>

                    @if ($application->status === \App\Models\Application::STATUS_PENDING)
                        <div class="mt-4 grid grid-cols-2 gap-3">
                            <form action="{{ route('applications.decide', $application) }}" method="POST"
                                  onsubmit="return confirm('Terima pelamar ini?')">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="accepted">
                                <button type="submit"
                                        class="w-full inline-flex items-center justify-center rounded-lg bg-[#16A078] px-4 py-2.5 text-sm font-medium text-white hover:opacity-90 focus:outline-none focus:ring-2 focus:ring-[#16A078] focus:ring-offset-2 transition-colors min-h-[44px]">
                                    Terima
                                </button>
                            </form>

                            <form action="{{ route('applications.decide', $application) }}" method="POST"
                                  onsubmit="return confirm('Tolak pelamar ini?')">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="rejected">
                                <button type="submit"
                                        class="w-full inline-flex items-center justify-center rounded-lg border border-red-200 bg-white px-4 py-2.5 text-sm font-medium text-red-700 hover:bg-red-50 focus:outline-none focus:ring-2 focus:ring-red-600 focus:ring-offset-2 transition-colors min-h-[44px]">
                                    Tolak
                                </button>
                            </form>
                        </div>
                    @endif
                </article>
            @endforeach
        </div>

        <div class="mt-8">
            {{ $applications->links() }}
        </div>
    @endif
</x-app-layout>
@if ($application->status === \App\Models\Application::STATUS_ACCEPTED)
    @php $contract = \App\Models\Contract::where('job_listing_id', $job->id)->first(); @endphp
    <div class="mt-4">
        @if (! $contract)
            <a href="{{ route('contracts.create', $application) }}"
               class="w-full inline-flex items-center justify-center rounded-lg bg-[#3478F6] px-4 py-2.5 text-sm font-medium text-white hover:bg-blue-600 min-h-[44px]">
                Buat Kontrak
            </a>
        @elseif ($contract->application_id === $application->id)
            <a href="{{ route('contracts.show', $contract) }}"
               class="w-full inline-flex items-center justify-center rounded-lg border border-[#E2E8F0] bg-white px-4 py-2.5 text-sm font-medium text-[#142C4E] hover:bg-[#F1F5F9] min-h-[44px]">
                Lihat Kontrak
            </a>
        @endif
    </div>
@endif
