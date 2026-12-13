<x-app-layout>
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Pekerjaan Aktif</h1>
                <p class="text-sm text-gray-600 mt-1">
                    Daftar kontrak pekerjaan yang sedang berjalan maupun yang telah selesai.
                </p>
            </div>

            <div class="inline-flex rounded-lg bg-gray-100 p-1 text-sm">
                <a href="{{ route('contracts.index', ['status' => 'active']) }}"
                   class="px-3 py-1.5 rounded-md font-medium {{ $status === 'active' ? 'bg-white text-gray-900 shadow-sm' : 'text-gray-600 hover:text-gray-900' }}">
                    Aktif
                </a>
                <a href="{{ route('contracts.index', ['status' => 'approved']) }}"
                    class="px-3 py-1.5 rounded-md font-medium {{ $status === 'approved' ? 'bg-white text-gray-900 shadow-sm' : 'text-gray-600 hover:text-gray-900' }}">
                    Selesai
                </a>
                <a href="{{ route('contracts.index', ['status' => 'all']) }}"
                   class="px-3 py-1.5 rounded-md font-medium {{ $status === 'all' ? 'bg-white text-gray-900 shadow-sm' : 'text-gray-600 hover:text-gray-900' }}">
                    Semua
                </a>
            </div>
        </div>

        <x-feedback.alerts />

        @if($contracts->isEmpty())
            <x-feedback.empty-state
                title="Belum ada pekerjaan aktif"
                description="Kontrak pekerjaan aktif akan tampil di sini setelah lamaran disetujui."
            />
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @foreach($contracts as $contract)
                    @php
                        $isOwner = (int) $contract->owner_id === (int) auth()->id();
                        $partner = $isOwner ? $contract->worker : $contract->owner;
                    @endphp

                    <div class="bg-white border border-gray-200 rounded-xl p-6 shadow-sm hover:shadow-md transition flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between gap-2 mb-3">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $isOwner ? 'bg-indigo-50 text-indigo-700' : 'bg-emerald-50 text-emerald-700' }}">
                                    {{ $isOwner ? 'Pemberi Kerja' : 'Pekerja' }}
                                </span>

                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold
                                    {{ $contract->status === 'active'
                                        ? 'bg-amber-100 text-amber-800'
                                        : ($contract->status === 'approved'
                                            ? 'bg-green-100 text-green-800'
                                            : 'bg-gray-100 text-gray-700') }}">
                                    {{ strtoupper($contract->status) }}
                                </span>
                            </div>

                            <h2 class="text-lg font-semibold text-gray-900 line-clamp-1">
                                {{ $contract->jobListing->title ?? 'Kontrak #' . $contract->id }}
                            </h2>

                            <p class="text-sm text-gray-600 mt-1">
                                {{ $isOwner ? 'Pekerja:' : 'Pemberi Kerja:' }}
                                <span class="font-medium text-gray-800">{{ $partner->name ?? '-' }}</span>
                            </p>

                            <div class="grid grid-cols-2 gap-4 mt-4 pt-4 border-t border-gray-100 text-sm">
                                <div>
                                    <span class="text-gray-500 block text-xs">Nilai Kontrak</span>
                                    <span class="font-semibold text-gray-900">
                                        Rp {{ number_format($contract->amount ?? 0, 0, ',', '.') }}
                                    </span>
                                </div>
                                <div>
                                    <span class="text-gray-500 block text-xs">Batas Waktu</span>
                                    <span class="font-medium text-gray-900">
                                        {{ $contract->deadline ? \Carbon\Carbon::parse($contract->deadline)->format('d M Y') : 'Fleksibel' }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div class="mt-6 pt-4 border-t border-gray-100 flex items-center justify-between">
                            <span class="text-xs text-gray-400">
                                Dibuat {{ $contract->created_at->format('d M Y') }}
                            </span>
                            <a href="{{ route('contracts.show', $contract) }}"
                                class="inline-flex items-center gap-1 text-sm font-semibold text-indigo-600 hover:text-indigo-800">
                                Detail Kontrak &rarr;
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-6">
                {{ $contracts->withQueryString()->links() }}
            </div>
        @endif
    </div>
</x-app-layout>