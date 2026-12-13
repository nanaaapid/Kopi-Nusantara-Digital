<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = [
        'transaction_id',
        'amount',
        'payment_date',
        'method',
        'notes'
    ];

    public function transaction()
    {
        return $this->belongsTo(
            CoffeeTransaction::class,
            'transaction_id'
        );
    }
}