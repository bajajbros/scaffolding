@extends('layouts.app')

@section('title', 'Legal Policies & Terms - App CMS')

@section('content')
<div class="space-y-6" x-data="{ activeTab: 'terms' }">

    <!-- Header -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900 font-heading">Terms, Privacy Policy & App Legal</h1>
            <p class="text-xs text-slate-500">Manage all terms of service, invoice/challan terms, user privacy policy, and company legal information.</p>
        </div>
        
        <div class="flex flex-wrap items-center gap-1.5 bg-slate-200/60 p-1 rounded-xl text-xs font-semibold">
            <button @click="activeTab = 'terms'" :class="activeTab === 'terms' ? 'bg-white text-slate-900 shadow-sm' : 'text-slate-600 hover:text-slate-900'" class="px-3 py-1.5 rounded-lg transition">
                📜 General Terms
            </button>
            <button @click="activeTab = 'bill_terms'" :class="activeTab === 'bill_terms' ? 'bg-white text-slate-900 shadow-sm' : 'text-slate-600 hover:text-slate-900'" class="px-3 py-1.5 rounded-lg transition">
                🧾 Bill Terms
            </button>
            <button @click="activeTab = 'quotation_terms'" :class="activeTab === 'quotation_terms' ? 'bg-white text-slate-900 shadow-sm' : 'text-slate-600 hover:text-slate-900'" class="px-3 py-1.5 rounded-lg transition">
                📋 Quotation Terms
            </button>
            <button @click="activeTab = 'estimate_terms'" :class="activeTab === 'estimate_terms' ? 'bg-white text-slate-900 shadow-sm' : 'text-slate-600 hover:text-slate-900'" class="px-3 py-1.5 rounded-lg transition">
                📝 Estimate Terms
            </button>
            <button @click="activeTab = 'challan_terms'" :class="activeTab === 'challan_terms' ? 'bg-white text-slate-900 shadow-sm' : 'text-slate-600 hover:text-slate-900'" class="px-3 py-1.5 rounded-lg transition">
                🚛 Challan Terms
            </button>
            <button @click="activeTab = 'privacy'" :class="activeTab === 'privacy' ? 'bg-white text-slate-900 shadow-sm' : 'text-slate-600 hover:text-slate-900'" class="px-3 py-1.5 rounded-lg transition">
                🔒 Privacy Policy
            </button>
            <button @click="activeTab = 'about'" :class="activeTab === 'about' ? 'bg-white text-slate-900 shadow-sm' : 'text-slate-600 hover:text-slate-900'" class="px-3 py-1.5 rounded-lg transition">
                🏢 About Company
            </button>
        </div>
    </div>

    <!-- General Terms & Conditions Tab -->
    <div x-show="activeTab === 'terms'" class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-6">
        <form action="{{ route('app_cms.legal.update') }}" method="POST" class="space-y-4">
            @csrf
            <input type="hidden" name="key" value="terms_and_conditions">

            <div class="flex items-center justify-between">
                <div>
                    <h3 class="font-bold text-slate-900 text-base font-heading">General Terms & Conditions Editor</h3>
                    <p class="text-xs text-slate-500">Main terms and conditions displayed in mobile app registration and policy sections.</p>
                </div>
                <button type="submit" class="px-5 py-2.5 bg-brand-600 hover:bg-brand-700 text-white font-bold text-xs rounded-xl shadow-md shadow-brand-600/20 transition flex items-center space-x-2">
                    <span>💾 Save General Terms</span>
                </button>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Policy Document Title</label>
                <input type="text" name="title" value="{{ $terms->title ?? 'General Terms & Conditions' }}" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-semibold focus:bg-white focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500" required>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Terms Content (Markdown & Plain Text supported)</label>
                <textarea name="content" rows="14" class="w-full p-4 bg-slate-50 border border-slate-200 rounded-xl text-xs font-mono focus:bg-white focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 leading-relaxed" required>{{ $terms->content ?? '' }}</textarea>
            </div>
        </form>
    </div>

    <!-- Bill Terms Tab -->
    <div x-show="activeTab === 'bill_terms'" x-cloak class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-6">
        <form action="{{ route('app_cms.legal.update') }}" method="POST" class="space-y-4">
            @csrf
            <input type="hidden" name="key" value="bill_terms">

            <div class="flex items-center justify-between">
                <div>
                    <h3 class="font-bold text-slate-900 text-base font-heading">Bill / Tax Invoice Terms Editor</h3>
                    <p class="text-xs text-slate-500">Terms & conditions printed on Tax Invoices and Sales Bills.</p>
                </div>
                <button type="submit" class="px-5 py-2.5 bg-brand-600 hover:bg-brand-700 text-white font-bold text-xs rounded-xl shadow-md shadow-brand-600/20 transition flex items-center space-x-2">
                    <span>💾 Save Bill Terms</span>
                </button>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Title</label>
                <input type="text" name="title" value="{{ $billTerms->title ?? 'Bill Terms & Conditions' }}" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-semibold focus:bg-white focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500" required>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Bill Terms Content</label>
                <textarea name="content" rows="12" class="w-full p-4 bg-slate-50 border border-slate-200 rounded-xl text-xs font-mono focus:bg-white focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 leading-relaxed" required>{{ $billTerms->content ?? '' }}</textarea>
            </div>
        </form>
    </div>

    <!-- Quotation Terms Tab -->
    <div x-show="activeTab === 'quotation_terms'" x-cloak class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-6">
        <form action="{{ route('app_cms.legal.update') }}" method="POST" class="space-y-4">
            @csrf
            <input type="hidden" name="key" value="quotation_terms">

            <div class="flex items-center justify-between">
                <div>
                    <h3 class="font-bold text-slate-900 text-base font-heading">Quotation Terms Editor</h3>
                    <p class="text-xs text-slate-500">Terms & conditions included in client price quotations.</p>
                </div>
                <button type="submit" class="px-5 py-2.5 bg-brand-600 hover:bg-brand-700 text-white font-bold text-xs rounded-xl shadow-md shadow-brand-600/20 transition flex items-center space-x-2">
                    <span>💾 Save Quotation Terms</span>
                </button>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Title</label>
                <input type="text" name="title" value="{{ $quotationTerms->title ?? 'Quotation Terms & Conditions' }}" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-semibold focus:bg-white focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500" required>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Quotation Terms Content</label>
                <textarea name="content" rows="12" class="w-full p-4 bg-slate-50 border border-slate-200 rounded-xl text-xs font-mono focus:bg-white focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 leading-relaxed" required>{{ $quotationTerms->content ?? '' }}</textarea>
            </div>
        </form>
    </div>

    <!-- Estimate Terms Tab -->
    <div x-show="activeTab === 'estimate_terms'" x-cloak class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-6">
        <form action="{{ route('app_cms.legal.update') }}" method="POST" class="space-y-4">
            @csrf
            <input type="hidden" name="key" value="estimate_terms">

            <div class="flex items-center justify-between">
                <div>
                    <h3 class="font-bold text-slate-900 text-base font-heading">Estimate Terms Editor</h3>
                    <p class="text-xs text-slate-500">Terms & conditions attached to site material estimates.</p>
                </div>
                <button type="submit" class="px-5 py-2.5 bg-brand-600 hover:bg-brand-700 text-white font-bold text-xs rounded-xl shadow-md shadow-brand-600/20 transition flex items-center space-x-2">
                    <span>💾 Save Estimate Terms</span>
                </button>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Title</label>
                <input type="text" name="title" value="{{ $estimateTerms->title ?? 'Estimate Terms & Conditions' }}" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-semibold focus:bg-white focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500" required>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Estimate Terms Content</label>
                <textarea name="content" rows="12" class="w-full p-4 bg-slate-50 border border-slate-200 rounded-xl text-xs font-mono focus:bg-white focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 leading-relaxed" required>{{ $estimateTerms->content ?? '' }}</textarea>
            </div>
        </form>
    </div>

    <!-- Challan Terms Tab -->
    <div x-show="activeTab === 'challan_terms'" x-cloak class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-6">
        <form action="{{ route('app_cms.legal.update') }}" method="POST" class="space-y-4">
            @csrf
            <input type="hidden" name="key" value="challan_terms">

            <div class="flex items-center justify-between">
                <div>
                    <h3 class="font-bold text-slate-900 text-base font-heading">Challan Terms Editor</h3>
                    <p class="text-xs text-slate-500">Delivery & return transport challan terms.</p>
                </div>
                <button type="submit" class="px-5 py-2.5 bg-brand-600 hover:bg-brand-700 text-white font-bold text-xs rounded-xl shadow-md shadow-brand-600/20 transition flex items-center space-x-2">
                    <span>💾 Save Challan Terms</span>
                </button>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Title</label>
                <input type="text" name="title" value="{{ $challanTerms->title ?? 'Challan Terms & Conditions' }}" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-semibold focus:bg-white focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500" required>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Challan Terms Content</label>
                <textarea name="content" rows="12" class="w-full p-4 bg-slate-50 border border-slate-200 rounded-xl text-xs font-mono focus:bg-white focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 leading-relaxed" required>{{ $challanTerms->content ?? '' }}</textarea>
            </div>
        </form>
    </div>

    <!-- Privacy Policy Tab -->
    <div x-show="activeTab === 'privacy'" x-cloak class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-6">
        <form action="{{ route('app_cms.legal.update') }}" method="POST" class="space-y-4">
            @csrf
            <input type="hidden" name="key" value="privacy_policy">

            <div class="flex items-center justify-between">
                <div>
                    <h3 class="font-bold text-slate-900 text-base font-heading">Privacy Policy Editor</h3>
                    <p class="text-xs text-slate-500">Explains data collection, permissions, and security protocols to mobile app users.</p>
                </div>
                <button type="submit" class="px-5 py-2.5 bg-brand-600 hover:bg-brand-700 text-white font-bold text-xs rounded-xl shadow-md shadow-brand-600/20 transition flex items-center space-x-2">
                    <span>💾 Save Privacy Policy</span>
                </button>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Policy Document Title</label>
                <input type="text" name="title" value="{{ $privacy->title ?? 'Privacy Policy' }}" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-semibold focus:bg-white focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500" required>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Privacy Policy Content</label>
                <textarea name="content" rows="14" class="w-full p-4 bg-slate-50 border border-slate-200 rounded-xl text-xs font-mono focus:bg-white focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 leading-relaxed" required>{{ $privacy->content ?? '' }}</textarea>
            </div>
        </form>
    </div>

    <!-- About Us Tab -->
    <div x-show="activeTab === 'about'" x-cloak class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-6">
        <form action="{{ route('app_cms.legal.update') }}" method="POST" class="space-y-4">
            @csrf
            <input type="hidden" name="key" value="about_us">

            <div class="flex items-center justify-between">
                <div>
                    <h3 class="font-bold text-slate-900 text-base font-heading">About Company Profile</h3>
                    <p class="text-xs text-slate-500">Business background and introduction shown on the mobile app's About page.</p>
                </div>
                <button type="submit" class="px-5 py-2.5 bg-brand-600 hover:bg-brand-700 text-white font-bold text-xs rounded-xl shadow-md shadow-brand-600/20 transition flex items-center space-x-2">
                    <span>💾 Save About Us</span>
                </button>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Title</label>
                <input type="text" name="title" value="{{ $about->title ?? 'About Our Company' }}" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-semibold focus:bg-white focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500" required>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Company Overview</label>
                <textarea name="content" rows="10" class="w-full p-4 bg-slate-50 border border-slate-200 rounded-xl text-xs font-mono focus:bg-white focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 leading-relaxed" required>{{ $about->content ?? '' }}</textarea>
            </div>
        </form>
    </div>

</div>
@endsection

