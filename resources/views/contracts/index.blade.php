<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Manajemen Kontrak Sewa & Penghuni
        </h2>
    </x-slot>

    <div class="py-8" x-data="{
        formatRupiah(val) {
            let numberString = String(val).replace(/[^0-9]/g, '');
            return numberString.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
        },
        formatDecimal(val) {
            let cleaned = String(val).replace(/[^0-9.]/g, '');
            let parts = cleaned.split('.');
            return parts.length > 2 ? parts[0] + '.' + parts.slice(1).join('') : cleaned;
        }
    }">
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

            @can('contract.manage')
                <div class="bg-white p-6 rounded-2xl shadow-xs border border-gray-200/70">
                    <h3 class="text-base font-bold text-gray-800 mb-4">Form Check-In Penghuni Baru</h3>
                    <form action="{{ route('contracts.check-in') }}" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        @csrf
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 mb-1">Nama Lengkap Penghuni <span class="text-rose-500">*</span></label>
                            <input type="text" name="name" required class="block w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500/20 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 mb-1">Email Login <span class="text-rose-500">*</span></label>
                            <input type="email" name="email" required class="block w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500/20 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 mb-1">No. WhatsApp <span class="text-rose-500">*</span></label>
                            <input type="text" inputmode="tel" name="phone" required class="block w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500/20 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 mb-1">NIK KTP <span class="text-rose-500">*</span></label>
                            <input type="text" inputmode="numeric" maxlength="16" name="nik" required class="block w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500/20 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 mb-1">Nama Kontak Darurat <span class="text-rose-500">*</span></label>
                            <input type="text" name="emergency_contact_name" required class="block w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500/20 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 mb-1">No. HP Kontak Darurat <span class="text-rose-500">*</span></label>
                            <input type="text" inputmode="tel" name="emergency_contact_phone" required class="block w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500/20 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 mb-1">Pilih Kamar Kosong <span class="text-rose-500">*</span></label>
                            <x-select name="room_id" :options="$roomSelectOptions" placeholder="-- Pilih Unit Kamar --" :required="true" />
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 mb-1">Tanggal Masuk <span class="text-rose-500">*</span></label>
                            <input type="date" name="start_date" value="{{ now()->toDateString() }}" required class="block w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500/20 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 mb-1">Durasi Sewa <span class="text-rose-500">*</span></label>
                            <x-select name="duration_months" :options="$durationOptions" placeholder="-- Pilih Durasi Sewa --" :required="true" />
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 mb-1">Nominal Deposit <span class="text-rose-500">*</span></label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-500 text-sm">Rp</span>
                                <input
                                    type="text"
                                    inputmode="numeric"
                                    name="deposit_amount"
                                    required
                                    @input="$event.target.value = formatRupiah($event.target.value)"
                                    class="block w-full pl-9 rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500/20 text-sm font-medium"
                                >
                            </div>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 mb-1">Meteran Listrik Awal (kWh) <span class="text-rose-500">*</span></label>
                            <input
                                type="text"
                                inputmode="decimal"
                                name="initial_electricity_meter"
                                required
                                @input="$event.target.value = formatDecimal($event.target.value)"
                                class="block w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500/20 text-sm"
                            >
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 mb-1">Meteran Air Awal (m³) <span class="text-rose-500">*</span></label>
                            <input
                                type="text"
                                inputmode="decimal"
                                name="initial_water_meter"
                                required
                                @input="$event.target.value = formatDecimal($event.target.value)"
                                class="block w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500/20 text-sm"
                            >
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-xs font-semibold text-gray-700 mb-1">Upload Foto KTP (Opsional, Private Storage)</label>
                            <input type="file" name="ktp_file" accept=".jpg,.jpeg,.png,.pdf" class="block w-full text-xs text-gray-600 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                        </div>
                        <div class="flex items-end">
                            <button type="submit" class="w-full py-2.5 px-4 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold rounded-lg shadow-xs transition">
                                Simpan Kontrak Check-In
                            </button>
                        </div>
                    </form>
                </div>
            @endcan

            <div class="bg-white rounded-2xl shadow-xs border border-gray-200/70 overflow-hidden">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-slate-50">
                        <tr>
                            <th class="px-6 py-3.5 text-left text-xs font-bold uppercase tracking-wider text-gray-600">Kode & Kamar</th>
                            <th class="px-6 py-3.5 text-left text-xs font-bold uppercase tracking-wider text-gray-600">Penghuni</th>
                            <th class="px-6 py-3.5 text-left text-xs font-bold uppercase tracking-wider text-gray-600">Periode Kontrak</th>
                            <th class="px-6 py-3.5 text-left text-xs font-bold uppercase tracking-wider text-gray-600">Tarif & Deposit</th>
                            <th class="px-6 py-3.5 text-left text-xs font-bold uppercase tracking-wider text-gray-600">Status</th>
                            <th class="px-6 py-3.5 text-right text-xs font-bold uppercase tracking-wider text-gray-600">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach ($contracts as $contract)
                            <tr class="hover:bg-slate-50/80 transition">
                                <td class="px-6 py-4">
                                    <div class="font-bold text-gray-900">Kamar {{ $contract->room->room_number }}</div>
                                    <div class="text-xs text-gray-500 font-mono">{{ $contract->contract_code }}</div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="font-semibold text-gray-800">{{ $contract->tenant->name }}</div>
                                    <div class="text-xs text-gray-500">{{ $contract->tenant->phone }}</div>
                                    @if ($contract->tenant->tenantProfile?->ktp_path)
                                        <a href="{{ route('tenants.ktp', $contract->tenant->tenantProfile) }}" target="_blank" class="text-xs text-indigo-600 font-semibold hover:underline">Lihat KTP</a>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-xs text-gray-600">
                                    {{ $contract->start_date->format('d M Y') }} s/d {{ $contract->end_date->format('d M Y') }}
                                </td>
                                <td class="px-6 py-4 text-xs">
                                    <div class="font-semibold text-gray-800">Rp {{ number_format($contract->agreed_monthly_price, 0, ',', '.') }}/bln</div>
                                    <div class="text-gray-500">Deposit: Rp {{ number_format($contract->deposit_amount, 0, ',', '.') }}</div>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="px-2.5 py-1 text-[11px] font-bold rounded-full {{ $contract->status === 'active' ? 'bg-emerald-100 text-emerald-800' : 'bg-gray-100 text-gray-600' }} uppercase">
                                        {{ $contract->status }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    @if ($contract->status === 'active')
                                        @can('contract.manage')
                                            <form action="{{ route('contracts.check-out', $contract) }}" method="POST" @submit.prevent="askConfirm($el, 'Kontrak {{ $contract->contract_code }} akan diakhiri dan Kamar {{ $contract->room->room_number }} kembali berstatus kosong.', 'Konfirmasi Check-Out?')">
                                                @csrf
                                                <button type="submit" class="px-3 py-1.5 bg-rose-50 hover:bg-rose-100 text-rose-700 rounded-lg text-xs font-semibold transition">
                                                    Check-Out
                                                </button>
                                            </form>
                                        @endcan
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>