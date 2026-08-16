@extends('layouts.app')

@section('title', 'System Settings - Scaffolding Admin')

@section('content')
<div class="space-y-6">

    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900 font-heading">System Settings & Platform Configuration</h1>
            <p class="text-xs text-slate-500">Manage administrator roles, security limits, backup schedules, and platform settings.</p>
        </div>
    </div>

    <!-- Admin Team & Roles -->
    <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-4">
        <h3 class="font-bold text-slate-900 text-base font-heading">Super-Admin Team Members</h3>
        
        <div class="divide-y divide-slate-100">
            <div class="py-3 flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <div class="w-9 h-9 rounded-full bg-slate-900 text-white font-bold text-xs flex items-center justify-center">
                        SA
                    </div>
                    <div>
                        <p class="font-bold text-slate-900 text-sm">Main Administrator</p>
                        <p class="text-xs text-slate-500">admin@scaffolding.com • Full Super-Admin Privileges</p>
                    </div>
                </div>
                <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                    Master Admin
                </span>
            </div>

            <div class="py-3 flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <div class="w-9 h-9 rounded-full bg-blue-100 text-blue-700 font-bold text-xs flex items-center justify-center">
                        AM
                    </div>
                    <div>
                        <p class="font-bold text-slate-900 text-sm">Account Manager</p>
                        <p class="text-xs text-slate-500">accounts@scaffolding.com • Financial Ledger & Invoicing Rights</p>
                    </div>
                </div>
                <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-blue-50 text-blue-700 border border-blue-200">
                    Manager
                </span>
            </div>
        </div>
    </div>

    <!-- System Preferences -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-4">
            <h3 class="font-bold text-slate-900 text-base font-heading">Security & Risk Policy</h3>
            <div class="space-y-3 text-xs">
                <div class="flex justify-between items-center py-2 border-b border-slate-100">
                    <span class="text-slate-600">Auto-Block Overdue Credit Limit</span>
                    <span class="font-bold text-emerald-600">Enabled (>90 Days)</span>
                </div>
                <div class="flex justify-between items-center py-2 border-b border-slate-100">
                    <span class="text-slate-600">Require GSTIN for Tax Invoice</span>
                    <span class="font-bold text-emerald-600">Enforced</span>
                </div>
                <div class="flex justify-between items-center py-2">
                    <span class="text-slate-600">Database Auto Backup</span>
                    <span class="font-bold text-slate-900">Daily at 00:00 UTC</span>
                </div>
            </div>
        </div>

        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-4">
            <h3 class="font-bold text-slate-900 text-base font-heading">System Information</h3>
            <div class="space-y-3 text-xs text-slate-600">
                <div class="flex justify-between items-center py-2 border-b border-slate-100">
                    <span>Laravel Version</span>
                    <span class="font-mono font-bold text-slate-900">v11.x (PHP 8.5.6)</span>
                </div>
                <div class="flex justify-between items-center py-2 border-b border-slate-100">
                    <span>Database Engine</span>
                    <span class="font-mono font-bold text-slate-900">SQLite 3 (database.sqlite)</span>
                </div>
                <div class="flex justify-between items-center py-2">
                    <span>Server Status</span>
                    <span class="font-bold text-emerald-600 flex items-center">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 mr-1.5 animate-pulse"></span> Running on port 8989
                    </span>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection
