<x-app-layout>
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="mb-6">
            <x-buttons.back-link :href="route('contracts.index')" label="Kembali ke Daftar Pekerjaan Aktif" />
        </div>

        <x-feedback.alerts />

        <div class="bg-white border border-gray-200 rounded-2xl shadow-sm overflow-hidden">
            {{-- Header Kontrak --}}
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
                    {{ $contract->status === 'active' ? 'bg-amber-100 text-amber-800' : ($contract->status === 'completed' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-700') }}">
                    {{ strtoupper($contract->status) }}
                </span>
            </div>

            {{-- Pihak Terkait --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 divide-y sm:divide-y-0 sm:divide-x divide-gray-200 border-b border-gray-200 bg-gray-50/50">
                <div class="p-6">
                    <span class="text-xs font-semibold uppercase tracking-wider text-gray-400">Pemberi Kerja (Klien)</span>
                    <p class="text-base font-semibold text-gray-900 mt-1">{{ $contract->client->name ?? '-' }}</p>
                    <p class="text-sm text-gray-600">{{ $contract->client->phone ?? $contract->client->email ?? '-' }}</p>
                </div>

                <div class="p-6">
                    <span class="text-xs font-semibold uppercase tracking-wider text-gray-400">Pelaksana (Pekerja)</span>
                    <p class="text-base font-semibold text-gray-900 mt-1">{{ $contract->worker->name ?? '-' }}</p>
                    <p class="text-sm text-gray-600">{{ $contract->worker->phone ?? $contract->worker->email ?? '-' }}</p>
                </div>
            </div>

            {{-- Informasi Utama Kontrak --}}
            <div class="p-6 sm:p-8 space-y-6">
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div class="p-4 rounded-xl bg-gray-50 border border-gray-100">
                        <span class="text-xs text-gray-500 block">Nilai Kontrak</span>
                        <span class="text-lg font-bold text-gray-900 mt-0.5 block">
                            Rp {{ number_format($contract->agreed_rate ?? $contract->jobListing->budget ?? 0, 0, ',', '.') }}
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

                <div>
                    <h2 class="text-sm font-semibold text-gray-900 uppercase tracking-wider mb-2">
                        Ketentuan & Ruang Lingkup Pekerjaan
                    </h2>
                    <div class="text-sm text-gray-700 leading-relaxed bg-gray-50 p-4 rounded-xl border border-gray-100">
                        {!! nl2br(e($contract->terms ?? $contract->jobListing->description ?? 'Tidak ada rincian tambahan.')) !!}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>