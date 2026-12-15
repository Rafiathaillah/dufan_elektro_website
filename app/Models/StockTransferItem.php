<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StockTransferItem extends Model
{
    Use HasFactory;

    protected $fillable = [
        'stock_transfer_id',
        'product_id',
        'quantity',
    ];
}
