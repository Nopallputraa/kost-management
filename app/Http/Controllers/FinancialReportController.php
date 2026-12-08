<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\MaintenanceTicket;
use Illuminate\Http\Request;

class FinancialReportController extends Controller
{
    public function index(Request $request)
    {
        $month = (int) $request->input('month', now()->month);
        $year = (int) $request->input('year', now()->year);

        // Daftar tagihan lunas pada periode terpilih
        $paidInvoices = Invoice::with(['contract.room', 'contract.tenant'])
            ->where('status', 'paid')
            ->whereMonth('billing_period', $month)
            ->whereYear('billing_period', $year)
            ->latest('paid_at')
            ->get();

        $paidInvoiceIds = $paidInvoices->pluck('id');

        // Rincian pemasukan per komponen
        $rentIncome = InvoiceItem::whereIn('invoice_id', $paidInvoiceIds)->where('item_type', 'rent')->sum('subtotal');
        $electricityIncome = InvoiceItem::whereIn('invoice_id', $paidInvoiceIds)->where('item_type', 'electricity')->sum('subtotal');
        $waterIncome = InvoiceItem::whereIn('invoice_id', $paidInvoiceIds)->where('item_type', 'water')->sum('subtotal');
        $lateFeeIncome = $paidInvoices->sum('late_fee_amount');
        $totalIncome = $paidInvoices->sum('total_amount');

        // Pengeluaran biaya perbaikan fasilitas pada bulan/tahun terpilih
        $repairTickets = MaintenanceTicket::with('room')
            ->where('repair_cost', '>', 0)
            ->whereMonth('updated_at', $month)
            ->whereYear('updated_at', $year)
            ->latest('updated_at')
            ->get();

        $totalExpense = $repairTickets->sum('repair_cost');
        $netProfit = $totalIncome - $totalExpense;

        return view('reports.financial', compact(
            'month',
            'year',
            'paidInvoices',
            'rentIncome',
            'electricityIncome',
            'waterIncome',
            'lateFeeIncome',
            'totalIncome',
            'repairTickets',
            'totalExpense',
            'netProfit'
        ));
    }
}