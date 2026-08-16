@extends('layouts.app')

@section('title', 'App Support & FAQs - App CMS')

@section('content')
<div class="space-y-6">

    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900 font-heading">App Content, FAQs & Support Desk</h1>
            <p class="text-xs text-slate-500">Configure app announcement header, support helpline numbers, email address, and frequently asked questions.</p>
        </div>
    </div>

    <!-- Announcement Bar & Support Config -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

        <!-- Announcement Bar Form -->
        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-4">
            <h3 class="font-bold text-slate-900 text-base font-heading flex items-center space-x-2">
                <span>📢</span>
                <span>Mobile App Announcement Ticker</span>
            </h3>

            <form action="{{ route('app_cms.content.update') }}" method="POST" class="space-y-4">
                @csrf
                <input type="hidden" name="key" value="announcement_bar">
                <input type="hidden" name="category" value="Announcement">

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Ticker Heading</label>
                    <input type="text" name="title" value="{{ $announcement->title ?? 'App Announcement' }}" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-semibold focus:bg-white focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500" required>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Announcement Text (Shown on top of mobile app home screen)</label>
                    <textarea name="content" rows="3" class="w-full p-3 bg-slate-50 border border-slate-200 rounded-xl text-xs font-semibold focus:bg-white focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500" required>{{ $announcement->content ?? '' }}</textarea>
                </div>

                <div class="flex justify-end">
                    <button type="submit" class="px-4 py-2 bg-brand-600 hover:bg-brand-700 text-white font-bold text-xs rounded-xl shadow-md transition">
                        💾 Save Announcement
                    </button>
                </div>
            </form>
        </div>

        <!-- Support Helpline Details -->
        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-4">
            <h3 class="font-bold text-slate-900 text-base font-heading flex items-center space-x-2">
                <span>🎧</span>
                <span>App Support Desk Numbers</span>
            </h3>

            <div class="space-y-4">
                <!-- Phone -->
                <form action="{{ route('app_cms.content.update') }}" method="POST" class="space-y-2 border-b border-slate-100 pb-4">
                    @csrf
                    <input type="hidden" name="key" value="support_phone">
                    <input type="hidden" name="category" value="Support">
                    <input type="hidden" name="title" value="Support Phone">

                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Helpline Phone / WhatsApp</label>
                    <div class="flex space-x-2">
                        <input type="text" name="content" value="{{ $supportPhone->content ?? '' }}" class="flex-1 px-4 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-semibold focus:bg-white focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500" required>
                        <button type="submit" class="px-3 py-2 bg-slate-900 text-white font-bold text-xs rounded-xl hover:bg-slate-800">Save</button>
                    </div>
                </form>

                <!-- Email -->
                <form action="{{ route('app_cms.content.update') }}" method="POST" class="space-y-2">
                    @csrf
                    <input type="hidden" name="key" value="support_email">
                    <input type="hidden" name="category" value="Support">
                    <input type="hidden" name="title" value="Support Email">

                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Support Email Address</label>
                    <div class="flex space-x-2">
                        <input type="email" name="content" value="{{ $supportEmail->content ?? '' }}" class="flex-1 px-4 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-semibold focus:bg-white focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500" required>
                        <button type="submit" class="px-3 py-2 bg-slate-900 text-white font-bold text-xs rounded-xl hover:bg-slate-800">Save</button>
                    </div>
                </form>
            </div>
        </div>

    </div>

    <!-- App FAQs Section -->
    <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-4">
        <div class="flex items-center justify-between">
            <div>
                <h3 class="font-bold text-slate-900 text-base font-heading">Frequently Asked Questions (FAQs)</h3>
                <p class="text-xs text-slate-500">Manage questions and answers displayed in the app Help Center.</p>
            </div>
        </div>

        <form action="{{ route('app_cms.content.update') }}" method="POST" class="space-y-4">
            @csrf
            <input type="hidden" name="key" value="app_faqs">
            <input type="hidden" name="category" value="FAQ">
            <input type="hidden" name="title" value="Frequently Asked Questions (FAQs)">

            <div>
                <textarea name="content" rows="10" class="w-full p-4 bg-slate-50 border border-slate-200 rounded-xl text-xs font-mono focus:bg-white focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 leading-relaxed" required>{{ $faqs->content ?? '' }}</textarea>
            </div>

            <div class="flex justify-end">
                <button type="submit" class="px-5 py-2.5 bg-brand-600 hover:bg-brand-700 text-white font-bold text-xs rounded-xl shadow-md transition">
                    💾 Save FAQs List
                </button>
            </div>
        </form>
    </div>

</div>
@endsection
