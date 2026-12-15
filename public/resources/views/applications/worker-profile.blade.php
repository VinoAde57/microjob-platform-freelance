<x-app-layout :title="'Profil Worker — ' . $job->title . ' — Microjob'">
    <div class="mx-auto max-w-3xl">
        <a href="{{ route('jobs.applicants', $job) }}" class="text-sm font-medium text-[#3478F6] hover:underline">← Kembali ke daftar pelamar</a>

        <header class="mt-5 rounded-2xl border border-[#E2E8F0] bg-white p-6 sm:p-8">
            <p class="text-sm font-semibold text-[#3478F6]">Profil pelamar untuk: {{ $job->title }}</p>
            <h1 class="mt-2 text-2xl font-bold text-[#142C4E] sm:text-3xl">{{ $worker->name }}</h1>
            <p class="mt-2 text-sm text-[#64748B]">Informasi yang ditampilkan terbatas pada nama, keahlian, dan tautan bukti yang dicantumkan worker.</p>
        </header>

        <section class="mt-8" aria-labelledby="worker-skills-heading">
            <h2 id="worker-skills-heading" class="text-xl font-bold text-[#142C4E]">Keahlian Worker</h2>

            @if ($worker->workerSkills->isEmpty())
                <div class="mt-4 rounded-xl border border-dashed border-[#CBD5E1] bg-white p-8 text-center">
                    <p class="font-medium text-[#142C4E]">Worker belum mencantumkan keahlian</p>
                    <p class="mt-1 text-sm text-[#64748B]">Belum ada keahlian yang tersedia untuk ditinjau.</p>
                </div>
            @else
                <ul class="mt-4 space-y-3">
                    @foreach ($worker->workerSkills as $skill)
                        <li class="rounded-xl border border-[#E2E8F0] bg-white p-5">
                            <h3 class="font-semibold text-[#142C4E]">{{ $skill->name }}</h3>
                            @if ($skill->portfolio_url)
                                <a href="{{ $skill->portfolio_url }}" target="_blank" rel="noopener noreferrer"
                                   class="mt-2 inline-flex min-h-[40px] items-center text-sm font-medium text-[#3478F6] hover:underline">
                                    Lihat portofolio atau bukti keahlian ↗
                                </a>
                            @else
                                <p class="mt-2 text-sm text-[#64748B]">Tidak ada tautan bukti untuk keahlian ini.</p>
                            @endif
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>
    </div>
</x-app-layout>
