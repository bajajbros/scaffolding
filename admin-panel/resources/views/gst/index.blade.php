@extends('layouts.app')

@section('title', 'GST & Tax Reports - Scaffolding Admin')

@section('content')
<div class="space-y-6">

    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900 font-heading">Taxation & GST Compliance Reports</h1>
            <p class="text-xs text-slate-500">Monthly GSTR-1 & GSTR-3B tax calculations, CGST/SGST/IGST breakdown, and HSN code summary.</p>
        </div>
    </div>

    <!-- GST KPI Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
            <p class="text-[10px] font-bold uppercase text-slate-400">Total Taxable Outward Supply</p>
            <p class="text-2xl font-bold text-slate-900 font-heading mt-1">₹{{ number_format($totalTaxable, 2) }}</p>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
            <p class="text-[10px] font-bold uppercase text-slate-400">CGST Collected (9%)</p>
            <p class="text-2xl font-bold text-teal-600 font-heading mt-1">₹{{ number_format($cgstTotal, 2) }}</p>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
            <p class="text-[10px] font-bold uppercase text-slate-400">SGST Collected (9%)</p>
            <p class="text-2xl font-bold text-teal-600 font-heading mt-1">₹{{ number_format($sgstTotal, 2) }}</p>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
            <p class="text-[10px] font-bold uppercase text-slate-400">IGST Collected (18%)</p>
            <p class="text-2xl font-bold text-blue-600 font-heading mt-1">₹{{ number_format($igstTotal, 2) }}</p>
        </div>
    </div>

    <!-- HSN Code Summary Table -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="p-4 border-b border-slate-100 flex justify-between items-center">
            <h3 class="font-bold text-slate-900 text-sm font-heading">HSN Code Wise Outward Summary (GSTR-1 Table 12)</h3>
            <span class="text-xs text-slate-500 font-medium">Auto-Calculated</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 border-b border-slate-100 font-bold text-slate-400 uppercase">
                    <tr>
                        <th class="py-3.5 px-4">HSN/SAC Code</th>
                        <th class="py-3.5 px-4">Description</th>
                        <th class="py-3.5 px-4 text-center">Total Quantity (Pcs)</th>
                        <th class="py-3.5 px-4 text-right font-mono">Taxable Amount (₹)</th>
                        <th class="py-3.5 px-4 text-right font-mono">GST Tax (18%)</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium">
                    @foreach($hsnSummary as $hsn)
                    <tr class="hover:bg-slate-50/80 transition">
                        <td class="py-3.5 px-4 font-mono font-bold text-slate-900">{{ $hsn->hsn_code ?? '73084000' }}</td>
                        <td class="py-3.5 px-4 text-slate-700">Structures & Parts of Structures (Scaffolding / Shuttering Steel)</td>
                        <td class="py-3.5 px-4 text-center font-bold text-slate-900">{{ number_format($hsn->total_qty) }} Pcs</td>
                        <td class="py-3.5 px-4 text-right font-mono font-bold">₹{{ number_format($hsn->total_taxable, 2) }}</td>
                        <td class="py-3.5 px-4 text-right font-mono font-bold text-teal-600">₹{{ number_format($hsn->total_taxable * 0.18, 2) }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
