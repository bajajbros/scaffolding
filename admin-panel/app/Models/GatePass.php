<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GatePass extends Model
{
    use HasFactory;

    protected $fillable = [
        'vendor_id',
        'pass_no',
        'rental_site_id',
        'type',
        'date',
        'vehicle_no',
        'driver_name',
        'transporter_name',
        'transport_amount',
        'is_paid_by_client',
        'eway_bill_no',
        'total_items_count',
        'total_weight_kgs',
    ];

    protected $casts = [
        'date' => 'datetime',
        'is_paid_by_client' => 'boolean',
    ];

    public function vendor()
    {
        return $this->belongsTo(Vendor::class);
    }

    public function site()
    {
        return $this->belongsTo(RentalSite::class, 'rental_site_id');
    }
}
