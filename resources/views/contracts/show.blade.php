<x-app-layout>
    {{-- [CARI: VARIABEL & HAK AKSES] Menentukan siapa owner, siapa worker, dan status hasil/revisi --}}
    @php
        $currentUserId = auth()->id();
        $ownerId = $contract->owner_id ?? $contract->jobListing?->user_id;
        $workerId = $contract->worker_id ?? $contract->application?->user_id;

        $isOwner = (int) $currentUserId === (int) $ownerId;
        $isWorker = (int) $currentUserId === (int) $workerId;

        $hasDeliverable = ! empty($contract->deliverable_file_path)
            || ! empty($contract->deliverable_url)
            || ! empty($contract->deliverable_notes);

        $isRevisionRequested = $contract->review_status === 'revision_requested';
    @endphp

    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        {{-- [CARI: TOMBOL KEMBALI] Kembali ke halaman daftar pekerjaan aktif --}}
        <div class="mb-6">
            <x-buttons.back-link :href="route('contracts.index')" label="Kembali ke Daftar Pekerjaan Aktif" />
        </div>

        {{-- [CARI: ALERT PESAN] Menampilkan pesan sukses atau error --}}
        <x-feedback.alerts />

        <div class="bg-white border border-gray-200 rounded-2xl shadow-sm overflow-hidden">
            {{-- [CARI: HEADER KONTRAK] Nomor kontrak, tanggal, judul, dan status kontrak --}}
            <div class="p-6 sm:p-8 border-b border-gray-200 flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4">
                <div>
                    <p class="text-xs font-medium text-gray-500 mb-1">
                        KONTRAK #{{ str_pad($contract->id, 5, '0', STR_PAD_LEFT) }} &bull; {{ $contract->created_at->format('d M Y') }}
                    </p>
                    <h1 class="text-2xl font-bold text-gray-900">
                        {{ $contract->jobListing->title ?? 'Detail Kontrak Pekerjaan' }}
                    </h1>
                </div>

                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold
                    {{ $contract->status === 'active' ? 'bg-amber-100 text-amber-800' : ($contract->status === 'approved' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-700') }}">
                    {{ strtoupper($contract->status) }}
                </span>
            </div>

            {{-- [CARI: PIHAK TERKAIT] Informasi pemberi kerja (klien) dan pekerja --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 divide-y sm:divide-y-0 sm:divide-x divide-gray-200 border-b border-gray-200 bg-gray-50/50">
                <div class="p-6">
                    <span class="text-xs font-semibold uppercase tracking-wider text-gray-400">Pemberi Kerja (Klien)</span>
                    <p class="text-base font-semibold text-gray-900 mt-1">{{ $contract->owner->name ?? '-' }}</p>
                    <p class="text-sm text-gray-600">{{ $contract->owner->phone ?? $contract->owner->email ?? '-' }}</p>
                </div>

                <div class="p-6">
                    <span class="text-xs font-semibold uppercase tracking-wider text-gray-400">Pelaksana (Pekerja)</span>
                    <p class="text-base font-semibold text-gray-900 mt-1">{{ $contract->worker->name ?? '-' }}</p>
                    <p class="text-sm text-gray-600">{{ $contract->worker->phone ?? $contract->worker->email ?? '-' }}</p>
                </div>
            </div>

            {{-- [CARI: ISI UTAMA KONTRAK] Seluruh isi detail, hasil, dan form berada di dalam container ini --}}
            <div class="p-6 sm:p-8 space-y-6">
                {{-- [CARI: RINGKASAN KONTRAK] Nilai kontrak, tanggal mulai, dan tenggat waktu --}}
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div class="p-4 rounded-xl bg-gray-50 border border-gray-100">
                        <span class="text-xs text-gray-500 block">Nilai Kontrak</span>
                        <span class="text-lg font-bold text-gray-900 mt-0.5 block">
                            Rp {{ number_format($contract->amount ?? 0, 0, ',', '.') }}
                        </span>
                    </div>

                    <div class="p-4 rounded-xl bg-gray-50 border border-gray-100">
                        <span class="text-xs text-gray-500 block">Tanggal Mulai</span>
                        <span class="text-base font-semibold text-gray-900 mt-0.5 block">
                            {{ $contract->started_at ? \Carbon\Carbon::parse($contract->started_at)->format('d M Y') : $contract->created_at->format('d M Y') }}
                        </span>
                    </div>

                    <div class="p-4 rounded-xl bg-gray-50 border border-gray-100">
                        <span class="text-xs text-gray-500 block">Tenggat Waktu</span>
                        <span class="text-base font-semibold text-gray-900 mt-0.5 block">
                            {{ $contract->deadline ? \Carbon\Carbon::parse($contract->deadline)->format('d M Y') : 'Fleksibel' }}
                        </span>
                    </div>
                </div>

                {{-- [CARI: KETENTUAN KONTRAK] Deskripsi / ruang lingkup pekerjaan --}}
                <div>
                    <h2 class="text-sm font-semibold text-gray-900 uppercase tracking-wider mb-2">
                        Ketentuan &amp; Ruang Lingkup Pekerjaan
                    </h2>
                    <div class="text-sm text-gray-700 leading-relaxed bg-gray-50 p-4 rounded-xl border border-gray-100">
                        {!! nl2br(e($contract->terms ?? $contract->jobListing->description ?? 'Tidak ada rincian tambahan.')) !!}
                    </div>
                </div>

                {{-- [CARI: HASIL DISERAHKAN] Tampilan file, tautan, dan catatan hasil kerja dari worker --}}
                <div class="pt-4 border-t border-gray-200">
                    <div class="flex items-center justify-between mb-3">
                        <h2 class="text-sm font-semibold text-gray-900 uppercase tracking-wider">
                            Hasil Pekerjaan Diserahkan
                        </h2>
                        @if($contract->submitted_at)
                            <span class="text-xs text-gray-500">
                                Dikirim {{ \Carbon\Carbon::parse($contract->submitted_at)->format('d M Y, H:i') }}
                            </span>
                        @endif
                    </div>

                    @if(! $hasDeliverable)
                        <p class="text-sm text-gray-500 bg-gray-50 p-4 rounded-xl border border-gray-100">
                            Belum ada hasil pekerjaan yang diserahkan.
                        </p>
                    @else
                        <div class="space-y-3 bg-emerald-50/40 p-4 rounded-xl border border-emerald-100 text-sm">
                            @if(! empty($contract->deliverable_file_path))
                                <div>
                                    <span class="text-xs font-medium text-gray-500 block">File Hasil Pekerjaan</span>
                                    <a href="{{ asset('storage/' . $contract->deliverable_file_path) }}" target="_blank" rel="noopener"
                                       class="font-semibold text-indigo-600 hover:underline">
                                        {{ $contract->deliverable_file_name ?? basename($contract->deliverable_file_path) }}
                                    </a>
                                </div>
                            @endif

                            @if(! empty($contract->deliverable_url))
                                <div>
                                    <span class="text-xs font-medium text-gray-500 block">Tautan Hasil Pekerjaan</span>
                                    <a href="{{ $contract->deliverable_url }}" target="_blank" rel="noopener"
                                       class="font-semibold text-indigo-600 hover:underline break-all">
                                        {{ $contract->deliverable_url }}
                                    </a>
                                </div>
                            @endif

                            @if(! empty($contract->deliverable_notes))
                                <div>
                                    <span class="text-xs font-medium text-gray-500 block">Catatan Pekerja</span>
                                    <p class="text-gray-800 mt-0.5">{!! nl2br(e($contract->deliverable_notes)) !!}</p>
                                </div>
                            @endif
                        </div>
                    @endif
                </div>

                {{-- [CARI: STATUS REVIEW] Menampilkan keputusan owner (disetujui / minta revisi / menunggu review) --}}
                @if(! empty($contract->review_status))
                    <div class="pt-4 border-t border-gray-200">
                        <div class="flex items-center justify-between mb-2">
                            <h2 class="text-sm font-semibold text-gray-900 uppercase tracking-wider">
                                Hasil Pemeriksaan Owner
                            </h2>
                            @if($contract->reviewed_at)
                                <span class="text-xs text-gray-500">
                                    Diperiksa {{ \Carbon\Carbon::parse($contract->reviewed_at)->format('d M Y, H:i') }}
                                </span>
                            @endif
                        </div>

                        @if($contract->review_status === 'approved')
                            <div class="p-4 rounded-xl bg-green-50 border border-green-200 text-sm text-green-800 space-y-3">
                                <p class="font-medium">Hasil pekerjaan telah disetujui oleh owner.</p>

                        @if($contract->status === \App\Models\Contract::STATUS_PAID)
                             <div class="flex flex-wrap items-center justify-between gap-3 pt-2 border-t border-green-200">
                                <span class="text-xs font-semibold text-emerald-900">
                                Pembayaran QRIS lunas{{ $contract->paid_at ? ' pada ' . $contract->paid_at->format('d M Y, H:i') : '' }}.
                             </span>
                                <a href="{{ route('contracts.qris.show', $contract) }}"
                                class="px-3.5 py-2 bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-semibold rounded-lg">
                                Lihat Bukti / Status QRIS
                              </a>
                             </div>
                        @elseif($isOwner)
                             <div class="flex flex-wrap items-center justify-end gap-3 pt-2 border-t border-green-200">
                        @if($contract->status === \App\Models\Contract::STATUS_AWAITING_PAYMENT)
                              <a href="{{ route('contracts.qris.show', $contract) }}"
                              class="px-4 py-2 bg-white hover:bg-gray-50 text-gray-800 border border-gray-300 text-xs font-semibold rounded-lg">
                              Buka Halaman QRIS
                             </a>
                        @endif

                            <form action="{{ route('contracts.qris.create', $contract) }}" method="POST">
                         @csrf
                            <button type="submit"
                            class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold rounded-lg shadow-sm transition">
                            {{ $contract->status === \App\Models\Contract::STATUS_AWAITING_PAYMENT ? 'Lihat / Buat Ulang QRIS' : 'Bayar dengan QRIS (Rp ' . number_format($contract->amount ?? 0, 0, ',', '.') . ')' }}
                         </button>
                      </form>
                    </div>
                 @endif
             </div>
                        @elseif($contract->review_status === 'revision_requested')
                            <div class="p-4 rounded-xl bg-amber-50 border border-amber-200 text-sm space-y-1">
                                <p class="font-semibold text-amber-900">Owner meminta revisi hasil pekerjaan:</p>
                                <p class="text-amber-800">{!! nl2br(e($contract->revision_notes)) !!}</p>
                            </div>
                        @elseif($contract->review_status === 'pending_review')
                            <div class="p-4 rounded-xl bg-blue-50 border border-blue-200 text-sm text-blue-800">
                                Hasil revisi telah dikirim ulang dan sedang menunggu pemeriksaan owner.
                            </div>
                        @endif
                    </div>
                @endif

                {{-- [CARI: FORM WORKER] Form kirim hasil atau kirim ulang hasil revisi oleh worker --}}
                @if($isWorker && ($contract->status ?? 'active') !== 'approved' && $contract->review_status !== 'approved')
                    <div class="pt-4 border-t border-gray-200">
                        <div class="flex items-center justify-between mb-3">
                            <h2 class="text-sm font-semibold text-gray-900 uppercase tracking-wider">
                                @if($isRevisionRequested)
                                    Perbaiki &amp; Kirim Ulang Hasil Revisi
                                @elseif($hasDeliverable)
                                    Perbarui Hasil Pekerjaan
                                @else
                                    Kirim Hasil Pekerjaan
                                @endif
                            </h2>
                        </div>

                        @error('deliverable')
                            <div class="mb-3 p-3 rounded-lg bg-red-50 border border-red-200 text-sm text-red-700">
                                {{ $message }}
                            </div>
                        @enderror

                        <form action="{{ $isRevisionRequested ? route('contracts.deliverables.resubmit', $contract) : route('contracts.deliverables.store', $contract) }}"
                              method="POST"
                              enctype="multipart/form-data"
                              class="space-y-4">
                            @csrf
                            @if($isRevisionRequested)
                                @method('PUT')
                            @endif

                            <div>
                                <label for="deliverable_file" class="block text-sm font-medium text-gray-700 mb-1">
                                    {{ $isRevisionRequested ? 'Unggah File Hasil Revisi (Opsional, menggantikan file lama)' : 'Unggah File (Opsional, maks. 20 MB)' }}
                                </label>
                                <input type="file" id="deliverable_file" name="deliverable_file"
                                       class="block w-full text-sm text-gray-700 border border-gray-300 rounded-lg p-2 bg-white">
                                @if(! empty($contract->deliverable_file_name))
                                    <p class="text-xs text-gray-500 mt-1">
                                        File saat ini: <span class="font-medium">{{ $contract->deliverable_file_name }}</span>
                                    </p>
                                @endif
                                @error('deliverable_file')
                                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="deliverable_url" class="block text-sm font-medium text-gray-700 mb-1">
                                    Tautan / Link Hasil (Opsional)
                                </label>
                                <input type="url" id="deliverable_url" name="deliverable_url"
                                       value="{{ old('deliverable_url', $contract->deliverable_url) }}"
                                       placeholder="https://..."
                                       class="block w-full text-sm border border-gray-300 rounded-lg px-3 py-2">
                                @error('deliverable_url')
                                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="deliverable_notes" class="block text-sm font-medium text-gray-700 mb-1">
                                    {{ $isRevisionRequested ? 'Catatan Perbaikan / Ringkasan Revisi' : 'Catatan Penyerahan (Opsional)' }}
                                </label>
                                <textarea id="deliverable_notes" name="deliverable_notes" rows="3"
                                          placeholder="{{ $isRevisionRequested ? 'Jelaskan perbaikan yang sudah Anda lakukan sesuai permintaan owner...' : 'Tuliskan ringkasan hasil pekerjaan...' }}"
                                          class="block w-full text-sm border border-gray-300 rounded-lg px-3 py-2">{{ old('deliverable_notes', $contract->deliverable_notes) }}</textarea>
                                @error('deliverable_notes')
                                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="flex justify-end">
                                <button type="submit"
                                        class="px-4 py-2 {{ $isRevisionRequested ? 'bg-amber-600 hover:bg-amber-700' : 'bg-indigo-600 hover:bg-indigo-700' }} text-white text-sm font-semibold rounded-lg shadow-sm transition">
                                    {{ $isRevisionRequested ? 'Kirim Ulang Hasil Revisi' : 'Kirim Hasil Pekerjaan' }}
                                </button>
                            </div>
                        </form>
                    </div>
                @endif

                {{-- [CARI: FORM REVIEW OWNER] Form setujui hasil atau minta revisi oleh owner --}}
                @if($isOwner && $hasDeliverable && ($contract->status ?? 'active') !== 'approved')
                    <div class="pt-4 border-t border-gray-200">
                        <h2 class="text-sm font-semibold text-gray-900 uppercase tracking-wider mb-3">
                            Review Hasil Pekerjaan
                        </h2>

                        <form action="{{ route('contracts.deliverables.review', $contract) }}" method="POST" class="space-y-4">
                            @csrf
                            @method('PATCH')

                            <div>
                                <label for="revision_notes" class="block text-sm font-medium text-gray-700 mb-1">
                                    Catatan Revisi (Wajib jika meminta revisi)
                                </label>
                                <textarea id="revision_notes" name="revision_notes" rows="3"
                                          placeholder="Tuliskan bagian mana yang perlu direvisi oleh pekerja..."
                                          class="block w-full text-sm border border-gray-300 rounded-lg px-3 py-2">{{ old('revision_notes', $contract->revision_notes) }}</textarea>
                                @error('revision_notes')
                                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="flex flex-wrap items-center justify-end gap-3">
                                <button type="submit" name="decision" value="revise"
                                        class="px-4 py-2 bg-amber-500 hover:bg-amber-600 text-white text-sm font-semibold rounded-lg shadow-sm transition">
                                    Minta Revisi
                                </button>

                                <button type="submit" name="decision" value="approve"
                                        onclick="return confirm('Setujui hasil pekerjaan ini dan selesaikan kontrak?');"
                                        class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold rounded-lg shadow-sm transition">
                                    Setujui Hasil
                                </button>
                            </div>
                        </form>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>