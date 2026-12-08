<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Dashboard & Peta Okupansi Kamar
            </h2>
            <span class="px-3 py-1 text-xs font-semibold rounded-full bg-indigo-100 text-indigo-800 uppercase">
                Role: {{ auth()->user()->getRoleNames()->first() }}
            </span>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if (session('success'))
                <div class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-lg text-sm">
                    {{ session('success') }}
                </div>
            @endif
            @if (session('error'))
                <div class="p-4 bg-rose-50 border border-rose-200 text-rose-700 rounded-lg text-sm">
                    {{ session('error') }}
                </div>
            @endif

            <!-- Kartu Ringkasan Statistik -->
            <div class="grid grid-cols-2 md:grid-cols-6 gap-4">
                <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100">
                    <p class="text-xs text-gray-500">Total Kamar</p>
                    <p class="text-2xl font-bold text-gray-800 mt-1">{{ $stats['total_rooms'] }}</p>
                </div>
                <div class="bg-emerald-50 p-4 rounded-xl border border-emerald-200">
                    <p class="text-xs text-emerald-700 font-medium">Kosong (Siap Huni)</p>
                    <p class="text-2xl font-bold text-emerald-800 mt-1">{{ $stats['available_rooms'] }}</p>
                </div>
                <div class="bg-blue-50 p-4 rounded-xl border border-blue-200">
                    <p class="text-xs text-blue-700 font-medium">Terisi</p>
                    <p class="text-2xl font-bold text-blue-800 mt-1">{{ $stats['occupied_rooms'] }}</p>
                </div>
                <div class="bg-amber-50 p-4 rounded-xl border border-amber-200">
                    <p class="text-xs text-amber-700 font-medium">Perbaikan</p>
                    <p class="text-2xl font-bold text-amber-800 mt-1">{{ $stats['maintenance_rooms'] }}</p>
                </div>
                <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100">
                    <p class="text-xs text-gray-500">Tagihan Aktif</p>
                    <p class="text-2xl font-bold text-rose-600 mt-1">{{ $stats['unpaid_invoices'] }}</p>
                </div>
                <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100">
                    <p class="text-xs text-gray-500">Komplain Aktif</p>
                    <p class="text-2xl font-bold text-amber-600 mt-1">{{ $stats['open_tickets'] }}</p>
                </div>
            </div>

            <!-- Visual Grid Peta Kamar -->
            <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-800">Peta Status Unit Kamar</h3>
                        <p class="text-sm text-gray-500">Pantau ketersediaan kamar dan ubah status perbaikan secara cepat.</p>
                    </div>
                    <div class="flex items-center gap-4 text-xs font-medium">
                        <span class="flex items-center gap-1.5"><span class="w-3 h-3 rounded-full bg-emerald-500"></span> Kosong</span>
                        <span class="flex items-center gap-1.5"><span class="w-3 h-3 rounded-full bg-blue-500"></span> Terisi</span>
                        <span class="flex items-center gap-1.5"><span class="w-3 h-3 rounded-full bg-amber-500"></span> Perbaikan</span>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                    @foreach ($rooms as $room)
                        @php
                            $cardStyle = match($room->status) {
                                'available' => 'border-emerald-300 bg-emerald-50/40',
                                'occupied' => 'border-blue-300 bg-blue-50/40',
                                'maintenance' => 'border-amber-300 bg-amber-50/40',
                            };
                            $badgeStyle = match($room->status) {
                                'available' => 'bg-emerald-100 text-emerald-800',
                                'occupied' => 'bg-blue-100 text-blue-800',
                                'maintenance' => 'bg-amber-100 text-amber-800',
                            };
                            $statusLabel = match($room->status) {
                                'available' => 'Kosong',
                                'occupied' => 'Terisi',
                                'maintenance' => 'Perbaikan',
                            };
                        @endphp

                        <div class="border-2 {{ $cardStyle }} rounded-xl p-4 flex flex-col justify-between">
                            <div>
                                <div class="flex items-center justify-between">
                                    <span class="text-lg font-bold text-gray-900">Kamar {{ $room->room_number }}</span>
                                    <span class="px-2.5 py-0.5 text-xs font-semibold rounded-full {{ $badgeStyle }}">
                                        {{ $statusLabel }}
                                    </span>
                                </div>
                                <p class="text-xs text-gray-500 mt-0.5">Lantai {{ $room->floor }} &bull; {{ $room->type }}</p>
                                <p class="text-sm font-semibold text-gray-800 mt-2">
                                    Rp {{ number_format($room->monthly_price, 0, ',', '.') }} <span class="text-xs font-normal text-gray-500">/bulan</span>
                                </p>

                                @if ($room->status === 'occupied' && $room->activeContract)
                                    <div class="mt-3 p-2.5 bg-white rounded-lg border border-blue-100 text-xs">
                                        <p class="text-gray-500">Penghuni Aktif:</p>
                                        <p class="font-semibold text-gray-800">{{ $room->activeContract->tenant->name }}</p>
                                        <p class="text-gray-500 mt-0.5">Kontrak s/d {{ $room->activeContract->end_date->format('d M Y') }}</p>
                                    </div>
                                @elseif ($room->notes)
                                    <p class="mt-2 text-xs text-amber-700 bg-amber-100/70 p-2 rounded">Catatan: {{ $room->notes }}</p>
                                @endif
                            </div>

                            @can('room.status_update')
                                @if ($room->status !== 'occupied')
                                    <form action="{{ route('rooms.update-status', $room) }}" method="POST" class="mt-4 pt-3 border-t border-gray-200/70">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="{{ $room->status === 'available' ? 'maintenance' : 'available' }}">
                                        <button type="submit" class="w-full py-1.5 px-3 text-xs font-medium rounded-lg border border-gray-300 bg-white hover:bg-gray-50 text-gray-700 transition">
                                            {{ $room->status === 'available' ? 'Tandai Sedang Perbaikan' : 'Selesai Perbaikan (Set Kosong)' }}
                                        </button>
                                    </form>
                                @endif
                            @endcan
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</x-app-layout>