<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\RentalSite;
use App\Models\SaleInvoice;
use Illuminate\Http\Request;

class LedgerController extends Controller
{
    public function index(Request $request)
    {
        $siteId = $request->get('site_id');
        $sites = RentalSite::all();

        $selectedSite = $siteId ? RentalSite::find($siteId) : $sites->first();

        $invoices = SaleInvoice::when($selectedSite, function($q) use ($selectedSite) {
            return $q->where('rental_site_id', $selectedSite->id);
        })->get();

        $payments = Payment::when($selectedSite, function($q) use ($selectedSite) {
            return $q->where('rental_site_id', $selectedSite->id);
        })->get();

        $totalInvoices = $invoices->sum('grand_total');
        $totalPayments = $payments->whereIn('charge_type', ['Bill Payment', 'Security Deposit', 'Security Adjust'])->sum('amount');
        $totalTds = $payments->where('charge_type', 'TDS Deduct')->sum('amount');
        $securityReceived = $payments->where('charge_type', 'Security Deposit')->sum('amount');

        $netOutstanding = $totalInvoices - $totalPayments;

        return view('ledger.index', compact(
            'sites',
            'selectedSite',
            'invoices',
            'payments',
            'totalInvoices',
            'totalPayments',
            'totalTds',
            'securityReceived',
            'netOutstanding'
        ));
    }

    public function storePayment(Request $request)
    {
        $validated = $request->validate([
            'rental_site_id' => 'required|exists:rental_sites,id',
            'charge_type' => 'required|string',
            'mode' => 'required|string',
            'amount' => 'required|numeric|min:1',
            'notes' => 'nullable|string',
        ]);

        $receiptNo = 'PAY-' . rand(1000, 9999);
        $validated['receipt_number'] = $receiptNo;
        $validated['date'] = now();

        Payment::create($validated);

        return redirect()->route('ledger.index', ['site_id' => $validated['rental_site_id']])
                         ->with('success', "Payment {$receiptNo} recorded successfully!");
    }
}
