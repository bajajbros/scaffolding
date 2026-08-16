<?php

namespace App\Http\Controllers;

use App\Models\AppBanner;
use App\Models\AppContent;
use Illuminate\Http\Request;

class AppContentController extends Controller
{
    /**
     * Terms & Conditions and Privacy Policy View
     */
    public function legalIndex()
    {
        $this->ensureDefaultContentsExist();

        $terms = AppContent::where('key', 'terms_and_conditions')->first();
        $privacy = AppContent::where('key', 'privacy_policy')->first();
        $about = AppContent::where('key', 'about_us')->first();

        return view('app_cms.legal', compact('terms', 'privacy', 'about'));
    }

    /**
     * Save/Update Legal Policies
     */
    public function updateLegal(Request $request)
    {
        $request->validate([
            'key' => 'required|string',
            'title' => 'required|string',
            'content' => 'required|string',
        ]);

        AppContent::updateOrCreate(
            ['key' => $request->key],
            [
                'title' => $request->title,
                'content' => $request->content,
                'category' => 'Legal',
                'is_active' => true,
            ]
        );

        return redirect()->back()->with('success', 'Policy & legal terms updated successfully!');
    }

    /**
     * Banners Management View
     */
    public function bannersIndex()
    {
        $this->ensureDefaultBannersExist();

        $banners = AppBanner::orderBy('sort_order', 'asc')->orderBy('created_at', 'desc')->get();
        return view('app_cms.banners', compact('banners'));
    }

    /**
     * Create / Store Banner
     */
    public function storeBanner(Request $request)
    {
        $request->validate([
            'title' => 'required|string',
            'image_url' => 'required|string',
            'target_screen' => 'required|string',
        ]);

        AppBanner::create([
            'title' => $request->title,
            'subtitle' => $request->subtitle ?? null,
            'image_url' => $request->image_url,
            'target_screen' => $request->target_screen,
            'action_url' => $request->action_url ?? null,
            'is_active' => $request->has('is_active') ? true : false,
            'sort_order' => $request->sort_order ?? 0,
        ]);

        return redirect()->back()->with('success', 'Mobile App Banner created successfully!');
    }

    /**
     * Toggle Banner Active Status
     */
    public function toggleBanner(AppBanner $banner)
    {
        $banner->update([
            'is_active' => !$banner->is_active
        ]);

        return redirect()->back()->with('success', 'Banner status updated!');
    }

    /**
     * Delete Banner
     */
    public function destroyBanner(AppBanner $banner)
    {
        $banner->delete();
        return redirect()->back()->with('success', 'Banner removed successfully!');
    }

    /**
     * App Content & Support Info View
     */
    public function contentIndex()
    {
        $this->ensureDefaultContentsExist();

        $supportPhone = AppContent::where('key', 'support_phone')->first();
        $supportEmail = AppContent::where('key', 'support_email')->first();
        $announcement = AppContent::where('key', 'announcement_bar')->first();
        $faqs = AppContent::where('key', 'app_faqs')->first();

        return view('app_cms.content', compact('supportPhone', 'supportEmail', 'announcement', 'faqs'));
    }

    /**
     * Save/Update General App Content
     */
    public function updateContent(Request $request)
    {
        $request->validate([
            'key' => 'required|string',
            'title' => 'required|string',
            'content' => 'nullable|string',
        ]);

        AppContent::updateOrCreate(
            ['key' => $request->key],
            [
                'title' => $request->title,
                'content' => $request->content ?? '',
                'category' => $request->category ?? 'Support',
                'is_active' => true,
            ]
        );

        return redirect()->back()->with('success', 'App content updated successfully!');
    }

    /**
     * Helper to populate realistic default legal policies & content if missing
     */
    private function ensureDefaultContentsExist()
    {
        $defaults = [
            [
                'key' => 'terms_and_conditions',
                'title' => 'Terms & Conditions',
                'category' => 'Legal',
                'content' => "### 1. Introduction\nWelcome to Scaffolding Sale & Rental Operations. By downloading, registering, or using this mobile application, you agree to comply with and be bound by the following terms and conditions.\n\n### 2. Rental & Material Usage\n- All scaffolding items rented remain the sole property of the supplier.\n- Damage or missing material recorded during return inward challans will be billed at standard item value.\n- Security deposit is subject to deduction against unpaid bills or lost items.\n\n### 3. Payment & Invoicing\n- Payment terms are strictly as per the quotation or performa invoice issued.\n- Interest at 18% per annum will be charged on overdue payments exceeding 30 days.\n\n### 4. Contact & Support\nFor any queries regarding terms, please contact our support desk.",
            ],
            [
                'key' => 'privacy_policy',
                'title' => 'Privacy Policy',
                'category' => 'Legal',
                'content' => "### Privacy Policy & Data Handling\n\n#### 1. Data Collection\nWe collect essential business information including owner name, phone number, GSTIN, business billing address, and location for gate pass transport verification.\n\n#### 2. Usage of Information\n- Generating GST Invoices, Delivery Challans, and Payment Slips.\n- Sending rental due notifications and billing alerts.\n\n#### 3. Data Protection\nYour business data is stored securely and is never shared with third-party unauthorized entities.",
            ],
            [
                'key' => 'about_us',
                'title' => 'About Our Company',
                'category' => 'General',
                'content' => "We are India's leading Scaffolding Material Supplier & Rental Fleet management solution, providing high quality cuplock systems, shuttering plates, props, and tie rods for commercial and residential construction projects across NCR.",
            ],
            [
                'key' => 'support_phone',
                'title' => 'Support Helpline Number',
                'category' => 'Support',
                'content' => '+91 98765 43210',
            ],
            [
                'key' => 'support_email',
                'title' => 'Support Email Address',
                'category' => 'Support',
                'content' => 'support@scaffoldingapp.com',
            ],
            [
                'key' => 'announcement_bar',
                'title' => 'App Top Announcement Bar',
                'category' => 'Announcement',
                'content' => '📢 Special Discount: 5% off on bulk cuplock rental orders booked this month!',
            ],
            [
                'key' => 'app_faqs',
                'title' => 'Frequently Asked Questions (FAQs)',
                'category' => 'FAQ',
                'content' => "Q: How is rental daily rate calculated?\nA: Rental rate is calculated per item day from outward gate pass date to return challan date.\n\nQ: How can I request damage clearance?\nA: You can submit return challans with physical verification signatures at site.",
            ],
        ];

        foreach ($defaults as $item) {
            AppContent::firstOrCreate(
                ['key' => $item['key']],
                $item
            );
        }
    }

    private function ensureDefaultBannersExist()
    {
        if (AppBanner::count() === 0) {
            AppBanner::create([
                'title' => 'Cuplock & Shuttering Special Offer',
                'subtitle' => 'Get up to 10% discount on long-term rental sites',
                'image_url' => 'https://images.unsplash.com/photo-1541888946425-d0fbb186a5b3?auto=format&fit=crop&w=1200&q=80',
                'target_screen' => 'Rental',
                'is_active' => true,
                'sort_order' => 1,
            ]);

            AppBanner::create([
                'title' => 'Fast Gate Pass Clearance',
                'subtitle' => 'Generate digital transport challans instantly on mobile',
                'image_url' => 'https://images.unsplash.com/photo-1581094794329-c8112a89af12?auto=format&fit=crop&w=1200&q=80',
                'target_screen' => 'Home',
                'is_active' => true,
                'sort_order' => 2,
            ]);
        }
    }
}
