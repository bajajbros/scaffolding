@extends('layouts.app')

@section('title', $vendor->name . ' - Vendor 360° Profile')

@section('content')
<div x-data="{ activeTab: 'profile', openEditModal: false, openBlockModal: false }" class="space-y-6">

    <!-- Top Navigation Breadcrumbs -->
    <div class="flex items-center space-x-2 text-xs text-slate-500">
        <a href="{{ route('users.index') }}" class="hover:text-slate-900">Users & Vendors Directory</a>
        <span>/</span>
        <span class="font-bold text-slate-900">{{ $vendor->vendor_code }}</span>
    </div>

    <!-- Vendor Header Banner Card -->
    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-6">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 border-b border-slate-100 pb-6">
            <div class="flex items-start space-x-4">
                <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-brand-500 to-teal-700 text-white font-heading font-bold text-xl flex items-center justify-center shadow-lg shadow-brand-500/20">
                    {{ strtoupper(substr($vendor->name, 0, 2)) }}
                </div>
                <div>
                    <div class="flex items-center space-x-3">
                        <h1 class="text-2xl font-bold text-slate-900 font-heading tracking-tight">{{ $vendor->name }}</h1>
                        
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-bold {{ $vendor->status === 'Active' ? 'bg-emerald-100 text-emerald-800 border border-emerald-200' : ($vendor->status === 'Blocked' ? 'bg-rose-100 text-rose-800 border border-rose-200' : 'bg-amber-100 text-amber-800 border border-amber-200') }}">
                            {{ strtoupper($vendor->status) }}
                        </span>

                        @if($vendor->is_verified)
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-blue-50 text-blue-700 border border-blue-200 flex items-center space-x-1">
                            <span>✓ Verified KYC</span>
                        </span>
                        @endif
                    </div>
                    
                    <p class="text-xs text-slate-500 mt-1">
                        Code: <span class="font-mono font-bold text-slate-700">{{ $vendor->vendor_code }}</span> • 
                        Contact: <span class="font-bold text-slate-800">{{ $vendor->contact_person ?? 'N/A' }}</span> • 
                        📞 {{ $vendor->phone }} • ✉️ {{ $vendor->email ?? 'No email' }}
                    </p>
                </div>
            </div>

            <!-- Admin Action Controls -->
            <div class="flex items-center space-x-2">
                <!-- Verify KYC Toggle -->
                <form action="{{ route('users.verify_kyc', $vendor) }}" method="POST">
                    @csrf
                    <button type="submit" class="px-3.5 py-2 text-xs font-bold rounded-xl border border-slate-200 shadow-sm transition {{ $vendor->is_verified ? 'bg-slate-100 hover:bg-slate-200 text-slate-700' : 'bg-blue-600 hover:bg-blue-700 text-white' }}">
                        {{ $vendor->is_verified ? 'Revoke KYC' : '✓ Verify KYC Documents' }}
                    </button>
                </form>

                <!-- Edit Profile Button -->
                <button @click="openEditModal = true" class="px-3.5 py-2 bg-white hover:bg-slate-50 text-slate-700 text-xs font-bold rounded-xl border border-slate-200 shadow-sm transition">
                    ✏️ Edit Profile
                </button>

                <!-- Block / Unblock Account Button -->
                @if($vendor->status === 'Blocked')
                <form action="{{ route('users.toggle_block', $vendor) }}" method="POST">
                    @csrf
                    <button type="submit" class="px-3.5 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold rounded-xl shadow-sm transition">
                        Unblock Vendor Account
                    </button>
                </form>
                @else
                <button @click="openBlockModal = true" class="px-3.5 py-2 bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold rounded-xl shadow-sm transition">
                    ⛔ Block Vendor Account
                </button>
                @endif
            </div>
        </div>

        @if($vendor->status === 'Blocked' && $vendor->block_reason)
        <div class="p-4 bg-rose-50 rounded-xl border border-rose-200 text-xs text-rose-800 space-y-1">
            <p class="font-bold flex items-center space-x-1">
                <span>⚠️ Account Blocked by Super Admin</span>
            </p>
            <p>{{ $vendor->block_reason }}</p>
        </div>
        @endif

        <!-- Stat Pill Metrics -->
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 text-center">
            <div class="bg-slate-50 p-3.5 rounded-xl border border-slate-100">
                <p class="text-[10px] uppercase font-bold text-slate-400">Total Invoiced</p>
                <p class="font-bold text-slate-900 text-base mt-0.5 font-heading">₹{{ number_format($totalInvoiced, 0) }}</p>
            </div>
            <div class="bg-slate-50 p-3.5 rounded-xl border border-slate-100">
                <p class="text-[10px] uppercase font-bold text-slate-400">Total Payments</p>
                <p class="font-bold text-emerald-600 text-base mt-0.5 font-heading">₹{{ number_format($totalPayments, 0) }}</p>
            </div>
            <div class="bg-slate-50 p-3.5 rounded-xl border border-slate-100">
                <p class="text-[10px] uppercase font-bold text-slate-400">TDS Deductions</p>
                <p class="font-bold text-amber-600 text-base mt-0.5 font-heading">₹{{ number_format($totalTds, 0) }}</p>
            </div>
            <div class="bg-slate-50 p-3.5 rounded-xl border border-slate-100">
                <p class="text-[10px] uppercase font-bold text-slate-400">Net Running Balance</p>
                <p class="font-bold text-base mt-0.5 font-heading {{ $netBalance >= 0 ? 'text-rose-600' : 'text-emerald-600' }}">
                    ₹{{ number_format(abs($netBalance), 0) }} {{ $netBalance >= 0 ? 'DR' : 'CR' }}
                </p>
            </div>
        </div>
    </div>

    <!-- 360 Profile Navigation Tabs -->
    <div class="border-b border-slate-200">
        <div class="flex space-x-8 overflow-x-auto">
            <button @click="activeTab = 'profile'" :class="activeTab === 'profile' ? 'border-brand-600 text-brand-600 font-bold' : 'border-transparent text-slate-500 hover:text-slate-700'" class="py-3 px-1 border-b-2 text-xs font-semibold transition whitespace-nowrap">
                Company & Profile Info
            </button>
            <button @click="activeTab = 'sites'" :class="activeTab === 'sites' ? 'border-brand-600 text-brand-600 font-bold' : 'border-transparent text-slate-500 hover:text-slate-700'" class="py-3 px-1 border-b-2 text-xs font-semibold transition whitespace-nowrap">
                Linked Rental Sites ({{ $vendor->sites->count() }})
            </button>
            <button @click="activeTab = 'invoices'" :class="activeTab === 'invoices' ? 'border-brand-600 text-brand-600 font-bold' : 'border-transparent text-slate-500 hover:text-slate-700'" class="py-3 px-1 border-b-2 text-xs font-semibold transition whitespace-nowrap">
                Invoices & PIs ({{ $vendor->saleInvoices->count() }})
            </button>
            <button @click="activeTab = 'purchases'" :class="activeTab === 'purchases' ? 'border-brand-600 text-brand-600 font-bold' : 'border-transparent text-slate-500 hover:text-slate-700'" class="py-3 px-1 border-b-2 text-xs font-semibold transition whitespace-nowrap">
                Purchases ({{ $vendor->purchases->count() }})
            </button>
            <button @click="activeTab = 'gatepasses'" :class="activeTab === 'gatepasses' ? 'border-brand-600 text-brand-600 font-bold' : 'border-transparent text-slate-500 hover:text-slate-700'" class="py-3 px-1 border-b-2 text-xs font-semibold transition whitespace-nowrap">
                Gate Passes ({{ $vendor->gatePasses->count() }})
            </button>
            <button @click="activeTab = 'ledger'" :class="activeTab === 'ledger' ? 'border-brand-600 text-brand-600 font-bold' : 'border-transparent text-slate-500 hover:text-slate-700'" class="py-3 px-1 border-b-2 text-xs font-semibold transition whitespace-nowrap">
                Party Financial Ledger
            </button>
        </div>
    </div>

    <!-- TAB 1: Profile Details -->
    <div x-show="activeTab === 'profile'" class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-4">
            <h3 class="font-bold text-slate-900 text-base font-heading">Company Information</h3>
            <div class="space-y-3 text-xs text-slate-600">
                <div class="flex justify-between py-2 border-b border-slate-100">
                    <span class="text-slate-400">Account Type</span>
                    <span class="font-bold text-slate-900">{{ $vendor->account_type }}</span>
                </div>
                <div class="flex justify-between py-2 border-b border-slate-100">
                    <span class="text-slate-400">GSTIN Number</span>
                    <span class="font-mono font-bold text-slate-900">{{ $vendor->gst_number ?? 'GST Exempted' }}</span>
                </div>
                <div class="flex justify-between py-2 border-b border-slate-100">
                    <span class="text-slate-400">Registered Address</span>
                    <span class="font-bold text-slate-900 text-right max-w-xs">{{ $vendor->billing_address ?? 'Not provided' }}</span>
                </div>
                <div class="flex justify-between py-2">
                    <span class="text-slate-400">Onboarding Date</span>
                    <span class="font-bold text-slate-900">{{ $vendor->registered_at ? $vendor->registered_at->format('d M Y') : 'N/A' }}</span>
                </div>
            </div>
        </div>

        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-4">
            <h3 class="font-bold text-slate-900 text-base font-heading">Admin Credit Limits & Security</h3>
            <div class="space-y-3 text-xs text-slate-600">
                <div class="flex justify-between py-2 border-b border-slate-100">
                    <span class="text-slate-400">Assigned Credit Limit</span>
                    <span class="font-bold text-slate-900 text-sm">₹{{ number_format($vendor->credit_limit, 2) }}</span>
                </div>
                <div class="flex justify-between py-2 border-b border-slate-100">
                    <span class="text-slate-400">Security Deposit Amount</span>
                    <span class="font-bold text-emerald-600 text-sm">₹{{ number_format($vendor->security_deposit, 2) }}</span>
                </div>
                <div class="flex justify-between py-2">
                    <span class="text-slate-400">Risk Assessment</span>
                    <span class="font-bold px-2 py-0.5 rounded text-[10px] {{ $vendor->status === 'Blocked' ? 'bg-rose-100 text-rose-800' : 'bg-emerald-100 text-emerald-800' }}">
                        {{ $vendor->status === 'Blocked' ? 'High Risk (Blocked)' : 'Low Risk (Good Standing)' }}
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- TAB 2: Sites -->
    <div x-show="activeTab === 'sites'" class="grid grid-cols-1 md:grid-cols-2 gap-4">
        @forelse($vendor->sites as $site)
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm space-y-3">
            <div class="flex justify-between items-start">
                <div>
                    <span class="text-[10px] font-mono font-bold px-2 py-0.5 rounded bg-slate-100 text-slate-600">{{ $site->site_id }}</span>
                    <h4 class="font-bold text-slate-900 text-base mt-1 font-heading">{{ $site->party_name }}</h4>
                </div>
                <span class="text-xs font-semibold px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200">
                    {{ $site->account_type }}
                </span>
            </div>
            <p class="text-xs text-slate-600"><span class="font-semibold">Billing Address:</span> {{ $site->billing_address }}</p>
        </div>
        @empty
        <div class="col-span-2 p-8 text-center bg-white rounded-2xl border border-slate-200 text-slate-500 text-xs">No sites found.</div>
        @endforelse
    </div>

    <!-- TAB 3: Invoices -->
    <div x-show="activeTab === 'invoices'" class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <table class="w-full text-left text-xs">
            <thead class="bg-slate-50 border-b border-slate-100 font-bold text-slate-400 uppercase">
                <tr>
                    <th class="py-3.5 px-4">Invoice No</th>
                    <th class="py-3.5 px-4">Date</th>
                    <th class="py-3.5 px-4">Status</th>
                    <th class="py-3.5 px-4 text-right font-mono">Grand Total</th>
                    <th class="py-3.5 px-4 text-right">PDF</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 font-medium">
                @forelse($vendor->saleInvoices as $inv)
                <tr class="hover:bg-slate-50/80 transition">
                    <td class="py-3.5 px-4 font-bold text-slate-900">{{ $inv->invoice_no }}</td>
                    <td class="py-3.5 px-4 text-slate-500">{{ $inv->date->format('d M Y') }}</td>
                    <td class="py-3.5 px-4">
                        <span class="px-2 py-0.5 rounded text-[10px] font-bold {{ $inv->status === 'Performa' ? 'bg-amber-100 text-amber-800' : 'bg-emerald-100 text-emerald-800' }}">
                            {{ $inv->status }}
                        </span>
                    </td>
                    <td class="py-3.5 px-4 text-right font-bold text-slate-900">₹{{ number_format($inv->grand_total, 2) }}</td>
                    <td class="py-3.5 px-4 text-right">
                        <a href="{{ route('sales.pdf', $inv) }}" target="_blank" class="font-bold text-blue-600 hover:text-blue-700">View PDF →</a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="py-8 text-center text-slate-500 text-xs">No invoices.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- TAB 4: Purchases -->
    <div x-show="activeTab === 'purchases'" class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <table class="w-full text-left text-xs">
            <thead class="bg-slate-50 border-b border-slate-100 font-bold text-slate-400 uppercase">
                <tr>
                    <th class="py-3.5 px-4">PO Number</th>
                    <th class="py-3.5 px-4">Supplier</th>
                    <th class="py-3.5 px-4">Date</th>
                    <th class="py-3.5 px-4 text-right font-mono">Amount (₹)</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 font-medium">
                @forelse($vendor->purchases as $p)
                <tr class="hover:bg-slate-50/80 transition">
                    <td class="py-3.5 px-4 font-bold text-slate-900">{{ $p->po_number }}</td>
                    <td class="py-3.5 px-4 font-bold text-slate-800">{{ $p->supplier_name }}</td>
                    <td class="py-3.5 px-4 text-slate-500">{{ $p->date->format('d M Y') }}</td>
                    <td class="py-3.5 px-4 text-right font-bold text-slate-900">₹{{ number_format($p->grand_total, 2) }}</td>
                </tr>
                @empty
                <tr><td colspan="4" class="py-8 text-center text-slate-500 text-xs">No purchases recorded.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- TAB 5: Gate Passes -->
    <div x-show="activeTab === 'gatepasses'" class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <table class="w-full text-left text-xs">
            <thead class="bg-slate-50 border-b border-slate-100 font-bold text-slate-400 uppercase">
                <tr>
                    <th class="py-3.5 px-4">Pass No</th>
                    <th class="py-3.5 px-4">Type</th>
                    <th class="py-3.5 px-4">Vehicle</th>
                    <th class="py-3.5 px-4 text-right">Items Qty</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 font-medium">
                @forelse($vendor->gatePasses as $gp)
                <tr class="hover:bg-slate-50/80 transition">
                    <td class="py-3.5 px-4 font-bold text-slate-900">{{ $gp->pass_no }}</td>
                    <td class="py-3.5 px-4"><span class="px-2 py-0.5 rounded text-[10px] font-bold bg-slate-100">{{ $gp->type }}</span></td>
                    <td class="py-3.5 px-4 font-bold text-slate-800">{{ $gp->vehicle_no }}</td>
                    <td class="py-3.5 px-4 text-right font-bold text-slate-900">{{ number_format($gp->total_items_count) }} Pcs</td>
                </tr>
                @empty
                <tr><td colspan="4" class="py-8 text-center text-slate-500 text-xs">No gate passes.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- TAB 6: Ledger -->
    <div x-show="activeTab === 'ledger'" class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <table class="w-full text-left text-xs">
            <thead class="bg-slate-50 border-b border-slate-100 font-bold text-slate-400 uppercase">
                <tr>
                    <th class="py-3 px-4">Date</th>
                    <th class="py-3 px-4">Particulars</th>
                    <th class="py-3 px-4 text-right">Debit (₹)</th>
                    <th class="py-3 px-4 text-right">Credit (₹)</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 font-medium">
                @foreach($vendor->saleInvoices as $inv)
                <tr>
                    <td class="py-3 px-4 text-slate-500">{{ $inv->date->format('d M Y') }}</td>
                    <td class="py-3 px-4 font-bold text-slate-900">Sale {{ $inv->status }} #{{ $inv->invoice_no }}</td>
                    <td class="py-3 px-4 text-right font-mono font-bold text-slate-900">₹{{ number_format($inv->grand_total, 2) }}</td>
                    <td class="py-3 px-4 text-right font-mono text-slate-300">-</td>
                </tr>
                @endforeach
                @foreach($vendor->payments as $pay)
                <tr>
                    <td class="py-3 px-4 text-slate-500">{{ $pay->date->format('d M Y') }}</td>
                    <td class="py-3 px-4 font-bold text-emerald-700">{{ $pay->charge_type }} (#{{ $pay->receipt_number }})</td>
                    <td class="py-3 px-4 text-right font-mono text-slate-300">-</td>
                    <td class="py-3 px-4 text-right font-mono font-bold text-emerald-600">₹{{ number_format($pay->amount, 2) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Modals -->
    <div x-cloak x-show="openBlockModal" class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center bg-slate-900/40 backdrop-blur-sm p-4">
        <div @click.away="openBlockModal = false" class="bg-white rounded-2xl border border-slate-200 shadow-xl max-w-md w-full p-6 space-y-4">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <h3 class="font-bold text-slate-900 text-lg font-heading">Block Vendor Account</h3>
                <button @click="openBlockModal = false" class="text-slate-400 hover:text-slate-600">✕</button>
            </div>
            <form action="{{ route('users.toggle_block', $vendor) }}" method="POST" class="space-y-4">
                @csrf
                <p class="text-xs text-slate-600">Are you sure you want to block <strong class="text-slate-900">{{ $vendor->name }}</strong>?</p>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Reason *</label>
                    <textarea name="reason" rows="3" required placeholder="Credit limit breach..." class="w-full py-2 px-3 text-sm border border-slate-200 rounded-xl"></textarea>
                </div>
                <div class="pt-3 border-t border-slate-100 flex justify-end space-x-2">
                    <button type="button" @click="openBlockModal = false" class="px-4 py-2 text-xs font-semibold text-slate-600 hover:bg-slate-100 rounded-xl">Back</button>
                    <button type="submit" class="px-4 py-2 text-xs font-bold text-white bg-rose-600 hover:bg-rose-700 rounded-xl shadow-sm">Confirm Block</button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
