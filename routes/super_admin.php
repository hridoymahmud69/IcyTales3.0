<?php

use App\Http\Controllers\RolePermission\PermissionController;
use App\Http\Controllers\RolePermission\RoleController;
use App\Http\Controllers\SuperAdmin\CategoryController;
use App\Http\Controllers\SuperAdmin\CouponController;
use App\Http\Controllers\SuperAdmin\DashboardController;
use App\Http\Controllers\SuperAdmin\ProductController;
use App\Http\Controllers\SuperAdmin\SettingController;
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
    Route::post('/settings', [SettingController::class, 'update'])->name('settings.update');

    // Catalogue
    Route::resource('products', ProductController::class);
    Route::post('/products/{product}/reorder', [ProductController::class, 'reorder'])->name('products.reorder');
    Route::post('/product-images/{image}/reorder', [ProductController::class, 'reorderImage'])->name('product-images.reorder');
    Route::delete('/product-images/{image}', [ProductController::class, 'destroyImage'])->name('product-images.destroy');
    Route::resource('categories', CategoryController::class);
    Route::post('/categories/{category}/reorder', [CategoryController::class, 'reorder'])->name('categories.reorder');
    Route::resource('coupons', CouponController::class);

});
