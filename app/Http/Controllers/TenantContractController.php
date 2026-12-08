<?php

namespace App\Http\Controllers;

use App\Models\Contract;
use App\Models\Room;
use App\Models\TenantProfile;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class TenantContractController extends Controller
{
    public function index()
    {
        $contracts = Contract::with(['room', 'tenant.tenantProfile'])
            ->latest()
            ->get();

        $availableRooms = Room::where('status', 'available')
            ->orderBy('room_number')
            ->get();

        $roomSelectOptions = $availableRooms->map(function ($r) {
            return [
                'value' => (string) $r->id,
                'label' => $r->room_number . ' - ' . $r->type . ' (Rp ' . number_format($r->monthly_price, 0, ',', '.') . ')',
            ];
        })->values()->all();

        $durationOptions = [
            ['value' => '1', 'label' => '1 Bulan'],
            ['value' => '3', 'label' => '3 Bulan'],
            ['value' => '6', 'label' => '6 Bulan'],
            ['value' => '12', 'label' => '12 Bulan (1 Tahun)'],
        ];

        return view('contracts.index', compact('contracts', 'availableRooms', 'roomSelectOptions', 'durationOptions'));
    }

    public function storeCheckIn(Request $request)
    {
        // Bersihkan titik pemisah ribuan pada nominal deposit sebelum validasi
        $cleanDeposit = str_replace('.', '', (string) $request->input('deposit_amount'));
        $request->merge(['deposit_amount' => $cleanDeposit]);

        $validated = $request->validate([
            'name' => 'required|string|max:120',
            'email' => 'required|email|unique:users,email',
            'phone' => 'required|string|max:20',
            'nik' => 'required|string|max:20|unique:tenant_profiles,nik',
            'occupation' => 'nullable|string|max:100',
            'emergency_contact_name' => 'required|string|max:100',
            'emergency_contact_phone' => 'required|string|max:20',
            'ktp_file' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
            'room_id' => 'required|exists:rooms,id',
            'start_date' => 'required|date',
            'duration_months' => 'required|integer|min:1|max:24',
            'deposit_amount' => 'required|numeric|min:0',
            'initial_electricity_meter' => 'required|numeric|min:0',
            'initial_water_meter' => 'required|numeric|min:0',
        ]);

        try {
            DB::transaction(function () use ($request, $validated) {
                $room = Room::where('id', $validated['room_id'])->lockForUpdate()->firstOrFail();

                if ($room->status !== 'available') {
                    throw new \RuntimeException('Kamar sudah tidak tersedia.');
                }

                $ktpPath = null;
                if ($request->hasFile('ktp_file')) {
                    $ktpPath = $request->file('ktp_file')->store('ktp', 'local');
                }

                $tenant = User::create([
                    'name' => $validated['name'],
                    'email' => $validated['email'],
                    'phone' => $validated['phone'],
                    'password' => Hash::make('password'),
                    'is_active' => true,
                ]);
                $tenant->assignRole('penghuni');

                TenantProfile::create([
                    'user_id' => $tenant->id,
                    'nik' => $validated['nik'],
                    'occupation' => $validated['occupation'] ?? null,
                    'emergency_contact_name' => $validated['emergency_contact_name'],
                    'emergency_contact_phone' => $validated['emergency_contact_phone'],
                    'ktp_path' => $ktpPath,
                ]);

                $startDate = \Carbon\Carbon::parse($validated['start_date']);
                $endDate = $startDate->copy()->addMonths((int) $validated['duration_months'])->subDay();

                Contract::create([
                    'contract_code' => 'KTR-' . now()->format('Ym') . '-' . str_pad((string) (Contract::count() + 1), 3, '0', STR_PAD_LEFT),
                    'room_id' => $room->id,
                    'tenant_id' => $tenant->id,
                    'start_date' => $startDate->toDateString(),
                    'end_date' => $endDate->toDateString(),
                    'agreed_monthly_price' => $room->monthly_price,
                    'deposit_amount' => $validated['deposit_amount'],
                    'initial_electricity_meter' => $validated['initial_electricity_meter'],
                    'initial_water_meter' => $validated['initial_water_meter'],
                    'status' => 'active',
                ]);

                $room->update(['status' => 'occupied']);
            });
        } catch (\RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', 'Check-In berhasil. Akun penghuni dibuat (password default: password).');
    }

    public function checkOut(Contract $contract)
    {
        if ($contract->status !== 'active') {
            return back()->with('error', 'Kontrak ini sudah berakhir.');
        }

        DB::transaction(function () use ($contract) {
            $contract->update([
                'status' => 'ended',
                'checked_out_at' => now(),
            ]);

            $contract->room->update(['status' => 'available']);
            $contract->tenant->update(['is_active' => false]);
        });

        return back()->with('success', "Check-Out kontrak {$contract->contract_code} selesai. Kamar {$contract->room->room_number} kembali kosong.");
    }

    public function showKtp(TenantProfile $tenantProfile)
    {
        abort_unless($tenantProfile->ktp_path && Storage::disk('local')->exists($tenantProfile->ktp_path), 404);

        return response()->file(Storage::disk('local')->path($tenantProfile->ktp_path));
    }
}