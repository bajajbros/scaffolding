@extends('layouts.app')

@section('title', 'Expenses & Bank Accounts - Scaffolding Admin')

@section('content')
<div x-data="{ activeTab: 'expenses', openExpenseModal: false, openBankModal: false }" class="space-y-6">

    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900 font-heading">Business Expenses & Bank Accounts</h1>
            <p class="text-xs text-slate-500">Track fuel, maintenance, office expenses, and company bank accounts/UPI QR codes.</p>
        </div>
        <div class="flex items-center space-x-2">
            <button @click="openExpenseModal = true" class="px-3.5 py-2 bg-brand-600 hover:bg-brand-700 text-white text-xs font-bold rounded-xl shadow-sm transition">
                + Add Expense Voucher
            </button>
            <button @click="openBankModal = true" class="px-3.5 py-2 bg-white hover:bg-slate-50 text-slate-700 text-xs font-bold rounded-xl border border-slate-200 shadow-sm transition">
                + Add Bank Account
            </button>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
            <p class="text-[10px] font-bold uppercase text-slate-400">Total Expenses Logged</p>
            <p class="text-2xl font-bold text-slate-900 font-heading mt-1">₹{{ number_format($totalExpenses, 2) }}</p>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
            <p class="text-[10px] font-bold uppercase text-slate-400">Fuel & Transport Cost</p>
            <p class="text-2xl font-bold text-blue-600 font-heading mt-1">₹{{ number_format($fuelExpenses, 2) }}</p>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
            <p class="text-[10px] font-bold uppercase text-slate-400">Scaffolding Maintenance</p>
            <p class="text-2xl font-bold text-amber-600 font-heading mt-1">₹{{ number_format($maintenanceExpenses, 2) }}</p>
        </div>
    </div>

    <!-- Tabs Navigation -->
    <div class="border-b border-slate-200">
        <div class="flex space-x-8">
            <button @click="activeTab = 'expenses'" :class="activeTab === 'expenses' ? 'border-brand-600 text-brand-600 font-bold' : 'border-transparent text-slate-500 hover:text-slate-700'" class="py-3 px-1 border-b-2 text-xs font-semibold transition">
                Expense Vouchers Log ({{ $expenses->total() }})
            </button>
            <button @click="activeTab = 'banking'" :class="activeTab === 'banking' ? 'border-brand-600 text-brand-600 font-bold' : 'border-transparent text-slate-500 hover:text-slate-700'" class="py-3 px-1 border-b-2 text-xs font-semibold transition">
                Company Bank Accounts & UPI ({{ count($bankAccounts) }})
            </button>
        </div>
    </div>

    <!-- TAB 1: Expenses Table -->
    <div x-show="activeTab === 'expenses'" class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <table class="w-full text-left text-xs">
            <thead class="bg-slate-50 border-b border-slate-100 font-bold text-slate-400 uppercase">
                <tr>
                    <th class="py-3.5 px-4">Date & Title</th>
                    <th class="py-3.5 px-4">Category</th>
                    <th class="py-3.5 px-4">Payment Mode</th>
                    <th class="py-3.5 px-4 text-right font-mono">Amount (₹)</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 font-medium">
                @forelse($expenses as $e)
                <tr class="hover:bg-slate-50/80 transition">
                    <td class="py-3.5 px-4">
                        <p class="font-bold text-slate-900">{{ $e->title }}</p>
                        <span class="text-[10px] text-slate-400 font-mono">{{ $e->date->format('d M Y') }}</span>
                    </td>
                    <td class="py-3.5 px-4">
                        <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-slate-100 text-slate-700">
                            {{ $e->category }}
                        </span>
                    </td>
                    <td class="py-3.5 px-4 text-slate-600">{{ $e->payment_mode }}</td>
                    <td class="py-3.5 px-4 text-right font-mono font-bold text-slate-900">₹{{ number_format($e->amount, 2) }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="py-8 text-center text-slate-500 text-xs">No expenses recorded yet.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
        <div class="p-4 border-t border-slate-100">
            {{ $expenses->links() }}
        </div>
    </div>

    <!-- TAB 2: Bank Accounts Grid -->
    <div x-show="activeTab === 'banking'" class="grid grid-cols-1 md:grid-cols-2 gap-4">
        @foreach($bankAccounts as $b)
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm space-y-3">
            <div class="flex justify-between items-start">
                <div>
                    <h3 class="font-bold text-slate-900 text-base font-heading">{{ $b->bank_name }}</h3>
                    <p class="text-xs text-slate-500">{{ $b->account_name }}</p>
                </div>
                @if($b->is_primary)
                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800 border border-emerald-200">
                    Primary Account
                </span>
                @endif
            </div>

            <div class="text-xs space-y-1.5 bg-slate-50 p-3 rounded-xl border border-slate-100">
                <div class="flex justify-between">
                    <span class="text-slate-400">Account No</span>
                    <span class="font-mono font-bold text-slate-900">{{ $b->account_number }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-slate-400">IFSC Code</span>
                    <span class="font-mono font-bold text-slate-900">{{ $b->ifsc_code }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-slate-400">UPI Handle</span>
                    <span class="font-mono font-bold text-brand-600">{{ $b->upi_id ?? 'N/A' }}</span>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <!-- Modal 1: Add Expense -->
    <div x-cloak x-show="openExpenseModal" class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center bg-slate-900/40 backdrop-blur-sm p-4">
        <div @click.away="openExpenseModal = false" class="bg-white rounded-2xl border border-slate-200 shadow-xl max-w-md w-full p-6 space-y-4">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <h3 class="font-bold text-slate-900 text-lg font-heading">Record Expense Voucher</h3>
                <button @click="openExpenseModal = false" class="text-slate-400 hover:text-slate-600">✕</button>
            </div>
            <form action="{{ route('expenses.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Expense Title / Particulars *</label>
                    <input type="text" name="title" required placeholder="e.g. Diesel fuel for truck" class="w-full py-2 px-3 text-sm border border-slate-200 rounded-xl">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Category *</label>
                        <select name="category" required class="w-full py-2 px-3 text-sm border border-slate-200 rounded-xl">
                            <option value="Fuel & Transport">Fuel & Transport</option>
                            <option value="Maintenance">Maintenance & Repair</option>
                            <option value="Office & Tea">Office Expenses</option>
                            <option value="Site Supplies">Site Supplies</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Payment Mode *</label>
                        <select name="payment_mode" required class="w-full py-2 px-3 text-sm border border-slate-200 rounded-xl">
                            <option value="Cash">Cash</option>
                            <option value="Card">Card</option>
                            <option value="UPI">UPI / GPay</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Amount (₹) *</label>
                    <input type="number" name="amount" required value="2500" class="w-full py-2 px-3 text-sm border border-slate-200 rounded-xl">
                </div>
                <div class="pt-3 border-t border-slate-100 flex justify-end space-x-2">
                    <button type="button" @click="openExpenseModal = false" class="px-4 py-2 text-xs font-semibold text-slate-600 hover:bg-slate-100 rounded-xl">Cancel</button>
                    <button type="submit" class="px-4 py-2 text-xs font-bold text-white bg-brand-600 hover:bg-brand-700 rounded-xl shadow-sm">Save Expense</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal 2: Add Bank Account -->
    <div x-cloak x-show="openBankModal" class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center bg-slate-900/40 backdrop-blur-sm p-4">
        <div @click.away="openBankModal = false" class="bg-white rounded-2xl border border-slate-200 shadow-xl max-w-md w-full p-6 space-y-4">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <h3 class="font-bold text-slate-900 text-lg font-heading">Add Company Bank Account</h3>
                <button @click="openBankModal = false" class="text-slate-400 hover:text-slate-600">✕</button>
            </div>
            <form action="{{ route('expenses.bank.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Bank Name *</label>
                    <input type="text" name="bank_name" required placeholder="e.g. HDFC Bank Ltd" class="w-full py-2 px-3 text-sm border border-slate-200 rounded-xl">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Account Holder Name *</label>
                    <input type="text" name="account_name" required placeholder="Company Account Title" class="w-full py-2 px-3 text-sm border border-slate-200 rounded-xl">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Account Number *</label>
                        <input type="text" name="account_number" required placeholder="Account No" class="w-full py-2 px-3 text-sm border border-slate-200 rounded-xl">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">IFSC Code *</label>
                        <input type="text" name="ifsc_code" required placeholder="HDFC0000123" class="w-full py-2 px-3 text-sm border border-slate-200 rounded-xl">
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Branch Location *</label>
                        <input type="text" name="branch" required placeholder="Branch Name" class="w-full py-2 px-3 text-sm border border-slate-200 rounded-xl">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">UPI Handle</label>
                        <input type="text" name="upi_id" placeholder="company@upi" class="w-full py-2 px-3 text-sm border border-slate-200 rounded-xl">
                    </div>
                </div>
                <div class="pt-3 border-t border-slate-100 flex justify-end space-x-2">
                    <button type="button" @click="openBankModal = false" class="px-4 py-2 text-xs font-semibold text-slate-600 hover:bg-slate-100 rounded-xl">Cancel</button>
                    <button type="submit" class="px-4 py-2 text-xs font-bold text-white bg-brand-600 hover:bg-brand-700 rounded-xl shadow-sm">Save Bank Account</button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
