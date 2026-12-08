<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Tagihan Sewa & Verifikasi Pembayaran
            </h2>

            @can('invoice.generate')
                <form action="{{ route('invoices.generate') }}" method="POST" class="flex items-center gap-2">
                    @csrf
                    <button type="submit" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold rounded-lg shadow-sm">
                        Generate Tagihan & Hitung Denda Bulan Ini
                    </button>
                </form>
            @endcan
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if (session('success'))
                <div class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-lg text-sm">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="p-4 bg-rose-50 border border-rose-200 text-rose-700 rounded-lg text-sm">{{ session('error') }}</div>
            @endif

            @if ($setting?->bank_account_info)
                <div class="p-4 bg-blue-50 border border-blue-200 rounded-xl text-xs text-blue-900">
                    <span class="font-bold uppercase block mb-1">Informasi Rekening Pembayaran Kost:</span>
                    <pre class="font-sans whitespace-pre-line">{{ $setting->bank_account_info }}</pre>
                </div>
            @endif

            <div class="space-y-4">
                @forelse ($invoices as $invoice)
                    @php
                        $badgeColor = match($invoice->status) {
                            'paid' => 'bg-emerald-100 text-emerald-800',
                            'pending' => 'bg-amber-100 text-amber-800',
                            'overdue', 'rejected' => 'bg-rose-100 text-rose-800',
                            default => 'bg-gray-100 text-gray-800',
                        };
                    @endphp
                    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                        <div class="flex flex-wrap items-start justify-between gap-4 border-b border-gray-100 pb-4">
                            <div>
                                <div class="flex items-center gap-2">
                                    <span class="font-mono font-bold text-gray-900">{{ $invoice->invoice_number }}</span>
                                    <span class="px-2.5 py-0.5 text-xs font-semibold rounded-full uppercase {{ $badgeColor }}">
                                        {{ $invoice->status }}
                                    </span>
                                </div>
                                <p class="text-sm text-gray-600 mt-1">
                                    Kamar <strong>{{ $invoice->contract->room->room_number }}</strong> &bull; {{ $invoice->contract->tenant->name }}
                                </p>
                                <p class="text-xs text-gray-400">Jatuh Tempo: {{ $invoice->due_date->format('d M Y') }}</p>
                            </div>
                            <div class="text-right">
                                <p class="text-xs text-gray-500">Total Tagihan</p>
                                <p class="text-xl font-bold text-gray-900">Rp {{ number_format($invoice->total_amount, 0, ',', '.') }}</p>
                                @if ($invoice->late_fee_amount > 0)
                                    <p class="text-xs text-rose-600 font-medium">Termasuk Denda: Rp {{ number_format($invoice->late_fee_amount, 0, ',', '.') }}</p>
                                @endif
                            </div>
                        </div>

                        <!-- Rincian Item -->
                        <div class="py-3 text-xs text-gray-600 space-y-1">
                            @foreach ($invoice->items as $item)
                                <div class="flex justify-between">
                                    <span>{{ $item->description }}</span>
                                    <span class="font-medium text-gray-800">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
                                </div>
                            @endforeach
                        </div>

                        <!-- Form Upload Bukti Bayar (Sisi Penghuni - Nominal Fix Sesuai Tagihan) -->
                        @if ($invoice->status !== 'paid' && $invoice->contract->tenant_id === auth()->id())
                            @can('payment.upload')
                                <form action="{{ route('invoices.upload-proof', $invoice) }}" method="POST" enctype="multipart/form-data" class="mt-4 pt-4 border-t border-gray-100 grid grid-cols-1 md:grid-cols-4 gap-3 items-end">
                                    @csrf
                                    <div>
                                        <label class="block text-xs font-medium text-gray-700">Tanggal Transfer</label>
                                        <input type="date" name="transfer_date" value="{{ now()->toDateString() }}" required class="mt-1 block w-full rounded-lg border-gray-300 text-xs">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-medium text-gray-700">Nominal Ditransfer</label>
                                        <input
                                            type="text"
                                            value="Rp {{ number_format($invoice->total_amount, 0, ',', '.') }}"
                                            readonly
                                            class="mt-1 block w-full rounded-lg border-gray-200 bg-gray-100 text-gray-700 font-semibold text-xs cursor-not-allowed select-none focus:ring-0 focus:border-gray-200"
                                        >
                                    </div>
                                    <div>
                                        <label class="block text-xs font-medium text-gray-700">Bukti Transfer (JPG/PNG/PDF)</label>
                                        <input type="file" name="proof_file" accept=".jpg,.jpeg,.png,.pdf" required class="mt-1 block w-full text-xs">
                                    </div>
                                    <button type="submit" class="py-2 px-4 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold rounded-lg">
                                        Kirim Bukti Pembayaran
                                    </button>
                                </form>
                            @endcan
                        @endif

                        <!-- Riwayat Bukti Pembayaran & Tombol Verifikasi Owner/Penjaga -->
                        @if ($invoice->paymentProofs->isNotEmpty())
                            <div class="mt-4 pt-4 border-t border-gray-100 space-y-2">
                                <p class="text-xs font-semibold text-gray-700">Riwayat Bukti Transfer:</p>
                                @foreach ($invoice->paymentProofs as $proof)
                                    <div class="flex flex-wrap items-center justify-between gap-3 p-3 bg-gray-50 rounded-lg text-xs">
                                        <div>
                                            <span class="font-medium">Transfer Tgl {{ $proof->transfer_date->format('d M Y') }}</span> &bull;
                                            <span>Rp {{ number_format($proof->amount_paid, 0, ',', '.') }}</span> &bull;
                                            <a href="{{ route('payment-proofs.file', $proof) }}" target="_blank" class="text-indigo-600 font-semibold hover:underline">Lihat File Bukti</a>
                                            @if ($proof->rejection_note)
                                                <p class="text-rose-600 mt-1">Alasan Penolakan: {{ $proof->rejection_note }}</p>
                                            @endif
                                        </div>

                                        @if ($proof->status === 'pending')
                                            @can('payment.verify')
                                                <div class="flex items-center gap-2">
                                                    <form action="{{ route('payment-proofs.verify', $proof) }}" method="POST">
                                                        @csrf
                                                        <input type="hidden" name="decision" value="approved">
                                                        <button type="submit" class="px-3 py-1.5 bg-emerald-600 text-white rounded font-medium hover:bg-emerald-700">
                                                            Terima (Lunas)
                                                        </button>
                                                    </form>
                                                    <form action="{{ route('payment-proofs.verify', $proof) }}" method="POST" class="flex items-center gap-1">
                                                        @csrf
                                                        <input type="hidden" name="decision" value="rejected">
                                                        <input type="text" name="rejection_note" placeholder="Alasan tolak..." required class="rounded border-gray-300 text-xs py-1 px-2 w-36">
                                                        <button type="submit" class="px-3 py-1.5 bg-rose-600 text-white rounded font-medium hover:bg-rose-700">
                                                            Tolak
                                                        </button>
                                                    </form>
                                                </div>
                                            @endcan
                                        @else
                                            <span class="uppercase font-semibold {{ $proof->status === 'approved' ? 'text-emerald-700' : 'text-rose-700' }}">
                                                {{ $proof->status }}
                                            </span>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                @empty
                    <div class="bg-white p-8 rounded-xl text-center text-sm text-gray-500 border border-gray-100">
                        Belum ada tagihan yang diterbitkan.
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>