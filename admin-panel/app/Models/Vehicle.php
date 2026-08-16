<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vehicle extends Model
{
    use HasFactory;

    protected $fillable = [
        'transporter_id',
        'vehicle_number',
        'vehicle_type',
        'capacity_tons',
    ];

    public function transporter()
    {
        return $this->belongsTo(Transporter::class);
    }
}
