<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Harvest extends Model
{
    protected $fillable = [
        'farmer_id',
        'harvest_date',
        'estimated_weight_kg',
        'weight_kg',
        'coffee_type',
        'notes',
        'client_uuid'
    ];

    public function farmer()
    {
        return $this->belongsTo(Farmer::class);
    }

    public function transaction()
    {
        return $this->hasOne(CoffeeTransaction::class);
    }
}