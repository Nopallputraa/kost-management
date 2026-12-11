<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Tiket Komplain & Perbaikan Fasilitas
        </h2>
    </x-slot>

    @php
        $urgencyOptions = [
            ['value' => 'low', 'label' => 'Tidak Mendesak'],
            ['value' => 'medium', 'label' => 'Segera'],
            ['value' => 'high', 'label' => 'Darurat'],
        ];
        $statusOptions = [
            ['value' => 'open', 'label' => 'Menunggu'],
            ['value' => 'in_progress', 'label' => 'Dikerjakan'],
            ['value' => 'resolved', 'label' => 'Selesai'],
        ];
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

            @can('ticket.create')
                @if ($activeContract)
                    <div class="bg-white p-6 rounded-2xl shadow-xs border border-gray-200/70">
                        <h3 class="text-base font-bold text-gray-800 mb-4">
                            Buat Laporan Kerusakan (Kamar {{ $activeContract->room->room_number }})
                        </h3>
                        <form action="{{ route('tickets.store') }}" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            @csrf
                            <div>
                                <label class="block text-xs font-semibold text-gray-700 mb-1">Judul Kerusakan <span class="text-rose-500">*</span></label>
                                <input type="text" name="title" required class="block w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500/20 text-sm">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-gray-700 mb-1">Tingkat Urgensi <span class="text-rose-500">*</span></label>
                                <x-select name="priority" :options="$urgencyOptions" placeholder="-- Pilih Urgensi --" :required="true" />
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-gray-700 mb-1">Foto Kondisi Kerusakan (Opsional)</label>
                                <input type="file" name="photo_before" accept=".jpg,.jpeg,.png" class="block w-full text-xs text-gray-600 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                            </div>
                            <div class="md:col-span-3">
                                <label class="block text-xs font-semibold text-gray-700 mb-1">Deskripsi Detail Kendala <span class="text-rose-500">*</span></label>
                                <textarea name="description" rows="2" required class="block w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500/20 text-sm"></textarea>
                            </div>
                            <div class="md:col-span-3 flex justify-end">
                                <button type="submit" class="px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold rounded-lg shadow-xs transition">
                                    Kirim Laporan Kerusakan
                                </button>
                            </div>
                        </form>
                    </div>
                @endif
            @endcan

            <!-- Daftar Tiket -->
            <div class="space-y-4">
                @forelse ($tickets as $ticket)
                    @php
                        $statusBadge = match($ticket->status) {
                            'resolved' => 'bg-emerald-100 text-emerald-800',
                            'in_progress' => 'bg-blue-100 text-blue-800',
                            default => 'bg-amber-100 text-amber-800',
                        };
                        $statusLabel = match($ticket->status) {
                            'resolved' => 'Selesai',
                            'in_progress' => 'Dikerjakan',
                            default => 'Menunggu',
                        };
                        $priorityBadge = match($ticket->priority) {
                            'high' => 'bg-rose-100 text-rose-800',
                            'medium' => 'bg-amber-100 text-amber-800',
                            default => 'bg-gray-100 text-gray-700',
                        };
                        $priorityLabel = match($ticket->priority) {
                            'high' => 'Darurat',
                            'medium' => 'Segera',
                            default => 'Tidak Mendesak',
                        };
                    @endphp
                    <div class="bg-white p-6 rounded-2xl shadow-xs border border-gray-200/70 space-y-4">
                        <div class="flex flex-wrap items-start justify-between gap-4 border-b border-gray-100 pb-3">
                            <div>
                                <div class="flex items-center gap-2">
                                    <span class="font-mono text-xs font-bold text-gray-500">{{ $ticket->ticket_code }}</span>
                                    <span class="px-2.5 py-0.5 text-[10px] font-bold uppercase rounded-md {{ $priorityBadge }}">
                                        Prioritas: {{ $priorityLabel }}
                                    </span>
                                    <span class="px-2.5 py-0.5 text-[11px] font-bold uppercase rounded-full {{ $statusBadge }}">
                                        {{ $statusLabel }}
                                    </span>
                                </div>
                                <h4 class="text-base font-bold text-gray-900 mt-1.5">{{ $ticket->title }}</h4>
                                <p class="text-xs text-gray-500">
                                    Kamar <strong>{{ $ticket->room->room_number }}</strong> &bull; Pelapor: {{ $ticket->reporter->name }} &bull; {{ $ticket->created_at->format('d M Y H:i') }}
                                </p>
                            </div>

                            @if ($ticket->repair_cost > 0)
                                <div class="text-right">
                                    <p class="text-xs text-gray-500">Biaya Perbaikan</p>
                                    <p class="text-sm font-bold text-rose-600">Rp {{ number_format($ticket->repair_cost, 0, ',', '.') }}</p>
                                </div>
                            @endif
                        </div>

                        <p class="text-sm text-gray-700">{{ $ticket->description }}</p>

                        @if ($ticket->photo_before || $ticket->photo_after)
                            <div class="flex flex-wrap gap-4 text-xs">
                                @if ($ticket->photo_before)
                                    <a href="{{ asset('storage/' . $ticket->photo_before) }}" target="_blank" class="text-indigo-600 font-semibold hover:underline">
                                        Lihat Foto Sebelum Perbaikan
                                    </a>
                                @endif
                                @if ($ticket->photo_after)
                                    <a href="{{ asset('storage/' . $ticket->photo_after) }}" target="_blank" class="text-emerald-600 font-semibold hover:underline">
                                        Lihat Foto Hasil Perbaikan
                                    </a>
                                @endif
                            </div>
                        @endif

                        @if ($ticket->technician_note)
                            <div class="p-3.5 bg-slate-50 rounded-xl text-xs text-gray-700 border border-gray-100">
                                <strong>Catatan Teknisi/Pengelola:</strong> {{ $ticket->technician_note }}
                            </div>
                        @endif

                        @if ($ticket->status !== 'resolved')
                            @can('ticket.process')
                                <form
                                    action="{{ route('tickets.update', $ticket) }}"
                                    method="POST"
                                    enctype="multipart/form-data"
                                    x-data="{ selectedStatus: '{{ $ticket->status }}' }"
                                    class="pt-3.5 border-t border-gray-100 grid grid-cols-1 md:grid-cols-12 gap-3 items-end"
                                >
                                    @csrf
                                    @method('PUT')

                                    <div class="md:col-span-3">
                                        <label class="block text-xs font-semibold text-gray-700 mb-1">Update Status</label>
                                        <x-select name="status" :options="$statusOptions" xModel="selectedStatus" size="xs" :required="true" />
                                    </div>

                                    <div class="md:col-span-3">
                                        <label class="block text-xs font-semibold text-gray-700 mb-1">Biaya Perbaikan</label>
                                        <div class="relative">
                                            <span class="absolute inset-y-0 left-0 flex items-center pl-2.5 text-gray-500 text-xs">Rp</span>
                                            <input
                                                type="text"
                                                inputmode="numeric"
                                                name="repair_cost"
                                                value="{{ number_format((float) $ticket->repair_cost, 0, ',', '.') }}"
                                                @input="$event.target.value = formatRupiah($event.target.value)"
                                                class="block w-full pl-8 py-1.5 rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500/20 text-xs font-medium"
                                            >
                                        </div>
                                    </div>

                                    <!-- Hanya muncul saat status diubah ke Selesai (resolved) -->
                                    <div
                                        x-show="selectedStatus === 'resolved'"
                                        x-cloak
                                        x-transition:enter="transition ease-out duration-150"
                                        x-transition:enter-start="opacity-0 -translate-y-1"
                                        x-transition:enter-end="opacity-100 translate-y-0"
                                        class="md:col-span-3"
                                    >
                                        <label class="block text-xs font-semibold text-emerald-700 mb-1">Foto Bukti Selesai</label>
                                        <input type="file" name="photo_after" accept=".jpg,.jpeg,.png" class="block w-full text-xs text-gray-600 file:mr-2 file:py-1.5 file:px-2.5 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100">
                                    </div>

                                    <div :class="selectedStatus === 'resolved' ? 'md:col-span-3' : 'md:col-span-6'" class="flex gap-2">
                                        <div class="w-full">
                                            <label class="block text-xs font-semibold text-gray-700 mb-1">Catatan Teknisi</label>
                                            <input type="text" name="technician_note" value="{{ $ticket->technician_note }}" placeholder="Catatan progres / perbaikan..." class="block w-full py-1.5 rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500/20 text-xs">
                                        </div>
                                        <button type="submit" class="px-4 py-1.5 bg-gray-800 hover:bg-gray-900 text-white text-xs font-semibold rounded-lg shrink-0 self-end transition">
                                            Simpan
                                        </button>
                                    </div>
                                </form>
                            @endcan
                        @else
                            <div class="pt-3 border-t border-gray-100 flex items-center justify-between text-xs text-gray-400">
                                <span>✓ Penanganan tiket telah ditutup secara permanen.</span>
                                @if ($ticket->resolved_at)
                                    <span>Selesai pada {{ $ticket->resolved_at->format('d M Y H:i') }}</span>
                                @endif
                            </div>
                        @endif
                    </div>
                @empty
                    <div class="bg-white p-8 rounded-2xl text-center text-sm text-gray-500 border border-gray-200/70">
                        Belum ada tiket laporan kerusakan fasilitas.
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>