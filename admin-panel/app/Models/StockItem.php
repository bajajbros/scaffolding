<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StockItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'item_id',
        'title',
        'category',
        'size',
        'quantity',
        'available',
        'dispatch',
        'rate',
        'sale_rate',
        'weight',
        'value',
    ];
}
