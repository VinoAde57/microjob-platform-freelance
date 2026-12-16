<x-app-layout>
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="mb-6">
            <x-buttons.back-link :href="route('contracts.show', $contract)" label="Kembali ke Detail Kontrak" />
        </div>

        <x-feedback.alerts />

        <div class="bg-white border border-gray-200 rounded-2xl shadow-sm overflow-hidden">
            <div class="p-6 sm:p-8 border-b border-gray-200 flex items-start justify-between gap-4">
                <div>
                    <p class="text-xs font-medium text-gray-500 mb-1">
                        PEMBAYARAN QRIS (SANDBOX) &bull; KONTRAK #{{ str_pad($contract->id, 5, '0', STR_PAD_LEFT) }}
                    </p>
                    <h1 class="text-2xl font-bold text-gray-900">
                        {{ $contract->jobListing->title ?? 'Pembayaran Kontrak' }}
                    </h1>
                </div>

                @php
                    $payStatus = $payment->status ?? 'pending';
                @endphp
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold
                    {{ $payStatus === 'paid' ? 'bg-emerald-100 text-emerald-800' : ($payStatus === 'pending' ? 'bg-amber-100 text-amber-800' : 'bg-red-100 text-red-800') }}">
                    {{ strtoupper($payStatus) }}
                </span>
            </div>

            <div class="p-6 sm:p-8 space-y-6">
                @if(! $payment)
                    <div class="p-4 rounded-xl bg-gray-50 border border-gray-200 text-sm text-gray-700">
                        Belum ada transaksi QRIS untuk kontrak ini.
                    </div>
                @else
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                        <div class="p-4 rounded-xl bg-gray-50 border border-gray-100">
                            <span class="text-xs text-gray-500 block">Order ID</span>
                            <span class="font-semibold text-gray-900 mt-0.5 block break-all">{{ $payment->order_id }}</span>
                        </div>
                        <div class="p-4 rounded-xl bg-gray-50 border border-gray-100">
                            <span class="text-xs text-gray-500 block">Nominal Pembayaran</span>
                            <span class="text-lg font-bold text-gray-900 mt-0.5 block">
                                Rp {{ number_format((float) $payment->amount, 0, ',', '.') }}
                            </span>
                        </div>
                        <div class="p-4 rounded-xl bg-gray-50 border border-gray-100">
                            <span class="text-xs text-gray-500 block">Batas Waktu Pembayaran</span>
                            <span class="font-semibold text-gray-900 mt-0.5 block">
                                {{ $payment->expires_at ? $payment->expires_at->format('d M Y, H:i') : '-' }}
                            </span>
                        </div>
                        <div class="p-4 rounded-xl bg-gray-50 border border-gray-100">
                            <span class="text-xs text-gray-500 block">Waktu Lunas</span>
                            <span class="font-semibold text-gray-900 mt-0.5 block">
                                {{ $payment->paid_at ? $payment->paid_at->format('d M Y, H:i') : 'Belum lunas' }}
                            </span>
                        </div>
                    </div>

                    @if($payment->status === 'paid')
                        <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-sm text-emerald-800 font-medium">
                            Pembayaran QRIS telah berhasil dikonfirmasi. Status kontrak kini PAID.
                        </div>
                    @elseif($payment->status === 'pending')
                        <div class="p-6 rounded-xl bg-gray-50 border border-gray-200 flex flex-col items-center text-center space-y-4">
                            @if(! empty($payment->qr_url))
                                <img src="{{ $payment->qr_url }}" alt="Kode QRIS" class="w-56 h-56 object-contain bg-white p-3 rounded-xl border border-gray-200">
                            @endif

                            @if(! empty($payment->qr_string))
                                <div class="w-full text-left">
                                    <span class="text-xs font-medium text-gray-500 block mb-1">QR String (Uji Coba)</span>
                                    <code class="block text-xs bg-white p-3 rounded-lg border border-gray-200 break-all text-gray-800">{{ $payment->qr_string }}</code>
                                </div>
                            @endif

                            <p class="text-xs text-gray-600 max-w-md">
                                Gunakan aplikasi/simulator Midtrans Sandbox untuk melakukan pembayaran QRIS, lalu klik tombol di bawah untuk memperbarui status transaksi.
                            </p>
                        </div>
                    @endif

                    <div class="flex flex-wrap items-center justify-end gap-3 pt-2">
                        @if($payment->status !== 'paid')
                            <form action="{{ route('contracts.qris.check', $contract) }}" method="POST">
                                @csrf
                                <button type="submit"
                                        class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold rounded-lg shadow-sm transition">
                                    Cek Status Pembayaran
                                </button>
                            </form>
                        @endif

                        @if($isOwner && in_array($payment->status, ['expired', 'failed'], true))
                            <form action="{{ route('contracts.qris.create', $contract) }}" method="POST">
                                @csrf
                                <button type="submit"
                                        class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold rounded-lg shadow-sm transition">
                                    Buat Kode QRIS Baru
                                </button>
                            </form>
                        @endif
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>