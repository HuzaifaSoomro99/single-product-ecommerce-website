<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\ProductFeatureController;
use App\Http\Controllers\Admin\ProductSpecificationController;
use App\Http\Controllers\Admin\ProductPackageController;
use App\Http\Controllers\Admin\ProductReviewController;
use App\Http\Controllers\Admin\FaqController;
use App\Http\Controllers\Admin\TrustBadgeController;
use App\Http\Controllers\Admin\SiteSettingController;
use App\Http\Controllers\Admin\TranslationController;
use App\Http\Controllers\Admin\BannerController;
use App\Http\Controllers\Admin\LandingSectionController;
use App\Http\Controllers\LandingPageController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;

Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('/login', [AuthController::class, 'showLogin'])
            ->name('login');

        Route::post('/login', [AuthController::class, 'login'])
            ->middleware('throttle:5,1')
            ->name('login.submit');
    });

    Route::post('/logout', [AuthController::class, 'logout'])
        ->middleware(['auth', 'admin'])
        ->name('logout');

    Route::middleware(['auth', 'admin'])->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
        // products
        Route::resource('products', ProductController::class)->except(['show'])->names('products');            
        Route::get('products/{product}/images', [ProductController::class, 'images'])->name('products.images');
        Route::post('products/{product}/main-image', [ProductController::class, 'updateMainImage'])->name('products.main-image.update');
        Route::post('products/{product}/gallery', [ProductController::class, 'storeGalleryImages'])->name('products.gallery.store');
        Route::delete('products/{product}/gallery/{image}', [ProductController::class, 'destroyGalleryImage'])->name('products.gallery.destroy');            
        Route::resource('features', ProductFeatureController::class)->except(['show'])->names('features');
        Route::resource('specifications', ProductSpecificationController::class)->except(['show'])->names('specifications');
        Route::resource('packages', ProductPackageController::class)->except(['show'])->names('packages');
        Route::resource('reviews', ProductReviewController::class)->except(['show'])->names('reviews');
        Route::resource('faqs', FaqController::class)->except(['show'])->names('faqs');
        Route::resource('trust-badges', TrustBadgeController::class)->except(['show'])->names('trust-badges');     
        Route::get('site-settings', [SiteSettingController::class, 'index'])->name('site-settings.index');
        Route::put('site-settings', [SiteSettingController::class, 'update'])->name('site-settings.update');
        Route::resource('translations', TranslationController::class)->except(['show'])->names('translations');
        Route::resource('banners', BannerController::class)->except(['show'])->names('banners');
        Route::resource('landing-sections', LandingSectionController::class)->except(['show'])->names('landing-sections');        
        Route::get('orders', [AdminOrderController::class, 'index'])->name('orders.index');
        Route::patch('orders/{order}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.status.update');
        Route::get('orders/export', [AdminOrderController::class, 'export'])->name('orders.export');
        Route::get('/orders/{order}/edit', [AdminOrderController::class, 'edit'])->name('orders.edit');
    });
});

        Route::get('/', [LandingPageController::class, 'index'])->name('landing.home');
        Route::post('/order', [OrderController::class, 'store'])->name('landing.orders.store');