<?php

namespace App\Http\Controllers;

use App\Models\SaleInvoice;
use App\Models\SaleInvoiceItem;
use Illuminate\Http\Request;

class GstReportController extends Controller
{
    public function index()
    {
        $invoices = SaleInvoice::with('items')->where('is_cancelled', false)->latest()->get();

        $totalTaxable = $invoices->sum('taxable_value');
        $totalGst = $invoices->sum('gst_amount');
        $cgstTotal = $invoices->where('gst_type', 'CGST+SGST')->sum('gst_amount') / 2;
        $sgstTotal = $cgstTotal;
        $igstTotal = $invoices->where('gst_type', 'IGST')->sum('gst_amount');

        $hsnSummary = SaleInvoiceItem::selectRaw('hsn_code, SUM(qty) as total_qty, SUM(amount) as total_taxable')
            ->groupBy('hsn_code')
            ->get();

        return view('gst.index', compact('invoices', 'totalTaxable', 'totalGst', 'cgstTotal', 'sgstTotal', 'igstTotal', 'hsnSummary'));
    }
}
