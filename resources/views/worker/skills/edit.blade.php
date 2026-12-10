<x-app-layout title="Edit Keahlian — Microjob">
    <div class="mx-auto max-w-2xl">
        <a href="{{ route('worker.skills.index') }}" class="text-sm font-medium text-[#3478F6] hover:underline">← Kembali ke Keahlian Saya</a>

        <div class="mb-6 mt-5">
            <h1 class="text-2xl font-bold text-[#142C4E] sm:text-3xl">Edit Keahlian</h1>
            <p class="mt-2 text-sm text-[#64748B]">Perbarui nama keahlian jika detailnya berubah atau tidak lagi relevan.</p>
        </div>

        <form action="{{ route('worker.skills.update', $skill) }}" method="POST" class="rounded-xl border border-[#E2E8F0] bg-white p-5 sm:p-6">
            @csrf
            @method('PATCH')
            <label for="name" class="block text-sm font-semibold text-[#142C4E]">Nama keahlian</label>
            <p id="name-help" class="mt-1 text-sm text-[#64748B]">Gunakan 2–50 karakter. Keahlian duplikat tidak dapat disimpan.</p>
            <input id="name" name="name" type="text" value="{{ old('name', $skill->name) }}" required minlength="2" maxlength="50"
                   aria-describedby="name-help @error('name') name-error @enderror"
                   class="mt-4 min-h-[44px] w-full rounded-lg border border-[#CBD5E1] px-4 text-base text-[#172B4D] focus:border-[#3478F6] focus:outline-none focus:ring-2 focus:ring-[#3478F6]/20">
            @error('name')
                <p id="name-error" role="alert" class="mt-2 text-sm text-red-700">{{ $message }}</p>
            @enderror
            <div class="mt-5">
                <label for="portfolio_url" class="block text-sm font-semibold text-[#142C4E]">Tautan portofolio atau bukti (opsional)</label>
                <p id="portfolio-url-help" class="mt-1 text-sm text-[#64748B]">Gunakan URL lengkap yang diawali http:// atau https://. Kosongkan untuk menghapus tautan.</p>
                <input id="portfolio_url" name="portfolio_url" type="url" value="{{ old('portfolio_url', $skill->portfolio_url) }}" maxlength="2048"
                       aria-describedby="portfolio-url-help @error('portfolio_url') portfolio-url-error @enderror"
                       placeholder="https://contoh.com/portofolio"
                       class="mt-2 min-h-[44px] w-full rounded-lg border border-[#CBD5E1] px-4 text-base text-[#172B4D] focus:border-[#3478F6] focus:outline-none focus:ring-2 focus:ring-[#3478F6]/20">
                @error('portfolio_url')
                    <p id="portfolio-url-error" role="alert" class="mt-2 text-sm text-red-700">{{ $message }}</p>
                @enderror
            </div>
            <div class="mt-5 flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
                <a href="{{ route('worker.skills.index') }}" class="inline-flex min-h-[44px] items-center justify-center rounded-lg border border-[#CBD5E1] px-5 text-sm font-semibold text-[#142C4E] hover:bg-[#F1F5F9]">Batal</a>
                <button type="submit" class="inline-flex min-h-[44px] items-center justify-center rounded-lg bg-[#3478F6] px-5 text-sm font-semibold text-white hover:bg-[#2A66DB] focus:outline-none focus:ring-2 focus:ring-[#3478F6] focus:ring-offset-2">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</x-app-layout>
