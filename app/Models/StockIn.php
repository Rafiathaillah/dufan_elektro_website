<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StockIn extends Model
{
    Use HasFactory;

    protected $fillable = [
        'supplier_id',
        'location_id',
        'user_id',
        'invoice_number',
        'received_date',
    ];
}
