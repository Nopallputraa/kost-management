<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Pengaturan Tarif Dasar & Properti Kost
        </h2>
    </x-slot>

    @php
        $dueDayOptions = collect(range(1, 30))->map(fn ($d) => [
            'value' => (string) $d,
            'label' => (string) $d,
        ])->values();
    @endphp

    <div class="py-8" x-data="{
        formatRupiah(val) {
            let numberString = String(val).replace(/[^0-9]/g, '');
            return numberString.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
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

            <div class="bg-white p-6 rounded-2xl shadow-xs border border-gray-200/70">
                <form action="{{ route('settings.property.update') }}" method="POST" class="space-y-5">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 mb-1">Nama Properti Kost</label>
                            <input type="text" name="property_name" value="{{ old('property_name', $setting->property_name) }}" required class="block w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500/20 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 mb-1">Tanggal Jatuh Tempo Default</label>
                            <x-select name="default_due_day" :options="$dueDayOptions" :selected="(string) old('default_due_day', $setting->default_due_day)" :required="true" />
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 mb-1">Tarif Listrik per kWh</label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-500 text-sm">Rp</span>
                                <input
                                    type="text"
                                    inputmode="numeric"
                                    name="electricity_rate_per_kwh"
                                    value="{{ old('electricity_rate_per_kwh', number_format((float) $setting->electricity_rate_per_kwh, 0, ',', '.')) }}"
                                    @input="$event.target.value = formatRupiah($event.target.value)"
                                    required
                                    class="block w-full pl-9 rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500/20 text-sm font-medium"
                                >
                            </div>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 mb-1">Tarif Air per m³</label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-500 text-sm">Rp</span>
                                <input
                                    type="text"
                                    inputmode="numeric"
                                    name="water_rate_per_m3"
                                    value="{{ old('water_rate_per_m3', number_format((float) $setting->water_rate_per_m3, 0, ',', '.')) }}"
                                    @input="$event.target.value = formatRupiah($event.target.value)"
                                    required
                                    class="block w-full pl-9 rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500/20 text-sm font-medium"
                                >
                            </div>
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-xs font-semibold text-gray-700 mb-1">Denda Keterlambatan per Hari</label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-500 text-sm">Rp</span>
                                <input
                                    type="text"
                                    inputmode="numeric"
                                    name="late_fee_per_day"
                                    value="{{ old('late_fee_per_day', number_format((float) $setting->late_fee_per_day, 0, ',', '.')) }}"
                                    @input="$event.target.value = formatRupiah($event.target.value)"
                                    required
                                    class="block w-full pl-9 rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500/20 text-sm font-medium"
                                >
                            </div>
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-xs font-semibold text-gray-700 mb-1">Alamat Lengkap Kost</label>
                            <textarea name="property_address" rows="2" class="block w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500/20 text-sm">{{ old('property_address', $setting->property_address) }}</textarea>
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-xs font-semibold text-gray-700 mb-1">Informasi Rekening Tujuan Pembayaran</label>
                            <textarea name="bank_account_info" rows="3" class="block w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500/20 text-sm">{{ old('bank_account_info', $setting->bank_account_info) }}</textarea>
                        </div>
                    </div>

                    <div class="pt-4 border-t border-gray-100 flex justify-end">
                        <button type="submit" class="px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold rounded-lg shadow-xs transition">
                            Simpan Pengaturan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>