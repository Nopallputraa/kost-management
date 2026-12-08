<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    Catat Meteran Listrik & Air
                </h2>
                <p class="text-xs text-gray-500 mt-0.5">
                    Cukup masukkan angka yang tertera di meteran kamar saat ini. Pemakaian dan estimasi tagihan dihitung otomatis.
                </p>
            </div>
            <div class="flex items-center gap-3 text-xs bg-indigo-50 border border-indigo-100 px-3.5 py-2 rounded-xl text-indigo-900">
                <span>Tarif Listrik: <strong>Rp {{ number_format($setting->electricity_rate_per_kwh, 0, ',', '.') }}/kWh</strong></span>
                <span class="text-indigo-300">|</span>
                <span>Tarif Air: <strong>Rp {{ number_format($setting->water_rate_per_m3, 0, ',', '.') }}/m³</strong></span>
            </div>
        </div>
    </x-slot>

    @php
        $monthOptions = [];
        foreach (range(1, 12) as $m) {
            $monthOptions[] = [
                'value' => (string) $m,
                'label' => \Carbon\Carbon::create()->month($m)->translatedFormat('F'),
            ];
        }

        $yearOptions = [];
        foreach (range(now()->year - 1, now()->year + 2) as $y) {
            $yearOptions[] = [
                'value' => (string) $y,
                'label' => (string) $y,
            ];
        }
    @endphp

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if ($errors->any())
                <div class="p-4 bg-rose-50 border border-rose-200 text-rose-700 rounded-xl text-xs">
                    <ul class="list-disc ps-5 space-y-0.5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Bar Pilih Periode -->
            <div class="bg-white p-5 rounded-2xl shadow-xs border border-gray-200/70 flex flex-wrap items-center justify-between gap-4">
                <form method="GET" action="{{ route('meters.index') }}" class="flex flex-wrap items-end gap-3">
                    <div class="w-44">
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Periode Bulan</label>
                        <x-select name="month" :options="$monthOptions" :selected="(string) $month" />
                    </div>
                    <div class="w-28">
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Tahun</label>
                        <x-select name="year" :options="$yearOptions" :selected="(string) $year" />
                    </div>
                    <button type="submit" class="px-4 py-2 bg-gray-800 hover:bg-gray-900 text-white text-xs font-semibold rounded-lg transition">
                        Tampilkan Periode
                    </button>
                </form>

                <div class="text-xs text-gray-500">
                    Total Kamar Terisi: <strong class="text-gray-800">{{ $activeContracts->count() }} Kamar</strong>
                </div>
            </div>

            <!-- Form Pencatatan Per Kamar -->
            <form method="POST" action="{{ route('meters.store-bulk') }}" class="space-y-4">
                @csrf
                <input type="hidden" name="month" value="{{ $month }}">
                <input type="hidden" name="year" value="{{ $year }}">

                @forelse ($activeContracts as $contract)
                    @php
                        $initCurrElec = $contract->current_reading?->curr_electricity ?? $contract->default_prev_elec;
                        $initCurrWater = $contract->current_reading?->curr_water ?? $contract->default_prev_water;
                    @endphp
                    <div
                        x-data="{
                            prevElec: {{ (float) $contract->default_prev_elec }},
                            currElec: '{{ (float) $initCurrElec }}',
                            prevWater: {{ (float) $contract->default_prev_water }},
                            currWater: '{{ (float) $initCurrWater }}',
                            elecRate: {{ (float) $setting->electricity_rate_per_kwh }},
                            waterRate: {{ (float) $setting->water_rate_per_m3 }},
                            cleanDecimal(val) {
                                let cleaned = String(val).replace(/[^0-9.]/g, '');
                                let parts = cleaned.split('.');
                                return parts.length > 2 ? parts[0] + '.' + parts.slice(1).join('') : cleaned;
                            },
                            get elecUsed() {
                                let diff = (parseFloat(this.currElec) || 0) - this.prevElec;
                                return Math.round(diff * 100) / 100;
                            },
                            get waterUsed() {
                                let diff = (parseFloat(this.currWater) || 0) - this.prevWater;
                                return Math.round(diff * 100) / 100;
                            },
                            get totalUtilityCost() {
                                let e = this.elecUsed > 0 ? this.elecUsed * this.elecRate : 0;
                                let w = this.waterUsed > 0 ? this.waterUsed * this.waterRate : 0;
                                return Math.round(e + w);
                            },
                            formatRp(num) {
                                return 'Rp ' + Number(num).toLocaleString('id-ID');
                            }
                        }"
                        class="bg-white p-6 rounded-2xl shadow-xs border border-gray-200/70 space-y-4"
                    >
                        <div class="flex flex-wrap items-center justify-between gap-2 pb-3 border-b border-gray-100">
                            <div class="flex items-center gap-3">
                                <span class="px-3 py-1 bg-indigo-600 text-white font-bold text-xs rounded-lg">
                                    Kamar {{ $contract->room->room_number }}
                                </span>
                                <div>
                                    <p class="font-bold text-gray-800 text-sm">{{ $contract->tenant->name }}</p>
                                    <p class="text-xs text-gray-400">Sewa Kamar: Rp {{ number_format($contract->agreed_monthly_price, 0, ',', '.') }}/bulan</p>
                                </div>
                            </div>

                            @if ($contract->is_recorded)
                                <span class="px-3 py-1 text-xs font-semibold rounded-full bg-emerald-100 text-emerald-800">
                                    ✓ Sudah Dicatat Bulan Ini
                                </span>
                            @else
                                <span class="px-3 py-1 text-xs font-semibold rounded-full bg-amber-100 text-amber-800">
                                    • Belum Dicatat
                                </span>
                            @endif
                        </div>

                        <input type="hidden" name="readings[{{ $contract->id }}][prev_electricity]" :value="prevElec">
                        <input type="hidden" name="readings[{{ $contract->id }}][prev_water]" :value="prevWater">

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <div class="p-4 rounded-xl bg-amber-50/40 border border-amber-200/70 space-y-3">
                                <div class="flex items-center justify-between">
                                    <span class="text-xs font-bold uppercase tracking-wide text-amber-900">Meteran Listrik (kWh)</span>
                                    <span class="text-xs text-gray-500">Bulan Lalu: <strong class="text-gray-800" x-text="prevElec + ' kWh'"></strong></span>
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-gray-700 mb-1">Angka Meteran Listrik Sekarang</label>
                                    <input
                                        type="text"
                                        inputmode="decimal"
                                        name="readings[{{ $contract->id }}][curr_electricity]"
                                        x-model="currElec"
                                        @input="currElec = cleanDecimal($event.target.value)"
                                        required
                                        class="block w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500/20 text-sm font-semibold text-gray-900"
                                    >
                                </div>
                                <div class="flex items-center justify-between text-xs pt-1">
                                    <template x-if="elecUsed < 0">
                                        <span class="text-rose-600 font-semibold">Angka tidak boleh lebih kecil dari bulan lalu</span>
                                    </template>
                                    <template x-if="elecUsed >= 0">
                                        <span class="text-gray-600">Pemakaian: <strong class="text-gray-900" x-text="elecUsed + ' kWh'"></strong></span>
                                    </template>
                                    <span class="font-semibold text-amber-900" x-show="elecUsed >= 0" x-text="formatRp(elecUsed * elecRate)"></span>
                                </div>
                            </div>

                            <div class="p-4 rounded-xl bg-sky-50/40 border border-sky-200/70 space-y-3">
                                <div class="flex items-center justify-between">
                                    <span class="text-xs font-bold uppercase tracking-wide text-sky-900">Meteran Air (m³)</span>
                                    <span class="text-xs text-gray-500">Bulan Lalu: <strong class="text-gray-800" x-text="prevWater + ' m³'"></strong></span>
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-gray-700 mb-1">Angka Meteran Air Sekarang</label>
                                    <input
                                        type="text"
                                        inputmode="decimal"
                                        name="readings[{{ $contract->id }}][curr_water]"
                                        x-model="currWater"
                                        @input="currWater = cleanDecimal($event.target.value)"
                                        required
                                        class="block w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500/20 text-sm font-semibold text-gray-900"
                                    >
                                </div>
                                <div class="flex items-center justify-between text-xs pt-1">
                                    <template x-if="waterUsed < 0">
                                        <span class="text-rose-600 font-semibold">Angka tidak boleh lebih kecil dari bulan lalu</span>
                                    </template>
                                    <template x-if="waterUsed >= 0">
                                        <span class="text-gray-600">Pemakaian: <strong class="text-gray-900" x-text="waterUsed + ' m³'"></strong></span>
                                    </template>
                                    <span class="font-semibold text-sky-900" x-show="waterUsed >= 0" x-text="formatRp(waterUsed * waterRate)"></span>
                                </div>
                            </div>
                        </div>

                        <div class="flex items-center justify-between bg-slate-50 px-4 py-2.5 rounded-xl text-xs border border-gray-100">
                            <span class="text-gray-600">Estimasi Tambahan Biaya Listrik + Air Bulan Ini:</span>
                            <span class="text-sm font-bold text-indigo-700" x-text="formatRp(totalUtilityCost)"></span>
                        </div>
                    </div>
                @empty
                    <div class="bg-white p-8 rounded-2xl text-center text-sm text-gray-500 border border-gray-200/70">
                        Belum ada kamar berstatus terisi pada periode ini.
                    </div>
                @endforelse

                @if ($activeContracts->isNotEmpty())
                    <div class="flex flex-wrap items-center justify-end gap-3 pt-2">
                        <button type="submit" name="generate_invoice" value="0" class="px-5 py-2.5 bg-white border border-gray-300 hover:bg-gray-50 text-gray-800 text-xs font-semibold rounded-lg shadow-xs transition">
                            Simpan Catatan Meteran
                        </button>

                        @can('invoice.generate')
                            <button type="submit" name="generate_invoice" value="1" class="px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold rounded-lg shadow-xs transition">
                                Simpan & Terbitkan Tagihan Bulan Ini
                            </button>
                        @endcan
                    </div>
                @endif
            </form>
        </div>
    </div>
</x-app-layout>