<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Purchase extends Model
{
    use HasFactory;

    protected $fillable = [
        'vendor_id',
        'po_number',
        'supplier_name',
        'supplier_phone',
        'supplier_gst',
        'date',
        'taxable_value',
        'gst_amount',
        'grand_total',
        'status',
    ];

    protected $casts = [
        'date' => 'datetime',
    ];

    public function vendor()
    {
        return $this->belongsTo(Vendor::class);
    }

    public function items()
    {
        return $this->hasMany(PurchaseItem::class);
    }
}
