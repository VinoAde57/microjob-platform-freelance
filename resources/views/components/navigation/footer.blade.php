<footer class="mt-auto border-t border-[#E2E8F0] bg-white py-8">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col items-start gap-6 text-sm text-[#64748B] md:flex-row md:items-center md:justify-between">
            <div class="flex items-center gap-3">
                <span class="flex h-8 w-8 items-center justify-center rounded-md bg-[#142C4E] text-white">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect width="20" height="14" x="2" y="7" rx="2" ry="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/></svg>
                </span>
                <div>
                    <p class="text-base font-semibold text-[#142C4E]">Microjob</p>
                    <p>Platform pekerjaan digital untuk mahasiswa dan UMKM.</p>
                </div>
            </div>
            <div class="flex flex-wrap gap-x-6 gap-y-3">
                <a href="{{ route('jobs.index') }}" class="hover:text-[#142C4E]">Cari Pekerjaan</a>
                <a href="{{ route('home') }}#cara-kerja" class="hover:text-[#142C4E]">Cara Kerja</a>
                <a href="#" class="hover:text-[#142C4E]">Masuk</a>
            </div>
        </div>
        <p class="mt-6 border-t border-[#E2E8F0] pt-4 text-xs text-[#64748B]">&copy; 2026 Microjob</p>
    </div>
</footer>
