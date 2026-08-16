@extends('layouts.app')

@section('title', 'Staff, Attendance & Payroll - Scaffolding Admin')

@section('content')
<div x-data="{ activeTab: 'members', openStaffModal: false, openAttendanceModal: false, openSalaryModal: false, openEntryModal: false }" class="space-y-6">

    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900 font-heading">Staff, Attendance & Payroll</h1>
            <p class="text-xs text-slate-500">Manage scaffolding fitters, supervisors, daily attendance logs, and salary payments.</p>
        </div>
        <div class="flex items-center space-x-2">
            <button @click="openStaffModal = true" class="px-3.5 py-2 bg-brand-600 hover:bg-brand-700 text-white text-xs font-bold rounded-xl shadow-sm transition">
                + Add Staff Member
            </button>
            <button @click="openAttendanceModal = true" class="px-3.5 py-2 bg-white hover:bg-slate-50 text-slate-700 text-xs font-bold rounded-xl border border-slate-200 shadow-sm transition">
                + Mark Attendance
            </button>
            <button @click="openSalaryModal = true" class="px-3.5 py-2 bg-white hover:bg-slate-50 text-slate-700 text-xs font-bold rounded-xl border border-slate-200 shadow-sm transition">
                + Record Salary Payout
            </button>
            <button @click="openEntryModal = true" class="px-3.5 py-2 bg-white hover:bg-slate-50 text-slate-700 text-xs font-bold rounded-xl border border-slate-200 shadow-sm transition">
                + Log Daily Service Slip
            </button>
        </div>
    </div>

    <!-- Tabs Navigation -->
    <div class="border-b border-slate-200">
        <div class="flex space-x-8">
            <button @click="activeTab = 'members'" :class="activeTab === 'members' ? 'border-brand-600 text-brand-600 font-bold' : 'border-transparent text-slate-500 hover:text-slate-700'" class="py-3 px-1 border-b-2 text-xs font-semibold transition">
                Active Staff Directory ({{ count($staffMembers) }})
            </button>
            <button @click="activeTab = 'attendance'" :class="activeTab === 'attendance' ? 'border-brand-600 text-brand-600 font-bold' : 'border-transparent text-slate-500 hover:text-slate-700'" class="py-3 px-1 border-b-2 text-xs font-semibold transition">
                Daily Attendance Register
            </button>
            <button @click="activeTab = 'payroll'" :class="activeTab === 'payroll' ? 'border-brand-600 text-brand-600 font-bold' : 'border-transparent text-slate-500 hover:text-slate-700'" class="py-3 px-1 border-b-2 text-xs font-semibold transition">
                Salary Payouts & Advances
            </button>
            <button @click="activeTab = 'slips'" :class="activeTab === 'slips' ? 'border-brand-600 text-brand-600 font-bold' : 'border-transparent text-slate-500 hover:text-slate-700'" class="py-3 px-1 border-b-2 text-xs font-semibold transition">
                Daily Site Slips
            </button>
        </div>
    </div>

    <!-- TAB 1: Staff Directory -->
    <div x-show="activeTab === 'members'" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        @foreach($staffMembers as $member)
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm space-y-3">
            <div class="flex items-center justify-between">
                <div class="w-10 h-10 rounded-xl bg-slate-100 text-slate-700 font-bold flex items-center justify-center text-xs border border-slate-200">
                    {{ strtoupper(substr($member->name, 0, 2)) }}
                </div>
                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                    {{ $member->status }}
                </span>
            </div>
            <div>
                <p class="font-bold text-slate-900 text-base font-heading">{{ $member->name }}</p>
                <p class="text-xs text-slate-500">{{ $member->role }} • 📞 {{ $member->phone ?? 'N/A' }}</p>
            </div>
            <div class="pt-2 border-t border-slate-100 flex justify-between items-center text-xs">
                <span class="text-slate-400">Daily Rate</span>
                <span class="font-bold text-slate-900">₹{{ number_format($member->daily_rate, 0) }}/day</span>
            </div>
        </div>
        @endforeach
    </div>

    <!-- TAB 2: Attendance Register -->
    <div x-show="activeTab === 'attendance'" class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <table class="w-full text-left text-xs">
            <thead class="bg-slate-50 border-b border-slate-100 font-bold text-slate-400 uppercase">
                <tr>
                    <th class="py-3.5 px-4">Date</th>
                    <th class="py-3.5 px-4">Staff Member</th>
                    <th class="py-3.5 px-4 text-center">Status</th>
                    <th class="py-3.5 px-4 font-mono">Check-In</th>
                    <th class="py-3.5 px-4">Location / Site</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 font-medium">
                @forelse($attendanceLogs as $log)
                <tr class="hover:bg-slate-50/80 transition">
                    <td class="py-3.5 px-4 font-mono text-slate-500">{{ \Carbon\Carbon::parse($log->date)->format('d M Y') }}</td>
                    <td class="py-3.5 px-4 font-bold text-slate-900">{{ $log->staff ? $log->staff->name : 'Staff' }}</td>
                    <td class="py-3.5 px-4 text-center">
                        <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-100 text-emerald-800">
                            {{ $log->status }}
                        </span>
                    </td>
                    <td class="py-3.5 px-4 font-mono text-slate-700">{{ $log->check_in }}</td>
                    <td class="py-3.5 px-4 text-slate-600">{{ $log->location_site ?? 'Main Yard' }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="py-8 text-center text-slate-500 text-xs">No attendance logs checked in today.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- TAB 3: Salary Payouts -->
    <div x-show="activeTab === 'payroll'" class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <table class="w-full text-left text-xs">
            <thead class="bg-slate-50 border-b border-slate-100 font-bold text-slate-400 uppercase">
                <tr>
                    <th class="py-3.5 px-4">Date</th>
                    <th class="py-3.5 px-4">Staff Member</th>
                    <th class="py-3.5 px-4">Payment Type</th>
                    <th class="py-3.5 px-4">Mode</th>
                    <th class="py-3.5 px-4 text-right font-mono">Amount (₹)</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 font-medium">
                @forelse($salaryPayments as $sp)
                <tr class="hover:bg-slate-50/80 transition">
                    <td class="py-3.5 px-4 text-slate-500">{{ \Carbon\Carbon::parse($sp->date)->format('d M Y') }}</td>
                    <td class="py-3.5 px-4 font-bold text-slate-900">{{ $sp->staff ? $sp->staff->name : 'Staff' }}</td>
                    <td class="py-3.5 px-4">
                        <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-blue-100 text-blue-800">
                            {{ $sp->payment_type }}
                        </span>
                    </td>
                    <td class="py-3.5 px-4 text-slate-600">{{ $sp->mode }}</td>
                    <td class="py-3.5 px-4 text-right font-mono font-bold text-slate-900">₹{{ number_format($sp->amount, 2) }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="py-8 text-center text-slate-500 text-xs">No salary payouts recorded.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- TAB 4: Daily Slips -->
    <div x-show="activeTab === 'slips'" class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <table class="w-full text-left text-xs">
            <thead class="bg-slate-50 border-b border-slate-100 font-bold text-slate-400 uppercase">
                <tr>
                    <th class="py-3.5 px-4">Slip No</th>
                    <th class="py-3.5 px-4">Date</th>
                    <th class="py-3.5 px-4">Rental Site</th>
                    <th class="py-3.5 px-4 text-center">Staff Count</th>
                    <th class="py-3.5 px-4 text-right">Erected Area (sq ft)</th>
                    <th class="py-3.5 px-4 text-right font-mono">Amount (₹)</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 font-medium">
                @forelse($dailyEntries as $entry)
                <tr class="hover:bg-slate-50/80 transition">
                    <td class="py-3.5 px-4 font-bold text-slate-900">{{ $entry->slip_no }}</td>
                    <td class="py-3.5 px-4 text-slate-500">{{ $entry->date->format('d M Y') }}</td>
                    <td class="py-3.5 px-4 font-bold text-slate-800">{{ $entry->site ? $entry->site->party_name : 'Direct Site' }}</td>
                    <td class="py-3.5 px-4 text-center font-bold text-slate-900">{{ $entry->total_staff }} Staff</td>
                    <td class="py-3.5 px-4 text-right font-mono text-slate-700">{{ number_format($entry->total_area, 2) }}</td>
                    <td class="py-3.5 px-4 text-right font-mono font-bold text-slate-900">₹{{ number_format($entry->total_amount, 2) }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="py-8 text-center text-slate-500 text-xs">No daily service slips logged.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Modals -->
    <!-- Modal 1: Add Staff -->
    <div x-cloak x-show="openStaffModal" class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center bg-slate-900/40 backdrop-blur-sm p-4">
        <div @click.away="openStaffModal = false" class="bg-white rounded-2xl border border-slate-200 shadow-xl max-w-md w-full p-6 space-y-4">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <h3 class="font-bold text-slate-900 text-lg font-heading">Add Staff Member</h3>
                <button @click="openStaffModal = false" class="text-slate-400 hover:text-slate-600">✕</button>
            </div>
            <form action="{{ route('staff.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Full Name *</label>
                    <input type="text" name="name" required placeholder="Staff Full Name" class="w-full py-2 px-3 text-sm border border-slate-200 rounded-xl">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Role *</label>
                        <select name="role" required class="w-full py-2 px-3 text-sm border border-slate-200 rounded-xl">
                            <option value="Scaffolding Fitter">Scaffolding Fitter</option>
                            <option value="Site Supervisor">Site Supervisor</option>
                            <option value="Labour Helper">Labour Helper</option>
                            <option value="Crane Driver">Crane Driver</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Daily Rate (₹) *</label>
                        <input type="number" name="daily_rate" required value="650" class="w-full py-2 px-3 text-sm border border-slate-200 rounded-xl">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Mobile Phone</label>
                    <input type="text" name="phone" placeholder="+91 98765 43210" class="w-full py-2 px-3 text-sm border border-slate-200 rounded-xl">
                </div>
                <div class="pt-3 border-t border-slate-100 flex justify-end space-x-2">
                    <button type="button" @click="openStaffModal = false" class="px-4 py-2 text-xs font-semibold text-slate-600 hover:bg-slate-100 rounded-xl">Cancel</button>
                    <button type="submit" class="px-4 py-2 text-xs font-bold text-white bg-brand-600 hover:bg-brand-700 rounded-xl shadow-sm">Save Staff</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal 2: Mark Attendance -->
    <div x-cloak x-show="openAttendanceModal" class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center bg-slate-900/40 backdrop-blur-sm p-4">
        <div @click.away="openAttendanceModal = false" class="bg-white rounded-2xl border border-slate-200 shadow-xl max-w-md w-full p-6 space-y-4">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <h3 class="font-bold text-slate-900 text-lg font-heading">Check-In Attendance</h3>
                <button @click="openAttendanceModal = false" class="text-slate-400 hover:text-slate-600">✕</button>
            </div>
            <form action="{{ route('staff.attendance.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Select Staff Member *</label>
                    <select name="staff_id" required class="w-full py-2 px-3 text-sm border border-slate-200 rounded-xl">
                        @foreach($staffMembers as $s)
                        <option value="{{ $s->id }}">{{ $s->name }} ({{ $s->role }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Status *</label>
                        <select name="status" required class="w-full py-2 px-3 text-sm border border-slate-200 rounded-xl">
                            <option value="Present">Present</option>
                            <option value="Half Day">Half Day</option>
                            <option value="Absent">Absent</option>
                            <option value="Leave">Leave</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Site / Yard Location</label>
                        <input type="text" name="location_site" placeholder="e.g. Noida Sec 63 Site" class="w-full py-2 px-3 text-sm border border-slate-200 rounded-xl">
                    </div>
                </div>
                <div class="pt-3 border-t border-slate-100 flex justify-end space-x-2">
                    <button type="button" @click="openAttendanceModal = false" class="px-4 py-2 text-xs font-semibold text-slate-600 hover:bg-slate-100 rounded-xl">Cancel</button>
                    <button type="submit" class="px-4 py-2 text-xs font-bold text-white bg-brand-600 hover:bg-brand-700 rounded-xl shadow-sm">Check-In Staff</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal 3: Record Salary -->
    <div x-cloak x-show="openSalaryModal" class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center bg-slate-900/40 backdrop-blur-sm p-4">
        <div @click.away="openSalaryModal = false" class="bg-white rounded-2xl border border-slate-200 shadow-xl max-w-md w-full p-6 space-y-4">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <h3 class="font-bold text-slate-900 text-lg font-heading">Record Salary / Advance Payout</h3>
                <button @click="openSalaryModal = false" class="text-slate-400 hover:text-slate-600">✕</button>
            </div>
            <form action="{{ route('staff.salary.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Select Staff Member *</label>
                    <select name="staff_id" required class="w-full py-2 px-3 text-sm border border-slate-200 rounded-xl">
                        @foreach($staffMembers as $s)
                        <option value="{{ $s->id }}">{{ $s->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Payout Type *</label>
                        <select name="payment_type" required class="w-full py-2 px-3 text-sm border border-slate-200 rounded-xl">
                            <option value="Salary">Monthly Salary</option>
                            <option value="Advance">Salary Advance</option>
                            <option value="Bonus">Bonus / OT</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Mode *</label>
                        <select name="mode" required class="w-full py-2 px-3 text-sm border border-slate-200 rounded-xl">
                            <option value="GPay">GPay / UPI</option>
                            <option value="Cash">Cash</option>
                            <option value="Bank Transfer">Bank Transfer</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Amount (₹) *</label>
                    <input type="number" name="amount" required value="15000" class="w-full py-2 px-3 text-sm border border-slate-200 rounded-xl">
                </div>
                <div class="pt-3 border-t border-slate-100 flex justify-end space-x-2">
                    <button type="button" @click="openSalaryModal = false" class="px-4 py-2 text-xs font-semibold text-slate-600 hover:bg-slate-100 rounded-xl">Cancel</button>
                    <button type="submit" class="px-4 py-2 text-xs font-bold text-white bg-brand-600 hover:bg-brand-700 rounded-xl shadow-sm">Save Salary Payout</button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
