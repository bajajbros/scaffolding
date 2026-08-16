<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Challan extends Model
{
    use HasFactory;

    protected $fillable = [
        'vendor_id',
        'rental_site_id',
        'challan_no',
        'type',
        'date',
        'status',
        'damaged_cost',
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
