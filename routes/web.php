<?php

use App\Http\Controllers\Frontend\CartController;
use App\Http\Controllers\Frontend\CheckoutController;
use App\Http\Controllers\Frontend\ContactController;
use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\NewsletterController;
use App\Http\Controllers\Frontend\PageController;
use App\Http\Controllers\Frontend\PaymentController;
use App\Http\Controllers\Frontend\ProductReviewController;
use App\Http\Controllers\Frontend\ShopController;
use App\Http\Controllers\Frontend\SpecialOffersController;
use App\Http\Controllers\Frontend\WishlistController;
use App\Http\Controllers\ProfileController;
use App\Http\Middleware\HandleInertiaRequests;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Support\Facades\Route;
use Illuminate\View\Middleware\ShareErrorsFromSession;
use Inertia\Inertia;

// Route::get('/', function () {
//     return Inertia::render('TempWelcome', [
//         'canLogin' => Route::has('login'),
//         'canRegister' => Route::has('register'),
//         'laravelVersion' => Application::VERSION,
//         'phpVersion' => PHP_VERSION,
//     ]);
// });

Route::middleware('auth:admin')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::get('/', HomeController::class)->name('home');
Route::post('/newsletter', [NewsletterController::class, 'store'])
    ->middleware(['throttle:storefront-forms', 'honeypot'])->name('newsletter.subscribe');
Route::controller(NewsletterController::class)->middleware('signed')->group(function () {
    Route::get('/newsletter/unsubscribe/{subscriber}', 'confirmUnsubscribe')
        ->name('newsletter.unsubscribe')->whereNumber('subscriber');
    Route::post('/newsletter/unsubscribe/{subscriber}', 'unsubscribe')
        ->name('newsletter.unsubscribe.confirm')->whereNumber('subscriber');
});

Route::controller(PageController::class)->group(function () {
    Route::get('/about', 'about')->name('about');
    Route::get('/team', 'team')->name('team');
    Route::get('/reviews', 'reviews')->name('reviews');
    Route::get('/faq', 'faq')->name('faq');
    Route::get('/privacy-policy', 'privacy')->name('privacy');
    Route::get('/terms-and-conditions', 'terms')->name('terms');
    Route::get('/coming-soon', 'comingSoon')->name('coming-soon');
});

Route::get('/special-offers', SpecialOffersController::class)->name('special-offers');
Route::get('/contact', [ContactController::class, 'show'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])
    ->middleware(['throttle:storefront-forms', 'honeypot'])->name('contact.store');

Route::get('/shop', [ShopController::class, 'index'])->name('shop.index');
Route::get('/shop/{product:slug}', [ShopController::class, 'show'])->name('shop.show');
Route::post('/shop/{product:slug}/reviews', [ProductReviewController::class, 'store'])
    ->middleware(['throttle:storefront-forms', 'honeypot'])->name('shop.reviews.store');

Route::controller(CartController::class)->prefix('cart')->name('cart.')->group(function () {
    Route::get('/', 'index')->name('index');
    Route::post('/', 'store')->name('add');
    // Coupon routes first so "coupon" is never taken for a cart line key.
    // Rate limited so codes can't be guessed by brute force.
    Route::post('/coupon', 'applyCoupon')->middleware('throttle:storefront-forms')->name('coupon.apply');
    Route::delete('/coupon', 'removeCoupon')->name('coupon.remove');
    Route::patch('/{line}', 'update')->name('update')->where('line', '[a-z0-9-]+');
    Route::delete('/{line}', 'destroy')->name('remove')->where('line', '[a-z0-9-]+');
});

Route::controller(WishlistController::class)->prefix('wishlist')->name('wishlist.')->group(function () {
    Route::get('/', 'index')->name('index');
    Route::post('/', 'toggle')->name('toggle');
    Route::post('/move-to-cart', 'moveToCart')->name('move');
});

Route::controller(CheckoutController::class)->prefix('checkout')->name('checkout.')->group(function () {
    Route::get('/', 'index')->name('index');
    Route::post('/', 'store')->middleware(['throttle:storefront-forms', 'honeypot'])->name('store');
    Route::get('/thank-you', 'thankYou')->name('thank-you');
    Route::get('/payment-result', 'paymentResult')->name('payment-result');
});

// SSLCommerz callbacks: cross-site POSTs from the gateway, so no session, CSRF or Inertia
// (see PaymentController).
Route::controller(PaymentController::class)->prefix('payment/sslcommerz')->name('payment.sslcommerz.')
    ->withoutMiddleware([StartSession::class, ShareErrorsFromSession::class, PreventRequestForgery::class, HandleInertiaRequests::class])
    ->middleware('throttle:60,1')
    ->group(function () {
        Route::post('/success', 'success')->name('success');
        Route::post('/fail', 'fail')->name('fail');
        Route::post('/cancel', 'cancel')->name('cancel');
        Route::post('/ipn', 'ipn')->name('ipn');
    });

require __DIR__.'/auth.php';
require __DIR__.'/super_admin.php';

// Must stay last. Unknown URLs go through the web middleware (session, shared Inertia
// props) and the 404 renderer in bootstrap/app.php picks the storefront or default page.
Route::fallback(fn () => abort(404));
