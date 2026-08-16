<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transporter extends Model
{
    use HasFactory;

    protected $fillable = [
        'transporter_code',
        'company_name',
        'owner_name',
        'phone',
        'gst_number',
        'status',
        'pending_freight_balance',
    ];

    public function vehicles()
    {
        return $this->hasMany(Vehicle::class);
    }

    public function drivers()
    {
        return $this->hasMany(Driver::class);
    }

    public function gatePasses()
    {
        return $this->hasMany(GatePass::class);
    }
}
