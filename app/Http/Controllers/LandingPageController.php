<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use App\Models\Faq;
use App\Models\LandingSection;
use App\Models\Product;
use App\Models\ProductFeature;
use App\Models\ProductPackage;
use App\Models\ProductReview;
use App\Models\ProductSpecification;
use App\Models\SiteSetting;
use App\Models\TrustBadge;

class LandingPageController extends Controller
{
    public function index()
    {
        // Public site settings
        $settings = SiteSetting::query()
            ->where('is_public', true)
            ->pluck('value', 'key');

        // Single active product for the landing page
        $product = Product::query()
            ->where('is_active', true)
            ->orderBy('id')
            ->with('images')
            ->first();

        // Active banners within their optional schedule
        $banners = Banner::query()
            ->where('is_active', true)
            ->where(function ($query) {
                $query->whereNull('starts_at')
                    ->orWhere('starts_at', '<=', now());
            })
            ->where(function ($query) {
                $query->whereNull('ends_at')
                    ->orWhere('ends_at', '>=', now());
            })
            ->orderBy('sort_order')
            ->get();

        // Sections configured by the administrator
        $sections = LandingSection::query()
            ->where('is_enabled', true)
            ->orderBy('sort_order')
            ->get();

        // Landing-page content managed through the admin panel
        $features = ProductFeature::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        $specifications = ProductSpecification::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        $packages = ProductPackage::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        $reviews = ProductReview::query()
            ->where('is_approved', true)
            ->orderBy('sort_order')
            ->get();

        $faqs = Faq::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        $trustBadges = TrustBadge::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        return view('landing.index', compact(
            'settings',
            'product',
            'banners',
            'sections',
            'features',
            'specifications',
            'packages',
            'reviews',
            'faqs',
            'trustBadges'
        ));
    }
}
