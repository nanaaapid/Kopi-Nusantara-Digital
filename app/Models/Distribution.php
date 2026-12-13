<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Distribution extends Model
{
    protected $fillable = [
        'inventory_id',
        'destination',
        'recipient',
        'dispatch_date',
        'quantity_kg',
        'status',
        'notes'
    ];

    public function inventory()
    {
        return $this->belongsTo(Inventory::class);
    }
}
