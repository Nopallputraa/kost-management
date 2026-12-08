<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('contracts', function (Blueprint $table) {
            $table->id();
            $table->string('contract_code', 30)->unique(); // Contoh: KTR-202612-001
            $table->foreignId('room_id')->constrained()->restrictOnDelete();
            $table->foreignId('tenant_id')->constrained('users')->restrictOnDelete();
            $table->date('start_date');
            $table->date('end_date');
            $table->decimal('agreed_monthly_price', 12, 2); // Kunci harga sewa saat kontrak dibuat
            $table->decimal('deposit_amount', 12, 2)->default(0);
            $table->decimal('initial_electricity_meter', 10, 2)->default(0);
            $table->decimal('initial_water_meter', 10, 2)->default(0);
            $table->enum('status', ['active', 'ended'])->default('active');
            $table->timestamp('checked_out_at')->nullable();
            $table->timestamps();

            $table->index(['status', 'end_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contracts');
    }
};