<x-app-layout :title="'Pasang Lowongan Baru — Microjob'">
    <div class="max-w-3xl mx-auto rounded-xl border border-[#E2E8F0] bg-white p-6">
        <h1 class="text-2xl font-bold text-[#142C4E] mb-1">Pasang Lowongan Baru</h1>
        <p class="text-sm text-[#64748B] mb-6">Lengkapi detail pekerjaan di bawah ini.</p>

        <form action="{{ route('jobs.store') }}" method="POST">
            @include('jobs._form')
        </form>
    </div>
</x-app-layout>