<?php

namespace App\Http\Controllers;

use App\Models\AttendanceLog;
use App\Models\DailyEntry;
use App\Models\RentalSite;
use App\Models\SalaryPayment;
use App\Models\Staff;
use Illuminate\Http\Request;

class StaffController extends Controller
{
    public function index()
    {
        $staffMembers = Staff::with(['attendanceLogs', 'salaryPayments'])->get();
        $attendanceLogs = AttendanceLog::with('staff')->latest()->paginate(10);
        $salaryPayments = SalaryPayment::with('staff')->latest()->take(10)->get();
        $dailyEntries = DailyEntry::with('site')->latest()->paginate(10);
        $sites = RentalSite::all();

        return view('staff.index', compact('staffMembers', 'attendanceLogs', 'salaryPayments', 'dailyEntries', 'sites'));
    }

    public function storeStaff(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'role' => 'required|string',
            'phone' => 'nullable|string',
            'daily_rate' => 'required|numeric|min:0',
        ]);

        $validated['status'] = 'Active';

        Staff::create($validated);

        return redirect()->route('staff.index')->with('success', 'Staff member added successfully!');
    }

    public function storeAttendance(Request $request)
    {
        $validated = $request->validate([
            'staff_id' => 'required|exists:staff,id',
            'status' => 'required|string',
            'location_site' => 'nullable|string',
        ]);

        $validated['date'] = now()->toDateString();
        $validated['check_in'] = now()->toTimeString();

        AttendanceLog::create($validated);

        return redirect()->route('staff.index')->with('success', 'Staff attendance checked in!');
    }

    public function storeSalaryPayment(Request $request)
    {
        $validated = $request->validate([
            'staff_id' => 'required|exists:staff,id',
            'amount' => 'required|numeric|min:1',
            'payment_type' => 'required|string',
            'mode' => 'required|string',
            'notes' => 'nullable|string',
        ]);

        $validated['date'] = now();

        SalaryPayment::create($validated);

        return redirect()->route('staff.index')->with('success', 'Salary payout recorded successfully!');
    }

    public function storeDailyEntry(Request $request)
    {
        $validated = $request->validate([
            'rental_site_id' => 'required|exists:rental_sites,id',
            'total_staff' => 'required|integer|min:1',
            'total_area' => 'required|numeric|min:0',
            'total_amount' => 'required|numeric|min:0',
        ]);

        $validated['slip_no'] = 'SLIP-' . date('Y') . '/' . rand(100, 999);
        $validated['date'] = now();

        DailyEntry::create($validated);

        return redirect()->route('staff.index')->with('success', 'Daily service slip recorded successfully!');
    }
}
