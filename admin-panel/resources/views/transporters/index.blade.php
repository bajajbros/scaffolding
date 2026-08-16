@extends('layouts.app')

@section('title', 'Transporters & Fleet - Scaffolding Admin')

@section('content')
<div x-data="{ activeTab: 'agencies', openTransporterModal: false, openVehicleModal: false, openDriverModal: false }" class="space-y-6">

    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900 font-heading">Transporters & Fleet Logistics</h1>
            <p class="text-xs text-slate-500">Manage logistics agencies, truck fleet, drivers, and transport freight balance ledgers.</p>
        </div>
        <div class="flex items-center space-x-2">
            <button @click="openTransporterModal = true" class="px-3.5 py-2 bg-brand-600 hover:bg-brand-700 text-white text-xs font-bold rounded-xl shadow-sm transition">
                + Register Transporter
            </button>
            <button @click="openVehicleModal = true" class="px-3.5 py-2 bg-white hover:bg-slate-50 text-slate-700 text-xs font-bold rounded-xl border border-slate-200 shadow-sm transition">
                + Add Truck / Vehicle
            </button>
            <button @click="openDriverModal = true" class="px-3.5 py-2 bg-white hover:bg-slate-50 text-slate-700 text-xs font-bold rounded-xl border border-slate-200 shadow-sm transition">
                + Add Driver
            </button>
        </div>
    </div>

    <!-- Tabs Navigation -->
    <div class="border-b border-slate-200">
        <div class="flex space-x-8">
            <button @click="activeTab = 'agencies'" :class="activeTab === 'agencies' ? 'border-brand-600 text-brand-600 font-bold' : 'border-transparent text-slate-500 hover:text-slate-700'" class="py-3 px-1 border-b-2 text-xs font-semibold transition">
                Transporter Agencies ({{ $transporters->total() }})
            </button>
            <button @click="activeTab = 'fleet'" :class="activeTab === 'fleet' ? 'border-brand-600 text-brand-600 font-bold' : 'border-transparent text-slate-500 hover:text-slate-700'" class="py-3 px-1 border-b-2 text-xs font-semibold transition">
                Vehicles Fleet ({{ count($vehicles) }})
            </button>
            <button @click="activeTab = 'drivers'" :class="activeTab === 'drivers' ? 'border-brand-600 text-brand-600 font-bold' : 'border-transparent text-slate-500 hover:text-slate-700'" class="py-3 px-1 border-b-2 text-xs font-semibold transition">
                Registered Drivers ({{ count($drivers) }})
            </button>
        </div>
    </div>

    <!-- TAB 1: Transporters Directory Cards -->
    <div x-show="activeTab === 'agencies'" class="grid grid-cols-1 md:grid-cols-2 gap-4">
        @forelse($transporters as $t)
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm space-y-4 hover:border-slate-300 transition">
            <div class="flex justify-between items-start">
                <div>
                    <span class="text-[10px] font-mono font-bold px-2 py-0.5 rounded bg-slate-100 text-slate-600">{{ $t->transporter_code }}</span>
                    <h3 class="font-bold text-slate-900 text-base font-heading mt-1">{{ $t->company_name }}</h3>
                    <p class="text-xs text-slate-500">Owner: {{ $t->owner_name ?? 'N/A' }} • 📞 {{ $t->phone }}</p>
                </div>
                <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                    {{ $t->status }}
                </span>
            </div>

            <div class="grid grid-cols-3 gap-2 text-center text-xs bg-slate-50 p-3 rounded-xl border border-slate-100">
                <div>
                    <p class="text-slate-400 text-[10px] uppercase font-bold">Vehicles</p>
                    <p class="font-bold text-slate-900 mt-0.5">{{ $t->vehicles->count() }} Trucks</p>
                </div>
                <div>
                    <p class="text-slate-400 text-[10px] uppercase font-bold">Drivers</p>
                    <p class="font-bold text-slate-900 mt-0.5">{{ $t->drivers->count() }} Drivers</p>
                </div>
                <div>
                    <p class="text-slate-400 text-[10px] uppercase font-bold">Pending Freight</p>
                    <p class="font-bold text-rose-600 mt-0.5">₹{{ number_format($t->pending_freight_balance, 0) }}</p>
                </div>
            </div>
        </div>
        @empty
        <div class="col-span-2 p-8 text-center bg-white rounded-2xl border border-slate-200 text-slate-500 text-xs">
            No transport agencies registered yet.
        </div>
        @endforelse
    </div>

    <!-- TAB 2: Fleet Table -->
    <div x-show="activeTab === 'fleet'" class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <table class="w-full text-left text-xs">
            <thead class="bg-slate-50 border-b border-slate-100 font-bold text-slate-400 uppercase">
                <tr>
                    <th class="py-3.5 px-4">Vehicle Number</th>
                    <th class="py-3.5 px-4">Transporter Agency</th>
                    <th class="py-3.5 px-4">Vehicle Type</th>
                    <th class="py-3.5 px-4 text-right">Capacity (Tons)</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 font-medium">
                @foreach($vehicles as $v)
                <tr class="hover:bg-slate-50/80 transition">
                    <td class="py-3.5 px-4 font-bold text-slate-900 text-sm font-mono">{{ $v->vehicle_number }}</td>
                    <td class="py-3.5 px-4 font-bold text-slate-800">{{ $v->transporter->company_name }}</td>
                    <td class="py-3.5 px-4 text-slate-600">{{ $v->vehicle_type }}</td>
                    <td class="py-3.5 px-4 text-right font-mono font-bold">{{ $v->capacity_tons }} T</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- TAB 3: Drivers Table -->
    <div x-show="activeTab === 'drivers'" class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <table class="w-full text-left text-xs">
            <thead class="bg-slate-50 border-b border-slate-100 font-bold text-slate-400 uppercase">
                <tr>
                    <th class="py-3.5 px-4">Driver Name</th>
                    <th class="py-3.5 px-4">Transporter Agency</th>
                    <th class="py-3.5 px-4">Phone Mobile</th>
                    <th class="py-3.5 px-4 text-right">DL License No</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 font-medium">
                @foreach($drivers as $d)
                <tr class="hover:bg-slate-50/80 transition">
                    <td class="py-3.5 px-4 font-bold text-slate-900">{{ $d->driver_name }}</td>
                    <td class="py-3.5 px-4 font-bold text-slate-800">{{ $d->transporter->company_name }}</td>
                    <td class="py-3.5 px-4 text-slate-600">📞 {{ $d->phone }}</td>
                    <td class="py-3.5 px-4 text-right font-mono text-slate-500">{{ $d->license_no ?? 'N/A' }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Modal 1: Register Transporter -->
    <div x-cloak x-show="openTransporterModal" class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center bg-slate-900/40 backdrop-blur-sm p-4">
        <div @click.away="openTransporterModal = false" class="bg-white rounded-2xl border border-slate-200 shadow-xl max-w-md w-full p-6 space-y-4">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <h3 class="font-bold text-slate-900 text-lg font-heading">Register Transporter Agency</h3>
                <button @click="openTransporterModal = false" class="text-slate-400 hover:text-slate-600">✕</button>
            </div>

            <form action="{{ route('transporters.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Company / Agency Name *</label>
                    <input type="text" name="company_name" required placeholder="e.g. Express Roadways" class="w-full py-2 px-3 text-sm border border-slate-200 rounded-xl">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Owner Name</label>
                        <input type="text" name="owner_name" placeholder="Owner Name" class="w-full py-2 px-3 text-sm border border-slate-200 rounded-xl">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Phone Number *</label>
                        <input type="text" name="phone" required placeholder="+91 98765 43210" class="w-full py-2 px-3 text-sm border border-slate-200 rounded-xl">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">GSTIN Number</label>
                    <input type="text" name="gst_number" placeholder="09AAAF1234A1Z5" class="w-full py-2 px-3 text-sm border border-slate-200 rounded-xl">
                </div>

                <div class="pt-3 border-t border-slate-100 flex justify-end space-x-2">
                    <button type="button" @click="openTransporterModal = false" class="px-4 py-2 text-xs font-semibold text-slate-600 hover:bg-slate-100 rounded-xl">Cancel</button>
                    <button type="submit" class="px-4 py-2 text-xs font-bold text-white bg-brand-600 hover:bg-brand-700 rounded-xl shadow-sm">Save Transporter</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal 2: Add Vehicle -->
    <div x-cloak x-show="openVehicleModal" class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center bg-slate-900/40 backdrop-blur-sm p-4">
        <div @click.away="openVehicleModal = false" class="bg-white rounded-2xl border border-slate-200 shadow-xl max-w-md w-full p-6 space-y-4">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <h3 class="font-bold text-slate-900 text-lg font-heading">Add Truck / Vehicle</h3>
                <button @click="openVehicleModal = false" class="text-slate-400 hover:text-slate-600">✕</button>
            </div>

            <form action="{{ route('transporters.vehicle.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Select Transporter *</label>
                    <select name="transporter_id" required class="w-full py-2 px-3 text-sm border border-slate-200 rounded-xl">
                        @foreach($transporters as $t)
                        <option value="{{ $t->id }}">{{ $t->company_name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Vehicle Number *</label>
                        <input type="text" name="vehicle_number" required placeholder="UP16 AB 1234" class="w-full py-2 px-3 text-sm border border-slate-200 rounded-xl">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Capacity (Tons) *</label>
                        <input type="number" step="0.5" name="capacity_tons" required value="7.5" class="w-full py-2 px-3 text-sm border border-slate-200 rounded-xl">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Vehicle Type *</label>
                    <select name="vehicle_type" required class="w-full py-2 px-3 text-sm border border-slate-200 rounded-xl">
                        <option value="Eicher Truck 14ft">Eicher Truck 14ft</option>
                        <option value="Tata 407 Pickup">Tata 407 Pickup</option>
                        <option value="10 Wheeler Heavy Truck">10 Wheeler Heavy Truck</option>
                        <option value="Bolero PikUp">Bolero PikUp</option>
                    </select>
                </div>

                <div class="pt-3 border-t border-slate-100 flex justify-end space-x-2">
                    <button type="button" @click="openVehicleModal = false" class="px-4 py-2 text-xs font-semibold text-slate-600 hover:bg-slate-100 rounded-xl">Cancel</button>
                    <button type="submit" class="px-4 py-2 text-xs font-bold text-white bg-brand-600 hover:bg-brand-700 rounded-xl shadow-sm">Save Vehicle</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal 3: Add Driver -->
    <div x-cloak x-show="openDriverModal" class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center bg-slate-900/40 backdrop-blur-sm p-4">
        <div @click.away="openDriverModal = false" class="bg-white rounded-2xl border border-slate-200 shadow-xl max-w-md w-full p-6 space-y-4">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <h3 class="font-bold text-slate-900 text-lg font-heading">Register Driver</h3>
                <button @click="openDriverModal = false" class="text-slate-400 hover:text-slate-600">✕</button>
            </div>

            <form action="{{ route('transporters.driver.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Select Transporter *</label>
                    <select name="transporter_id" required class="w-full py-2 px-3 text-sm border border-slate-200 rounded-xl">
                        @foreach($transporters as $t)
                        <option value="{{ $t->id }}">{{ $t->company_name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Driver Full Name *</label>
                    <input type="text" name="driver_name" required placeholder="Driver Name" class="w-full py-2 px-3 text-sm border border-slate-200 rounded-xl">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Phone Number *</label>
                        <input type="text" name="phone" required placeholder="+91 98765 43210" class="w-full py-2 px-3 text-sm border border-slate-200 rounded-xl">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Driving License No</label>
                        <input type="text" name="license_no" placeholder="DL Number" class="w-full py-2 px-3 text-sm border border-slate-200 rounded-xl">
                    </div>
                </div>

                <div class="pt-3 border-t border-slate-100 flex justify-end space-x-2">
                    <button type="button" @click="openDriverModal = false" class="px-4 py-2 text-xs font-semibold text-slate-600 hover:bg-slate-100 rounded-xl">Cancel</button>
                    <button type="submit" class="px-4 py-2 text-xs font-bold text-white bg-brand-600 hover:bg-brand-700 rounded-xl shadow-sm">Save Driver</button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
