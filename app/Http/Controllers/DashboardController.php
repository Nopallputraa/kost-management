<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\MaintenanceTicket;
use App\Models\Room;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        if ($user->hasRole('penghuni')) {
            $activeContract = $user->activeContract()->with('room')->first();
            $recentInvoices = $activeContract
                ? $activeContract->invoices()->latest()->take(5)->get()
                : collect();

            return view('dashboard.tenant', compact('user', 'activeContract', 'recentInvoices'));
        }

        // Dashboard Owner & Penjaga
        $rooms = Room::with('activeContract.tenant')
            ->orderBy('floor')
            ->orderBy('room_number')
            ->get();

        $stats = [
            'total_rooms' => $rooms->count(),
            'available_rooms' => $rooms->where('status', 'available')->count(),
            'occupied_rooms' => $rooms->where('status', 'occupied')->count(),
            'maintenance_rooms' => $rooms->where('status', 'maintenance')->count(),
            'unpaid_invoices' => Invoice::whereIn('status', ['unpaid', 'overdue', 'pending'])->count(),
            'open_tickets' => MaintenanceTicket::whereIn('status', ['open', 'in_progress'])->count(),
        ];

        return view('dashboard.staff', compact('rooms', 'stats'));
    }
}