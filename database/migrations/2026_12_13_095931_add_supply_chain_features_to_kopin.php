
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        /*
        |--------------------------------------------------------------------------
        | 1. INVENTORIES
        |--------------------------------------------------------------------------
        | transaction_id menggunakan INT karena transactions.id
        | pada database yang sudah ada bertipe INT.
        */

        Schema::create('inventories', function (Blueprint $table) {

            $table->id();

            $table->integer('transaction_id');

            $table->unique('transaction_id');

            $table->foreign('transaction_id')
                ->references('id')
                ->on('transactions');

            $table->decimal('quantity_in_kg', 10, 2);

            $table->decimal('quantity_available_kg', 10, 2);

            $table->timestamps();

        });


        /*
        |--------------------------------------------------------------------------
        | 2. DISTRIBUTIONS
        |--------------------------------------------------------------------------
        | Mencatat pengiriman kopi dari stok yang tersedia.
        */

        Schema::create('distributions', function (Blueprint $table) {

            $table->id();

            $table->foreignId('inventory_id')
                ->constrained('inventories');

            $table->string('destination');

            $table->string('recipient');

            $table->date('dispatch_date');

            $table->decimal('quantity_kg', 10, 2);

            $table->string('status')->default('Dikirim');

            $table->text('notes')->nullable();

            $table->timestamps();

        });


        /*
        |--------------------------------------------------------------------------
        | 3. MOV INDICATORS
        |--------------------------------------------------------------------------
        | Menyimpan baseline, target, dan realisasi MOV.
        */

        Schema::create('mov_indicators', function (Blueprint $table) {

            $table->id();

            $table->string('indicator_name');

            $table->decimal('baseline_value', 10, 2)->nullable();

            $table->decimal('target_value', 10, 2);

            $table->decimal('actual_value', 10, 2)->nullable();

            $table->string('target_operator')->default('<=');

            $table->string('unit');

            $table->string('measurement_period');

            $table->text('notes')->nullable();

            $table->timestamps();

        });


        /*
        |--------------------------------------------------------------------------
        | 4. INITIAL INVENTORY
        |--------------------------------------------------------------------------
        | Membuat stok awal berdasarkan transaksi yang sudah tersimpan.
        */

        $transactions = DB::table('transactions')->get();

        foreach ($transactions as $transaction) {

            DB::table('inventories')->insert([
                'transaction_id' => $transaction->id,
                'quantity_in_kg' => $transaction->weight_kg,
                'quantity_available_kg' => $transaction->weight_kg,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

        }


        /*
        |--------------------------------------------------------------------------
        | 5. INITIAL MOV INDICATORS
        |--------------------------------------------------------------------------
        | Target berdasarkan perencanaan MOV pada laporan proyek.
        */

        DB::table('mov_indicators')->insert([

            [
                'indicator_name' => 'Selisih Catatan Operasional',
                'baseline_value' => 16,
                'target_value' => 5,
                'actual_value' => null,
                'target_operator' => '<=',
                'unit' => '%',
                'measurement_period' => '6 bulan setelah implementasi',
                'notes' => 'Target maksimal selisih pencatatan.',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'indicator_name' => 'Rata-rata Waktu Pembayaran',
                'baseline_value' => 14,
                'target_value' => 5,
                'actual_value' => null,
                'target_operator' => '<=',
                'unit' => 'hari',
                'measurement_period' => '6 bulan setelah implementasi',
                'notes' => 'Target maksimal waktu pembayaran.',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'indicator_name' => 'Kegagalan Memenuhi Standar Layanan',
                'baseline_value' => 19,
                'target_value' => 10,
                'actual_value' => null,
                'target_operator' => '<=',
                'unit' => '%',
                'measurement_period' => '6 bulan setelah implementasi',
                'notes' => 'Target maksimal kegagalan standar layanan.',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'indicator_name' => 'Penggunaan Aktif oleh Petani',
                'baseline_value' => null,
                'target_value' => 80,
                'actual_value' => null,
                'target_operator' => '>=',
                'unit' => '%',
                'measurement_period' => '6 bulan setelah implementasi',
                'notes' => 'Target minimal penggunaan aktif.',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'indicator_name' => 'Indeks Biaya per Transaksi',
                'baseline_value' => 100,
                'target_value' => 100,
                'actual_value' => null,
                'target_operator' => '<=',
                'unit' => 'indeks',
                'measurement_period' => '6 bulan setelah implementasi',
                'notes' => 'Indeks biaya dibandingkan kondisi awal.',
                'created_at' => now(),
                'updated_at' => now(),
            ],

        ]);

    }


    public function down(): void
    {
        Schema::dropIfExists('mov_indicators');

        Schema::dropIfExists('distributions');

        Schema::dropIfExists('inventories');

    }
};
