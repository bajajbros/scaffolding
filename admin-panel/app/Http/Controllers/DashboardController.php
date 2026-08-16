<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\GatePass;
use App\Models\Payment;
use App\Models\RentalSite;
use App\Models\SaleInvoice;
use App\Models\StockItem;
use App\Models\Vendor;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalVendors = Vendor::count();
        $activeVendors = Vendor::where('status', 'Active')->count();
        $blockedVendors = Vendor::where('status', 'Blocked')->count();
        $pendingVendors = Vendor::where('status', 'Pending')->count();

        $totalPlatformRevenue = SaleInvoice::where('is_cancelled', false)->sum('grand_total');
        $totalSecurityDeposits = Vendor::sum('security_deposit');
        $totalActiveSites = RentalSite::count();
        $totalStockValue = StockItem::sum('value');

        $recentVendors = Vendor::withCount(['sites', 'saleInvoices'])->latest()->take(5)->get();
        $recentAuditLogs = AuditLog::latest()->take(5)->get();

        $months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul'];
        $vendorGrowth = [1, 2, 2, 3, 3, 4, 4];
        $revenueData = [120000, 240000, 310000, 450000, 520000, 680000, 1526200];

        return view('dashboard', compact(
            'totalVendors',
            'activeVendors',
            'blockedVendors',
            'pendingVendors',
            'totalPlatformRevenue',
            'totalSecurityDeposits',
            'totalActiveSites',
            'totalStockValue',
            'recentVendors',
            'recentAuditLogs',
            'months',
            'vendorGrowth',
            'revenueData'
        ));
    }
}
