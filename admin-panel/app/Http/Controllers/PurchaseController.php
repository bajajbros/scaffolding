<?php

namespace App\Http\Controllers;

use App\Models\Purchase;
use App\Models\PurchaseItem;
use App\Models\Vendor;
use Illuminate\Http\Request;

class PurchaseController extends Controller
{
    public function index()
    {
        $purchases = Purchase::with(['items', 'vendor'])->latest()->paginate(10);
        $vendors = Vendor::all();

        return view('purchases.index', compact('purchases', 'vendors'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'supplier_name' => 'required|string|max:255',
            'vendor_id' => 'nullable|exists:vendors,id',
            'supplier_phone' => 'nullable|string',
            'supplier_gst' => 'nullable|string',
            'item_name' => 'required|string',
            'qty' => 'required|integer|min:1',
            'rate' => 'required|numeric|min:0',
        ]);

        $poNumber = 'PO-' . date('Y') . '/' . str_pad(Purchase::count() + 1, 3, '0', STR_PAD_LEFT);
        $taxable = $validated['qty'] * $validated['rate'];
        $gst = $taxable * 0.18;
        $grandTotal = $taxable + $gst;

        $purchase = Purchase::create([
            'po_number' => $poNumber,
            'vendor_id' => $validated['vendor_id'],
            'supplier_name' => $validated['supplier_name'],
            'supplier_phone' => $validated['supplier_phone'],
            'supplier_gst' => $validated['supplier_gst'],
            'date' => now(),
            'taxable_value' => $taxable,
            'gst_amount' => $gst,
            'grand_total' => $grandTotal,
            'status' => 'Received',
        ]);

        PurchaseItem::create([
            'purchase_id' => $purchase->id,
            'item_name' => $validated['item_name'],
            'qty' => $validated['qty'],
            'rate' => $validated['rate'],
            'amount' => $taxable,
        ]);

        return redirect()->route('purchases.index')->with('success', "Purchase Order {$poNumber} created successfully!");
    }
}
