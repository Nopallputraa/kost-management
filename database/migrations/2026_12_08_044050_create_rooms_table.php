<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rooms', function (Blueprint $table) {
            $table->id();
            $table->string('room_number', 20)->unique(); // Contoh: A-01, B-12
            $table->unsignedTinyInteger('floor')->default(1);
            $table->string('type', 50); // Contoh: Standard Non-AC, Deluxe AC
            $table->decimal('monthly_price', 12, 2);
            $table->json('facilities')->nullable(); // Contoh: ["Kasur", "Lemari", "AC", "Kamar Mandi Dalam"]
            $table->enum('status', ['available', 'occupied', 'maintenance'])->default('available');
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rooms');
    }
};