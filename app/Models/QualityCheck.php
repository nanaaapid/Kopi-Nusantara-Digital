<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QualityCheck extends Model
{
    protected $fillable = [
        'transaction_id',
        'moisture_percent',
        'defect_percent',
        'grade',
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