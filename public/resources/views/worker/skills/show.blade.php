<x-app-layout :title="$worker->name . ' — Profil Worker — Microjob'">
    <div class="mx-auto max-w-4xl">
        <a href="{{ route('workers.skills.index') }}" class="text-sm font-medium text-[#3478F6] hover:underline">← Kembali ke Keahlian Worker</a>

        <section class="mt-5 rounded-2xl border border-[#E2E8F0] bg-white p-6 sm:p-8" aria-labelledby="worker-name">
            <div class="flex items-center gap-4">
                <span aria-hidden="true" class="flex h-16 w-16 shrink-0 items-center justify-center rounded-full bg-[#EEF4FE] text-2xl font-bold text-[#3478F6]">
                    {{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($worker->name, 0, 1)) }}
                </span>
                <div>
                    <p class="text-sm font-semibold text-[#3478F6]">Profil Worker</p>
                    <h1 id="worker-name" class="mt-1 text-2xl font-bold text-[#142C4E] sm:text-3xl">{{ $worker->name }}</h1>
                    <p class="mt-1 text-sm text-[#64748B]">{{ $worker->workerSkills->count() }} keahlian terdaftar</p>
                </div>
            </div>
        </section>

        <section class="mt-8" aria-labelledby="skills-heading">
            <h2 id="skills-heading" class="text-xl font-bold text-[#142C4E]">Keahlian</h2>

            @if ($worker->workerSkills->isEmpty())
                <div class="mt-4 rounded-xl border border-dashed border-[#CBD5E1] bg-white p-8 text-center">
                    <p class="font-medium text-[#142C4E]">Belum ada keahlian yang ditampilkan</p>
                    <p class="mt-1 text-sm text-[#64748B]">Worker ini belum menambahkan keahlian ke profilnya.</p>
                </div>
            @else
                <ul class="mt-4 grid gap-4 sm:grid-cols-2">
                    @foreach ($worker->workerSkills as $skill)
                        <li class="rounded-xl border border-[#E2E8F0] bg-white p-5">
                            <h3 class="text-lg font-semibold text-[#142C4E]">{{ $skill->name }}</h3>
                            @if ($skill->portfolio_url)
                                <a href="{{ $skill->portfolio_url }}" target="_blank" rel="noopener noreferrer"
                                   class="mt-3 inline-flex min-h-[40px] items-center gap-2 text-sm font-semibold text-[#3478F6] hover:underline">
                                    Lihat portofolio atau bukti
                                    <span aria-hidden="true">↗</span>
                                </a>
                            @else
                                <p class="mt-2 text-sm text-[#64748B]">Belum ada tautan portofolio atau bukti.</p>
                            @endif
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>
    </div>
</x-app-layout>
