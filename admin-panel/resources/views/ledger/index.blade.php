@extends('layouts.app')

@section('title', 'Party Ledger & Payments - Scaffolding Admin')

@section('content')
<div x-data="{ openPaymentModal: false }" class="space-y-6">

    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900">Party Ledger & Payments</h1>
            <p class="text-sm text-slate-500">Track client running debit/credit balances, payments, TDS deductions, and security deposits.</p>
        </div>
        <div>
            <button @click="openPaymentModal = true" class="inline-flex items-center px-4 py-2 bg-brand-600 hover:bg-brand-700 text-white text-sm font-semibold rounded-xl shadow-sm transition">
                + Add Payment / TDS
            </button>
        </div>
    </div>

    <!-- Party Selector -->
    <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm flex flex-col sm:flex-row items-center justify-between gap-4">
        <form method="GET" action="{{ route('ledger.index') }}" class="flex items-center space-x-3 w-full sm:w-auto">
            <label class="text-xs font-semibold text-slate-700">Select Client Party / Site:</label>
            <select name="site_id" onchange="this.form.submit()" class="py-2 px-3 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 transition">
                @foreach($sites as $s)
                <option value="{{ $s->id }}" {{ $selectedSite && $selectedSite->id == $s->id ? 'selected' : '' }}>
                    {{ $s->party_name }} ({{ $s->site_id }})
                </option>
                @endforeach
            </select>
        </form>

        @if($selectedSite)
        <div class="text-xs text-slate-500">
            GSTIN: <span class="font-mono font-bold text-slate-900">{{ $selectedSite->gst_number ?? 'N/A' }}</span>
        </div>
        @endif
    </div>

    @if($selectedSite)
    <!-- Financial Summary Box -->
    <div class="bg-gradient-to-br from-teal-50 to-emerald-50/40 p-6 rounded-2xl border border-teal-200/80 shadow-sm space-y-4">
        <div class="flex items-center justify-between">
            <h3 class="font-bold text-slate-900 text-base">Account Summary: {{ $selectedSite->party_name }}</h3>
            <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-white text-teal-800 border border-teal-200">
                GST: {{ strtoupper($selectedSite->gst_type) }}
            </span>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 lg:grid-cols-4 gap-4 text-center">
            <div class="bg-white p-3.5 rounded-xl border border-slate-200">
                <p class="text-[10px] uppercase font-bold text-slate-500">Total Billed Invoices</p>
                <p class="font-bold text-slate-900 text-lg mt-0.5">₹{{ number_format($totalInvoices, 2) }}</p>
            </div>
            <div class="bg-white p-3.5 rounded-xl border border-slate-200">
                <p class="text-[10px] uppercase font-bold text-slate-500">Payments & Deposits</p>
                <p class="font-bold text-emerald-600 text-lg mt-0.5">₹{{ number_format($totalPayments, 2) }}</p>
            </div>
            <div class="bg-white p-3.5 rounded-xl border border-slate-200">
                <p class="text-[10px] uppercase font-bold text-slate-500">Net TDS Pending</p>
                <p class="font-bold text-amber-600 text-lg mt-0.5">₹{{ number_format($totalTds, 2) }}</p>
            </div>
            <div class="bg-white p-3.5 rounded-xl border border-slate-200">
                <p class="text-[10px] uppercase font-bold text-slate-500">Net Outstanding</p>
                <p class="font-bold text-lg mt-0.5 {{ $netOutstanding >= 0 ? 'text-rose-600' : 'text-emerald-600' }}">
                    ₹{{ number_format(abs($netOutstanding), 2) }} {{ $netOutstanding >= 0 ? 'DR' : 'CR' }}
                </p>
            </div>
        </div>
    </div>

    <!-- Chronological Ledger Entry Table -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="p-4 border-b border-slate-100 flex justify-between items-center">
            <h3 class="font-bold text-slate-900 text-sm">Chronological Ledger Entries</h3>
            <span class="text-xs text-slate-500">Running balance calculated live</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 border-b border-slate-100 font-bold text-slate-500 uppercase tracking-wider">
                    <tr>
                        <th class="py-3 px-4">Date</th>
                        <th class="py-3 px-4">Voucher / Transaction Label</th>
                        <th class="py-3 px-4 text-center">Type</th>
                        <th class="py-3 px-4 text-right">Debit (₹)</th>
                        <th class="py-3 px-4 text-right">Credit (₹)</th>
                        <th class="py-3 px-4 text-right">Running Balance</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium">
                    @php
                        $entries = collect([]);
                        foreach($invoices as $inv) {
                            $entries->push([
                                'date' => $inv->date,
                                'label' => 'Sale ' . $inv->status . ' #' . $inv->invoice_no,
                                'type' => 'Invoice',
                                'debit' => $inv->grand_total,
                                'credit' => 0,
                            ]);
                        }
                        foreach($payments as $pay) {
                            $isDebit = in_array($pay->charge_type, ['Site Visit Charge', 'Refund']);
                            $entries->push([
                                'date' => $pay->date,
                                'label' => $pay->charge_type . ' (' . $pay->mode . ' #' . $pay->receipt_number . ') ' . ($pay->notes ? '- ' . $pay->notes : ''),
                                'type' => $pay->charge_type,
                                'debit' => $isDebit ? $pay->amount : 0,
                                'credit' => !$isDebit ? $pay->amount : 0,
                            ]);
                        }
                        $sortedEntries = $entries->sortBy('date');
                        $balance = 0;
                    @endphp

                    @forelse($sortedEntries as $entry)
                    @php
                        $balance += ($entry['debit'] - $entry['credit']);
                    @endphp
                    <tr class="hover:bg-slate-50/80 transition">
                        <td class="py-3 px-4 text-slate-500">{{ \Carbon\Carbon::parse($entry['date'])->format('d M Y') }}</td>
                        <td class="py-3 px-4 font-bold text-slate-900">{{ $entry['label'] }}</td>
                        <td class="py-3 px-4 text-center">
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold {{ $entry['type'] === 'Invoice' ? 'bg-amber-100 text-amber-800' : ($entry['type'] === 'TDS Deduct' ? 'bg-amber-50 text-amber-700 border border-amber-200' : 'bg-emerald-100 text-emerald-800') }}">
                                {{ $entry['type'] }}
                            </span>
                        </td>
                        <td class="py-3 px-4 text-right font-mono font-bold {{ $entry['debit'] > 0 ? 'text-slate-900' : 'text-slate-300' }}">
                            {{ $entry['debit'] > 0 ? '₹' . number_format($entry['debit'], 2) : '-' }}
                        </td>
                        <td class="py-3 px-4 text-right font-mono font-bold {{ $entry['credit'] > 0 ? 'text-emerald-600' : 'text-slate-300' }}">
                            {{ $entry['credit'] > 0 ? '₹' . number_format($entry['credit'], 2) : '-' }}
                        </td>
                        <td class="py-3 px-4 text-right font-mono font-bold {{ $balance >= 0 ? 'text-rose-600' : 'text-emerald-600' }}">
                            ₹{{ number_format(abs($balance), 2) }} {{ $balance >= 0 ? 'DR' : 'CR' }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="py-8 text-center text-slate-500 text-xs">
                            No transactions or bills recorded for this party.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @endif

    <!-- Modal: Add Payment / TDS -->
    <div x-cloak x-show="openPaymentModal" class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center bg-slate-900/40 backdrop-blur-sm p-4">
        <div @click.away="openPaymentModal = false" class="bg-white rounded-2xl border border-slate-200 shadow-xl max-w-md w-full p-6 space-y-4">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <h3 class="font-bold text-slate-900 text-lg">Record Payment / TDS / Deposit</h3>
                <button @click="openPaymentModal = false" class="text-slate-400 hover:text-slate-600">✕</button>
            </div>

            <form action="{{ route('ledger.payment.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Select Client Party *</label>
                    <select name="rental_site_id" required class="w-full py-2 px-3 text-sm border border-slate-200 rounded-xl">
                        @foreach($sites as $s)
                        <option value="{{ $s->id }}" {{ $selectedSite && $selectedSite->id == $s->id ? 'selected' : '' }}>
                            {{ $s->party_name }}
                        </option>
                        @endforeach
                    </select>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Payment Type *</label>
                        <select name="charge_type" required class="w-full py-2 px-3 text-sm border border-slate-200 rounded-xl">
                            <option value="Bill Payment">Bill Payment</option>
                            <option value="TDS Deduct">TDS Deduct (2%)</option>
                            <option value="Security Deposit">Security Deposit</option>
                            <option value="Security Refund">Security Refund</option>
                            <option value="Site Visit Charge">Site Visit Charge</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Mode *</label>
                        <select name="mode" required class="w-full py-2 px-3 text-sm border border-slate-200 rounded-xl">
                            <option value="NEFT/RTGS">NEFT / RTGS</option>
                            <option value="UPI">UPI / GPay</option>
                            <option value="Cheque">Cheque</option>
                            <option value="Cash">Cash</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Amount (₹) *</label>
                    <input type="number" name="amount" required min="1" placeholder="e.g. 50000" class="w-full py-2 px-3 text-sm border border-slate-200 rounded-xl">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Transaction Notes / Reference</label>
                    <input type="text" name="notes" placeholder="UTR number or cheque details..." class="w-full py-2 px-3 text-sm border border-slate-200 rounded-xl">
                </div>

                <div class="pt-3 border-t border-slate-100 flex justify-end space-x-2">
                    <button type="button" @click="openPaymentModal = false" class="px-4 py-2 text-xs font-semibold text-slate-600 hover:bg-slate-100 rounded-xl">Cancel</button>
                    <button type="submit" class="px-4 py-2 text-xs font-semibold text-white bg-brand-600 hover:bg-brand-700 rounded-xl shadow-sm">Save Payment Record</button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
