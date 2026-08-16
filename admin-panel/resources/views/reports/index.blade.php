@extends('layouts.app')

@section('title', 'Reports & Audit Logs - Scaffolding Admin')

@section('content')
<div class="space-y-6">

    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900 font-heading">System Reports & Security Audit Trail</h1>
            <p class="text-xs text-slate-500">Monitor financial summaries, GST reports, and admin operation logs.</p>
        </div>
    </div>

    <!-- Financial Reports Summary Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
            <p class="text-[10px] font-bold uppercase text-slate-400">Total Platform Billing</p>
            <p class="text-2xl font-bold text-slate-900 font-heading mt-1">₹{{ number_format($totalRevenue, 0) }}</p>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
            <p class="text-[10px] font-bold uppercase text-slate-400">Total GST Liability (18%)</p>
            <p class="text-2xl font-bold text-teal-600 font-heading mt-1">₹{{ number_format($totalGstCollected, 0) }}</p>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
            <p class="text-[10px] font-bold uppercase text-slate-400">Total TDS Deducted (194C)</p>
            <p class="text-2xl font-bold text-amber-600 font-heading mt-1">₹{{ number_format($totalTdsDeducted, 0) }}</p>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
            <p class="text-[10px] font-bold uppercase text-slate-400">Security Deposits Held</p>
            <p class="text-2xl font-bold text-purple-600 font-heading mt-1">₹{{ number_format($totalSecurityHeld, 0) }}</p>
        </div>
    </div>

    <!-- Security Audit Logs Table -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden space-y-4">
        <div class="p-4 border-b border-slate-100 flex justify-between items-center">
            <div>
                <h3 class="font-bold text-slate-900 text-sm font-heading">Super-Admin Operation Logs</h3>
                <p class="text-[11px] text-slate-500">Immutable audit log of user blocks, KYC approvals, and system edits.</p>
            </div>
            <span class="text-xs font-bold text-slate-500 font-mono">127.0.0.1</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 border-b border-slate-100 font-bold text-slate-400 uppercase">
                    <tr>
                        <th class="py-3 px-4">Timestamp</th>
                        <th class="py-3 px-4">Admin User</th>
                        <th class="py-3 px-4">Action</th>
                        <th class="py-3 px-4">Target Entity</th>
                        <th class="py-3 px-4">Log Details</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium">
                    @forelse($auditLogs as $log)
                    <tr class="hover:bg-slate-50/80 transition">
                        <td class="py-3.5 px-4 font-mono text-slate-500">{{ $log->created_at->format('d-M-Y H:i:s') }}</td>
                        <td class="py-3.5 px-4 font-bold text-slate-900">{{ $log->admin_name }}</td>
                        <td class="py-3.5 px-4">
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold {{ str_contains($log->action, 'Blocked') ? 'bg-rose-100 text-rose-800' : 'bg-blue-100 text-blue-800' }}">
                                {{ $log->action }}
                            </span>
                        </td>
                        <td class="py-3.5 px-4 font-bold text-slate-900">{{ $log->target }}</td>
                        <td class="py-3.5 px-4 text-slate-600 max-w-md">{{ $log->details }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="py-8 text-center text-slate-500 text-xs">No audit logs recorded yet.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4 border-t border-slate-100">
            {{ $auditLogs->links() }}
        </div>
    </div>

</div>
@endsection
