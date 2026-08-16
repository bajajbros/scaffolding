<?php

namespace App\Http\Controllers;

use App\Models\Challan;
use App\Models\RentalSite;
use App\Models\Vendor;
use Illuminate\Http\Request;

class ChallanController extends Controller
{
    public function index()
    {
        $challans = Challan::with(['site', 'vendor'])->latest()->paginate(10);
        $sites = RentalSite::all();

        return view('challans.index', compact('challans', 'sites'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'type' => 'required|string',
            'rental_site_id' => 'required|exists:rental_sites,id',
            'damaged_cost' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string',
        ]);

        $challanNo = 'CHN-' . date('Y') . '/' . str_pad(Challan::count() + 1, 3, '0', STR_PAD_LEFT);
        $validated['challan_no'] = $challanNo;
        $validated['date'] = now();
        $validated['status'] = 'Completed';

        Challan::create($validated);

        return redirect()->route('challans.index')->with('success', "Challan {$challanNo} generated successfully!");
    }
}
