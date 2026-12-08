<?php

namespace App\Console\Commands;

use App\Services\BillingService;
use Illuminate\Console\Command;

class ProcessMonthlyBillingCommand extends Command
{
    protected $signature = 'kost:process-billing';
    protected $description = 'Terbitkan tagihan bulanan dan hitung denda keterlambatan harian';

    public function handle(BillingService $billingService): int
    {
        $generated = $billingService->generateMonthlyInvoices((int) now()->month, (int) now()->year);
        $overdueUpdated = $billingService->applyDailyLateFees();

        $this->info("Selesai: {$generated} tagihan baru diterbitkan, {$overdueUpdated} tagihan terlambat diperbarui.");

        return self::SUCCESS;
    }
}