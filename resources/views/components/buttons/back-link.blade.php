@props(['href'])

<a href="{{ $href }}"
   {{ $attributes->merge(['class' => 'inline-flex items-center gap-2 rounded-lg border border-[#E2E8F0] bg-white px-4 py-2.5 text-sm font-medium text-[#142C4E] hover:bg-[#F1F5F9] hover:border-[#3478F6]/40 focus:outline-none focus:ring-2 focus:ring-[#3478F6] focus:ring-offset-2 transition-colors min-h-[44px]']) }}>
    <svg class="h-4 w-4 shrink-0" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M12.5 5l-5 5 5 5" />
    </svg>
    <span>{{ $slot }}</span>
</a>
