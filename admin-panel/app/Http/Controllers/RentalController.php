<?php

namespace App\Http\Controllers;

use App\Models\GatePass;
use App\Models\RentalSite;
use Illuminate\Http\Request;

class RentalController extends Controller
{
    public function index(Request $request)
    {
        $sites = RentalSite::withCount(['gatePasses', 'saleInvoices', 'payments'])->get();
        $gatePasses = GatePass::with('site')->latest()->paginate(10);

        return view('rentals.index', compact('sites', 'gatePasses'));
    }

    public function storeSite(Request $request)
    {
        $validated = $request->validate([
            'party_name' => 'required|string|max:255',
            'phone' => 'required|string',
            'gst_number' => 'nullable|string',
            'billing_address' => 'nullable|string',
            'shifting_address' => 'nullable|string',
            'gst_type' => 'required|string',
            'security_deposit' => 'required|numeric|min:0',
        ]);

        $nextId = 'SITE-' . str_pad(RentalSite::count() + 1, 3, '0', STR_PAD_LEFT);
        $validated['site_id'] = $nextId;
        $validated['account_type'] = 'Rent & Sale';

        RentalSite::create($validated);

        return redirect()->route('rentals.index')->with('success', 'Rental site added successfully!');
    }

    public function storeGatePass(Request $request)
    {
        $validated = $request->validate([
            'rental_site_id' => 'required|exists:rental_sites,id',
            'type' => 'required|string',
            'vehicle_no' => 'required|string',
            'driver_name' => 'required|string',
            'transporter_name' => 'nullable|string',
            'transport_amount' => 'required|numeric|min:0',
            'eway_bill_no' => 'nullable|string',
            'total_items_count' => 'required|integer|min:1',
            'total_weight_kgs' => 'required|numeric|min:0',
        ]);

        $nextPassNo = 'GP' . str_pad(GatePass::count() + 1, 3, '0', STR_PAD_LEFT);
        $validated['pass_no'] = $nextPassNo;
        $validated['date'] = now();
        $validated['is_paid_by_client'] = $request->has('is_paid_by_client');

        GatePass::create($validated);

        return redirect()->route('rentals.index')->with('success', "Gate Pass {$nextPassNo} generated successfully!");
    }
}
