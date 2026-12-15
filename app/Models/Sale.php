<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sale extends Model
{
    Use HasFactory;

    protected $fillable = [
        'location_id',
        'user_id',
        'sale_date',
        'note',
    ];
}
