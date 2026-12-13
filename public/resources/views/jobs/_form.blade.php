@csrf

<div class="space-y-5">
    <div>
        <label for="title" class="block text-sm font-medium text-[#172B4D] mb-1.5">
            Judul Lowongan <span class="text-red-600">*</span>
        </label>
        <input id="title" type="text" name="title"
               value="{{ old('title', $job->title ?? '') }}"
               placeholder="Contoh: Pembuatan Landing Page Responsif"
               class="w-full min-h-[44px] rounded-lg border border-[#E2E8F0] bg-white px-3.5 py-2.5 text-sm text-[#172B4D] placeholder:text-[#94A3B8] focus:border-[#3478F6] focus:outline-none focus:ring-2 focus:ring-[#3478F6]/20"
               required>
        @error('title')
            <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="category" class="block text-sm font-medium text-[#172B4D] mb-1.5">
            Kategori <span class="text-red-600">*</span>
        </label>
        <input id="category" type="text" name="category"
               value="{{ old('category', $job->category ?? '') }}"
               placeholder="Contoh: Web Development, Desain Grafis, Data Entry"
               class="w-full min-h-[44px] rounded-lg border border-[#E2E8F0] bg-white px-3.5 py-2.5 text-sm text-[#172B4D] placeholder:text-[#94A3B8] focus:border-[#3478F6] focus:outline-none focus:ring-2 focus:ring-[#3478F6]/20"
               required>
        @error('category')
            <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
        <div>
            <label for="budget" class="block text-sm font-medium text-[#172B4D] mb-1.5">
                Budget (Rp) <span class="text-red-600">*</span>
            </label>
            <input id="budget" type="number" name="budget" min="0" step="1000"
                   value="{{ old('budget', $job->budget ?? '') }}"
                   placeholder="500000"
                   class="w-full min-h-[44px] rounded-lg border border-[#E2E8F0] bg-white px-3.5 py-2.5 text-sm text-[#172B4D] placeholder:text-[#94A3B8] focus:border-[#3478F6] focus:outline-none focus:ring-2 focus:ring-[#3478F6]/20"
                   required>
            @error('budget')
                <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="deadline" class="block text-sm font-medium text-[#172B4D] mb-1.5">
                Batas Waktu (Deadline) <span class="text-red-600">*</span>
            </label>
            <input id="deadline" type="date" name="deadline"
                   value="{{ old('deadline', isset($job) ? $job->deadline->format('Y-m-d') : '') }}"
                   class="w-full min-h-[44px] rounded-lg border border-[#E2E8F0] bg-white px-3.5 py-2.5 text-sm text-[#172B4D] focus:border-[#3478F6] focus:outline-none focus:ring-2 focus:ring-[#3478F6]/20"
                   required>
            @error('deadline')
                <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div>
        <label for="status" class="block text-sm font-medium text-[#172B4D] mb-1.5">
            Status Lowongan <span class="text-red-600">*</span>
        </label>
        <select id="status" name="status"
                class="w-full min-h-[44px] rounded-lg border border-[#E2E8F0] bg-white px-3.5 py-2.5 text-sm text-[#172B4D] focus:border-[#3478F6] focus:outline-none focus:ring-2 focus:ring-[#3478F6]/20">
            @foreach (['draft' => 'Draf', 'open' => 'Terbuka', 'closed' => 'Ditutup'] as $val => $label)
                <option value="{{ $val }}" @selected(old('status', $job->status ?? 'draft') === $val)>
                    {{ $label }}
                </option>
            @endforeach
        </select>
        @error('status')
            <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="description" class="block text-sm font-medium text-[#172B4D] mb-1.5">
            Deskripsi Pekerjaan <span class="text-red-600">*</span>
        </label>
        <textarea id="description" name="description" rows="5"
                  placeholder="Jelaskan ruang lingkup pekerjaan, ekspektasi hasil, dan kriteria penyelesaian..."
                  class="w-full rounded-lg border border-[#E2E8F0] bg-white px-3.5 py-2.5 text-sm text-[#172B4D] placeholder:text-[#94A3B8] focus:border-[#3478F6] focus:outline-none focus:ring-2 focus:ring-[#3478F6]/20"
                  required>{{ old('description', $job->description ?? '') }}</textarea>
        @error('description')
            <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-3 pt-4 border-t border-[#E2E8F0]">
        <a href="{{ route('jobs.index') }}"
           class="inline-flex items-center justify-center rounded-lg border border-[#E2E8F0] bg-white px-5 py-3 text-sm font-medium text-[#142C4E] hover:bg-[#F1F5F9] min-h-[44px]">
            Batal
        </a>
        <button type="submit"
                class="inline-flex items-center justify-center rounded-lg bg-[#3478F6] px-5 py-3 text-sm font-medium text-white hover:bg-blue-600 focus:outline-none focus:ring-2 focus:ring-[#3478F6] focus:ring-offset-2 min-h-[44px]">
            Simpan Lowongan
        </button>
    </div>
</div>