<x-app-layout :title="$contract->title . ' — Kontrak — Microjob'">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 rounded-xl border border-[#E2E8F0] bg-white p-6">
            <span class="inline-flex rounded-full border border-[#3478F6]/20 bg-[#3478F6]/10 px-3 py-1 text-xs font-medium text-[#3478F6]">Kontrak Berjalan</span>
            <h1 class="mt-4 text-2xl sm:text-3xl font-bold text-[#142C4E]">{{ $contract->title }}</h1>
            <h2 class="mt-6 mb-2 text-base font-semibold text-[#142C4E]">Lingkup Pekerjaan</h2>
            <div class="text-sm sm:text-base text-[#172B4D] leading-relaxed whitespace-pre-line">{{ $contract->scope }}</div>
        </div>

        <aside class="rounded-xl border border-[#E2E8F0] bg-white p-6 h-fit">
            <h2 class="text-base font-semibold text-[#142C4E] mb-4">Ringkasan</h2>
            <dl class="space-y-4 text-sm">
                <div class="flex justify-between gap-2"><dt class="text-[#64748B]">Nilai</dt><dd class="font-semibold">Rp {{ number_format($contract->amount, 0, ',', '.') }}</dd></div>
                <div class="flex justify-between gap-2"><dt class="text-[#64748B]">Tenggat</dt><dd class="font-medium">{{ $contract->deadline->format('d M Y') }}</dd></div>
                <div class="flex justify-between gap-2"><dt class="text-[#64748B]">Pemilik</dt><dd class="font-medium">{{ $contract->owner->name }}</dd></div>
                <div class="flex justify-between gap-2"><dt class="text-[#64748B]">Worker</dt><dd class="font-medium">{{ $contract->worker->name }}</dd></div>
            </dl>
        </aside>
    </div>
</x-app-layout>