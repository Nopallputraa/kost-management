<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cache permission Spatie
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        // Daftar seluruh permission modular
        $permissions = [
            // Modul Kamar & Okupansi
            'room.view',
            'room.manage',        // CRUD kamar & harga
            'room.status_update', // Ubah status (kosong/perbaikan)

            // Modul Pengaturan Tarif & Hak Akses
            'setting.manage',     // Ubah tarif listrik/air/denda
            'role.manage',        // Ubah matriks permission Penjaga & Penghuni

            // Modul Penghuni & Kontrak
            'tenant.view',
            'tenant.manage',      // CRUD profil penghuni & KTP
            'contract.view',
            'contract.manage',    // Buat kontrak check-in & check-out
            'contract.view_own',  // Lihat kontrak sendiri (Penghuni)

            // Modul Utilitas & Tagihan
            'meter.input',        // Input angka meteran listrik & air
            'invoice.view_all',   // Lihat seluruh tagihan kost
            'invoice.generate',   // Terbitkan tagihan bulanan
            'invoice.view_own',   // Lihat tagihan sendiri (Penghuni)
            'payment.upload',     // Unggah bukti transfer (Penghuni)
            'payment.verify',     // Setujui/tolak bukti transfer

            // Modul Komplain & Perbaikan
            'ticket.view_all',    // Lihat semua tiket komplain
            'ticket.create',      // Buat laporan kerusakan (Penghuni)
            'ticket.process',     // Tangani & selesaikan perbaikan

            // Modul Laporan
            'report.financial',   // Lihat laporan pemasukan & biaya perbaikan
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
        }

        // 1. Role Owner (Akses penuh via Gate::before + sinkronisasi semua permission)
        $ownerRole = Role::firstOrCreate(['name' => 'owner', 'guard_name' => 'web']);
        $ownerRole->syncPermissions(Permission::all());

        // 2. Role Penjaga / Teknisi (Default operasional harian, bisa diubah Owner via UI)
        $penjagaRole = Role::firstOrCreate(['name' => 'penjaga', 'guard_name' => 'web']);
        $penjagaRole->syncPermissions([
            'room.view',
            'room.status_update',
            'tenant.view',
            'contract.view',
            'meter.input',
            'invoice.view_all',
            'ticket.view_all',
            'ticket.process',
        ]);

        // 3. Role Penghuni (Default portal mandiri penyewa, bisa diubah Owner via UI)
        $penghuniRole = Role::firstOrCreate(['name' => 'penghuni', 'guard_name' => 'web']);
        $penghuniRole->syncPermissions([
            'contract.view_own',
            'invoice.view_own',
            'payment.upload',
            'ticket.create',
        ]);
    }
}