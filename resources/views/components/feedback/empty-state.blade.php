@props([
    'title' => 'Belum ada data',
    'description' => 'Data belum tersedia saat ini.',
    'actionLabel' => null,
    'actionUrl' => null,
])

<div class="rounded-xl border border-[#E2E8F0] bg-white p-8 text-center">
    <h2 class="text-lg font-semibold text-[#142C4E]">{{ $title }}</h2>
    <p class="mt-2 text-sm text-[#64748B] max-w-md mx-auto">{{ $description }}</p>

    @if ($actionLabel && $actionUrl)
        <div class="mt-6">
            <a href="{{ $actionUrl }}"
               class="inline-flex items-center justify-center rounded-lg bg-[#3478F6] px-5 py-3 text-sm font-medium text-white hover:bg-blue-600 focus:outline-none focus:ring-2 focus:ring-[#3478F6] focus:ring-offset-2 transition-colors">
                {{ $actionLabel }}
            </a>
        </div>
    @endif
</div>