<?php

use App\Http\Controllers\SuperAdmin\InquiryController;
use App\Http\Controllers\RolePermission\PermissionController;
use App\Http\Controllers\RolePermission\RoleController;
use App\Http\Controllers\SuperAdmin\BooklingOverviewController;
use App\Http\Controllers\SuperAdmin\DashboardController;
use App\Http\Controllers\SuperAdmin\PracticeController;
use App\Http\Controllers\SuperAdmin\SettingController;
use App\Http\Controllers\SuperAdmin\SpecialistController;
use App\Http\Controllers\SuperAdmin\BlogController;
use App\Http\Controllers\SuperAdmin\ContactController;
use App\Http\Controllers\SuperAdmin\FeedbackController;
use App\Http\Controllers\SuperAdmin\UsersController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;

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

    

});
