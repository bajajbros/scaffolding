@extends('layouts.app')

@section('title', 'Purchases & Supplier POs - Scaffolding Admin')

@section('content')
<div x-data="{ openPoModal: false }" class="space-y-6">

    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900 font-heading">Purchases & Material Procurement</h1>
            <p class="text-xs text-slate-500">Record raw material purchase orders (POs), steel pipe imports, and supplier bills.</p>
        </div>
        <div>
            <button @click="openPoModal = true" class="inline-flex items-center px-4 py-2 bg-brand-600 hover:bg-brand-700 text-white text-xs font-bold rounded-xl shadow-sm transition">
                + Create Purchase Order (PO)
            </button>
        </div>
    </div>

    <!-- Purchase Cards List -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="p-4 border-b border-slate-100 flex justify-between items-center">
            <h3 class="font-bold text-slate-900 text-sm font-heading">Procurement Invoices Log</h3>
            <span class="text-xs font-medium text-slate-500">Total POs: {{ $purchases->total() }}</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 border-b border-slate-100 font-bold text-slate-400 uppercase">
                    <tr>
                        <th class="py-3.5 px-4">PO Number & Date</th>
                        <th class="py-3.5 px-4">Supplier Name</th>
                        <th class="py-3.5 px-4">Status</th>
                        <th class="py-3.5 px-4 font-mono">Taxable Value</th>
                        <th class="py-3.5 px-4 font-mono">GST (18%)</th>
                        <th class="py-3.5 px-4 text-right font-mono">Grand Total</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium">
                    @forelse($purchases as $po)
                    <tr class="hover:bg-slate-50/80 transition">
                        <td class="py-3.5 px-4 font-bold text-slate-900">
                            {{ $po->po_number }}
                            <span class="block text-[10px] text-slate-400 font-normal">{{ $po->date->format('d M Y') }}</span>
                        </td>
                        <td class="py-3.5 px-4">
                            <p class="font-bold text-slate-800">{{ $po->supplier_name }}</p>
                            <p class="text-[10px] text-slate-500">GST: {{ $po->supplier_gst ?? 'N/A' }}</p>
                        </td>
                        <td class="py-3.5 px-4">
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800 border border-emerald-200">
                                {{ strtoupper($po->status) }}
                            </span>
                        </td>
                        <td class="py-3.5 px-4 font-mono">₹{{ number_format($po->taxable_value, 2) }}</td>
                        <td class="py-3.5 px-4 font-mono text-teal-600">₹{{ number_format($po->gst_amount, 2) }}</td>
                        <td class="py-3.5 px-4 text-right font-mono font-bold text-slate-900">₹{{ number_format($po->grand_total, 2) }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="py-8 text-center text-slate-500 text-xs">No purchase orders created yet.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4 border-t border-slate-100">
            {{ $purchases->links() }}
        </div>
    </div>

    <!-- Modal: Create PO -->
    <div x-cloak x-show="openPoModal" class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center bg-slate-900/40 backdrop-blur-sm p-4">
        <div @click.away="openPoModal = false" class="bg-white rounded-2xl border border-slate-200 shadow-xl max-w-lg w-full p-6 space-y-4">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <h3 class="font-bold text-slate-900 text-lg font-heading">Create Purchase Order (PO)</h3>
                <button @click="openPoModal = false" class="text-slate-400 hover:text-slate-600">✕</button>
            </div>

            <form action="{{ route('purchases.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Supplier Company Name *</label>
                    <input type="text" name="supplier_name" required placeholder="e.g. Jindal Steel & Power Ltd" class="w-full py-2 px-3 text-sm border border-slate-200 rounded-xl">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Supplier Phone</label>
                        <input type="text" name="supplier_phone" placeholder="+91 98765 43210" class="w-full py-2 px-3 text-sm border border-slate-200 rounded-xl">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Supplier GSTIN</label>
                        <input type="text" name="supplier_gst" placeholder="07AAACJ8890B1Z8" class="w-full py-2 px-3 text-sm border border-slate-200 rounded-xl">
                    </div>
                </div>

                <div class="p-3 bg-slate-50 rounded-xl border border-slate-100 space-y-2">
                    <p class="text-xs font-bold text-slate-700">Procured Material Item</p>
                    <div>
                        <input type="text" name="item_name" required placeholder="Material Title (e.g. Raw MS Pipe 40 NB Heavy)" class="w-full py-1.5 px-3 text-xs border border-slate-200 rounded-lg">
                    </div>
                    <div class="grid grid-cols-2 gap-2">
                        <input type="number" name="qty" required value="100" placeholder="Qty" class="py-1.5 px-3 text-xs border border-slate-200 rounded-lg">
                        <input type="number" name="rate" required value="2400" placeholder="Rate (₹)" class="py-1.5 px-3 text-xs border border-slate-200 rounded-lg">
                    </div>
                </div>

                <div class="pt-3 border-t border-slate-100 flex justify-end space-x-2">
                    <button type="button" @click="openPoModal = false" class="px-4 py-2 text-xs font-semibold text-slate-600 hover:bg-slate-100 rounded-xl">Cancel</button>
                    <button type="submit" class="px-4 py-2 text-xs font-bold text-white bg-brand-600 hover:bg-brand-700 rounded-xl shadow-sm">Save Purchase PO</button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
