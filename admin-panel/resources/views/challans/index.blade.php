@extends('layouts.app')

@section('title', 'Challans & Return Slips - Scaffolding Admin')

@section('content')
<div x-data="{ openChallanModal: false }" class="space-y-6">

    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900 font-heading">Delivery Challans & Material Return Slips</h1>
            <p class="text-xs text-slate-500">Track material delivery challans, return inspections, and damaged equipment penalty charges.</p>
        </div>
        <div>
            <button @click="openChallanModal = true" class="inline-flex items-center px-4 py-2 bg-brand-600 hover:bg-brand-700 text-white text-xs font-bold rounded-xl shadow-sm transition">
                + Generate Delivery / Return Challan
            </button>
        </div>
    </div>

    <!-- Challans Table -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="p-4 border-b border-slate-100 flex justify-between items-center">
            <h3 class="font-bold text-slate-900 text-sm font-heading">Challans History Log</h3>
            <span class="text-xs font-medium text-slate-500">Total Challans: {{ $challans->total() }}</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 border-b border-slate-100 font-bold text-slate-400 uppercase">
                    <tr>
                        <th class="py-3.5 px-4">Challan No & Date</th>
                        <th class="py-3.5 px-4">Challan Type</th>
                        <th class="py-3.5 px-4">Rental Site Party</th>
                        <th class="py-3.5 px-4">Status</th>
                        <th class="py-3.5 px-4 text-right font-mono">Damaged Equipment Penalty (₹)</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium">
                    @forelse($challans as $c)
                    <tr class="hover:bg-slate-50/80 transition">
                        <td class="py-3.5 px-4 font-bold text-slate-900">
                            {{ $c->challan_no }}
                            <span class="block text-[10px] text-slate-400 font-normal">{{ $c->date->format('d M Y') }}</span>
                        </td>
                        <td class="py-3.5 px-4">
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold {{ $c->type === 'Delivery' ? 'bg-blue-100 text-blue-800' : 'bg-purple-100 text-purple-800' }}">
                                {{ strtoupper($c->type) }}
                            </span>
                        </td>
                        <td class="py-3.5 px-4 font-bold text-slate-800">{{ $c->site ? $c->site->party_name : 'Direct Site' }}</td>
                        <td class="py-3.5 px-4">
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                {{ $c->status }}
                            </span>
                        </td>
                        <td class="py-3.5 px-4 text-right font-mono font-bold {{ $c->damaged_cost > 0 ? 'text-rose-600' : 'text-slate-400' }}">
                            ₹{{ number_format($c->damaged_cost, 2) }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="py-8 text-center text-slate-500 text-xs">No delivery or return challans generated.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4 border-t border-slate-100">
            {{ $challans->links() }}
        </div>
    </div>

    <!-- Modal: Generate Challan -->
    <div x-cloak x-show="openChallanModal" class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center bg-slate-900/40 backdrop-blur-sm p-4">
        <div @click.away="openChallanModal = false" class="bg-white rounded-2xl border border-slate-200 shadow-xl max-w-md w-full p-6 space-y-4">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <h3 class="font-bold text-slate-900 text-lg font-heading">Generate Challan</h3>
                <button @click="openChallanModal = false" class="text-slate-400 hover:text-slate-600">✕</button>
            </div>
            <form action="{{ route('challans.store') }}" method="POST" class="space-y-4">
                @csrf
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Challan Type *</label>
                        <select name="type" required class="w-full py-2 px-3 text-sm border border-slate-200 rounded-xl">
                            <option value="Delivery">Delivery Challan</option>
                            <option value="Return">Return Slip</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Select Rental Site *</label>
                        <select name="rental_site_id" required class="w-full py-2 px-3 text-sm border border-slate-200 rounded-xl">
                            @foreach($sites as $s)
                            <option value="{{ $s->id }}">{{ $s->party_name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Damage Penalty Cost (₹)</label>
                    <input type="number" name="damaged_cost" value="0" class="w-full py-2 px-3 text-sm border border-slate-200 rounded-xl">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Inspection Notes</label>
                    <textarea name="notes" rows="2" placeholder="e.g. 2 bent cuplock verticals..." class="w-full py-2 px-3 text-sm border border-slate-200 rounded-xl"></textarea>
                </div>
                <div class="pt-3 border-t border-slate-100 flex justify-end space-x-2">
                    <button type="button" @click="openChallanModal = false" class="px-4 py-2 text-xs font-semibold text-slate-600 hover:bg-slate-100 rounded-xl">Cancel</button>
                    <button type="submit" class="px-4 py-2 text-xs font-bold text-white bg-brand-600 hover:bg-brand-700 rounded-xl shadow-sm">Save Challan</button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
