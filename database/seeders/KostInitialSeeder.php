<?php

namespace Database\Seeders;

use App\Models\Contract;
use App\Models\PropertySetting;
use App\Models\Room;
use App\Models\TenantProfile;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class KostInitialSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Pengaturan Awal Properti Kost
        PropertySetting::firstOrCreate(
            ['id' => 1],
            [
                'property_name' => 'Kost Harmoni Eksklusif',
                'property_address' => 'Jl. Kaliurang KM 5, Sleman, Yogyakarta',
                'electricity_rate_per_kwh' => 1500.00,
                'water_rate_per_m3' => 5000.00,
                'default_due_day' => 10,
                'late_fee_per_day' => 10000.00,
                'bank_account_info' => "BCA 1234567890 a.n. Budi Santoso (Owner Kost)\nMandiri 0987654321 a.n. Budi Santoso",
            ]
        );

        // 2. Akun Owner
        $owner = User::firstOrCreate(
            ['email' => 'owner@kost.test'],
            [
                'name' => 'Budi Santoso (Owner)',
                'phone' => '081234567890',
                'password' => Hash::make('password'),
                'is_active' => true,
            ]
        );
        $owner->assignRole('owner');

        // 3. Akun Penjaga / Teknisi
        $penjaga = User::firstOrCreate(
            ['email' => 'penjaga@kost.test'],
            [
                'name' => 'Pak Slamet (Penjaga)',
                'phone' => '081298765432',
                'password' => Hash::make('password'),
                'is_active' => true,
            ]
        );
        $penjaga->assignRole('penjaga');

        // 4. Akun Penghuni Contoh
        $penghuni = User::firstOrCreate(
            ['email' => 'penghuni@kost.test'],
            [
                'name' => 'Rizky Pratama',
                'phone' => '085712345678',
                'password' => Hash::make('password'),
                'is_active' => true,
            ]
        );
        $penghuni->assignRole('penghuni');

        TenantProfile::firstOrCreate(
            ['user_id' => $penghuni->id],
            [
                'nik' => '3404012345670001',
                'occupation' => 'Mahasiswa / Karyawan IT',
                'emergency_contact_name' => 'Ibu Siti (Orang Tua)',
                'emergency_contact_phone' => '081311223344',
            ]
        );

        // 5. Master Kamar (6 Kamar di Lantai 1 & 2)
        $roomsData = [
            ['room_number' => 'A-01', 'floor' => 1, 'type' => 'Deluxe AC', 'monthly_price' => 1500000, 'facilities' => ['Kasur Queen', 'Lemari', 'AC', 'Kamar Mandi Dalam', 'Water Heater'], 'status' => 'occupied'],
            ['room_number' => 'A-02', 'floor' => 1, 'type' => 'Deluxe AC', 'monthly_price' => 1500000, 'facilities' => ['Kasur Queen', 'Lemari', 'AC', 'Kamar Mandi Dalam', 'Water Heater'], 'status' => 'available'],
            ['room_number' => 'A-03', 'floor' => 1, 'type' => 'Standard Non-AC', 'monthly_price' => 950000, 'facilities' => ['Kasur Single', 'Lemari', 'Kipas Angin', 'Kamar Mandi Dalam'], 'status' => 'available'],
            ['room_number' => 'B-01', 'floor' => 2, 'type' => 'Deluxe AC', 'monthly_price' => 1550000, 'facilities' => ['Kasur Queen', 'Lemari', 'AC', 'Kamar Mandi Dalam', 'Balkon'], 'status' => 'available'],
            ['room_number' => 'B-02', 'floor' => 2, 'type' => 'Standard Non-AC', 'monthly_price' => 950000, 'facilities' => ['Kasur Single', 'Lemari', 'Kipas Angin', 'Kamar Mandi Dalam'], 'status' => 'maintenance', 'notes' => 'Perbaikan keran air kamar mandi'],
            ['room_number' => 'B-03', 'floor' => 2, 'type' => 'Standard Non-AC', 'monthly_price' => 950000, 'facilities' => ['Kasur Single', 'Lemari', 'Kipas Angin', 'Kamar Mandi Dalam'], 'status' => 'available'],
        ];

        foreach ($roomsData as $roomData) {
            Room::firstOrCreate(['room_number' => $roomData['room_number']], $roomData);
        }

        // 6. Kontrak Aktif Contoh untuk Penghuni di Kamar A-01
        $roomA01 = Room::where('room_number', 'A-01')->first();
        if ($roomA01) {
            Contract::firstOrCreate(
                ['contract_code' => 'KTR-202612-001'],
                [
                    'room_id' => $roomA01->id,
                    'tenant_id' => $penghuni->id,
                    'start_date' => now()->startOfMonth()->toDateString(),
                    'end_date' => now()->addMonths(6)->endOfMonth()->toDateString(),
                    'agreed_monthly_price' => $roomA01->monthly_price,
                    'deposit_amount' => 500000.00,
                    'initial_electricity_meter' => 1240.00,
                    'initial_water_meter' => 85.00,
                    'status' => 'active',
                ]
            );
        }
    }
}