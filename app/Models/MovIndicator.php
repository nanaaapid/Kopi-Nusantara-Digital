<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MovIndicator extends Model
{
    protected $fillable = [
        'indicator_name',
        'baseline_value',
        'target_value',
        'actual_value',
        'target_operator',
        'unit',
        'measurement_period',
        'notes'
    ];
}
