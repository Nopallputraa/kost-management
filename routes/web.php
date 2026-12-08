<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FinancialReportController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\MaintenanceTicketController;
use App\Http\Controllers\MeterReadingController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PropertySettingController;
use App\Http\Controllers\RolePermissionController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\TenantContractController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware(['auth', 'verified'])->group(function () {
    // Dashboard adaptif (Owner/Penjaga vs Penghuni)
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Modul Kamar & Okupansi
    Route::get('/rooms', [RoomController::class, 'index'])
        ->middleware('permission:room.view')
        ->name('rooms.index');
    Route::post('/rooms', [RoomController::class, 'store'])
        ->middleware('permission:room.manage')
        ->name('rooms.store');
    Route::put('/rooms/{room}', [RoomController::class, 'update'])
        ->middleware('permission:room.manage')
        ->name('rooms.update');
    Route::patch('/rooms/{room}/status', [RoomController::class, 'updateStatus'])
        ->middleware('permission:room.status_update')
        ->name('rooms.update-status');
    Route::delete('/rooms/{room}', [RoomController::class, 'destroy'])
        ->middleware('permission:room.manage')
        ->name('rooms.destroy');

    // Modul Kontrak & Penghuni
    Route::get('/contracts', [TenantContractController::class, 'index'])
        ->middleware('permission:contract.view|contract.view_own')
        ->name('contracts.index');
    Route::post('/contracts/check-in', [TenantContractController::class, 'storeCheckIn'])
        ->middleware('permission:contract.manage')
        ->name('contracts.check-in');
    Route::post('/contracts/{contract}/check-out', [TenantContractController::class, 'checkOut'])
        ->middleware('permission:contract.manage')
        ->name('contracts.check-out');
    Route::get('/tenants/{tenantProfile}/ktp', [TenantContractController::class, 'showKtp'])
        ->middleware('permission:tenant.view')
        ->name('tenants.ktp');

    // Modul Input Meteran Listrik & Air
    Route::get('/meters', [MeterReadingController::class, 'index'])
        ->middleware('permission:meter.input')
        ->name('meters.index');
    Route::post('/meters/bulk', [MeterReadingController::class, 'storeBulk'])
        ->middleware('permission:meter.input')
        ->name('meters.store-bulk');

    // Modul Tagihan (Invoice) & Verifikasi Pembayaran
    Route::get('/invoices', [InvoiceController::class, 'index'])
        ->middleware('permission:invoice.view_all|invoice.view_own')
        ->name('invoices.index');
    Route::post('/invoices/generate', [InvoiceController::class, 'generateNow'])
        ->middleware('permission:invoice.generate')
        ->name('invoices.generate');
    Route::post('/invoices/{invoice}/upload-proof', [InvoiceController::class, 'uploadProof'])
        ->middleware('permission:payment.upload')
        ->name('invoices.upload-proof');
    Route::post('/payment-proofs/{paymentProof}/verify', [InvoiceController::class, 'verifyProof'])
        ->middleware('permission:payment.verify')
        ->name('payment-proofs.verify');
    Route::get('/payment-proofs/{paymentProof}/file', [InvoiceController::class, 'showProofFile'])
        ->name('payment-proofs.file');

    // Modul Tiket Komplain & Perbaikan Fasilitas
    Route::get('/tickets', [MaintenanceTicketController::class, 'index'])
        ->middleware('permission:ticket.view_all|ticket.create')
        ->name('tickets.index');
    Route::post('/tickets', [MaintenanceTicketController::class, 'store'])
        ->middleware('permission:ticket.create')
        ->name('tickets.store');
    Route::put('/tickets/{ticket}', [MaintenanceTicketController::class, 'updateStatus'])
        ->middleware('permission:ticket.process')
        ->name('tickets.update');

    // Modul Laporan Keuangan
    Route::get('/reports/financial', [FinancialReportController::class, 'index'])
        ->middleware('permission:report.financial')
        ->name('reports.financial');

    // Modul Pengaturan Tarif Dasar
    Route::get('/settings/property', [PropertySettingController::class, 'edit'])
        ->middleware('permission:setting.manage')
        ->name('settings.property.edit');
    Route::put('/settings/property', [PropertySettingController::class, 'update'])
        ->middleware('permission:setting.manage')
        ->name('settings.property.update');

    // Modul Pengaturan Master Fasilitas Kamar
    Route::get('/settings/facilities', [RoomController::class, 'facilitiesIndex'])
        ->middleware('permission:facility.manage')
        ->name('settings.facilities.index');
    Route::post('/settings/facilities', [RoomController::class, 'storeFacility'])
        ->middleware('permission:facility.manage')
        ->name('facilities.store');
    Route::delete('/settings/facilities/{facilityOption}', [RoomController::class, 'destroyFacility'])
        ->middleware('permission:facility.manage')
        ->name('facilities.destroy');

    // Modul Matriks Hak Akses (Role & Permission)
    Route::get('/settings/permissions', [RolePermissionController::class, 'index'])
        ->middleware('permission:role.manage')
        ->name('settings.permissions.index');
    Route::put('/settings/permissions', [RolePermissionController::class, 'update'])
        ->middleware('permission:role.manage')
        ->name('settings.permissions.update');

    // Profile Breeze
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';