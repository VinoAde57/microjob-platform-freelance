<x-app-layout :title="'Edit Lowongan — Microjob'">
    <div class="max-w-3xl mx-auto rounded-xl border border-[#E2E8F0] bg-white p-6">
        <h1 class="text-2xl font-bold text-[#142C4E] mb-1">Edit Lowongan</h1>
        <p class="text-sm text-[#64748B] mb-6">Perbarui informasi lowongan yang telah dibuat.</p>

        <form action="{{ route('jobs.update', $job) }}" method="POST">
            @method('PUT')
            @include('jobs._form')
        </form>
    </div>
</x-app-layout>