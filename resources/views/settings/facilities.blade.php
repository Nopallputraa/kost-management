<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Pengaturan Master Fasilitas Kamar
        </h2>
    </x-slot>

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

            <div class="bg-white p-6 rounded-2xl shadow-xs border border-gray-200/70 space-y-5">
                <div class="flex flex-wrap items-center justify-between gap-4 border-b border-gray-100 pb-4">
                    <div>
                        <h3 class="text-base font-bold text-gray-800">Daftar Fasilitas Tersedia</h3>
                        <p class="text-xs text-gray-500 mt-0.5">
                            Tambahkan atau hapus jenis fasilitas yang akan muncul sebagai pilihan pada setiap unit kamar.
                        </p>
                    </div>

                    <form action="{{ route('facilities.store') }}" method="POST" class="flex items-center gap-2">
                        @csrf
                        <input
                            type="text"
                            name="name"
                            required
                            class="rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500/20 text-sm py-2 px-3"
                        >
                        <button type="submit" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold rounded-lg shadow-xs whitespace-nowrap transition">
                            + Tambah Fasilitas
                        </button>
                    </form>
                </div>

                <div class="flex flex-wrap gap-2.5">
                    @forelse ($facilityOptions as $facility)
                        <div class="inline-flex items-center gap-2.5 px-3.5 py-2 rounded-xl bg-indigo-50/70 border border-indigo-100 text-indigo-900 text-xs font-semibold">
                            <span>{{ $facility->name }}</span>
                            <form action="{{ route('facilities.destroy', $facility) }}" method="POST" @submit.prevent="askConfirm($el, 'Fasilitas {{ $facility->name }} akan dihapus dari daftar pilihan kamar.', 'Hapus Fasilitas?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-indigo-400 hover:text-rose-600 font-bold text-sm leading-none transition" title="Hapus fasilitas">&times;</button>
                            </form>
                        </div>
                    @empty
                        <p class="text-xs text-gray-400">Belum ada data fasilitas terdaftar.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-app-layout>