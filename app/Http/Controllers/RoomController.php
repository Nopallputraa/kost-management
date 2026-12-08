<?php

namespace App\Http\Controllers;

use App\Models\FacilityOption;
use App\Models\Room;
use Illuminate\Http\Request;

class RoomController extends Controller
{
    public function index()
    {
        $rooms = Room::with('activeContract.tenant')
            ->orderBy('floor')
            ->orderBy('room_number')
            ->get();

        $facilityOptions = FacilityOption::orderBy('name')->get();

        $roomTypes = [
            'Standard Non-AC',
            'Standard AC',
            'Deluxe AC',
            'VIP / Eksklusif',
        ];

        return view('rooms.index', compact('rooms', 'facilityOptions', 'roomTypes'));
    }

    public function facilitiesIndex()
    {
        $facilityOptions = FacilityOption::orderBy('name')->get();

        return view('settings.facilities', compact('facilityOptions'));
    }

    public function storeFacility(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:60|unique:facility_options,name',
        ], [
            'name.required' => 'Nama fasilitas wajib diisi.',
            'name.unique' => 'Fasilitas tersebut sudah ada dalam daftar.',
        ]);

        FacilityOption::create([
            'name' => trim($validated['name']),
        ]);

        return back()->with('success', "Fasilitas '{$validated['name']}' berhasil ditambahkan.");
    }

    public function destroyFacility(FacilityOption $facilityOption)
    {
        $name = $facilityOption->name;
        $facilityOption->delete();

        return back()->with('success', "Fasilitas '{$name}' berhasil dihapus dari daftar pilihan.");
    }

    public function store(Request $request)
    {
        $cleanPrice = str_replace('.', '', (string) $request->input('monthly_price'));
        $request->merge(['monthly_price' => $cleanPrice]);

        $validated = $request->validate([
            'room_number' => 'required|string|max:20|unique:rooms,room_number',
            'floor' => 'required|integer|min:1|max:10',
            'type' => 'required|string|max:50',
            'monthly_price' => 'required|numeric|min:1',
            'facilities' => 'required|array|min:1',
            'facilities.*' => 'string|max:60',
            'notes' => 'nullable|string',
        ], [
            'facilities.required' => 'Pilih minimal 1 fasilitas kamar.',
            'facilities.min' => 'Pilih minimal 1 fasilitas kamar.',
        ]);

        Room::create([
            'room_number' => strtoupper(trim($validated['room_number'])),
            'floor' => $validated['floor'],
            'type' => $validated['type'],
            'monthly_price' => $validated['monthly_price'],
            'facilities' => $validated['facilities'],
            'status' => 'available',
            'notes' => $validated['notes'] ?? null,
        ]);

        return back()->with('success', 'Unit kamar baru berhasil ditambahkan.');
    }

    public function update(Request $request, Room $room)
    {
        $cleanPrice = str_replace('.', '', (string) $request->input('monthly_price'));
        $request->merge(['monthly_price' => $cleanPrice]);

        $validated = $request->validate([
            'room_number' => 'required|string|max:20|unique:rooms,room_number,' . $room->id,
            'floor' => 'required|integer|min:1|max:10',
            'type' => 'required|string|max:50',
            'monthly_price' => 'required|numeric|min:1',
            'facilities' => 'required|array|min:1',
            'facilities.*' => 'string|max:60',
            'notes' => 'nullable|string',
        ], [
            'facilities.required' => 'Pilih minimal 1 fasilitas kamar.',
            'facilities.min' => 'Pilih minimal 1 fasilitas kamar.',
        ]);

        $room->update([
            'room_number' => strtoupper(trim($validated['room_number'])),
            'floor' => $validated['floor'],
            'type' => $validated['type'],
            'monthly_price' => $validated['monthly_price'],
            'facilities' => $validated['facilities'],
            'notes' => $validated['notes'] ?? null,
        ]);

        return back()->with('success', "Data kamar {$room->room_number} berhasil diperbarui.");
    }

    public function updateStatus(Request $request, Room $room)
    {
        if ($room->status === 'occupied') {
            return back()->with('error', 'Kamar sedang terisi kontrak aktif. Lakukan Check-Out terlebih dahulu.');
        }

        $validated = $request->validate([
            'status' => 'required|in:available,maintenance',
        ]);

        $room->update(['status' => $validated['status']]);

        return back()->with('success', "Status kamar {$room->room_number} diubah menjadi {$validated['status']}.");
    }

    public function destroy(Room $room)
    {
        if ($room->contracts()->exists()) {
            return back()->with('error', 'Kamar memiliki riwayat kontrak dan tidak dapat dihapus.');
        }

        $room->delete();

        return back()->with('success', 'Unit kamar berhasil dihapus.');
    }
}