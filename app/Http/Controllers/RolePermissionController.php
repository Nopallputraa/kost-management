<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionController extends Controller
{
    public function index()
    {
        $roles = Role::whereIn('name', ['penjaga', 'penghuni'])->with('permissions')->get();

        // Pengelompokan label permission agar mudah dipahami Owner
        $permissionGroups = [
            'Kamar & Okupansi' => [
                'room.view' => 'Lihat Peta & Daftar Kamar',
                'room.manage' => 'Tambah, Edit & Hapus Data Kamar',
                'room.status_update' => 'Ubah Status Kamar (Kosong / Perbaikan)',
                'facility.manage' => 'Tambah & Hapus Master Opsi Fasilitas Kamar',
            ],
            'Penghuni & Kontrak' => [
                'tenant.view' => 'Lihat Data Penghuni',
                'tenant.manage' => 'Tambah & Edit Profil Penghuni + KTP',
                'contract.view' => 'Lihat Daftar Kontrak Sewa',
                'contract.manage' => 'Buat Kontrak Check-In & Proses Check-Out',
                'contract.view_own' => 'Lihat Kontrak Sewa Pribadi (Khusus Penghuni)',
            ],
            'Utilitas, Tagihan & Pembayaran' => [
                'meter.input' => 'Input Angka Meteran Listrik & Air Bulanan',
                'invoice.view_all' => 'Lihat Seluruh Daftar Tagihan Kost',
                'invoice.generate' => 'Terbitkan Tagihan Bulanan Manual/Otomatis',
                'invoice.view_own' => 'Lihat Tagihan Pribadi (Khusus Penghuni)',
                'payment.upload' => 'Unggah Bukti Transfer Pembayaran (Khusus Penghuni)',
                'payment.verify' => 'Verifikasi (Terima/Tolak) Bukti Pembayaran',
            ],
            'Komplain & Perbaikan Fasilitas' => [
                'ticket.view_all' => 'Lihat Semua Laporan Kerusakan',
                'ticket.create' => 'Buat Laporan Kerusakan Fasilitas (Khusus Penghuni)',
                'ticket.process' => 'Tindak Lanjuti & Selesaikan Perbaikan',
            ],
            'Pengaturan & Laporan' => [
                'setting.manage' => 'Ubah Tarif Listrik, Air & Denda',
                'report.financial' => 'Lihat Laporan Keuangan Pemasukan & Pengeluaran',
            ],
        ];

        return view('settings.permissions', compact('roles', 'permissionGroups'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'permissions' => 'nullable|array',
        ]);

        $submitted = $request->input('permissions', []);

        foreach (['penjaga', 'penghuni'] as $roleName) {
            $role = Role::findByName($roleName, 'web');
            $rolePermissions = $submitted[$roleName] ?? [];
            $validPermissions = Permission::whereIn('name', $rolePermissions)->pluck('name')->toArray();

            $role->syncPermissions($validPermissions);
        }

        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        return back()->with('success', 'Matriks hak akses Penjaga dan Penghuni berhasil diperbarui.');
    }
}