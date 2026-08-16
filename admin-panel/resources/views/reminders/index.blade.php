@extends('layouts.app')

@section('title', 'Reminders & Automated Alerts - Scaffolding Admin')

@section('content')
<div x-data="{ openReminderModal: false }" class="space-y-6">

    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900 font-heading">Payment & Return Reminders Queue</h1>
            <p class="text-xs text-slate-500">Automated payment due notifications, equipment return reminders, and WhatsApp/SMS alerts.</p>
        </div>
        <div>
            <button @click="openReminderModal = true" class="inline-flex items-center px-4 py-2 bg-brand-600 hover:bg-brand-700 text-white text-xs font-bold rounded-xl shadow-sm transition">
                + Create Reminder Alert
            </button>
        </div>
    </div>

    <!-- Reminders Table -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="p-4 border-b border-slate-100 flex justify-between items-center">
            <h3 class="font-bold text-slate-900 text-sm font-heading">Active Reminders Queue</h3>
            <span class="text-xs text-slate-500 font-medium">Pending: {{ $reminders->total() }}</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 border-b border-slate-100 font-bold text-slate-400 uppercase">
                    <tr>
                        <th class="py-3.5 px-4">Due Date</th>
                        <th class="py-3.5 px-4">Reminder Particulars</th>
                        <th class="py-3.5 px-4">Vendor / Client</th>
                        <th class="py-3.5 px-4">Type</th>
                        <th class="py-3.5 px-4 text-center">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium">
                    @forelse($reminders as $r)
                    <tr class="hover:bg-slate-50/80 transition">
                        <td class="py-3.5 px-4 font-mono font-bold text-slate-900">{{ $r->due_date->format('d M Y') }}</td>
                        <td class="py-3.5 px-4 font-bold text-slate-800">{{ $r->title }}</td>
                        <td class="py-3.5 px-4 text-slate-700">{{ $r->vendor ? $r->vendor->name : 'General' }}</td>
                        <td class="py-3.5 px-4">
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-amber-100 text-amber-800">
                                {{ $r->reminder_type }}
                            </span>
                        </td>
                        <td class="py-3.5 px-4 text-center">
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                {{ $r->status }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="py-8 text-center text-slate-500 text-xs">No active reminders scheduled.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4 border-t border-slate-100">
            {{ $reminders->links() }}
        </div>
    </div>

    <!-- Modal: Add Reminder -->
    <div x-cloak x-show="openReminderModal" class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center bg-slate-900/40 backdrop-blur-sm p-4">
        <div @click.away="openReminderModal = false" class="bg-white rounded-2xl border border-slate-200 shadow-xl max-w-md w-full p-6 space-y-4">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <h3 class="font-bold text-slate-900 text-lg font-heading">Schedule Reminder</h3>
                <button @click="openReminderModal = false" class="text-slate-400 hover:text-slate-600">✕</button>
            </div>
            <form action="{{ route('reminders.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Select Vendor / Client *</label>
                    <select name="vendor_id" required class="w-full py-2 px-3 text-sm border border-slate-200 rounded-xl">
                        @foreach($vendors as $v)
                        <option value="{{ $v->id }}">{{ $v->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Reminder Particulars / Title *</label>
                    <input type="text" name="title" required placeholder="e.g. Overdue payment reminder for invoice INV-1001" class="w-full py-2 px-3 text-sm border border-slate-200 rounded-xl">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Due Date *</label>
                        <input type="date" name="due_date" required value="{{ date('Y-m-d') }}" class="w-full py-2 px-3 text-sm border border-slate-200 rounded-xl">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Reminder Type *</label>
                        <select name="reminder_type" required class="w-full py-2 px-3 text-sm border border-slate-200 rounded-xl">
                            <option value="Payment Due">Payment Due</option>
                            <option value="Return Due">Equipment Return Due</option>
                            <option value="GST Filing">GST Filing Deadline</option>
                        </select>
                    </div>
                </div>
                <div class="pt-3 border-t border-slate-100 flex justify-end space-x-2">
                    <button type="button" @click="openReminderModal = false" class="px-4 py-2 text-xs font-semibold text-slate-600 hover:bg-slate-100 rounded-xl">Cancel</button>
                    <button type="submit" class="px-4 py-2 text-xs font-bold text-white bg-brand-600 hover:bg-brand-700 rounded-xl shadow-sm">Schedule Alert</button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
