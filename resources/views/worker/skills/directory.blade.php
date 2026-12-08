<x-app-layout title="Keahlian Worker — Microjob">
    <div class="mb-8">
        <p class="text-sm font-semibold text-[#3478F6]">Direktori Worker</p>
        <h1 class="mt-1 text-2xl font-bold text-[#142C4E] sm:text-3xl">Keahlian yang Dimiliki Worker</h1>
        <p class="mt-2 max-w-2xl text-sm text-[#64748B]">Lihat kemampuan yang dicantumkan oleh worker untuk menemukan talenta yang sesuai.</p>
    </div>

    @if ($workers->isEmpty())
        <x-feedback.empty-state
            title="Belum ada keahlian worker"
            description="Keahlian yang ditambahkan worker akan ditampilkan di halaman ini."
            actionLabel="Tambahkan Keahlian"
            :actionUrl="route('worker.skills.index')"
        />
    @else
        <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($workers as $worker)
                <article class="rounded-xl border border-[#E2E8F0] bg-white p-5">
                    <div class="flex items-center gap-3">
                        <span aria-hidden="true" class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-[#EEF4FE] text-base font-bold text-[#3478F6]">
                            {{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($worker->name, 0, 1)) }}
                        </span>
                        <div class="min-w-0">
                            <h2 class="truncate text-lg font-semibold text-[#142C4E]">
                                <a href="{{ route('workers.show', $worker) }}" class="hover:text-[#3478F6] focus:outline-none focus:underline">
                                    {{ $worker->name }}
                                </a>
                            </h2>
                            <p class="text-sm text-[#64748B]">{{ $worker->workerSkills->count() }} keahlian</p>
                        </div>
                    </div>

                    <ul class="mt-5 flex flex-wrap gap-2" aria-label="Daftar keahlian {{ $worker->name }}">
                        @foreach ($worker->workerSkills as $skill)
                            <li class="flex flex-col items-start gap-1 rounded-xl border border-[#D8E5FB] bg-[#EEF4FE] px-3 py-2 text-sm font-medium text-[#2457A7]">
                                <span>{{ $skill->name }}</span>
                                @if ($skill->portfolio_url)
                                    <a href="{{ $skill->portfolio_url }}" target="_blank" rel="noopener noreferrer" class="break-all text-xs font-medium text-[#3478F6] underline">
                                        Lihat bukti keahlian
                                    </a>
                                @endif
                            </li>
                        @endforeach
                    </ul>
                </article>
            @endforeach
        </div>

        <div class="mt-8">
            {{ $workers->links() }}
        </div>
    @endif
</x-app-layout>
