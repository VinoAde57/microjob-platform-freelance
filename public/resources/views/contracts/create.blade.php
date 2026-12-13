<x-app-layout :title="'Buat Kontrak — Microjob'">
    <div class="mb-6">
        <x-buttons.back-link :href="route('jobs.applicants', $job)">Kembali ke Daftar Pelamar</x-buttons.back-link>
    </div>

    <h1 class="text-2xl sm:text-3xl font-bold text-[#142C4E]">Buat Kontrak</h1>
    <p class="mt-1 mb-6 text-sm text-[#64748B]">
        Dengan <span class="font-semibold text-[#172B4D]">{{ $application->user->name }}</span>
        untuk lowongan <span class="font-semibold text-[#172B4D]">{{ $job->title }}</span>.
    </p>

    <div class="mb-6 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-800">
        Setelah kontrak dibuat, semua lamaran lain untuk lowongan ini otomatis ditolak dan lowongan ditutup.
    </div>

    <form action="{{ route('contracts.store', $application) }}" method="POST"
          class="rounded-xl border border-[#E2E8F0] bg-white p-6 space-y-6 max-w-3xl"
          onsubmit="return confirm('Buat kontrak dan tolak semua lamaran lain?')">
        @csrf

        <div>
            <label for="title" class="block text-sm font-medium text-[#142C4E] mb-1">Judul Kontrak</label>
            <input id="title" name="title" type="text" required maxlength="255" value="{{ old('title', $job->title) }}"
                   class="w-full rounded-lg border border-[#E2E8F0] px-4 py-2.5 text-sm min-h-[44px] focus:outline-none focus:ring-2 focus:ring-[#3478F6]">
        </div>

        <div>
            <label for="scope" class="block text-sm font-medium text-[#142C4E] mb-1">Lingkup Pekerjaan</label>
            <textarea id="scope" name="scope" rows="6" required maxlength="5000"
                      class="w-full rounded-lg border border-[#E2E8F0] px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#3478F6]">{{ old('scope', $job->description) }}</textarea>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
            <div>
                <label for="amount" class="block text-sm font-medium text-[#142C4E] mb-1">Nilai Kontrak (Rp)</label>
                <input id="amount" name="amount" type="number" required min="1" value="{{ old('amount', (int) $job->budget) }}"
                       class="w-full rounded-lg border border-[#E2E8F0] px-4 py-2.5 text-sm min-h-[44px] focus:outline-none focus:ring-2 focus:ring-[#3478F6]">
            </div>
            <div>
                <label for="deadline" class="block text-sm font-medium text-[#142C4E] mb-1">Tenggat Penyelesaian</label>
                <input id="deadline" name="deadline" type="date" required min="{{ now()->toDateString() }}"
                       value="{{ old('deadline', $job->deadline->isPast() ? now()->toDateString() : $job->deadline->toDateString()) }}"
                       class="w-full rounded-lg border border-[#E2E8F0] px-4 py-2.5 text-sm min-h-[44px] focus:outline-none focus:ring-2 focus:ring-[#3478F6]">
            </div>
        </div>

        <button type="submit"
                class="inline-flex items-center justify-center rounded-lg bg-[#3478F6] px-5 py-3 text-sm font-medium text-white hover:bg-blue-600 focus:outline-none focus:ring-2 focus:ring-[#3478F6] focus:ring-offset-2 min-h-[44px]">
            Buat Kontrak
        </button>
    </form>
</x-app-layout>