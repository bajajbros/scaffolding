@extends('layouts.app')

@section('title', 'Super-Admin Dashboard - Scaffolding SaaS')

@section('content')
<div class="space-y-8">

    <!-- Top Banner & Quick Actions -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900 font-heading">Super-Admin Platform Overview</h1>
            <p class="text-xs text-slate-500">Monitor registered vendors, account risk status, total platform revenue, and system security.</p>
        </div>
        <div class="flex items-center space-x-3">
            <a href="{{ route('users.index') }}" class="inline-flex items-center px-4 py-2 bg-brand-600 hover:bg-brand-700 text-white text-xs font-bold rounded-xl shadow-sm transition">
                👥 Manage All Vendors / Users
            </a>
            <a href="{{ route('reports.index') }}" class="inline-flex items-center px-4 py-2 bg-white hover:bg-slate-50 text-slate-700 text-xs font-bold rounded-xl border border-slate-200 shadow-sm transition">
                📈 View System Reports
            </a>
        </div>
    </div>

    <!-- Platform Admin KPI Metric Cards Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        <!-- Total Registered Vendors -->
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm hover:border-slate-300 transition">
            <div class="flex items-center justify-between">
                <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Total Registered Vendors</span>
                <div class="w-8 h-8 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center font-bold text-xs">👥</div>
            </div>
            <div class="mt-3 flex items-baseline justify-between">
                <span class="text-2xl font-bold text-slate-900 font-heading">{{ $totalVendors }} Accounts</span>
                <span class="text-xs font-semibold text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded-full border border-emerald-200">
                    {{ $activeVendors }} Active
                </span>
            </div>
        </div>

        <!-- Risk & Blocked Vendors Alert -->
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm hover:border-slate-300 transition">
            <div class="flex items-center justify-between">
                <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Blocked / Pending Users</span>
                <div class="w-8 h-8 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center font-bold text-xs">⛔</div>
            </div>
            <div class="mt-3 flex items-baseline justify-between">
                <span class="text-2xl font-bold text-rose-600 font-heading">{{ $blockedVendors }} Blocked</span>
                <span class="text-xs font-semibold text-amber-700 bg-amber-50 px-2 py-0.5 rounded-full border border-amber-200">
                    {{ $pendingVendors }} Pending KYC
                </span>
            </div>
        </div>

        <!-- Total Platform Invoiced Revenue -->
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm hover:border-slate-300 transition">
            <div class="flex items-center justify-between">
                <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Total Platform Revenue</span>
                <div class="w-8 h-8 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center font-bold text-xs">💰</div>
            </div>
            <div class="mt-3 flex items-baseline justify-between">
                <span class="text-2xl font-bold text-slate-900 font-heading">₹{{ number_format($totalPlatformRevenue, 0) }}</span>
                <span class="text-xs font-semibold text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded-full border border-emerald-200">+24% YoY</span>
            </div>
        </div>

        <!-- Total Security Deposits Held -->
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm hover:border-slate-300 transition">
            <div class="flex items-center justify-between">
                <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Security Deposits Held</span>
                <div class="w-8 h-8 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center font-bold text-xs">🛡️</div>
            </div>
            <div class="mt-3 flex items-baseline justify-between">
                <span class="text-2xl font-bold text-slate-900 font-heading">₹{{ number_format($totalSecurityDeposits, 0) }}</span>
                <span class="text-xs font-semibold text-purple-600 bg-purple-50 px-2 py-0.5 rounded-full border border-purple-200">Across {{ $totalActiveSites }} Sites</span>
            </div>
        </div>
    </div>

    <!-- Charts & Analytics Row -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Vendor Growth & Revenue Analytics Chart -->
        <div class="lg:col-span-2 bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h3 class="font-bold text-slate-900 text-base font-heading">Platform Vendor Growth & Revenue Trend</h3>
                    <p class="text-xs text-slate-500">Track monthly vendor onboarding alongside total platform billing volume.</p>
                </div>
                <span class="text-[10px] font-bold px-2.5 py-1 bg-slate-100 rounded-lg text-slate-600 border border-slate-200">2026 Analytics</span>
            </div>
            <div class="h-72">
                <canvas id="platformChart"></canvas>
            </div>
        </div>

        <!-- Quick Platform Health Widget -->
        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm flex flex-col justify-between">
            <div>
                <h3 class="font-bold text-slate-900 text-base font-heading mb-1">Platform Control Status</h3>
                <p class="text-xs text-slate-500 mb-6">Real-time status of user accounts & system operations.</p>

                <div class="space-y-4 text-xs">
                    <div class="flex justify-between items-center pb-3 border-b border-slate-100">
                        <span class="text-slate-600">Total Active Vendors</span>
                        <span class="font-bold text-emerald-600">{{ $activeVendors }} / {{ $totalVendors }}</span>
                    </div>
                    <div class="flex justify-between items-center pb-3 border-b border-slate-100">
                        <span class="text-slate-600">Blocked Vendor Accounts</span>
                        <span class="font-bold text-rose-600">{{ $blockedVendors }} Account</span>
                    </div>
                    <div class="flex justify-between items-center pb-3 border-b border-slate-100">
                        <span class="text-slate-600">Pending KYC Verification</span>
                        <span class="font-bold text-amber-600">{{ $pendingVendors }} Account</span>
                    </div>
                    <div class="flex justify-between items-center pt-1">
                        <span class="font-semibold text-slate-900">Total Stock Asset Value</span>
                        <span class="font-bold text-slate-900 text-sm">₹{{ number_format($totalStockValue, 0) }}</span>
                    </div>
                </div>
            </div>

            <div class="mt-6 pt-4 border-t border-slate-100">
                <a href="{{ route('users.index') }}" class="w-full text-center block py-2.5 px-4 bg-slate-900 hover:bg-black text-white text-xs font-bold rounded-xl transition shadow">
                    Manage All Vendors & Users →
                </a>
            </div>
        </div>
    </div>

    <!-- Registered Vendors Directory & Audit Log Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        
        <!-- Registered Vendors & Client Profiles List -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="p-5 border-b border-slate-100 flex items-center justify-between">
                <div>
                    <h3 class="font-bold text-slate-900 font-heading text-base">Registered Vendor Accounts</h3>
                    <p class="text-xs text-slate-500">Select any vendor to view their 360° Profile, Sites, and Ledger.</p>
                </div>
                <a href="{{ route('users.index') }}" class="text-xs font-bold text-brand-600 hover:text-brand-700">View All →</a>
            </div>
            <div class="divide-y divide-slate-100">
                @foreach($recentVendors as $vendor)
                <div class="p-4 flex items-center justify-between hover:bg-slate-50/80 transition">
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 rounded-xl bg-slate-100 text-slate-700 font-bold flex items-center justify-center text-xs border border-slate-200">
                            {{ strtoupper(substr($vendor->name, 0, 2)) }}
                        </div>
                        <div>
                            <div class="flex items-center space-x-2">
                                <a href="{{ route('users.show', $vendor) }}" class="font-bold text-slate-900 text-sm hover:text-brand-600 transition">{{ $vendor->name }}</a>
                                <span class="text-[10px] font-mono text-slate-500">({{ $vendor->vendor_code }})</span>
                            </div>
                            <p class="text-xs text-slate-500">Contact: {{ $vendor->contact_person ?? 'N/A' }} • {{ $vendor->phone }}</p>
                        </div>
                    </div>

                    <div class="flex items-center space-x-3">
                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold {{ $vendor->status === 'Active' ? 'bg-emerald-100 text-emerald-800 border border-emerald-200' : ($vendor->status === 'Blocked' ? 'bg-rose-100 text-rose-800 border border-rose-200' : 'bg-amber-100 text-amber-800 border border-amber-200') }}">
                            {{ strtoupper($vendor->status) }}
                        </span>
                        <a href="{{ route('users.show', $vendor) }}" class="text-xs font-bold text-slate-400 hover:text-slate-900">
                            Profile →
                        </a>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <!-- Recent Audit Log Activity -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="p-5 border-b border-slate-100 flex items-center justify-between">
                <div>
                    <h3 class="font-bold text-slate-900 font-heading text-base">Super-Admin Audit Logs</h3>
                    <p class="text-xs text-slate-500">System actions, security blocks, and KYC verifications.</p>
                </div>
                <a href="{{ route('reports.index') }}" class="text-xs font-bold text-brand-600 hover:text-brand-700">Audit Trail →</a>
            </div>
            <div class="divide-y divide-slate-100">
                @foreach($recentAuditLogs as $log)
                <div class="p-4 flex items-start space-x-3 hover:bg-slate-50/80 transition">
                    <div class="w-8 h-8 rounded-xl bg-slate-100 text-slate-700 flex items-center justify-center font-bold text-xs mt-0.5">
                        🛡️
                    </div>
                    <div class="flex-1 text-xs">
                        <div class="flex items-center justify-between">
                            <span class="font-bold text-slate-900">{{ $log->action }}</span>
                            <span class="text-[10px] text-slate-400 font-mono">{{ $log->created_at->diffForHumans() }}</span>
                        </div>
                        <p class="text-slate-600 mt-0.5"><span class="font-semibold text-slate-800">Target:</span> {{ $log->target }}</p>
                        <p class="text-slate-500 text-[11px] mt-0.5">{{ $log->details }}</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

    </div>

</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const ctx = document.getElementById('platformChart').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: @json($months),
            datasets: [
                {
                    label: 'Platform Revenue (₹)',
                    data: @json($revenueData),
                    borderColor: '#0d9488',
                    backgroundColor: 'rgba(13, 148, 136, 0.08)',
                    fill: true,
                    tension: 0.3,
                    borderWidth: 2.5
                },
                {
                    label: 'Registered Vendors',
                    data: @json($vendorGrowth),
                    borderColor: '#3b82f6',
                    backgroundColor: 'transparent',
                    borderDash: [4, 4],
                    tension: 0.3,
                    borderWidth: 2
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'top',
                    labels: { font: { family: 'Inter', size: 12 } }
                }
            },
            scales: {
                y: { grid: { color: '#f1f5f9' }, ticks: { font: { family: 'Inter', size: 11 } } },
                x: { grid: { display: false }, ticks: { font: { family: 'Inter', size: 11 } } }
            }
        }
    });
});
</script>
@endsection
