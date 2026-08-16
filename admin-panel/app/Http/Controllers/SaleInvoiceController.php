<?php

namespace App\Http\Controllers;

use App\Models\RentalSite;
use App\Models\SaleInvoice;
use App\Models\SaleInvoiceItem;
use App\Models\StockItem;
use Illuminate\Http\Request;

class SaleInvoiceController extends Controller
{
    public function index(Request $request)
    {
        $statusFilter = $request->get('status', 'all');

        $query = SaleInvoice::with(['items', 'site']);

        if ($statusFilter === 'performa') {
            $query->where('status', 'Performa');
        } elseif ($statusFilter === 'tax') {
            $query->where('status', 'Tax');
        }

        $invoices = $query->latest()->paginate(10);
        $sites = RentalSite::all();
        $stockItems = StockItem::all();

        return view('sales.index', compact('invoices', 'sites', 'stockItems', 'statusFilter'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'buyer_name' => 'required|string|max:255',
            'rental_site_id' => 'nullable|exists:rental_sites,id',
            'gst_type' => 'required|string',
            'vehicle_number' => 'nullable|string',
            'driver_name' => 'nullable|string',
            'transporter_name' => 'nullable|string',
            'item_names' => 'required|array|min:1',
            'item_names.*' => 'required|string',
            'rates' => 'required|array|min:1',
            'rates.*' => 'required|numeric|min:0',
            'qtys' => 'required|array|min:1',
            'qtys.*' => 'required|integer|min:1',
        ]);

        $nextPiNo = 'PI-' . (SaleInvoice::count() + 1);

        $taxableValue = 0;
        foreach ($validated['rates'] as $index => $rate) {
            $taxableValue += $rate * $validated['qtys'][$index];
        }

        $gstPercentage = $validated['gst_type'] === 'GST Free' ? 0 : 18;
        $gstAmount = ($taxableValue * $gstPercentage) / 100;
        $grandTotal = $taxableValue + $gstAmount;

        $invoice = SaleInvoice::create([
            'invoice_no' => $nextPiNo,
            'gate_pass_no' => '-',
            'rental_site_id' => $validated['rental_site_id'],
            'date' => now(),
            'status' => 'Performa',
            'buyer_name' => $validated['buyer_name'],
            'gst_type' => $validated['gst_type'],
            'taxable_value' => $taxableValue,
            'gst_amount' => $gstAmount,
            'grand_total' => $grandTotal,
            'vehicle_number' => $validated['vehicle_number'],
            'driver_name' => $validated['driver_name'],
            'transporter_name' => $validated['transporter_name'],
        ]);

        foreach ($validated['item_names'] as $index => $name) {
            SaleInvoiceItem::create([
                'sale_invoice_id' => $invoice->id,
                'item_name' => $name,
                'qty' => $validated['qtys'][$index],
                'rate' => $validated['rates'][$index],
                'amount' => $validated['rates'][$index] * $validated['qtys'][$index],
            ]);
        }

        return redirect()->route('sales.index')->with('success', "Sale PI {$nextPiNo} created successfully!");
    }

    public function addOtherCharge(Request $request, SaleInvoice $saleInvoice)
    {
        $validated = $request->validate([
            'charge_name' => 'required|string|max:255',
            'amount' => 'required|numeric|min:1',
        ]);

        $amount = $validated['amount'];

        SaleInvoiceItem::create([
            'sale_invoice_id' => $saleInvoice->id,
            'item_name' => $validated['charge_name'],
            'qty' => 1,
            'unit' => 'Service',
            'rate' => $amount,
            'amount' => $amount,
        ]);

        $newTaxable = $saleInvoice->taxable_value + $amount;
        $gstRate = $saleInvoice->taxable_value > 0 ? ($saleInvoice->gst_amount / $saleInvoice->taxable_value) : 0.18;
        $newGst = $newTaxable * $gstRate;
        $newGrandTotal = $newTaxable + $newGst - $saleInvoice->discount_amount;

        $saleInvoice->update([
            'taxable_value' => $newTaxable,
            'gst_amount' => $newGst,
            'grand_total' => $newGrandTotal,
        ]);

        return redirect()->route('sales.index')->with('success', "Added other charge {$validated['charge_name']} (₹{$amount}) directly to {$saleInvoice->invoice_no}!");
    }

    public function convertToTax(SaleInvoice $saleInvoice)
    {
        $saleInvoice->update([
            'status' => 'Tax',
            'invoice_no' => 'INV-' . rand(1000, 9999),
        ]);

        return redirect()->route('sales.index')->with('success', "Converted to Tax Invoice successfully!");
    }

    public function cancel(Request $request, SaleInvoice $saleInvoice)
    {
        $saleInvoice->update([
            'is_cancelled' => true,
            'cancellation_reason' => $request->input('reason', 'Cancelled by admin'),
        ]);

        return redirect()->route('sales.index')->with('success', "Invoice {$saleInvoice->invoice_no} marked as CANCELLED!");
    }

    public function showPdf(SaleInvoice $saleInvoice)
    {
        $saleInvoice->load(['items', 'site']);
        return view('sales.show_pdf', compact('saleInvoice'));
    }

    public function destroy(SaleInvoice $saleInvoice)
    {
        $saleInvoice->delete();
        return redirect()->route('sales.index')->with('success', 'Invoice deleted successfully!');
    }
}
