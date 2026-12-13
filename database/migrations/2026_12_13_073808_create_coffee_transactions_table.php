<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();

            $table->string('batch_code')->unique();

            $table->foreignId('harvest_id')
                ->constrained('harvests');

            $table->foreignId('farmer_id')
                ->constrained('farmers');

            $table->date('transaction_date');
            $table->decimal('weight_kg', 10, 2);
            $table->decimal('price_per_kg', 14, 2);
            $table->decimal('total_amount', 16, 2);

            $table->string('status')->default('Belum Dibayar');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
