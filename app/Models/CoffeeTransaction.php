<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CoffeeTransaction extends Model
{
    protected $table = 'transactions';

    protected $fillable = [
        'batch_code',
        'harvest_id',
        'farmer_id',
        'transaction_date',
        'weight_kg',
        'price_per_kg',
        'total_amount',
        'status'
    ];

    public function farmer()
    {
        return $this->belongsTo(Farmer::class);
    }

    public function harvest()
    {
        return $this->belongsTo(Harvest::class);
    }

    public function qualityCheck()
    {
        return $this->hasOne(QualityCheck::class, 'transaction_id');
    }

    public function payments()
    {
        return $this->hasMany(Payment::class, 'transaction_id');
    }
    public function inventory()
    {
        return $this->hasOne(Inventory::class, 'transaction_id');
    }
}