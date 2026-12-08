<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('meter_readings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('contract_id')->constrained()->cascadeOnDelete();
            $table->unsignedTinyInteger('period_month'); // 1 - 12
            $table->unsignedSmallInteger('period_year'); // Contoh: 2026
            $table->decimal('prev_electricity', 10, 2);
            $table->decimal('curr_electricity', 10, 2);
            $table->decimal('prev_water', 10, 2);
            $table->decimal('curr_water', 10, 2);
            $table->foreignId('recorded_by')->constrained('users')->restrictOnDelete();
            $table->timestamps();

            $table->unique(['contract_id', 'period_month', 'period_year'], 'unique_contract_period_meter');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('meter_readings');
    }
};