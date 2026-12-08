<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Laporan Keuangan Operasional Kost
            </h2>
            <button type="button" onclick="window.print()" class="px-4 py-2 bg-gray-800 hover:bg-gray-900 text-white text-xs font-semibold rounded-lg shadow-xs transition">
                Cetak / Simpan PDF
            </button>
        </div>
    </x-slot>

    @php
        $monthOptions = collect(range(1, 12))->map(fn ($m) => [
            'value' => (string) $m,
            'label' => \Carbon\Carbon::create()->month($m)->translatedFormat('F'),
        ])->values();

        $yearOptions = collect(range(now()->year - 1, now()->year + 2))->map(fn ($y) => [
            'value' => (string) $y,
            'label' => (string) $y,
        ])->values();
    @endphp

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <!-- Filter Periode -->
            <div class="bg-white p-5 rounded-2xl shadow-xs border border-gray-200/70">
                <form method="GET" action="{{ route('reports.financial') }}" class="flex flex-wrap items-end gap-4">
                    <div class="w-44">
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Bulan Laporan</label>
                        <x-select name="month" :options="$monthOptions" :selected="(string) $month" />
                    </div>
                    <div class="w-28">
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Tahun</label>
                        <x-select name="year" :options="$yearOptions" :selected="(string) $year" />
                    </div>
                    <button type="submit" class="px-5 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold rounded-lg shadow-xs transition">
                        Tampilkan Laporan
                    </button>
                </form>
            </div>

            <!-- Kartu Ringkasan Laba Rugi -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                <div class="bg-emerald-50/80 p-6 rounded-2xl border border-emerald-200">
                    <p class="text-xs font-bold uppercase text-emerald-700">Total Pemasukan (Tagihan Lunas)</p>
                    <p class="text-2xl font-bold text-emerald-900 mt-2">Rp {{ number_format($totalIncome, 0, ',', '.') }}</p>
                    <div class="mt-3 pt-3 border-t border-emerald-200/70 text-xs text-emerald-800 space-y-1">
                        <div class="flex justify-between"><span>Sewa Kamar:</span><span>Rp {{ number_format($rentIncome, 0, ',', '.') }}</span></div>
                        <div class="flex justify-between"><span>Listrik & Air:</span><span>Rp {{ number_format($electricityIncome + $waterIncome, 0, ',', '.') }}</span></div>
                        <div class="flex justify-between"><span>Denda Terlambat:</span><span>Rp {{ number_format($lateFeeIncome, 0, ',', '.') }}</span></div>
                    </div>
                </div>

                <div class="bg-rose-50/80 p-6 rounded-2xl border border-rose-200">
                    <p class="text-xs font-bold uppercase text-rose-700">Total Pengeluaran Perbaikan</p>
                    <p class="text-2xl font-bold text-rose-900 mt-2">Rp {{ number_format($totalExpense, 0, ',', '.') }}</p>
                    <p class="text-xs text-rose-700 mt-3">{{ $repairTickets->count() }} transaksi perbaikan fasilitas tercatat pada periode ini.</p>
                </div>

                <div class="bg-indigo-50/80 p-6 rounded-2xl border border-indigo-200">
                    <p class="text-xs font-bold uppercase text-indigo-700">Pendapatan Bersih (Net Profit)</p>
                    <p class="text-2xl font-bold {{ $netProfit >= 0 ? 'text-indigo-900' : 'text-rose-700' }} mt-2">
                        Rp {{ number_format($netProfit, 0, ',', '.') }}
                    </p>
                    <p class="text-xs text-indigo-700 mt-3">Selisih pemasukan lunas dikurangi biaya operasional perbaikan.</p>
                </div>
            </div>

            <!-- Tabel Rincian Pemasukan -->
            <div class="bg-white rounded-2xl shadow-xs border border-gray-200/70 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100">
                    <h3 class="text-sm font-bold text-gray-800">Rincian Pemasukan Tagihan Lunas</h3>
                </div>
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-slate-50">
                        <tr>
                            <th class="px-6 py-3.5 text-left text-xs font-bold uppercase tracking-wider text-gray-600">No. Invoice</th>
                            <th class="px-6 py-3.5 text-left text-xs font-bold uppercase tracking-wider text-gray-600">Kamar & Penghuni</th>
                            <th class="px-6 py-3.5 text-left text-xs font-bold uppercase tracking-wider text-gray-600">Tanggal Lunas</th>
                            <th class="px-6 py-3.5 text-right text-xs font-bold uppercase tracking-wider text-gray-600">Nominal Dibayar</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($paidInvoices as $inv)
                            <tr class="hover:bg-slate-50/80 transition">
                                <td class="px-6 py-3.5 font-mono text-xs font-bold text-gray-800">{{ $inv->invoice_number }}</td>
                                <td class="px-6 py-3.5">Kamar {{ $inv->contract->room->room_number }} - {{ $inv->contract->tenant->name }}</td>
                                <td class="px-6 py-3.5 text-xs text-gray-500">{{ $inv->paid_at?->format('d M Y H:i') ?? '-' }}</td>
                                <td class="px-6 py-3.5 text-right font-semibold text-emerald-700">Rp {{ number_format($inv->total_amount, 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-6 text-center text-gray-500 text-xs">Belum ada pemasukan tagihan lunas pada periode ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>