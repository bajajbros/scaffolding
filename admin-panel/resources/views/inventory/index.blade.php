@extends('layouts.app')

@section('title', 'Inventory Management - Scaffolding Admin')

@section('content')
<div x-data="{ openAddModal: false, openEditModal: false, editItem: {} }" class="space-y-6">

    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900">Inventory & Stock Control</h1>
            <p class="text-sm text-slate-500">Manage scaffolding materials, shuttering plates, availability, and rates.</p>
        </div>
        <div>
            <button @click="openAddModal = true" class="inline-flex items-center px-4 py-2 bg-brand-600 hover:bg-brand-700 text-white text-sm font-semibold rounded-xl shadow-sm transition">
                + Add New Stock Item
            </button>
        </div>
    </div>

    <!-- Filters & Search Toolbar -->
    <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm flex flex-col sm:flex-row items-center justify-between gap-4">
        <form method="GET" action="{{ route('inventory.index') }}" class="flex flex-col sm:flex-row items-center gap-3 w-full sm:w-auto">
            <div class="relative w-full sm:w-80">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search material name or ID..." class="w-full pl-9 pr-4 py-2 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 transition">
                <span class="absolute left-3 top-2.5 text-slate-400 text-sm">🔍</span>
            </div>

            <select name="category" onchange="this.form.submit()" class="w-full sm:w-48 py-2 px-3 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 transition">
                <option value="all">All Categories</option>
                @foreach($categories as $cat)
                <option value="{{ $cat }}" {{ request('category') === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                @endforeach
            </select>

            @if(request('search') || request('category'))
            <a href="{{ route('inventory.index') }}" class="text-xs text-slate-500 hover:text-slate-900 underline">Clear Filters</a>
            @endif
        </form>

        <div class="text-xs text-slate-500 font-medium">
            Total Material Items: <span class="font-bold text-slate-900">{{ $items->total() }}</span>
        </div>
    </div>

    <!-- Stock Table -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 border-b border-slate-100 text-xs font-semibold text-slate-500 uppercase tracking-wider">
                    <tr>
                        <th class="py-3.5 px-4">Item ID</th>
                        <th class="py-3.5 px-4">Material Title & Size</th>
                        <th class="py-3.5 px-4">Category</th>
                        <th class="py-3.5 px-4 text-center">Total Qty</th>
                        <th class="py-3.5 px-4 text-center">Available</th>
                        <th class="py-3.5 px-4 text-center">Dispatched</th>
                        <th class="py-3.5 px-4 text-right">Rent Rate/day</th>
                        <th class="py-3.5 px-4 text-right">Sale Rate</th>
                        <th class="py-3.5 px-4 text-right">Weight (Kg)</th>
                        <th class="py-3.5 px-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium">
                    @forelse($items as $item)
                    <tr class="hover:bg-slate-50/80 transition">
                        <td class="py-3.5 px-4 font-mono text-xs text-slate-500">{{ $item->item_id }}</td>
                        <td class="py-3.5 px-4">
                            <p class="font-bold text-slate-900">{{ $item->title }}</p>
                            @if($item->size)
                            <span class="text-xs text-slate-500">Size: {{ $item->size }}</span>
                            @endif
                        </td>
                        <td class="py-3.5 px-4">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $item->category === 'Scaffolding Items' ? 'bg-blue-50 text-blue-700 border border-blue-200' : 'bg-amber-50 text-amber-700 border border-amber-200' }}">
                                {{ $item->category }}
                            </span>
                        </td>
                        <td class="py-3.5 px-4 text-center font-bold text-slate-900">{{ number_format($item->quantity) }}</td>
                        <td class="py-3.5 px-4 text-center">
                            <span class="px-2 py-0.5 rounded-md bg-emerald-50 text-emerald-700 font-bold text-xs">
                                {{ number_format($item->available) }}
                            </span>
                        </td>
                        <td class="py-3.5 px-4 text-center">
                            <span class="px-2 py-0.5 rounded-md bg-slate-100 text-slate-700 font-bold text-xs">
                                {{ number_format($item->dispatch) }}
                            </span>
                        </td>
                        <td class="py-3.5 px-4 text-right font-bold text-slate-900">₹{{ number_format($item->rate, 2) }}</td>
                        <td class="py-3.5 px-4 text-right font-bold text-slate-900">₹{{ number_format($item->sale_rate, 2) }}</td>
                        <td class="py-3.5 px-4 text-right text-slate-600">{{ number_format($item->weight, 2) }}</td>
                        <td class="py-3.5 px-4 text-right space-x-2">
                            <button @click="editItem = {{ json_encode($item) }}; openEditModal = true" class="text-xs font-semibold px-2.5 py-1 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 transition">
                                Edit
                            </button>
                            <form action="{{ route('inventory.destroy', $item) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this stock item?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-xs font-semibold px-2.5 py-1 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-600 transition">
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="10" class="py-8 text-center text-slate-500 text-sm">
                            No stock items found. Click "+ Add New Stock Item" to create one.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-slate-100">
            {{ $items->withQueryString()->links() }}
        </div>
    </div>

    <!-- Add Stock Item Modal -->
    <div x-cloak x-show="openAddModal" class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center bg-slate-900/40 backdrop-blur-sm p-4">
        <div @click.away="openAddModal = false" class="bg-white rounded-2xl border border-slate-200 shadow-xl max-w-lg w-full p-6 space-y-4">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <h3 class="font-bold text-slate-900 text-lg">Add New Stock Material</h3>
                <button @click="openAddModal = false" class="text-slate-400 hover:text-slate-600">✕</button>
            </div>

            <form action="{{ route('inventory.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Material Title / Name *</label>
                    <input type="text" name="title" required placeholder="e.g. Cuplock Vertical" class="w-full py-2 px-3 text-sm border border-slate-200 rounded-xl focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Category *</label>
                        <select name="category" required class="w-full py-2 px-3 text-sm border border-slate-200 rounded-xl focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500">
                            <option value="Scaffolding Items">Scaffolding Items</option>
                            <option value="Shuttering Items">Shuttering Items</option>
                            <option value="Accessories">Accessories</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Size / Spec</label>
                        <input type="text" name="size" placeholder="e.g. 3.0M or 3ft x 2ft" class="w-full py-2 px-3 text-sm border border-slate-200 rounded-xl focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Total Quantity *</label>
                        <input type="number" name="quantity" required min="0" value="100" class="w-full py-2 px-3 text-sm border border-slate-200 rounded-xl focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Weight per Pcs (Kg) *</label>
                        <input type="number" step="0.1" name="weight" required value="10.0" class="w-full py-2 px-3 text-sm border border-slate-200 rounded-xl focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Rental Rate (₹/day) *</label>
                        <input type="number" step="0.5" name="rate" required value="25.00" class="w-full py-2 px-3 text-sm border border-slate-200 rounded-xl focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Sale Rate (₹/Pcs) *</label>
                        <input type="number" step="1" name="sale_rate" required value="450.00" class="w-full py-2 px-3 text-sm border border-slate-200 rounded-xl focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500">
                    </div>
                </div>

                <div class="pt-3 border-t border-slate-100 flex justify-end space-x-2">
                    <button type="button" @click="openAddModal = false" class="px-4 py-2 text-xs font-semibold text-slate-600 hover:bg-slate-100 rounded-xl">Cancel</button>
                    <button type="submit" class="px-4 py-2 text-xs font-semibold text-white bg-brand-600 hover:bg-brand-700 rounded-xl shadow-sm">Save Material</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Edit Stock Item Modal -->
    <div x-cloak x-show="openEditModal" class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center bg-slate-900/40 backdrop-blur-sm p-4">
        <div @click.away="openEditModal = false" class="bg-white rounded-2xl border border-slate-200 shadow-xl max-w-lg w-full p-6 space-y-4">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <h3 class="font-bold text-slate-900 text-lg">Edit Stock Material</h3>
                <button @click="openEditModal = false" class="text-slate-400 hover:text-slate-600">✕</button>
            </div>

            <form :action="'/inventory/' + editItem.id" method="POST" class="space-y-4">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Material Title / Name *</label>
                    <input type="text" name="title" x-model="editItem.title" required class="w-full py-2 px-3 text-sm border border-slate-200 rounded-xl focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Category *</label>
                        <select name="category" x-model="editItem.category" required class="w-full py-2 px-3 text-sm border border-slate-200 rounded-xl focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500">
                            <option value="Scaffolding Items">Scaffolding Items</option>
                            <option value="Shuttering Items">Shuttering Items</option>
                            <option value="Accessories">Accessories</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Size / Spec</label>
                        <input type="text" name="size" x-model="editItem.size" class="w-full py-2 px-3 text-sm border border-slate-200 rounded-xl focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Total Quantity *</label>
                        <input type="number" name="quantity" x-model="editItem.quantity" required min="0" class="w-full py-2 px-3 text-sm border border-slate-200 rounded-xl focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Weight per Pcs (Kg) *</label>
                        <input type="number" step="0.1" name="weight" x-model="editItem.weight" required class="w-full py-2 px-3 text-sm border border-slate-200 rounded-xl focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Rental Rate (₹/day) *</label>
                        <input type="number" step="0.5" name="rate" x-model="editItem.rate" required class="w-full py-2 px-3 text-sm border border-slate-200 rounded-xl focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Sale Rate (₹/Pcs) *</label>
                        <input type="number" step="1" name="sale_rate" x-model="editItem.sale_rate" required class="w-full py-2 px-3 text-sm border border-slate-200 rounded-xl focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500">
                    </div>
                </div>

                <div class="pt-3 border-t border-slate-100 flex justify-end space-x-2">
                    <button type="button" @click="openEditModal = false" class="px-4 py-2 text-xs font-semibold text-slate-600 hover:bg-slate-100 rounded-xl">Cancel</button>
                    <button type="submit" class="px-4 py-2 text-xs font-semibold text-white bg-brand-600 hover:bg-brand-700 rounded-xl shadow-sm">Update Material</button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
