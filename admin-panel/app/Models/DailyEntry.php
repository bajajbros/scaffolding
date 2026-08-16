<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DailyEntry extends Model
{
    use HasFactory;

    protected $fillable = [
        'rental_site_id',
        'date',
        'slip_no',
        'total_staff',
        'total_area',
        'total_amount',
    ];

    protected $casts = [
        'date' => 'datetime',
    ];

    public function site()
    {
        return $this->belongsTo(RentalSite::class, 'rental_site_id');
    }
}
