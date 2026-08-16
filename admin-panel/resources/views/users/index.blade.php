@extends('layouts.app')

@section('title', 'Users & Vendors Directory - Scaffolding Admin')

@section('content')
<div x-data="{ openAddModal: false, openBlockModal: false, currentVendor: {} }" class="space-y-6">

    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900 font-heading">Users & Vendors Directory</h1>
            <p class="text-xs text-slate-500">Manage registered client companies, contractors, account risk status, and credit limits.</p>
        </div>
        <div>
            <button @click="openAddModal = true" class="inline-flex items-center px-4 py-2 bg-brand-600 hover:bg-brand-700 text-white text-xs font-bold rounded-xl shadow-sm transition">
                + Onboard New Vendor
            </button>
        </div>
    </div>

    <!-- Filter Pills & Search Bar -->
    <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm flex flex-col sm:flex-row items-center justify-between gap-4">
        <div class="flex items-center space-x-2 w-full sm:w-auto overflow-x-auto">
            <a href="{{ route('users.index') }}" class="px-3.5 py-1.5 rounded-xl text-xs font-bold transition {{ $statusFilter === 'all' ? 'bg-slate-900 text-white shadow-sm' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                All Vendors
            </a>
            <a href="{{ route('users.index', ['status' => 'active']) }}" class="px-3.5 py-1.5 rounded-xl text-xs font-bold transition {{ $statusFilter === 'active' ? 'bg-emerald-600 text-white shadow-sm' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                Active Accounts
            </a>
            <a href="{{ route('users.index', ['status' => 'blocked']) }}" class="px-3.5 py-1.5 rounded-xl text-xs font-bold transition {{ $statusFilter === 'blocked' ? 'bg-rose-600 text-white shadow-sm' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                Blocked Accounts
            </a>
            <a href="{{ route('users.index', ['status' => 'pending']) }}" class="px-3.5 py-1.5 rounded-xl text-xs font-bold transition {{ $statusFilter === 'pending' ? 'bg-amber-600 text-white shadow-sm' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                Pending KYC
            </a>
        </div>

        <form method="GET" action="{{ route('users.index') }}" class="w-full sm:w-80 relative">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search company name, GST, code..." class="w-full pl-9 pr-4 py-2 text-xs bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 transition">
            <span class="absolute left-3 top-2.5 text-slate-400 text-xs">🔍</span>
        </form>
    </div>

    <!-- Vendor Accounts Table -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 border-b border-slate-100 text-[11px] font-bold text-slate-400 uppercase tracking-wider">
                    <tr>
                        <th class="py-3.5 px-4">Vendor Code & Company</th>
                        <th class="py-3.5 px-4">Contact Person</th>
                        <th class="py-3.5 px-4">Account Type & GSTIN</th>
                        <th class="py-3.5 px-4 text-center">Status & KYC</th>
                        <th class="py-3.5 px-4 text-right">Credit Limit</th>
                        <th class="py-3.5 px-4 text-right">Security Deposit</th>
                        <th class="py-3.5 px-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium">
                    @forelse($vendors as $v)
                    <tr class="hover:bg-slate-50/80 transition">
                        <td class="py-4 px-4">
                            <div class="flex items-center space-x-3">
                                <div class="w-9 h-9 rounded-xl bg-slate-100 text-slate-700 font-bold flex items-center justify-center text-xs border border-slate-200">
                                    {{ strtoupper(substr($v->name, 0, 2)) }}
                                </div>
                                <div>
                                    <a href="{{ route('users.show', $v) }}" class="font-bold text-slate-900 text-sm hover:text-brand-600 transition">{{ $v->name }}</a>
                                    <span class="block text-[10px] font-mono text-slate-400">{{ $v->vendor_code }}</span>
                                </div>
                            </div>
                        </td>
                        <td class="py-4 px-4">
                            <p class="text-xs font-bold text-slate-800">{{ $v->contact_person ?? 'N/A' }}</p>
                            <p class="text-[11px] text-slate-500">📞 {{ $v->phone }}</p>
                        </td>
                        <td class="py-4 px-4 text-xs">
                            <p class="font-semibold text-slate-700">{{ $v->account_type }}</p>
                            <span class="font-mono text-slate-500 text-[10px]">{{ $v->gst_number ?? 'GST Free' }}</span>
                        </td>
                        <td class="py-4 px-4 text-center">
                            <div class="flex flex-col items-center space-y-1">
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold {{ $v->status === 'Active' ? 'bg-emerald-100 text-emerald-800 border border-emerald-200' : ($v->status === 'Blocked' ? 'bg-rose-100 text-rose-800 border border-rose-200' : 'bg-amber-100 text-amber-800 border border-amber-200') }}">
                                    {{ strtoupper($v->status) }}
                                </span>
                                @if($v->is_verified)
                                <span class="text-[9px] font-bold text-emerald-600">✓ KYC Verified</span>
                                @else
                                <span class="text-[9px] font-bold text-amber-600">Unverified</span>
                                @endif
                            </div>
                        </td>
                        <td class="py-4 px-4 text-right font-bold text-slate-900 text-xs">₹{{ number_format($v->credit_limit, 0) }}</td>
                        <td class="py-4 px-4 text-right font-bold text-slate-900 text-xs">₹{{ number_format($v->security_deposit, 0) }}</td>
                        <td class="py-4 px-4 text-right space-x-1">
                            <a href="{{ route('users.show', $v) }}" class="inline-flex items-center px-2.5 py-1 text-xs font-bold rounded-lg bg-brand-50 text-brand-700 hover:bg-brand-100 border border-brand-200 transition">
                                👁️ 360° Profile
                            </a>
                            
                            @if($v->status === 'Blocked')
                            <form action="{{ route('users.toggle_block', $v) }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" class="px-2.5 py-1 text-xs font-bold rounded-lg bg-emerald-50 text-emerald-700 hover:bg-emerald-100 border border-emerald-200 transition">
                                    Unblock
                                </button>
                            </form>
                            @else
                            <button @click="currentVendor = {{ json_encode($v) }}; openBlockModal = true" class="px-2.5 py-1 text-xs font-bold rounded-lg bg-rose-50 text-rose-700 hover:bg-rose-100 border border-rose-200 transition">
                                Block
                            </button>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="py-8 text-center text-slate-500 text-xs">
                            No vendor accounts found. Click "+ Onboard New Vendor" to register one.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4 border-t border-slate-100">
            {{ $vendors->withQueryString()->links() }}
        </div>
    </div>

    <!-- Modal 1: Onboard Vendor -->
    <div x-cloak x-show="openAddModal" class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center bg-slate-900/40 backdrop-blur-sm p-4">
        <div @click.away="openAddModal = false" class="bg-white rounded-2xl border border-slate-200 shadow-xl max-w-lg w-full p-6 space-y-4">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <h3 class="font-bold text-slate-900 text-lg font-heading">Onboard New Vendor / Client</h3>
                <button @click="openAddModal = false" class="text-slate-400 hover:text-slate-600">✕</button>
            </div>

            <form action="{{ route('users.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Company / Party Name *</label>
                    <input type="text" name="name" required placeholder="e.g. DLF Urban Infra Ltd" class="w-full py-2 px-3 text-sm border border-slate-200 rounded-xl">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Contact Person</label>
                        <input type="text" name="contact_person" placeholder="Full Name" class="w-full py-2 px-3 text-sm border border-slate-200 rounded-xl">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Mobile / Phone *</label>
                        <input type="text" name="phone" required placeholder="+91 98765 43210" class="w-full py-2 px-3 text-sm border border-slate-200 rounded-xl">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Email Address</label>
                        <input type="email" name="email" placeholder="vendor@company.com" class="w-full py-2 px-3 text-sm border border-slate-200 rounded-xl">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">GSTIN Number</label>
                        <input type="text" name="gst_number" placeholder="09AAAF1234A1Z5" class="w-full py-2 px-3 text-sm border border-slate-200 rounded-xl">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Account Category *</label>
                    <select name="account_type" required class="w-full py-2 px-3 text-sm border border-slate-200 rounded-xl">
                        <option value="Scaffolding Vendor">Scaffolding Vendor</option>
                        <option value="Contractor">Contractor</option>
                        <option value="Individual">Individual Client</option>
                    </select>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Credit Limit (₹) *</label>
                        <input type="number" name="credit_limit" required value="500000" class="w-full py-2 px-3 text-sm border border-slate-200 rounded-xl">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Security Deposit (₹) *</label>
                        <input type="number" name="security_deposit" required value="50000" class="w-full py-2 px-3 text-sm border border-slate-200 rounded-xl">
                    </div>
                </div>

                <div class="pt-3 border-t border-slate-100 flex justify-end space-x-2">
                    <button type="button" @click="openAddModal = false" class="px-4 py-2 text-xs font-semibold text-slate-600 hover:bg-slate-100 rounded-xl">Cancel</button>
                    <button type="submit" class="px-4 py-2 text-xs font-bold text-white bg-brand-600 hover:bg-brand-700 rounded-xl shadow-sm">Save & Register Vendor</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal 2: Block Vendor Account -->
    <div x-cloak x-show="openBlockModal" class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center bg-slate-900/40 backdrop-blur-sm p-4">
        <div @click.away="openBlockModal = false" class="bg-white rounded-2xl border border-slate-200 shadow-xl max-w-md w-full p-6 space-y-4">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <h3 class="font-bold text-slate-900 text-lg font-heading">Block Vendor Account</h3>
                <button @click="openBlockModal = false" class="text-slate-400 hover:text-slate-600">✕</button>
            </div>

            <form :action="'/users/' + currentVendor.id + '/toggle-block'" method="POST" class="space-y-4">
                @csrf
                <p class="text-xs text-slate-600">Are you sure you want to block <strong class="text-slate-900" x-text="currentVendor.name"></strong>?</p>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Reason for Blocking *</label>
                    <textarea name="reason" rows="3" required placeholder="e.g. Payment default exceeding 90 days credit limit..." class="w-full py-2 px-3 text-sm border border-slate-200 rounded-xl"></textarea>
                </div>

                <div class="pt-3 border-t border-slate-100 flex justify-end space-x-2">
                    <button type="button" @click="openBlockModal = false" class="px-4 py-2 text-xs font-semibold text-slate-600 hover:bg-slate-100 rounded-xl">Back</button>
                    <button type="submit" class="px-4 py-2 text-xs font-bold text-white bg-rose-600 hover:bg-rose-700 rounded-xl shadow-sm">Confirm Block Account</button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
