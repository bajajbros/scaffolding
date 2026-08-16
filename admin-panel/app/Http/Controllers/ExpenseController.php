<?php

namespace App\Http\Controllers;

use App\Models\BankAccount;
use App\Models\Expense;
use App\Models\Vendor;
use Illuminate\Http\Request;

class ExpenseController extends Controller
{
    public function index()
    {
        $expenses = Expense::with('vendor')->latest()->paginate(10);
        $bankAccounts = BankAccount::all();
        $vendors = Vendor::all();

        $totalExpenses = Expense::sum('amount');
        $fuelExpenses = Expense::where('category', 'Fuel & Transport')->sum('amount');
        $maintenanceExpenses = Expense::where('category', 'Maintenance')->sum('amount');

        return view('expenses.index', compact('expenses', 'bankAccounts', 'vendors', 'totalExpenses', 'fuelExpenses', 'maintenanceExpenses'));
    }

    public function storeExpense(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|string',
            'amount' => 'required|numeric|min:1',
            'payment_mode' => 'required|string',
            'notes' => 'nullable|string',
        ]);

        $validated['date'] = now();

        Expense::create($validated);

        return redirect()->route('expenses.index')->with('success', 'Expense voucher recorded successfully!');
    }

    public function storeBankAccount(Request $request)
    {
        $validated = $request->validate([
            'bank_name' => 'required|string',
            'account_name' => 'required|string',
            'account_number' => 'required|string',
            'ifsc_code' => 'required|string',
            'branch' => 'required|string',
            'upi_id' => 'nullable|string',
        ]);

        $validated['is_primary'] = $request->has('is_primary');

        BankAccount::create($validated);

        return redirect()->route('expenses.index')->with('success', 'Company bank account added successfully!');
    }
}
