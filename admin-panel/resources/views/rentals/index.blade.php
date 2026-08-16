@extends('layouts.app')

@section('title', 'Rental Sites & Gate Passes - Scaffolding Admin')

@section('content')
<div x-data="{ activeTab: 'sites', openSiteModal: false, openGatePassModal: false }" class="space-y-6">

    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900">Rental Sites & Gate Passes</h1>
            <p class="text-sm text-slate-500">Track client project sites, security deposits, and material dispatch passes.</p>
        </div>
        <div class="flex items-center space-x-2">
            <button @click="openSiteModal = true" class="px-4 py-2 bg-white hover:bg-slate-50 text-slate-700 text-sm font-semibold rounded-xl border border-slate-200 shadow-sm transition">
                + Add Rental Site
            </button>
            <button @click="openGatePassModal = true" class="px-4 py-2 bg-brand-600 hover:bg-brand-700 text-white text-sm font-semibold rounded-xl shadow-sm transition">
                + Generate Gate Pass
            </button>
        </div>
    </div>

    <!-- Tabs Navigation -->
    <div class="border-b border-slate-200">
        <div class="flex space-x-8">
            <button @click="activeTab = 'sites'" :class="activeTab === 'sites' ? 'border-brand-600 text-brand-600 font-bold' : 'border-transparent text-slate-500 hover:text-slate-700'" class="py-3 px-1 border-b-2 text-sm font-medium transition">
                Active Rental Sites ({{ count($sites) }})
            </button>
            <button @click="activeTab = 'passes'" :class="activeTab === 'passes' ? 'border-brand-600 text-brand-600 font-bold' : 'border-transparent text-slate-500 hover:text-slate-700'" class="py-3 px-1 border-b-2 text-sm font-medium transition">
                Gate Passes Log ({{ $gatePasses->total() }})
            </button>
        </div>
    </div>

    <!-- TAB 1: Rental Sites -->
    <div x-show="activeTab === 'sites'" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-2 gap-4">
        @forelse($sites as $site)
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm space-y-4 hover:border-slate-300 transition">
            <div class="flex items-start justify-between">
                <div>
                    <span class="text-[10px] font-mono font-semibold px-2 py-0.5 rounded bg-slate-100 text-slate-600">{{ $site->site_id }}</span>
                    <h3 class="font-bold text-slate-900 text-base mt-1">{{ $site->party_name }}</h3>
                    <p class="text-xs text-slate-500">📞 {{ $site->phone }} • GST: {{ $site->gst_number ?? 'N/A' }}</p>
                </div>
                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                    {{ $site->account_type }}
                </span>
            </div>

            <div class="text-xs space-y-1 bg-slate-50 p-3 rounded-xl border border-slate-100 text-slate-600">
                <p><span class="font-semibold text-slate-700">Billing Add:</span> {{ $site->billing_address ?? 'Not provided' }}</p>
                <p><span class="font-semibold text-slate-700">Shifting Add:</span> {{ $site->shifting_address ?? 'Same as billing' }}</p>
            </div>

            <div class="grid grid-cols-3 gap-2 text-center pt-2 border-t border-slate-100 text-xs">
                <div class="p-2 bg-slate-50 rounded-xl">
                    <p class="text-slate-500 text-[10px] uppercase font-semibold">Security Deposit</p>
                    <p class="font-bold text-slate-900 mt-0.5">₹{{ number_format($site->security_deposit, 0) }}</p>
                </div>
                <div class="p-2 bg-slate-50 rounded-xl">
                    <p class="text-slate-500 text-[10px] uppercase font-semibold">Gate Passes</p>
                    <p class="font-bold text-blue-600 mt-0.5">{{ $site->gate_passes_count }} Passes</p>
                </div>
                <div class="p-2 bg-slate-50 rounded-xl">
                    <p class="text-slate-500 text-[10px] uppercase font-semibold">Invoices</p>
                    <p class="font-bold text-emerald-600 mt-0.5">{{ $site->sale_invoices_count }} Bills</p>
                </div>
            </div>

            <div class="pt-2 flex justify-end">
                <a href="{{ route('ledger.index', ['site_id' => $site->id]) }}" class="text-xs font-semibold text-brand-600 hover:text-brand-700">
                    Open Party Ledger →
                </a>
            </div>
        </div>
        @empty
        <div class="col-span-2 p-8 text-center bg-white rounded-2xl border border-slate-200 text-slate-500 text-sm">
            No rental sites added. Click "+ Add Rental Site" to create your first client party.
        </div>
        @endforelse
    </div>

    <!-- TAB 2: Gate Passes Table -->
    <div x-show="activeTab === 'passes'" class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 border-b border-slate-100 text-xs font-semibold text-slate-500 uppercase tracking-wider">
                    <tr>
                        <th class="py-3.5 px-4">Pass No & Type</th>
                        <th class="py-3.5 px-4">Date</th>
                        <th class="py-3.5 px-4">Rental Site / Party</th>
                        <th class="py-3.5 px-4">Vehicle & Driver</th>
                        <th class="py-3.5 px-4">Transporter</th>
                        <th class="py-3.5 px-4 text-center">Items Qty</th>
                        <th class="py-3.5 px-4 text-right">Total Weight</th>
                        <th class="py-3.5 px-4 text-right">Freight Amount</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium">
                    @forelse($gatePasses as $gp)
                    <tr class="hover:bg-slate-50/80 transition">
                        <td class="py-3.5 px-4">
                            <div class="flex items-center space-x-2">
                                <span class="font-bold text-slate-900">{{ $gp->pass_no }}</span>
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold {{ $gp->type === 'Outward' ? 'bg-blue-100 text-blue-800' : 'bg-purple-100 text-purple-800' }}">
                                    {{ strtoupper($gp->type) }}
                                </span>
                            </div>
                        </td>
                        <td class="py-3.5 px-4 text-xs text-slate-500">{{ $gp->date->format('d M Y') }}</td>
                        <td class="py-3.5 px-4 font-bold text-slate-900">{{ $gp->site ? $gp->site->party_name : 'Direct Sale' }}</td>
                        <td class="py-3.5 px-4">
                            <p class="text-xs font-bold text-slate-900">{{ $gp->vehicle_no }}</p>
                            <p class="text-[10px] text-slate-500">Driver: {{ $gp->driver_name }}</p>
                        </td>
                        <td class="py-3.5 px-4 text-xs text-slate-600">{{ $gp->transporter_name ?? 'Self Transport' }}</td>
                        <td class="py-3.5 px-4 text-center font-bold text-slate-900">{{ number_format($gp->total_items_count) }} Pcs</td>
                        <td class="py-3.5 px-4 text-right text-slate-600">{{ number_format($gp->total_weight_kgs, 1) }} Kg</td>
                        <td class="py-3.5 px-4 text-right font-bold text-slate-900">
                            ₹{{ number_format($gp->transport_amount, 2) }}
                            @if($gp->is_paid_by_client)
                            <span class="block text-[9px] font-semibold text-emerald-600">Paid by Client</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="py-8 text-center text-slate-500 text-sm">
                            No gate passes generated yet.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4 border-t border-slate-100">
            {{ $gatePasses->links() }}
        </div>
    </div>

    <!-- Modal: Add Rental Site -->
    <div x-cloak x-show="openSiteModal" class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center bg-slate-900/40 backdrop-blur-sm p-4">
        <div @click.away="openSiteModal = false" class="bg-white rounded-2xl border border-slate-200 shadow-xl max-w-lg w-full p-6 space-y-4">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <h3 class="font-bold text-slate-900 text-lg">Add New Rental Site Party</h3>
                <button @click="openSiteModal = false" class="text-slate-400 hover:text-slate-600">✕</button>
            </div>

            <form action="{{ route('rentals.site.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Party / Client Name *</label>
                    <input type="text" name="party_name" required placeholder="e.g. DLF Construction Ltd" class="w-full py-2 px-3 text-sm border border-slate-200 rounded-xl focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Mobile / Phone *</label>
                        <input type="text" name="phone" required placeholder="+91 98765 43210" class="w-full py-2 px-3 text-sm border border-slate-200 rounded-xl focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">GST Number</label>
                        <input type="text" name="gst_number" placeholder="e.g. 09AAAF1234A1Z5" class="w-full py-2 px-3 text-sm border border-slate-200 rounded-xl focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Billing Address</label>
                    <textarea name="billing_address" rows="2" placeholder="Full registered address..." class="w-full py-2 px-3 text-sm border border-slate-200 rounded-xl focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500"></textarea>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">GST Billing Type *</label>
                        <select name="gst_type" required class="w-full py-2 px-3 text-sm border border-slate-200 rounded-xl">
                            <option value="split">CGST + SGST (9% + 9%)</option>
                            <option value="igst">IGST (18%)</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Security Deposit (₹) *</label>
                        <input type="number" name="security_deposit" required value="50000" class="w-full py-2 px-3 text-sm border border-slate-200 rounded-xl">
                    </div>
                </div>

                <div class="pt-3 border-t border-slate-100 flex justify-end space-x-2">
                    <button type="button" @click="openSiteModal = false" class="px-4 py-2 text-xs font-semibold text-slate-600 hover:bg-slate-100 rounded-xl">Cancel</button>
                    <button type="submit" class="px-4 py-2 text-xs font-semibold text-white bg-brand-600 hover:bg-brand-700 rounded-xl shadow-sm">Create Party Site</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal: Generate Gate Pass -->
    <div x-cloak x-show="openGatePassModal" class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center bg-slate-900/40 backdrop-blur-sm p-4">
        <div @click.away="openGatePassModal = false" class="bg-white rounded-2xl border border-slate-200 shadow-xl max-w-lg w-full p-6 space-y-4">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <h3 class="font-bold text-slate-900 text-lg">Generate Material Gate Pass</h3>
                <button @click="openGatePassModal = false" class="text-slate-400 hover:text-slate-600">✕</button>
            </div>

            <form action="{{ route('rentals.gatepass.store') }}" method="POST" class="space-y-4">
                @csrf
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Pass Type *</label>
                        <select name="type" required class="w-full py-2 px-3 text-sm border border-slate-200 rounded-xl">
                            <option value="Outward">Outward (Dispatch)</option>
                            <option value="Inward">Inward (Return)</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Select Rental Site *</label>
                        <select name="rental_site_id" required class="w-full py-2 px-3 text-sm border border-slate-200 rounded-xl">
                            @foreach($sites as $s)
                            <option value="{{ $s->id }}">{{ $s->party_name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Vehicle Number *</label>
                        <input type="text" name="vehicle_no" required placeholder="e.g. UP16 AB 1234" class="w-full py-2 px-3 text-sm border border-slate-200 rounded-xl">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Driver Name *</label>
                        <input type="text" name="driver_name" required placeholder="Driver Name" class="w-full py-2 px-3 text-sm border border-slate-200 rounded-xl">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Total Items Qty (Pcs) *</label>
                        <input type="number" name="total_items_count" required value="250" class="w-full py-2 px-3 text-sm border border-slate-200 rounded-xl">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Total Weight (Kg) *</label>
                        <input type="number" step="0.1" name="total_weight_kgs" required value="2400.0" class="w-full py-2 px-3 text-sm border border-slate-200 rounded-xl">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Transport Freight (₹) *</label>
                        <input type="number" name="transport_amount" required value="3500" class="w-full py-2 px-3 text-sm border border-slate-200 rounded-xl">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">E-Way Bill No.</label>
                        <input type="text" name="eway_bill_no" placeholder="Optional" class="w-full py-2 px-3 text-sm border border-slate-200 rounded-xl">
                    </div>
                </div>

                <div class="pt-3 border-t border-slate-100 flex justify-end space-x-2">
                    <button type="button" @click="openGatePassModal = false" class="px-4 py-2 text-xs font-semibold text-slate-600 hover:bg-slate-100 rounded-xl">Cancel</button>
                    <button type="submit" class="px-4 py-2 text-xs font-semibold text-white bg-brand-600 hover:bg-brand-700 rounded-xl shadow-sm">Generate Gate Pass</button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
