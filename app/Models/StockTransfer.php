<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StockTransfer extends Model
{
    Use HasFactory;

    protected $fillable = [
        'from_location_id',
        'to_location_id',
        'user_id',
        'transfer_date',
        'note',
    ];
}
