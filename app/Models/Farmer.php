<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Farmer extends Model
{
    protected $fillable = [
        'farmer_code',
        'name',
        'phone',
        'village',
        'region'
    ];

    public function harvests()
    {
        return $this->hasMany(Harvest::class);
    }

    public function transactions()
    {
        return $this->hasMany(CoffeeTransaction::class);
    }
}