<?php

use App\Http\Controllers\RolePermission\PermissionController;
use App\Http\Controllers\RolePermission\RoleController;
use App\Http\Controllers\SuperAdmin\CategoryController;
use App\Http\Controllers\SuperAdmin\ContactMessageController;
use App\Http\Controllers\SuperAdmin\CouponController;
use App\Http\Controllers\SuperAdmin\DashboardController;
use App\Http\Controllers\SuperAdmin\FaqController;
use App\Http\Controllers\SuperAdmin\NewsletterSubscriberController;
use App\Http\Controllers\SuperAdmin\OrderController;
use App\Http\Controllers\SuperAdmin\PageContentController;
use App\Http\Controllers\SuperAdmin\ProductController;
use App\Http\Controllers\SuperAdmin\ProductReviewController;
use App\Http\Controllers\SuperAdmin\SettingController;
use App\Http\Controllers\SuperAdmin\TeamMemberController;
use App\Http\Controllers\SuperAdmin\TestimonialController;
use App\Http\Controllers\SuperAdmin\UsersController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Super Admin Routes
|--------------------------------------------------------------------------
|
| Routes related to the super admin
|
*/

Route::middleware(['auth:admin', 'role:super admin|admin'])->name('super_admin.')->prefix('admin')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // role
    Route::get('/roles', [RoleController::class, 'index'])->name('roles.index');
    Route::get('/roles/assign-permission/{id}', [RoleController::class, 'edit'])->name('role.assign-permission');
    Route::patch('/roles/assign-permission/{id}', [RoleController::class, 'update'])->name('role.assign-permission-update');
    // permission
    Route::get('/permissions', [PermissionController::class, 'index'])->name('permissions.index');
    Route::get('/permissions/assign-role/{id}', [PermissionController::class, 'edit'])->name('permission.assign-role');
    Route::patch('/permissions/assign-role/{id}', [PermissionController::class, 'update'])->name('permission.assign-role-update');

    // Users
    Route::get('/users', [UsersController::class, 'index'])->name('users.index');

    // setting
    Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
    // POST (not PUT) so the image fields can upload as multipart form data.
    Route::post('/settings/{group}', [SettingController::class, 'update'])
        ->whereIn('group', SettingController::GROUPS)->name('settings.update');

    // Catalogue
    Route::resource('products', ProductController::class);
    Route::post('/products/{product}/reorder', [ProductController::class, 'reorder'])->name('products.reorder');
    Route::post('/product-images/{image}/reorder', [ProductController::class, 'reorderImage'])->name('product-images.reorder');
    Route::delete('/product-images/{image}', [ProductController::class, 'destroyImage'])->name('product-images.destroy');
    Route::resource('categories', CategoryController::class);
    Route::post('/categories/{category}/reorder', [CategoryController::class, 'reorder'])->name('categories.reorder');
    Route::resource('coupons', CouponController::class);

    // Sales & customers (records come from the storefront: no create/edit forms)
    Route::resource('orders', OrderController::class)->only(['index', 'show']);
    Route::patch('/orders/{order}/status', [OrderController::class, 'updateStatus'])->name('orders.status');
    Route::resource('messages', ContactMessageController::class)->only(['index', 'show', 'destroy']);
    Route::patch('/messages/{message}/unread', [ContactMessageController::class, 'markUnread'])->name('messages.unread');
    Route::resource('reviews', ProductReviewController::class)->only(['index', 'show', 'destroy']);
    Route::patch('/reviews/{review}/status', [ProductReviewController::class, 'updateStatus'])->name('reviews.status');
    // Before the resource so "export" is not taken for a subscriber id.
    Route::get('/subscribers/export', [NewsletterSubscriberController::class, 'export'])->name('subscribers.export');
    Route::resource('subscribers', NewsletterSubscriberController::class)->only(['index', 'show', 'destroy']);

    // Content collections
    Route::resource('testimonials', TestimonialController::class);
    Route::post('/testimonials/{testimonial}/reorder', [TestimonialController::class, 'reorder'])->name('testimonials.reorder');
    Route::resource('team', TeamMemberController::class)->parameters(['team' => 'member']);
    Route::post('/team/{member}/reorder', [TeamMemberController::class, 'reorder'])->name('team.reorder');
    Route::resource('faqs', FaqController::class);
    Route::post('/faqs/{faq}/reorder', [FaqController::class, 'reorder'])->name('faqs.reorder');

    // Page sections (editable copy of each storefront page)
    Route::get('/pages', [PageContentController::class, 'index'])->name('pages.index');
    Route::post('/pages/{group}', [PageContentController::class, 'update'])
        ->whereIn('group', PageContentController::GROUPS)->name('pages.update');

});
