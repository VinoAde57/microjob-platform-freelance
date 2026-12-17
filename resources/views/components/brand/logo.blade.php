@props(['size' => 'md'])

@php
    $iconClass = $size === 'sm' ? 'h-7 w-8' : 'h-8 w-9';
    $textClass = $size === 'sm' ? 'text-lg' : 'text-xl';
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-2.5']) }}>
    <svg class="{{ $iconClass }} shrink-0" viewBox="0 0 40 36" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
        <path d="M14 9V6.5C14 5.12 15.12 4 16.5 4H23.5C24.88 4 26 5.12 26 6.5V9" stroke="#2563EB" stroke-width="3.2" stroke-linecap="round"/>
        <rect x="3" y="9" width="34" height="24" rx="5.5" fill="#142C4E"/>
        <path d="M10.5 33V17.5L20 24.5L29.5 17.5V33" stroke="#FFFFFF" stroke-width="3.8" stroke-linecap="round" stroke-linejoin="round"/>
    </svg>
    <span class="{{ $textClass }} font-bold tracking-tight text-[#142C4E]">Microjob</span>
</span>
