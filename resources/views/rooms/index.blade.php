<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Manajemen Master Unit Kamar
        </h2>
    </x-slot>

    @php
        $floorOptions = collect([1, 2, 3, 4])->map(fn($f) => ['value' => (string) $f, 'label' => "Lantai {$f}"])->values();
        $typeOptions = collect($roomTypes)->map(fn($t) => ['value' => $t, 'label' => $t])->values();
    @endphp

    <div class="py-8" x-data="{
        editModalOpen: false,
        editAction: '',
        createFacilities: [],
        editForm: {
            room_number: '',
            floor: '',
            type: '',
            monthly_price: '',
            facilities: [],
            notes: ''
        },
        formatRupiah(val) {
            let numberString = String(val).replace(/[^0-9]/g, '');
            return numberString.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
        },
        openEdit(room, actionUrl) {
            this.editAction = actionUrl;
            this.editForm = {
                room_number: room.room_number,
                floor: String(room.floor),
                type: room.type,
                monthly_price: this.formatRupiah(Math.floor(room.monthly_price)),
                facilities: Array.isArray(room.facilities) ? [...room.facilities] : [],
                notes: room.notes || ''
            };
            this.editModalOpen = true;
        },
        validateCreate(e) {
            if (this.createFacilities.length === 0) {
                e.preventDefault();
                alert('Silakan pilih minimal 1 fasilitas kamar sebelum menyimpan.');
            }
        },
        validateEdit(e) {
            if (this.editForm.facilities.length === 0) {
                e.preventDefault();
                alert('Silakan pilih minimal 1 fasilitas kamar sebelum menyimpan perubahan.');
            }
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

            @can('room.manage')
                <div class="bg-white p-6 rounded-2xl shadow-xs border border-gray-200/70">
                    <h3 class="text-base font-bold text-gray-800 mb-4">Tambah Unit Kamar Baru</h3>
                    <form action="{{ route('rooms.store') }}" method="POST" @submit="validateCreate" class="space-y-4">
                        @csrf
                        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                            <div>
                                <label class="block text-xs font-semibold text-gray-700 mb-1">Nomor Kamar <span class="text-rose-500">*</span></label>
                                <input type="text" name="room_number" required class="block w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500/20 text-sm uppercase">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-gray-700 mb-1">Pilih Lantai <span class="text-rose-500">*</span></label>
                                <x-select name="floor" :options="$floorOptions" placeholder="-- Pilih Lantai --" :required="true" />
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-gray-700 mb-1">Tipe Kamar <span class="text-rose-500">*</span></label>
                                <x-select name="type" :options="$typeOptions" placeholder="-- Pilih Tipe Kamar --" :required="true" />
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-gray-700 mb-1">Harga Sewa / Bulan <span class="text-rose-500">*</span></label>
                                <div class="relative">
                                    <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-500 text-sm">Rp</span>
                                    <input
                                        type="text"
                                        inputmode="numeric"
                                        name="monthly_price"
                                        required
                                        @input="$event.target.value = formatRupiah($event.target.value)"
                                        class="block w-full pl-9 rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500/20 text-sm font-medium"
                                    >
                                </div>
                            </div>
                        </div>

                        <div>
                            <div class="flex items-center justify-between mb-2">
                                <label class="block text-xs font-semibold text-gray-700">Pilih Fasilitas Kamar <span class="text-rose-500">*</span></label>
                                @can('facility.manage')
                                    <a href="{{ route('settings.facilities.index') }}" class="text-xs text-indigo-600 hover:text-indigo-800 hover:underline font-semibold">
                                        Kelola Daftar Fasilitas &rarr;
                                    </a>
                                @endcan
                            </div>
                            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-5 gap-2.5 bg-slate-50 p-4 rounded-xl border border-gray-200/80">
                                @foreach ($facilityOptions as $facility)
                                    <label class="inline-flex items-center gap-2 text-xs text-gray-700 cursor-pointer select-none hover:text-indigo-700 transition">
                                        <input
                                            type="checkbox"
                                            name="facilities[]"
                                            value="{{ $facility->name }}"
                                            x-model="createFacilities"
                                            class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500/30"
                                        >
                                        <span>{{ $facility->name }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <div class="flex justify-end pt-1">
                            <button type="submit" class="py-2.5 px-5 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold rounded-lg shadow-xs transition">
                                + Simpan Unit Kamar
                            </button>
                        </div>
                    </form>
                </div>
            @endcan

            <!-- Daftar Unit Kamar -->
            <div class="bg-white rounded-2xl shadow-xs border border-gray-200/70 overflow-hidden">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-slate-50">
                        <tr>
                            <th class="px-6 py-3.5 text-left text-xs font-bold uppercase tracking-wider text-gray-600">Kamar</th>
                            <th class="px-6 py-3.5 text-left text-xs font-bold uppercase tracking-wider text-gray-600">Tipe & Fasilitas</th>
                            <th class="px-6 py-3.5 text-left text-xs font-bold uppercase tracking-wider text-gray-600">Harga Sewa</th>
                            <th class="px-6 py-3.5 text-left text-xs font-bold uppercase tracking-wider text-gray-600">Status</th>
                            @can('room.manage')
                                <th class="px-6 py-3.5 text-right text-xs font-bold uppercase tracking-wider text-gray-600">Aksi</th>
                            @endcan
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach ($rooms as $room)
                            <tr class="hover:bg-slate-50/80 transition">
                                <td class="px-6 py-4 font-bold text-gray-900">
                                    {{ $room->room_number }} <span class="text-xs font-normal text-gray-500">(Lt. {{ $room->floor }})</span>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="font-semibold text-gray-800">{{ $room->type }}</div>
                                    <div class="text-xs text-gray-500 mt-0.5">{{ is_array($room->facilities) && count($room->facilities) ? implode(', ', $room->facilities) : 'Tidak ada fasilitas tercatat' }}</div>
                                </td>
                                <td class="px-6 py-4 font-semibold text-gray-800">
                                    Rp {{ number_format($room->monthly_price, 0, ',', '.') }}
                                </td>
                                <td class="px-6 py-4">
                                    @php
                                        $badge = match($room->status) {
                                            'available' => 'bg-emerald-100 text-emerald-800',
                                            'occupied' => 'bg-blue-100 text-blue-800',
                                            'maintenance' => 'bg-amber-100 text-amber-800',
                                        };
                                    @endphp
                                    <span class="px-2.5 py-1 text-[11px] font-bold rounded-full {{ $badge }} uppercase">
                                        {{ $room->status }}
                                    </span>
                                </td>
                                @can('room.manage')
                                    <td class="px-6 py-4 text-right">
                                        <div class="inline-flex items-center gap-2">
                                            <button
                                                type="button"
                                                @click="openEdit({{ Js::from($room) }}, '{{ route('rooms.update', $room) }}')"
                                                class="px-3 py-1.5 bg-indigo-50 hover:bg-indigo-100 text-indigo-700 rounded-lg text-xs font-semibold transition"
                                            >
                                                Edit
                                            </button>

                                            <form action="{{ route('rooms.destroy', $room) }}" method="POST" @submit.prevent="askConfirm($el, 'Unit kamar {{ $room->room_number }} akan dihapus permanen dari sistem.', 'Hapus Unit Kamar?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="px-3 py-1.5 bg-rose-50 hover:bg-rose-100 text-rose-700 rounded-lg text-xs font-semibold transition">
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                @endcan
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Modal Edit Kamar (Dengan Animasi Backdrop & Scale) -->
        <div
            x-show="editModalOpen"
            x-cloak
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 backdrop-blur-xs p-4"
        >
            <div
                @click.away="editModalOpen = false"
                x-show="editModalOpen"
                x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="opacity-0 scale-95 translate-y-2"
                x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                class="bg-white rounded-2xl shadow-2xl max-w-2xl w-full p-6 space-y-5 border border-gray-100"
            >
                <div class="flex items-center justify-between border-b border-gray-100 pb-3.5">
                    <div>
                        <h3 class="text-lg font-bold text-gray-900">Edit Data Kamar <span x-text="editForm.room_number" class="text-indigo-600"></span></h3>
                        <p class="text-xs text-gray-500">Perbarui rincian tipe, tarif bulanan, maupun kelengkapan fasilitas unit.</p>
                    </div>
                    <button type="button" @click="editModalOpen = false" class="w-8 h-8 rounded-full hover:bg-gray-100 flex items-center justify-center text-gray-400 hover:text-gray-600 text-xl transition">&times;</button>
                </div>

                <form :action="editAction" method="POST" @submit="validateEdit" class="space-y-4">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 mb-1">Nomor Kamar <span class="text-rose-500">*</span></label>
                            <input type="text" name="room_number" x-model="editForm.room_number" required class="block w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500/20 text-sm uppercase">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 mb-1">Pilih Lantai <span class="text-rose-500">*</span></label>
                            <x-select name="floor" :options="$floorOptions" xModel="editForm.floor" placeholder="-- Pilih Lantai --" :required="true" />
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 mb-1">Tipe Kamar <span class="text-rose-500">*</span></label>
                            <x-select name="type" :options="$typeOptions" xModel="editForm.type" placeholder="-- Pilih Tipe Kamar --" :required="true" />
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 mb-1">Harga Sewa / Bulan <span class="text-rose-500">*</span></label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-500 text-sm">Rp</span>
                                <input
                                    type="text"
                                    inputmode="numeric"
                                    name="monthly_price"
                                    x-model="editForm.monthly_price"
                                    @input="editForm.monthly_price = formatRupiah($event.target.value)"
                                    required
                                    class="block w-full pl-9 rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500/20 text-sm font-medium"
                                >
                            </div>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-700 mb-2">Fasilitas Kamar <span class="text-rose-500">*</span></label>
                        <div class="grid grid-cols-2 sm:grid-cols-3 gap-2.5 bg-slate-50 p-3.5 rounded-xl border border-gray-200/80">
                            @foreach ($facilityOptions as $facility)
                                <label class="inline-flex items-center gap-2 text-xs text-gray-700 cursor-pointer select-none">
                                    <input
                                        type="checkbox"
                                        name="facilities[]"
                                        value="{{ $facility->name }}"
                                        x-model="editForm.facilities"
                                        class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500/30"
                                    >
                                    <span>{{ $facility->name }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Catatan Tambahan (Opsional)</label>
                        <input type="text" name="notes" x-model="editForm.notes" class="block w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500/20 text-sm">
                    </div>

                    <div class="flex justify-end gap-2.5 pt-3 border-t border-gray-100">
                        <button type="button" @click="editModalOpen = false" class="px-4 py-2 text-xs font-semibold text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-lg transition">
                            Batal
                        </button>
                        <button type="submit" class="px-5 py-2 text-xs font-semibold text-white bg-indigo-600 hover:bg-indigo-700 rounded-lg shadow-xs transition">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>