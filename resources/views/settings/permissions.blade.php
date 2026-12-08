<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Pengaturan Matriks Hak Akses (Penjaga & Penghuni)
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="mb-4 p-4 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-lg text-sm">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="p-6 border-b border-gray-100">
                    <h3 class="text-base font-semibold text-gray-800">Kontrol Fitur Dinamis per Role</h3>
                    <p class="text-sm text-gray-500 mt-1">
                        Centang fitur yang diizinkan untuk <strong>Penjaga</strong> dan <strong>Penghuni</strong>. Role <strong>Owner</strong> selalu memiliki akses penuh ke seluruh sistem.
                    </p>
                </div>

                <form action="{{ route('settings.permissions.update') }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 text-sm">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left font-semibold text-gray-700">Modul & Fitur Sistem</th>
                                    @foreach ($roles as $role)
                                        <th class="px-6 py-3 text-center font-semibold text-gray-700 uppercase w-40">
                                            {{ $role->name }}
                                        </th>
                                    @endforeach
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 bg-white">
                                @foreach ($permissionGroups as $groupName => $items)
                                    <tr class="bg-indigo-50/50">
                                        <td colspan="{{ count($roles) + 1 }}" class="px-6 py-2.5 font-semibold text-indigo-900 text-xs uppercase tracking-wider">
                                            {{ $groupName }}
                                        </td>
                                    </tr>
                                    @foreach ($items as $permKey => $permLabel)
                                        <tr class="hover:bg-gray-50">
                                            <td class="px-6 py-3 text-gray-700">
                                                <div class="font-medium">{{ $permLabel }}</div>
                                                <div class="text-xs text-gray-400 font-mono">{{ $permKey }}</div>
                                            </td>
                                            @foreach ($roles as $role)
                                                <td class="px-6 py-3 text-center">
                                                    <input
                                                        type="checkbox"
                                                        name="permissions[{{ $role->name }}][]"
                                                        value="{{ $permKey }}"
                                                        @checked($role->hasPermissionTo($permKey))
                                                        class="w-4 h-4 text-indigo-600 border-gray-300 rounded focus:ring-indigo-500 cursor-pointer"
                                                    >
                                                </td>
                                            @endforeach
                                        </tr>
                                    @endforeach
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="px-6 py-4 bg-gray-50 border-t border-gray-100 flex justify-end">
                        <button type="submit" class="px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium rounded-lg shadow-sm transition">
                            Simpan Perubahan Hak Akses
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>