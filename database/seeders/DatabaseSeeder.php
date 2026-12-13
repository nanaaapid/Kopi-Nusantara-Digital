<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

use App\Models\User;
use App\Models\Farmer;
use App\Models\Harvest;
use App\Models\CoffeeTransaction;
use App\Models\QualityCheck;
use App\Models\Payment;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $farmer1 = Farmer::updateOrCreate(
            ['farmer_code' => 'P-001'],
            [
                'name' => 'Hasan Abdullah',
                'phone' => '081234560001',
                'village' => 'Takengon',
                'region' => 'Aceh'
            ]
        );

        $farmer2 = Farmer::updateOrCreate(
            ['farmer_code' => 'P-002'],
            [
                'name' => 'Nur Aisyah',
                'phone' => '081234560002',
                'village' => 'Bittuang',
                'region' => 'Toraja'
            ]
        );

        $farmer3 = Farmer::updateOrCreate(
            ['farmer_code' => 'P-003'],
            [
                'name' => 'Yohanes Meko',
                'phone' => '081234560003',
                'village' => 'Bajawa',
                'region' => 'Flores'
            ]
        );

        User::updateOrCreate(
            ['email' => 'admin@kopinusantara.test'],
            [
                'name' => 'Admin KopiNusantara',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
                'farmer_id' => null
            ]
        );

        User::updateOrCreate(
            ['email' => 'petugas@kopinusantara.test'],
            [
                'name' => 'Petugas Koperasi',
                'password' => Hash::make('petugas123'),
                'role' => 'petugas',
                'farmer_id' => null
            ]
        );

        User::updateOrCreate(
            ['email' => 'petani@kopinusantara.test'],
            [
                'name' => $farmer1->name,
                'password' => Hash::make('petani123'),
                'role' => 'petani',
                'farmer_id' => $farmer1->id
            ]
        );

        User::updateOrCreate(
            ['email' => 'eksportir@kopinusantara.test'],
            [
                'name' => 'Eksportir Demo',
                'password' => Hash::make('eksportir123'),
                'role' => 'eksportir',
                'farmer_id' => null
            ]
        );

        $harvest1 = Harvest::firstOrCreate(
            ['farmer_id' => $farmer1->id, 'harvest_date' => '2026-11-20'],
            [
                'weight_kg' => 120,
                'coffee_type' => 'Arabika',
                'notes' => 'Panen pertama'
            ]
        );

        $harvest2 = Harvest::firstOrCreate(
            ['farmer_id' => $farmer2->id, 'harvest_date' => '2026-11-22'],
            [
                'weight_kg' => 95.5,
                'coffee_type' => 'Arabika',
                'notes' => 'Panen kebun utama'
            ]
        );

        $transaction1 = CoffeeTransaction::firstOrCreate(
            ['batch_code' => 'KN-2026-001'],
            [
                'harvest_id' => $harvest1->id,
                'farmer_id' => $farmer1->id,
                'transaction_date' => '2026-11-21',
                'weight_kg' => 120,
                'price_per_kg' => 65000,
                'total_amount' => 7800000,
                'status' => 'Lunas'
            ]
        );

        $transaction2 = CoffeeTransaction::firstOrCreate(
            ['batch_code' => 'KN-2026-002'],
            [
                'harvest_id' => $harvest2->id,
                'farmer_id' => $farmer2->id,
                'transaction_date' => '2026-11-23',
                'weight_kg' => 95.5,
                'price_per_kg' => 62000,
                'total_amount' => 5921000,
                'status' => 'Belum Dibayar'
            ]
        );

        QualityCheck::updateOrCreate(
            ['transaction_id' => $transaction1->id],
            [
                'moisture_percent' => 11.5,
                'defect_percent' => 2,
                'grade' => 'Grade A',
                'notes' => 'Kualitas baik'
            ]
        );

        QualityCheck::updateOrCreate(
            ['transaction_id' => $transaction2->id],
            [
                'moisture_percent' => 12.2,
                'defect_percent' => 3.5,
                'grade' => 'Grade B',
                'notes' => 'Perlu sortir'
            ]
        );

        Payment::firstOrCreate(
            ['transaction_id' => $transaction1->id],
            [
                'amount' => 7800000,
                'payment_date' => '2026-11-25',
                'method' => 'Transfer',
                'notes' => 'Pembayaran penuh'
            ]
        );
    }
}
