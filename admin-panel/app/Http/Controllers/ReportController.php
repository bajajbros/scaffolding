<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Payment;
use App\Models\SaleInvoice;
use App\Models\Vendor;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index()
    {
        $auditLogs = AuditLog::latest()->paginate(15);

        $totalRevenue = SaleInvoice::where('is_cancelled', false)->sum('grand_total');
        $totalGstCollected = SaleInvoice::where('is_cancelled', false)->sum('gst_amount');
        $totalTdsDeducted = Payment::where('charge_type', 'TDS Deduct')->sum('amount');
        $totalSecurityHeld = Vendor::sum('security_deposit');

        return view('reports.index', compact(
            'auditLogs',
            'totalRevenue',
            'totalGstCollected',
            'totalTdsDeducted',
            'totalSecurityHeld'
        ));
    }
}
