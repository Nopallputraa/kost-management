<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('property_settings', function (Blueprint $table) {
            $table->id();
            $table->string('property_name')->default('Kost Sejahtera');
            $table->text('property_address')->nullable();
            $table->decimal('electricity_rate_per_kwh', 12, 2)->default(1500.00);
            $table->decimal('water_rate_per_m3', 12, 2)->default(5000.00);
            $table->unsignedTinyInteger('default_due_day')->default(10); // Tanggal 10 setiap bulan
            $table->decimal('late_fee_per_day', 12, 2)->default(10000.00);
            $table->text('bank_account_info')->nullable(); // Info rekening tujuan transfer
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('property_settings');
    }
};