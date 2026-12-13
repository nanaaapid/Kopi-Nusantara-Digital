<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Inventory extends Model
{
    protected $fillable = [
        'transaction_id',
        'quantity_in_kg',
        'quantity_available_kg'
    ];

    public function transaction()
    {
        return $this->belongsTo(
            CoffeeTransaction::class,
            'transaction_id'
        );
    }

    public function distributions()
    {
        return $this->hasMany(Distribution::class);
    }
}
