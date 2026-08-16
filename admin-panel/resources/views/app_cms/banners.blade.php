@extends('layouts.app')

@section('title', 'Mobile App Banners - App CMS')

@section('content')
<div class="space-y-6" x-data="{ showModal: false }">

    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900 font-heading">Mobile App Home Banners</h1>
            <p class="text-xs text-slate-500">Manage promotional slider banners, announcements, and offer graphics displayed in the app home screen.</p>
        </div>
        
        <button @click="showModal = true" class="px-5 py-2.5 bg-brand-600 hover:bg-brand-700 text-white font-bold text-xs rounded-xl shadow-md shadow-brand-600/20 transition flex items-center space-x-2">
            <span>➕ Add New Banner</span>
        </button>
    </div>

    <!-- Banner Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($banners as $banner)
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden flex flex-col justify-between group hover:border-brand-300 transition">
            <div>
                <!-- Banner Image Preview -->
                <div class="h-44 bg-slate-100 overflow-hidden relative">
                    <img src="{{ $banner->image_url }}" alt="{{ $banner->title }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                    <span class="absolute top-3 right-3 px-2.5 py-1 rounded-full text-[10px] font-bold shadow-sm {{ $banner->is_active ? 'bg-emerald-500 text-white' : 'bg-rose-500 text-white' }}">
                        {{ $banner->is_active ? 'Active' : 'Inactive' }}
                    </span>
                    <span class="absolute bottom-3 left-3 px-2 py-0.5 rounded-lg bg-slate-900/80 backdrop-blur text-white text-[10px] font-semibold">
                        Screen: {{ $banner->target_screen }}
                    </span>
                </div>

                <!-- Banner Details -->
                <div class="p-5 space-y-2">
                    <h3 class="font-bold text-slate-900 text-sm font-heading line-clamp-1">{{ $banner->title }}</h3>
                    <p class="text-xs text-slate-500 line-clamp-2">{{ $banner->subtitle ?? 'No subtitle provided' }}</p>
                </div>
            </div>

            <!-- Card Actions -->
            <div class="p-4 bg-slate-50 border-t border-slate-100 flex items-center justify-between text-xs">
                <form action="{{ route('app_cms.banners.toggle', $banner->id) }}" method="POST">
                    @csrf
                    <button type="submit" class="font-bold {{ $banner->is_active ? 'text-amber-600 hover:text-amber-700' : 'text-emerald-600 hover:text-emerald-700' }}">
                        {{ $banner->is_active ? '⏸️ Deactivate' : '▶️ Activate' }}
                    </button>
                </form>

                <form action="{{ route('app_cms.banners.destroy', $banner->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this banner?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="font-bold text-rose-600 hover:text-rose-700">
                        🗑️ Delete
                    </button>
                </form>
            </div>
        </div>
        @empty
        <div class="col-span-full bg-white p-12 rounded-2xl border border-slate-200 text-center space-y-3">
            <span class="text-4xl">🖼️</span>
            <p class="font-bold text-slate-800 text-base font-heading">No Banners Found</p>
            <p class="text-xs text-slate-500 max-w-sm mx-auto">Click on "Add New Banner" to publish your first mobile app promo banner.</p>
        </div>
        @endforelse
    </div>

    <!-- Create Banner Modal -->
    <div x-show="showModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-sm p-4">
        <div class="bg-white w-full max-w-lg rounded-2xl shadow-2xl border border-slate-200 overflow-hidden" @click.outside="showModal = false">
            <div class="p-5 border-b border-slate-100 flex items-center justify-between">
                <h3 class="font-bold text-slate-900 text-base font-heading">Add New App Banner</h3>
                <button @click="showModal = false" class="text-slate-400 hover:text-slate-600">✕</button>
            </div>

            <form action="{{ route('app_cms.banners.store') }}" method="POST" class="p-6 space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Banner Title</label>
                    <input type="text" name="title" placeholder="e.g. Special Cuplock Discount" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-semibold focus:bg-white focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500" required>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Subtitle / Sub-text</label>
                    <input type="text" name="subtitle" placeholder="e.g. Valid on all sites booked this week" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-semibold focus:bg-white focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Banner Image URL</label>
                    <input type="url" name="image_url" placeholder="https://images.unsplash.com/..." class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-semibold focus:bg-white focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500" required>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Target App Screen</label>
                        <select name="target_screen" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-semibold focus:bg-white focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500">
                            <option value="Home">Home Screen</option>
                            <option value="Rental">Rental Sites</option>
                            <option value="Sale">Sale Invoices</option>
                            <option value="Support">Contact Support</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Display Order</label>
                        <input type="number" name="sort_order" value="1" min="1" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-semibold focus:bg-white focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500">
                    </div>
                </div>

                <div class="flex items-center space-x-2 pt-2">
                    <input type="checkbox" name="is_active" id="is_active" checked class="w-4 h-4 text-brand-600 rounded border-slate-300">
                    <label for="is_active" class="text-xs font-bold text-slate-800">Publish immediately (Active)</label>
                </div>

                <div class="pt-4 flex justify-end space-x-3">
                    <button type="button" @click="showModal = false" class="px-4 py-2.5 bg-slate-100 text-slate-600 font-bold text-xs rounded-xl hover:bg-slate-200">Cancel</button>
                    <button type="submit" class="px-5 py-2.5 bg-brand-600 text-white font-bold text-xs rounded-xl hover:bg-brand-700 shadow-md">Publish Banner</button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
