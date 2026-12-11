<?php

namespace App\Http\Controllers;

use App\Models\MaintenanceTicket;
use Illuminate\Http\Request;

class MaintenanceTicketController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $activeContract = $user->activeContract()->with('room')->first();

        $query = MaintenanceTicket::with(['room', 'reporter', 'assignee'])
            ->latest();

        // Jika Penghuni tidak memiliki izin melihat semua tiket, tampilkan tiket miliknya saja
        if (! $user->can('ticket.view_all')) {
            $query->where('reported_by', $user->id);
        }

        $tickets = $query->get();

        return view('tickets.index', compact('tickets', 'activeContract'));
    }

    public function store(Request $request)
    {
        $user = $request->user();
        $activeContract = $user->activeContract;

        if (! $activeContract) {
            return back()->with('error', 'Anda harus memiliki kontrak kamar aktif untuk melaporkan kerusakan.');
        }

        $validated = $request->validate([
            'title' => 'required|string|max:150',
            'priority' => 'required|in:low,medium,high',
            'description' => 'required|string|max:1000',
            'photo_before' => 'nullable|image|mimes:jpg,jpeg,png|max:3072',
        ]);

        $photoPath = null;
        if ($request->hasFile('photo_before')) {
            $photoPath = $request->file('photo_before')->store('tickets/before', 'public');
        }

        MaintenanceTicket::create([
            'ticket_code' => 'TKT-' . now()->format('Ym') . '-' . str_pad((string) (MaintenanceTicket::count() + 1), 3, '0', STR_PAD_LEFT),
            'room_id' => $activeContract->room_id,
            'reported_by' => $user->id,
            'title' => $validated['title'],
            'description' => $validated['description'],
            'priority' => $validated['priority'],
            'photo_before' => $photoPath,
            'status' => 'open',
        ]);

        return back()->with('success', 'Laporan kerusakan berhasil dikirim. Tim pengelola akan segera menindaklanjuti.');
    }

    public function updateStatus(Request $request, MaintenanceTicket $ticket)
    {
        // Tiket yang sudah selesai tidak dapat diubah kembali
        if ($ticket->status === 'resolved') {
            return back()->with('error', 'Tiket yang sudah berstatus Selesai bersifat final dan tidak dapat diubah kembali.');
        }

        // Bersihkan titik pemisah ribuan pada biaya perbaikan
        $cleanCost = str_replace('.', '', (string) $request->input('repair_cost', '0'));
        $request->merge(['repair_cost' => $cleanCost === '' ? 0 : $cleanCost]);

        $validated = $request->validate([
            'status' => 'required|in:open,in_progress,resolved',
            'repair_cost' => 'required|numeric|min:0',
            'technician_note' => 'nullable|string|max:1000',
            'photo_after' => 'nullable|image|mimes:jpg,jpeg,png|max:3072',
        ]);

        if ($request->hasFile('photo_after') && $validated['status'] !== 'resolved') {
            return back()->with('error', 'Foto bukti selesai hanya dapat diunggah saat status diubah menjadi Selesai.');
        }

        $photoAfterPath = $ticket->photo_after;
        if ($validated['status'] === 'resolved' && $request->hasFile('photo_after')) {
            $photoAfterPath = $request->file('photo_after')->store('tickets/after', 'public');
        }

        $ticket->update([
            'assigned_to' => $request->user()->id,
            'status' => $validated['status'],
            'repair_cost' => $validated['repair_cost'],
            'technician_note' => $validated['technician_note'] ?? $ticket->technician_note,
            'photo_after' => $photoAfterPath,
            'resolved_at' => $validated['status'] === 'resolved' ? now() : null,
        ]);

        return back()->with('success', "Status tiket {$ticket->ticket_code} berhasil diperbarui.");
    }
}