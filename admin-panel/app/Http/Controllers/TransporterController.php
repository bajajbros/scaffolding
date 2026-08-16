<?php

namespace App\Http\Controllers;

use App\Models\Driver;
use App\Models\GatePass;
use App\Models\Transporter;
use App\Models\Vehicle;
use Illuminate\Http\Request;

class TransporterController extends Controller
{
    public function index()
    {
        $transporters = Transporter::with(['vehicles', 'drivers', 'gatePasses'])->latest()->paginate(10);
        $vehicles = Vehicle::with('transporter')->get();
        $drivers = Driver::with('transporter')->get();
        $gatePasses = GatePass::with('site')->whereNotNull('transporter_id')->latest()->take(10)->get();

        return view('transporters.index', compact('transporters', 'vehicles', 'drivers', 'gatePasses'));
    }

    public function storeTransporter(Request $request)
    {
        $validated = $request->validate([
            'company_name' => 'required|string|max:255',
            'owner_name' => 'nullable|string',
            'phone' => 'required|string',
            'gst_number' => 'nullable|string',
        ]);

        $code = 'TRP-' . str_pad(Transporter::count() + 1, 3, '0', STR_PAD_LEFT);
        $validated['transporter_code'] = $code;
        $validated['status'] = 'Active';

        Transporter::create($validated);

        return redirect()->route('transporters.index')->with('success', "Transporter agency {$code} registered successfully!");
    }

    public function storeVehicle(Request $request)
    {
        $validated = $request->validate([
            'transporter_id' => 'required|exists:transporters,id',
            'vehicle_number' => 'required|string|unique:vehicles,vehicle_number',
            'vehicle_type' => 'required|string',
            'capacity_tons' => 'required|numeric|min:0.5',
        ]);

        Vehicle::create($validated);

        return redirect()->route('transporters.index')->with('success', 'Vehicle added to transporter fleet!');
    }

    public function storeDriver(Request $request)
    {
        $validated = $request->validate([
            'transporter_id' => 'required|exists:transporters,id',
            'driver_name' => 'required|string',
            'phone' => 'required|string',
            'license_no' => 'nullable|string',
        ]);

        Driver::create($validated);

        return redirect()->route('transporters.index')->with('success', 'Driver registered successfully!');
    }
}
