<?php

namespace App\Http\Controllers;

use App\Models\AppBanner;
use App\Models\AppContent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class AppContentController extends Controller
{
    private function getJsonBackupPath()
    {
        return storage_path('app/app_cms_data.json');
    }

    private function getDatabaseJsonBackupPath()
    {
        return database_path('app_cms_data.json');
    }

    private function persistCmsToJson()
    {
        try {
            $contents = AppContent::all()->toArray();
            $banners = AppBanner::all()->toArray();
            $data = [
                'contents' => $contents,
                'banners' => $banners,
                'last_updated' => now()->toIso8601String(),
            ];
            $json = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
            
            File::ensureDirectoryExists(storage_path('app'));
            File::put($this->getJsonBackupPath(), $json);

            File::ensureDirectoryExists(database_path());
            File::put($this->getDatabaseJsonBackupPath(), $json);
        } catch (\Exception $e) {
            \Log::error('Failed to persist CMS to JSON: ' . $e->getMessage());
        }
    }

    private function restoreCmsFromJson()
    {
        $path = $this->getJsonBackupPath();
        if (!File::exists($path)) {
            $path = $this->getDatabaseJsonBackupPath();
        }

        if (File::exists($path)) {
            try {
                $json = File::get($path);
                $data = json_decode($json, true);
                if (isset($data['contents']) && is_array($data['contents'])) {
                    foreach ($data['contents'] as $item) {
                        AppContent::updateOrCreate(
                            ['key' => $item['key']],
                            [
                                'title' => $item['title'] ?? '',
                                'content' => $item['content'] ?? '',
                                'category' => $item['category'] ?? 'General',
                                'is_active' => $item['is_active'] ?? true,
                            ]
                        );
                    }
                }
                if (isset($data['banners']) && is_array($data['banners'])) {
                    foreach ($data['banners'] as $banner) {
                        AppBanner::updateOrCreate(
                            ['id' => $banner['id']],
                            [
                                'title' => $banner['title'] ?? '',
                                'subtitle' => $banner['subtitle'] ?? null,
                                'image_url' => $banner['image_url'] ?? '',
                                'target_screen' => $banner['target_screen'] ?? 'Home',
                                'action_url' => $banner['action_url'] ?? null,
                                'is_active' => $banner['is_active'] ?? true,
                                'sort_order' => $banner['sort_order'] ?? 0,
                            ]
                        );
                    }
                }
            } catch (\Exception $e) {
                \Log::error('Failed to restore CMS from JSON: ' . $e->getMessage());
            }
        }
    }


    /**
     * Terms & Conditions and Privacy Policy View
     */
    public function legalIndex()
    {
        $this->ensureDefaultContentsExist();

        $terms = AppContent::where('key', 'terms_and_conditions')->first();
        $billTerms = AppContent::where('key', 'bill_terms')->first();
        $quotationTerms = AppContent::where('key', 'quotation_terms')->first();
        $estimateTerms = AppContent::where('key', 'estimate_terms')->first();
        $challanTerms = AppContent::where('key', 'challan_terms')->first();
        $privacy = AppContent::where('key', 'privacy_policy')->first();
        $about = AppContent::where('key', 'about_us')->first();

        return view('app_cms.legal', compact('terms', 'billTerms', 'quotationTerms', 'estimateTerms', 'challanTerms', 'privacy', 'about'));
    }

    /**
     * Save/Update Legal Policies & Terms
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

        $this->persistCmsToJson();

        return redirect()->back()->with('success', 'Policy & legal terms saved successfully and persisted!');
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

        $this->persistCmsToJson();

        return redirect()->back()->with('success', 'Mobile App Banner created & saved successfully!');
    }

    /**
     * Toggle Banner Active Status
     */
    public function toggleBanner(AppBanner $banner)
    {
        $banner->update([
            'is_active' => !$banner->is_active
        ]);

        $this->persistCmsToJson();

        return redirect()->back()->with('success', 'Banner status updated & saved!');
    }

    /**
     * Delete Banner
     */
    public function destroyBanner(AppBanner $banner)
    {
        $banner->delete();
        $this->persistCmsToJson();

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

        $this->persistCmsToJson();

        return redirect()->back()->with('success', 'App content saved successfully and persisted!');
    }

    /**
     * JSON API Endpoint: Get all App Content
     */
    public function getApiContent()
    {
        $this->ensureDefaultContentsExist();
        return response()->json([
            'status' => 'success',
            'data' => AppContent::where('is_active', true)->get()->keyBy('key'),
        ]);
    }

    /**
     * JSON API Endpoint: Get active Banners
     */
    public function getApiBanners()
    {
        $this->ensureDefaultBannersExist();
        return response()->json([
            'status' => 'success',
            'data' => AppBanner::where('is_active', true)->orderBy('sort_order', 'asc')->get(),
        ]);
    }

    /**
     * Helper to populate default legal policies & content if missing
     */
    private function ensureDefaultContentsExist()
    {
        $this->restoreCmsFromJson();

        $defaults = [
            [
                'key' => 'terms_and_conditions',
                'title' => 'General Terms & Conditions',
                'category' => 'Legal',
                'content' => "### 1. Introduction\nWelcome to Scaffolding Sale & Rental Operations. By downloading, registering, or using this mobile application, you agree to comply with and be bound by the following terms and conditions.\n\n### 2. Rental & Material Usage\n- All scaffolding items rented remain the sole property of the supplier.\n- Damage or missing material recorded during return inward challans will be billed at standard item value.\n- Security deposit is subject to deduction against unpaid bills or lost items.\n\n### 3. Payment & Invoicing\n- Payment terms are strictly as per the quotation or performa invoice issued.\n- Interest at 18% per annum will be charged on overdue payments exceeding 30 days.\n\n### 4. Contact & Support\nFor any queries regarding terms, please contact our support desk.",
            ],
            [
                'key' => 'bill_terms',
                'title' => 'Bill Terms & Conditions',
                'category' => 'Legal',
                'content' => "1. Payment terms: Strictly 7 days from invoice date.\n2. Goods once rented or sold will not be taken back without physical return challan.\n3. Interest @18% p.a. will be charged on overdue payments beyond credit period.",
            ],
            [
                'key' => 'quotation_terms',
                'title' => 'Quotation Terms & Conditions',
                'category' => 'Legal',
                'content' => "1. Quotation valid for 15 days from date of issue.\n2. GST & Taxes extra as applicable.\n3. Transport, loading and unloading charges extra at actuals.",
            ],
            [
                'key' => 'estimate_terms',
                'title' => 'Estimate Terms & Conditions',
                'category' => 'Legal',
                'content' => "1. Estimated quantities and rates subject to site verification.\n2. Final billing will strictly follow actual outward gate pass dispatch records.",
            ],
            [
                'key' => 'challan_terms',
                'title' => 'Challan Terms & Conditions',
                'category' => 'Legal',
                'content' => "1. Material received in good physical condition as listed above.\n2. Any shortage or damage must be noted on return challan immediately upon delivery.",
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

        $this->persistCmsToJson();
    }

    private function ensureDefaultBannersExist()
    {
        $this->restoreCmsFromJson();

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

            $this->persistCmsToJson();
        }
    }
}

