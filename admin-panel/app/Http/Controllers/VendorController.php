<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Vendor;
use Illuminate\Http\Request;

class VendorController extends Controller
{
    public function index(Request $request)
    {
        $statusFilter = $request->get('status', 'all');

        $query = Vendor::withCount(['sites', 'saleInvoices', 'gatePasses']);

        if ($statusFilter === 'active') {
            $query->where('status', 'Active');
        } elseif ($statusFilter === 'blocked') {
            $query->where('status', 'Blocked');
        } elseif ($statusFilter === 'pending') {
            $query->where('status', 'Pending');
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('vendor_code', 'like', "%{$search}%")
                  ->orWhere('gst_number', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        $vendors = $query->latest()->paginate(10);

        return view('users.index', compact('vendors', 'statusFilter'));
    }

    public function show(Vendor $vendor)
    {
        $vendor->load(['sites', 'saleInvoices.items', 'gatePasses.site', 'payments.site']);

        $totalInvoiced = $vendor->saleInvoices->where('is_cancelled', false)->sum('grand_total');
        $totalPayments = $vendor->payments->whereIn('charge_type', ['Bill Payment', 'Security Deposit', 'Security Adjust'])->sum('amount');
        $totalTds = $vendor->payments->where('charge_type', 'TDS Deduct')->sum('amount');
        $netBalance = $totalInvoiced - $totalPayments;

        return view('users.show', compact('vendor', 'totalInvoiced', 'totalPayments', 'totalTds', 'netBalance'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'contact_person' => 'nullable|string',
            'email' => 'nullable|email',
            'phone' => 'required|string',
            'gst_number' => 'nullable|string',
            'billing_address' => 'nullable|string',
            'account_type' => 'required|string',
            'credit_limit' => 'required|numeric|min:0',
            'security_deposit' => 'required|numeric|min:0',
        ]);

        $nextCode = 'VND-' . str_pad(Vendor::count() + 101, 3, '0', STR_PAD_LEFT);
        $validated['vendor_code'] = $nextCode;
        $validated['status'] = 'Active';
        $validated['is_verified'] = true;
        $validated['registered_at'] = now();

        $vendor = Vendor::create($validated);

        AuditLog::create([
            'admin_name' => 'Super Admin',
            'action' => 'Registered Vendor',
            'target' => "{$vendor->name} ({$nextCode})",
            'details' => "Created new vendor profile with credit limit ₹" . number_format($vendor->credit_limit),
        ]);

        return redirect()->route('users.show', $vendor)->with('success', "Vendor account {$nextCode} created successfully!");
    }

    public function toggleBlock(Request $request, Vendor $vendor)
    {
        if ($vendor->status === 'Blocked') {
            $vendor->update([
                'status' => 'Active',
                'block_reason' => null,
            ]);
            $action = 'Unblocked Account';
            $msg = "Vendor account {$vendor->vendor_code} has been UNBLOCKED and activated!";
        } else {
            $reason = $request->input('reason', 'Blocked by Super Admin');
            $vendor->update([
                'status' => 'Blocked',
                'block_reason' => $reason,
            ]);
            $action = 'Blocked Account';
            $msg = "Vendor account {$vendor->vendor_code} has been BLOCKED!";
        }

        AuditLog::create([
            'admin_name' => 'Super Admin',
            'action' => $action,
            'target' => "{$vendor->name} ({$vendor->vendor_code})",
            'details' => $vendor->block_reason ?? 'Account activated cleanly.',
        ]);

        return redirect()->back()->with('success', $msg);
    }

    public function verifyKyc(Vendor $vendor)
    {
        $newStatus = !$vendor->is_verified;
        $vendor->update([
            'is_verified' => $newStatus,
            'status' => ($newStatus && $vendor->status === 'Pending') ? 'Active' : $vendor->status,
        ]);

        AuditLog::create([
            'admin_name' => 'Super Admin',
            'action' => $newStatus ? 'Verified KYC' : 'Revoked KYC',
            'target' => "{$vendor->name} ({$vendor->vendor_code})",
            'details' => $newStatus ? 'Verified GSTIN and company documents.' : 'KYC status reverted.',
        ]);

        return redirect()->back()->with('success', "Vendor KYC status updated successfully!");
    }

    public function update(Request $request, Vendor $vendor)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'contact_person' => 'nullable|string',
            'email' => 'nullable|email',
            'phone' => 'required|string',
            'gst_number' => 'nullable|string',
            'billing_address' => 'nullable|string',
            'account_type' => 'required|string',
            'credit_limit' => 'required|numeric|min:0',
            'security_deposit' => 'required|numeric|min:0',
        ]);

        $vendor->update($validated);

        return redirect()->back()->with('success', 'Vendor profile updated successfully!');
    }
}
