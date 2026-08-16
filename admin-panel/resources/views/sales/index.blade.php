@extends('layouts.app')

@section('title', 'Sale Invoices & PI - Scaffolding Admin')

@section('content')
<div x-data="{ openCreateModal: false, openChargeModal: false, openCancelModal: false, currentInvoice: {} }" class="space-y-6">

    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900">Sale Invoices & Proforma (PI)</h1>
            <p class="text-sm text-slate-500">Manage Performa Invoices (PI), Tax Invoices, and itemized charges.</p>
        </div>
        <div>
            <button @click="openCreateModal = true" class="inline-flex items-center px-4 py-2 bg-brand-600 hover:bg-brand-700 text-white text-sm font-semibold rounded-xl shadow-sm transition">
                + Create New Sale PI
            </button>
        </div>
    </div>

    <!-- Filter Pills -->
    <div class="flex items-center justify-between bg-white p-4 rounded-2xl border border-slate-200 shadow-sm">
        <div class="flex items-center space-x-2">
            <a href="{{ route('sales.index') }}" class="px-3.5 py-1.5 rounded-xl text-xs font-semibold transition {{ $statusFilter === 'all' ? 'bg-brand-600 text-white shadow-sm' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                All Invoices
            </a>
            <a href="{{ route('sales.index', ['status' => 'performa']) }}" class="px-3.5 py-1.5 rounded-xl text-xs font-semibold transition {{ $statusFilter === 'performa' ? 'bg-brand-600 text-white shadow-sm' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                Performa Invoices (PI)
            </a>
            <a href="{{ route('sales.index', ['status' => 'tax']) }}" class="px-3.5 py-1.5 rounded-xl text-xs font-semibold transition {{ $statusFilter === 'tax' ? 'bg-brand-600 text-white shadow-sm' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                Tax Invoices
            </a>
        </div>
        <span class="text-xs text-slate-500 font-medium">Showing {{ $invoices->count() }} Invoices</span>
    </div>

    <!-- Invoice Cards List -->
    <div class="space-y-4">
        @forelse($invoices as $inv)
        <div class="bg-white rounded-2xl border {{ $inv->is_cancelled ? 'border-rose-200 bg-rose-50/20' : 'border-slate-200' }} p-5 shadow-sm space-y-4 hover:border-slate-300 transition">
            
            <!-- Card Top Header -->
            <div class="flex items-start justify-between">
                <div class="flex items-center space-x-3">
                    <span class="font-heading font-bold text-lg text-slate-900 {{ $inv->is_cancelled ? 'line-through text-rose-600' : '' }}">{{ $inv->invoice_no }}</span>
                    
                    @if($inv->is_cancelled)
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-rose-100 text-rose-700 border border-rose-200">
                        CANCELLED
                    </span>
                    @else
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-bold {{ $inv->status === 'Performa' ? 'bg-amber-100 text-amber-800 border border-amber-200' : 'bg-emerald-100 text-emerald-800 border border-emerald-200' }}">
                        {{ strtoupper($inv->status) }}
                    </span>
                    @endif
                    
                    <span class="text-xs text-slate-500">GP: {{ $inv->gate_pass_no }} • {{ $inv->date->format('d-M-Y') }}</span>
                </div>

                <!-- Three Dots Action Menu (⋮) -->
                <div x-data="{ openMenu: false }" class="relative">
                    <button @click="openMenu = !openMenu" class="p-1.5 rounded-lg text-slate-500 hover:text-slate-900 hover:bg-slate-100 transition font-bold text-base">
                        ⋮
                    </button>

                    <!-- Dropdown Menu -->
                    <div x-cloak x-show="openMenu" @click.away="openMenu = false" class="absolute right-0 mt-2 w-48 bg-white rounded-xl shadow-lg border border-slate-200 py-1.5 z-20 text-xs font-semibold">
                        <!-- Add Other Charge -->
                        <button @click="openMenu = false; currentInvoice = {{ json_encode($inv) }}; openChargeModal = true" class="w-full text-left px-4 py-2 hover:bg-slate-50 text-brand-700 flex items-center space-x-2">
                            <span>➕ Add Other Charge</span>
                        </button>

                        <!-- Convert to Tax Invoice -->
                        @if($inv->status === 'Performa' && !$inv->is_cancelled)
                        <form action="{{ route('sales.convert', $inv) }}" method="POST">
                            @csrf
                            <button type="submit" class="w-full text-left px-4 py-2 hover:bg-slate-50 text-amber-700 flex items-center space-x-2">
                                <span>⚡ Convert to Tax Invoice</span>
                            </button>
                        </form>
                        @endif

                        <!-- View PDF -->
                        <a href="{{ route('sales.pdf', $inv) }}" target="_blank" class="w-full text-left px-4 py-2 hover:bg-slate-50 text-blue-700 flex items-center space-x-2">
                            <span>📄 View / Print PDF</span>
                        </a>

                        <!-- Cancel Invoice -->
                        @if(!$inv->is_cancelled)
                        <button @click="openMenu = false; currentInvoice = {{ json_encode($inv) }}; openCancelModal = true" class="w-full text-left px-4 py-2 hover:bg-slate-50 text-orange-700 flex items-center space-x-2">
                            <span>🚫 Cancel Invoice</span>
                        </button>
                        @endif

                        <!-- Delete -->
                        <form action="{{ route('sales.destroy', $inv) }}" method="POST" onsubmit="return confirm('Delete invoice {{ $inv->invoice_no }}?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="w-full text-left px-4 py-2 hover:bg-rose-50 text-rose-600 flex items-center space-x-2">
                                <span>🗑️ Delete</span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Buyer Details -->
            <div class="text-xs">
                <p class="font-bold text-slate-900 text-sm">{{ $inv->buyer_name }}</p>
                <p class="text-slate-500">{{ $inv->buyer_address ?? 'No address' }}</p>
            </div>

            <!-- Items Table Preview -->
            <div class="bg-slate-50 p-3 rounded-xl border border-slate-100 space-y-1 text-xs">
                <div class="font-semibold text-slate-500 text-[10px] uppercase pb-1 border-b border-slate-200/60 flex justify-between">
                    <span>Itemized Line Items ({{ count($inv->items) }})</span>
                    <span>Rate × Qty</span>
                </div>
                @foreach($inv->items as $item)
                <div class="flex justify-between items-center text-slate-700 pt-1">
                    <span>{{ $item->item_name }} <span class="text-[10px] text-slate-400">({{ $item->qty }} {{ $item->unit }})</span></span>
                    <span class="font-mono font-semibold">₹{{ number_format($item->amount, 2) }}</span>
                </div>
                @endforeach
            </div>

            <!-- Invoice Totals -->
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pt-2 border-t border-slate-100 text-xs">
                <div class="flex items-center space-x-4 text-slate-600">
                    <span>Taxable: <strong class="text-slate-900">₹{{ number_format($inv->taxable_value, 2) }}</strong></span>
                    <span>GST ({{ $inv->gst_type }}): <strong class="text-slate-900">₹{{ number_format($inv->gst_amount, 2) }}</strong></span>
                </div>
                <div class="text-right">
                    <span class="text-slate-500 text-[11px]">Grand Total: </span>
                    <span class="text-base font-bold text-brand-700 font-heading">₹{{ number_format($inv->grand_total, 2) }}</span>
                </div>
            </div>

        </div>
        @empty
        <div class="p-8 text-center bg-white rounded-2xl border border-slate-200 text-slate-500 text-sm">
            No sale invoices found. Click "+ Create New Sale PI" to create one.
        </div>
        @endforelse
    </div>

    <!-- Modal 1: Create New Sale PI -->
    <div x-cloak x-show="openCreateModal" class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center bg-slate-900/40 backdrop-blur-sm p-4">
        <div @click.away="openCreateModal = false" class="bg-white rounded-2xl border border-slate-200 shadow-xl max-w-xl w-full p-6 space-y-4">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <h3 class="font-bold text-slate-900 text-lg">Create New Sale PI</h3>
                <button @click="openCreateModal = false" class="text-slate-400 hover:text-slate-600">✕</button>
            </div>

            <form action="{{ route('sales.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Buyer / Client Name *</label>
                    <input type="text" name="buyer_name" required placeholder="e.g. India Home Furnishings" class="w-full py-2 px-3 text-sm border border-slate-200 rounded-xl">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Link Rental Site (Optional)</label>
                        <select name="rental_site_id" class="w-full py-2 px-3 text-sm border border-slate-200 rounded-xl">
                            <option value="">-- Direct Sale --</option>
                            @foreach($sites as $s)
                            <option value="{{ $s->id }}">{{ $s->party_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">GST Type *</label>
                        <select name="gst_type" required class="w-full py-2 px-3 text-sm border border-slate-200 rounded-xl">
                            <option value="CGST+SGST">CGST + SGST (9% + 9%)</option>
                            <option value="IGST">IGST (18%)</option>
                            <option value="GST Free">GST Free (0%)</option>
                        </select>
                    </div>
                </div>

                <!-- Line Item Row 1 -->
                <div class="p-3 bg-slate-50 rounded-xl border border-slate-100 space-y-2">
                    <p class="text-xs font-bold text-slate-700">Line Item #1</p>
                    <div class="grid grid-cols-3 gap-2">
                        <input type="text" name="item_names[]" required placeholder="Item Name (e.g. Cuplock Vertical)" class="col-span-2 py-1.5 px-3 text-xs border border-slate-200 rounded-lg">
                        <input type="number" name="qtys[]" required value="100" placeholder="Qty" class="py-1.5 px-3 text-xs border border-slate-200 rounded-lg">
                    </div>
                    <div>
                        <input type="number" name="rates[]" required value="650" placeholder="Rate (₹)" class="w-full py-1.5 px-3 text-xs border border-slate-200 rounded-lg">
                    </div>
                </div>

                <div class="pt-3 border-t border-slate-100 flex justify-end space-x-2">
                    <button type="button" @click="openCreateModal = false" class="px-4 py-2 text-xs font-semibold text-slate-600 hover:bg-slate-100 rounded-xl">Cancel</button>
                    <button type="submit" class="px-4 py-2 text-xs font-semibold text-white bg-brand-600 hover:bg-brand-700 rounded-xl shadow-sm">Save & Generate PI</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal 2: Add Other Charge (Triggered from 3-Dots Menu) -->
    <div x-cloak x-show="openChargeModal" class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center bg-slate-900/40 backdrop-blur-sm p-4">
        <div @click.away="openChargeModal = false" class="bg-white rounded-2xl border border-slate-200 shadow-xl max-w-md w-full p-6 space-y-4">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <div>
                    <h3 class="font-bold text-slate-900 text-lg">Add Other Charge</h3>
                    <p class="text-xs text-slate-500">Attach extra charge directly to invoice <span class="font-bold text-brand-600" x-text="currentInvoice.invoice_no"></span></p>
                </div>
                <button @click="openChargeModal = false" class="text-slate-400 hover:text-slate-600">✕</button>
            </div>

            <form :action="'/sales/' + currentInvoice.id + '/other-charge'" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Charge Name *</label>
                    <input type="text" name="charge_name" required placeholder="e.g. Transport, Labour, Site Visit" class="w-full py-2 px-3 text-sm border border-slate-200 rounded-xl focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Amount (₹) *</label>
                    <input type="number" name="amount" required min="1" placeholder="e.g. 3500" class="w-full py-2 px-3 text-sm border border-slate-200 rounded-xl focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500">
                </div>

                <div class="pt-3 border-t border-slate-100 flex justify-end space-x-2">
                    <button type="button" @click="openChargeModal = false" class="px-4 py-2 text-xs font-semibold text-slate-600 hover:bg-slate-100 rounded-xl">Cancel</button>
                    <button type="submit" class="px-4 py-2 text-xs font-semibold text-white bg-brand-600 hover:bg-brand-700 rounded-xl shadow-sm">Add Charge Directly</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal 3: Cancel Invoice -->
    <div x-cloak x-show="openCancelModal" class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center bg-slate-900/40 backdrop-blur-sm p-4">
        <div @click.away="openCancelModal = false" class="bg-white rounded-2xl border border-slate-200 shadow-xl max-w-md w-full p-6 space-y-4">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <h3 class="font-bold text-slate-900 text-lg">Cancel Invoice</h3>
                <button @click="openCancelModal = false" class="text-slate-400 hover:text-slate-600">✕</button>
            </div>

            <form :action="'/sales/' + currentInvoice.id + '/cancel'" method="POST" class="space-y-4">
                @csrf
                <p class="text-xs text-slate-600">Are you sure you want to cancel invoice <strong class="text-slate-900" x-text="currentInvoice.invoice_no"></strong>?</p>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Reason for Cancellation</label>
                    <textarea name="reason" rows="2" placeholder="e.g. Order modification..." class="w-full py-2 px-3 text-sm border border-slate-200 rounded-xl"></textarea>
                </div>

                <div class="pt-3 border-t border-slate-100 flex justify-end space-x-2">
                    <button type="button" @click="openCancelModal = false" class="px-4 py-2 text-xs font-semibold text-slate-600 hover:bg-slate-100 rounded-xl">Back</button>
                    <button type="submit" class="px-4 py-2 text-xs font-semibold text-white bg-rose-600 hover:bg-rose-700 rounded-xl shadow-sm">Confirm Cancellation</button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
