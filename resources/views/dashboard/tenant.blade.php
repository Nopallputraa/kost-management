<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Portal Penghuni Kost
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                <h3 class="text-lg font-semibold text-gray-800">Halo, {{ $user->name }}</h3>

                @if ($activeContract)
                    <div class="mt-4 grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div class="p-4 rounded-lg bg-indigo-50 border border-indigo-100">
                            <p class="text-xs text-indigo-600 font-medium">Unit Kamar Anda</p>
                            <p class="text-2xl font-bold text-indigo-900 mt-1">{{ $activeContract->room->room_number }}</p>
                            <p class="text-xs text-indigo-700 mt-1">{{ $activeContract->room->type }} (Lantai {{ $activeContract->room->floor }})</p>
                        </div>
                        <div class="p-4 rounded-lg bg-gray-50 border border-gray-200">
                            <p class="text-xs text-gray-500">Masa Berlaku Kontrak</p>
                            <p class="text-sm font-semibold text-gray-800 mt-1">
                                {{ $activeContract->start_date->format('d M Y') }} - {{ $activeContract->end_date->format('d M Y') }}
                            </p>
                            <p class="text-xs text-gray-500 mt-1">Kode: {{ $activeContract->contract_code }}</p>
                        </div>
                        <div class="p-4 rounded-lg bg-emerald-50 border border-emerald-100">
                            <p class="text-xs text-emerald-700">Deposit Tersimpan</p>
                            <p class="text-xl font-bold text-emerald-900 mt-1">
                                Rp {{ number_format($activeContract->deposit_amount, 0, ',', '.') }}
                            </p>
                        </div>
                    </div>
                @else
                    <p class="mt-2 text-sm text-gray-500">Anda belum memiliki kontrak kamar aktif saat ini.</p>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>