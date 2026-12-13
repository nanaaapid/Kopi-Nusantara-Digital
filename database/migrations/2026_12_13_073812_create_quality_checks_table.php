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
        Schema::create('quality_checks', function (Blueprint $table) {

            $table->id();

            $table->foreignId('transaction_id')
                ->constrained('transactions')
                ->unique();

            $table->decimal('moisture_percent', 5, 2);

            $table->decimal('defect_percent', 5, 2);

            $table->string('grade');

            $table->text('notes')->nullable();

            $table->timestamps();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('quality_checks');
    }
};
