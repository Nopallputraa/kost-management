<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\PaymentProof;
use App\Models\PropertySetting;
use App\Services\BillingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class InvoiceController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $setting = PropertySetting::first();

        $query = Invoice::with(['contract.room', 'contract.tenant', 'items', 'paymentProofs'])
            ->latest();

        // Jika Penghuni dan tidak punya izin melihat semua invoice, batasi ke tagihan miliknya saja
        if (! $user->can('invoice.view_all')) {
            $query->whereHas('contract', fn ($q) => $q->where('tenant_id', $user->id));
        }

        $invoices = $query->get();

        return view('invoices.index', compact('invoices', 'setting'));
    }

    public function generateNow(Request $request, BillingService $billingService)
    {
        $month = (int) $request->input('month', now()->month);
        $year = (int) $request->input('year', now()->year);

        $created = $billingService->generateMonthlyInvoices($month, $year);
        $overdue = $billingService->applyDailyLateFees();

        return back()->with('success', "Proses penagihan selesai: {$created} tagihan baru diterbitkan, {$overdue} tagihan terlambat diperbarui.");
    }

    public function uploadProof(Request $request, Invoice $invoice)
    {
        abort_unless($invoice->contract->tenant_id === $request->user()->id, 403);

        if ($invoice->status === 'paid') {
            return back()->with('error', 'Tagihan ini sudah lunas.');
        }

        $validated = $request->validate([
            'transfer_date' => 'required|date',
            'proof_file' => 'required|file|mimes:jpg,jpeg,png,pdf|max:3072',
        ]);

        $path = $request->file('proof_file')->store('payment_proofs', 'local');

        DB::transaction(function () use ($invoice, $request, $validated, $path) {
            PaymentProof::create([
                'invoice_id' => $invoice->id,
                'uploaded_by' => $request->user()->id,
                'file_path' => $path,
                'transfer_date' => $validated['transfer_date'],
                'amount_paid' => $invoice->total_amount, // Fix sesuai total tagihan
                'status' => 'pending',
            ]);

            $invoice->update(['status' => 'pending']);
        });

        return back()->with('success', 'Bukti transfer berhasil diunggah dan menunggu verifikasi.');
    }

    public function verifyProof(Request $request, PaymentProof $paymentProof)
    {
        $validated = $request->validate([
            'decision' => 'required|in:approved,rejected',
            'rejection_note' => 'nullable|required_if:decision,rejected|string|max:500',
        ]);

        DB::transaction(function () use ($paymentProof, $request, $validated) {
            $paymentProof->update([
                'status' => $validated['decision'],
                'verified_by' => $request->user()->id,
                'verified_at' => now(),
                'rejection_note' => $validated['decision'] === 'rejected' ? $validated['rejection_note'] : null,
            ]);

            if ($validated['decision'] === 'approved') {
                $paymentProof->invoice->update([
                    'status' => 'paid',
                    'paid_at' => now(),
                ]);
            } else {
                $paymentProof->invoice->update([
                    'status' => 'rejected',
                ]);
            }
        });

        $msg = $validated['decision'] === 'approved'
            ? 'Pembayaran disetujui. Status tagihan kini LUNAS.'
            : 'Bukti pembayaran ditolak dan dikembalikan ke penghuni.';

        return back()->with('success', $msg);
    }

    public function showProofFile(Request $request, PaymentProof $paymentProof)
    {
        $user = $request->user();
        $isOwnerOfProof = $paymentProof->uploaded_by === $user->id;

        abort_unless($isOwnerOfProof || $user->can('invoice.view_all') || $user->can('payment.verify'), 403);
        abort_unless(Storage::disk('local')->exists($paymentProof->file_path), 404);

        return response()->file(Storage::disk('local')->path($paymentProof->file_path));
    }
}