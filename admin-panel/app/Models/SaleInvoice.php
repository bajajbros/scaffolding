<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SaleInvoice extends Model
{
    use HasFactory;

    protected $fillable = [
        'vendor_id',
        'invoice_no',
        'gate_pass_no',
        'rental_site_id',
        'date',
        'status',
        'buyer_name',
        'buyer_address',
        'buyer_gst',
        'buyer_phone',
        'gst_type',
        'taxable_value',
        'gst_amount',
        'discount_amount',
        'grand_total',
        'vehicle_number',
        'driver_name',
        'transporter_name',
        'eway_bill_no',
        'is_cancelled',
        'cancellation_reason',
    ];

    protected $casts = [
        'date' => 'datetime',
        'is_cancelled' => 'boolean',
    ];

    public function vendor()
    {
        return $this->belongsTo(Vendor::class);
    }

    public function items()
    {
        return $this->hasMany(SaleInvoiceItem::class);
    }

    public function site()
    {
        return $this->belongsTo(RentalSite::class, 'rental_site_id');
    }
}
