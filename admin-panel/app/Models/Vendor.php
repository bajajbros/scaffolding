<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vendor extends Model
{
    use HasFactory;

    protected $fillable = [
        'vendor_code',
        'name',
        'contact_person',
        'email',
        'phone',
        'gst_number',
        'billing_address',
        'account_type',
        'status',
        'block_reason',
        'is_verified',
        'credit_limit',
        'security_deposit',
        'registered_at',
    ];

    protected $casts = [
        'is_verified' => 'boolean',
        'registered_at' => 'datetime',
    ];

    public function sites()
    {
        return $this->hasMany(RentalSite::class);
    }

    public function saleInvoices()
    {
        return $this->hasMany(SaleInvoice::class);
    }

    public function gatePasses()
    {
        return $this->hasMany(GatePass::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function purchases()
    {
        return $this->hasMany(Purchase::class);
    }

    public function expenses()
    {
        return $this->hasMany(Expense::class);
    }

    public function challans()
    {
        return $this->hasMany(Challan::class);
    }

    public function reminders()
    {
        return $this->hasMany(Reminder::class);
    }
}
