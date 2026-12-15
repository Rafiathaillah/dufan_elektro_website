<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StockInItem extends Model
{
    Use HasFactory;

    protected $fillable = [
        'stock_in_id',
        'product_id',
        'quantity',
    ];
}
