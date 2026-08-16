<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'vendor_id',
        'receipt_number',
        'rental_site_id',
        'date',
        'charge_type',
        'mode',
        'amount',
        'notes',
    ];

    protected $casts = [
        'date' => 'datetime',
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
