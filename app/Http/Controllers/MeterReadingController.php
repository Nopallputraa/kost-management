<?php

namespace App\Http\Controllers;

use App\Models\Contract;
use App\Models\MeterReading;
use App\Models\PropertySetting;
use App\Services\BillingService;
use Illuminate\Http\Request;

class MeterReadingController extends Controller
{
    public function index(Request $request)
    {
        $month = (int) $request->input('month', now()->month);
        $year = (int) $request->input('year', now()->year);
        $setting = PropertySetting::firstOrFail();

        $activeContracts = Contract::with(['room', 'tenant'])
            ->where('status', 'active')
            ->get()
            ->map(function ($contract) use ($month, $year) {
                $existing = MeterReading::where('contract_id', $contract->id)
                    ->where('period_month', $month)
                    ->where('period_year', $year)
                    ->first();

                // Ambil meteran akhir bulan sebelumnya sebagai acuan meteran awal bulan ini
                $lastReading = MeterReading::where('contract_id', $contract->id)
                    ->where(function ($q) use ($month, $year) {
                        $q->where('period_year', '<', $year)
                          ->orWhere(function ($q2) use ($month, $year) {
                              $q2->where('period_year', $year)->where('period_month', '<', $month);
                          });
                    })
                    ->orderByDesc('period_year')
                    ->orderByDesc('period_month')
                    ->first();

                $contract->current_reading = $existing;
                $contract->is_recorded = (bool) $existing;
                $contract->default_prev_elec = (float) ($existing?->prev_electricity ?? $lastReading?->curr_electricity ?? $contract->initial_electricity_meter);
                $contract->default_prev_water = (float) ($existing?->prev_water ?? $lastReading?->curr_water ?? $contract->initial_water_meter);

                return $contract;
            });

        return view('meters.index', compact('activeContracts', 'month', 'year', 'setting'));
    }

    public function storeBulk(Request $request, BillingService $billingService)
    {
        $validated = $request->validate([
            'month' => 'required|integer|min:1|max:12',
            'year' => 'required|integer|min:2024|max:2100',
            'readings' => 'required|array',
            'readings.*.prev_electricity' => 'required|numeric|min:0',
            'readings.*.curr_electricity' => 'required|numeric|gte:readings.*.prev_electricity',
            'readings.*.prev_water' => 'required|numeric|min:0',
            'readings.*.curr_water' => 'required|numeric|gte:readings.*.prev_water',
        ], [
            'readings.*.curr_electricity.gte' => 'Angka meteran listrik terbaru tidak boleh lebih kecil dari meteran sebelumnya.',
            'readings.*.curr_water.gte' => 'Angka meteran air terbaru tidak boleh lebih kecil dari meteran sebelumnya.',
        ]);

        foreach ($validated['readings'] as $contractId => $data) {
            MeterReading::updateOrCreate(
                [
                    'contract_id' => $contractId,
                    'period_month' => $validated['month'],
                    'period_year' => $validated['year'],
                ],
                [
                    'prev_electricity' => $data['prev_electricity'],
                    'curr_electricity' => $data['curr_electricity'],
                    'prev_water' => $data['prev_water'],
                    'curr_water' => $data['curr_water'],
                    'recorded_by' => $request->user()->id,
                ]
            );
        }

        if ($request->boolean('generate_invoice') && $request->user()->can('invoice.generate')) {
            $created = $billingService->generateMonthlyInvoices((int) $validated['month'], (int) $validated['year']);
            return redirect()->route('invoices.index')
                ->with('success', "Meteran tersimpan & {$created} tagihan bulanan berhasil diterbitkan.");
        }

        return back()->with('success', 'Data pencatatan meteran listrik dan air berhasil disimpan.');
    }
}