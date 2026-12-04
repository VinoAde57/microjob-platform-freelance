@props(['status'])

@php
    $styles = match($status) {
        'accepted'  => 'bg-[#16A078]/10 text-[#16A078] border-[#16A078]/20',
        'pending'   => 'bg-amber-50 text-amber-700 border-amber-200',
        'rejected'  => 'bg-red-50 text-red-700 border-red-200',
        'withdrawn' => 'bg-slate-100 text-[#64748B] border-[#E2E8F0]',
        default     => 'bg-slate-100 text-[#64748B] border-[#E2E8F0]',
    };

    $labels = match($status) {
        'accepted'  => 'Diterima',
        'pending'   => 'Menunggu',
        'rejected'  => 'Ditolak',
        'withdrawn' => 'Ditarik',
        default     => ucfirst($status),
    };
@endphp

<span class="inline-flex items-center rounded-full border px-3 py-1 text-xs font-medium {{ $styles }}">
    {{ $labels }}
</span>
