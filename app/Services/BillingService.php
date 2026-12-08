<?php

namespace App\Services;

use App\Models\Contract;
use App\Models\Invoice;
use App\Models\MeterReading;
use App\Models\PropertySetting;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class BillingService
{
    /**
     * Terbitkan tagihan bulanan untuk seluruh kontrak aktif pada periode (bulan & tahun) tertentu.
     */
    public function generateMonthlyInvoices(int $month, int $year): int
    {
        $setting = PropertySetting::firstOrFail();
        $billingPeriod = Carbon::createFromDate($year, $month, 1)->startOfDay();
        $dueDate = Carbon::createFromDate($year, $month, min($setting->default_due_day, 28))->startOfDay();

        $activeContracts = Contract::with('room')
            ->where('status', 'active')
            ->whereDate('start_date', '<=', $billingPeriod->copy()->endOfMonth())
            ->get();

        $generatedCount = 0;

        foreach ($activeContracts as $contract) {
            // Hindari duplikasi tagihan pada periode yang sama
            $exists = Invoice::where('contract_id', $contract->id)
                ->whereDate('billing_period', $billingPeriod->toDateString())
                ->exists();

            if ($exists) {
                continue;
            }

            DB::transaction(function () use ($contract, $setting, $billingPeriod, $dueDate, $month, $year, &$generatedCount) {
                $meter = MeterReading::where('contract_id', $contract->id)
                    ->where('period_month', $month)
                    ->where('period_year', $year)
                    ->first();

                $items = [];
                $subtotal = 0;

                // 1. Item Sewa Kamar Bulanan
                $rentPrice = (float) $contract->agreed_monthly_price;
                $items[] = [
                    'item_type' => 'rent',
                    'description' => "Sewa Kamar {$contract->room->room_number} - Periode " . $billingPeriod->translatedFormat('F Y'),
                    'quantity' => 1,
                    'unit_price' => $rentPrice,
                    'subtotal' => $rentPrice,
                ];
                $subtotal += $rentPrice;

                // 2. Item Pemakaian Listrik & Air (jika meteran sudah dicatat)
                if ($meter) {
                    $kwhUsed = max(0, (float) $meter->curr_electricity - (float) $meter->prev_electricity);
                    $elecCost = $kwhUsed * (float) $setting->electricity_rate_per_kwh;

                    if ($kwhUsed > 0) {
                        $items[] = [
                            'item_type' => 'electricity',
                            'description' => "Listrik ({$meter->prev_electricity} → {$meter->curr_electricity} kWh)",
                            'quantity' => $kwhUsed,
                            'unit_price' => (float) $setting->electricity_rate_per_kwh,
                            'subtotal' => $elecCost,
                        ];
                        $subtotal += $elecCost;
                    }

                    $waterUsed = max(0, (float) $meter->curr_water - (float) $meter->prev_water);
                    $waterCost = $waterUsed * (float) $setting->water_rate_per_m3;

                    if ($waterUsed > 0) {
                        $items[] = [
                            'item_type' => 'water',
                            'description' => "Air Bersih ({$meter->prev_water} → {$meter->curr_water} m³)",
                            'quantity' => $waterUsed,
                            'unit_price' => (float) $setting->water_rate_per_m3,
                            'subtotal' => $waterCost,
                        ];
                        $subtotal += $waterCost;
                    }
                }

                $invoiceNumber = sprintf('INV-%s-%04d', $billingPeriod->format('Ym'), $contract->id . rand(10, 99));

                $invoice = Invoice::create([
                    'invoice_number' => $invoiceNumber,
                    'contract_id' => $contract->id,
                    'meter_reading_id' => $meter?->id,
                    'billing_period' => $billingPeriod->toDateString(),
                    'due_date' => $dueDate->toDateString(),
                    'subtotal_amount' => $subtotal,
                    'late_fee_amount' => 0,
                    'total_amount' => $subtotal,
                    'status' => 'unpaid',
                ]);

                $invoice->items()->createMany($items);
                $generatedCount++;
            });
        }

        return $generatedCount;
    }

    /**
     * Hitung ulang denda keterlambatan harian untuk tagihan belum lunas yang lewat jatuh tempo.
     */
    public function applyDailyLateFees(): int
    {
        $setting = PropertySetting::firstOrFail();
        $today = Carbon::today();
        $updatedCount = 0;

        $overdueInvoices = Invoice::whereIn('status', ['unpaid', 'overdue', 'rejected'])
            ->whereDate('due_date', '<', $today)
            ->get();

        foreach ($overdueInvoices as $invoice) {
            $daysLate = $invoice->due_date->diffInDays($today);
            $lateFee = $daysLate * (float) $setting->late_fee_per_day;
            $newTotal = (float) $invoice->subtotal_amount + $lateFee;

            $invoice->update([
                'status' => 'overdue',
                'late_fee_amount' => $lateFee,
                'total_amount' => $newTotal,
            ]);

            $updatedCount++;
        }

        return $updatedCount;
    }
}