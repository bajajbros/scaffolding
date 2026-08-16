<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RentalSite extends Model
{
    use HasFactory;

    protected $fillable = [
        'vendor_id',
        'site_id',
        'party_name',
        'phone',
        'gst_number',
        'billing_address',
        'shifting_address',
        'account_type',
        'gst_type',
        'security_deposit',
    ];

    public function vendor()
    {
        return $this->belongsTo(Vendor::class);
    }

    public function gatePasses()
    {
        return $this->hasMany(GatePass::class);
    }

    public function saleInvoices()
    {
        return $this->hasMany(SaleInvoice::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function dailyEntries()
    {
        return $this->hasMany(DailyEntry::class);
    }
}
