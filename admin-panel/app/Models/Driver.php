<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Driver extends Model
{
    use HasFactory;

    protected $fillable = [
        'transporter_id',
        'driver_name',
        'phone',
        'license_no',
    ];

    public function transporter()
    {
        return $this->belongsTo(Transporter::class);
    }
}
