<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminAuthController;

// =========================
// AUTH PAGE ROUTES (GET)
// =========================

// Register Page
Route::get('/signup', function () {
    return view('register'); // register.blade.php
})->name('register');

// Login Page
Route::get('/signin', function () {
    return view('login'); // login.blade.php
})->name('login');

// Forgot Password
Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('password.request');
Route::post('/forgot-password', [AuthController::class, 'resetPassword'])->name('password.update');


// =========================
// AUTH FORM ACTION ROUTES (POST)
// =========================

// REGISTER ACTION
Route::post('/signup', [AuthController::class, 'signup'])->name('register.action');

// LOGIN ACTION
Route::post('/signin', [AuthController::class, 'login'])->name('login.action');

// LOGOUT
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


// =========================
// homepage for user
// =========================

// Homepage 
Route::get('/', [App\Http\Controllers\UserHomeController::class, 'index'])->name('user_view.hometest');

//Research Detail page
Route::get('/research-detail/{id}', function ($id) {
    return view('carousel_section.research_detail', ['id' => $id]);
})->name('carousel_section.research_detail');

//Achievemnet page
Route::get('/achievement', [App\Http\Controllers\UserHomeController::class, 'achievement'])->name('user_view.achievement');

//Product page
Route::get('/product', [App\Http\Controllers\UserHomeController::class, 'products'])->name('user_view.product');

//Contact page
//Contact page
Route::get('/contact', [App\Http\Controllers\UserHomeController::class, 'contact'])->name('user_view.contact');

//Report page
//Report page
Route::get('/report', [App\Http\Controllers\UserHomeController::class, 'report'])->name('user_view.report');




// =========================
// homepage for staff
// =======================


// =========================
// carousel routes
// =======================


// =========================
// achievement product routes
// =======================
// =========================
// achievement product routes
// =======================
Route::get('/achievement-product/{slug}', [App\Http\Controllers\UserHomeController::class, 'showAchievement'])->name('achievement_product.detail');



// =========================
// project detail routes
// =======================



// =========================
// Store Product Detail Routes
// =========================
Route::get('/store-product/{id}', [App\Http\Controllers\UserHomeController::class, 'showProduct'])->name('store_product.detail');


// =========================
// STAFF ROUTES
// =======================

Route::middleware('auth:staff')->group(function () {
    Route::get('/staff/home', [App\Http\Controllers\StaffHomeController::class, 'index'])->name('staff_view.homestaff');
    Route::get('/staff/products', [App\Http\Controllers\StaffHomeController::class, 'products'])->name('staff_view.product');
    Route::get('/staff/achievements', [App\Http\Controllers\StaffHomeController::class, 'achievements'])->name('staff_view.achievement');
    Route::get('/staff/report', [App\Http\Controllers\StaffHomeController::class, 'report'])->name('staff_view.report');
    Route::get('/staff/contact', [App\Http\Controllers\StaffHomeController::class, 'contact'])->name('staff_view.contact');


    // Store Routes
    Route::post('/staff/product', [App\Http\Controllers\StaffHomeController::class, 'storeProduct'])->name('staff.store_product');
    Route::post('/staff/achievement', [App\Http\Controllers\StaffHomeController::class, 'storeAchievement'])->name('staff.store_achievement');

    // Update Routes
    Route::put('/staff/product/{id}', [App\Http\Controllers\StaffHomeController::class, 'updateProduct'])->name('staff.update_product');
    Route::put('/staff/achievement/{id}', [App\Http\Controllers\StaffHomeController::class, 'updateAchievement'])->name('staff.update_achievement');

    // Archive Routes (Soft Delete)
    Route::delete('/staff/product/{id}', [App\Http\Controllers\StaffHomeController::class, 'archiveProduct'])->name('staff.archive_product');
    Route::get('/staff/product/{id}', [App\Http\Controllers\StaffHomeController::class, 'showProduct'])->name('staff.show_product'); // New Detail Route
    Route::delete('/staff/achievement/{id}', [App\Http\Controllers\StaffHomeController::class, 'archiveAchievement'])->name('staff.archive_achievement');

    // Hard Delete Routes (Force Delete)
    Route::delete('/staff/product/{id}/force', [App\Http\Controllers\StaffHomeController::class, 'destroyProduct'])->name('staff.destroy_product');
    Route::delete('/staff/achievement/{id}/force', [App\Http\Controllers\StaffHomeController::class, 'destroyAchievement'])->name('staff.destroy_achievement');



    // Update Routes

    // Archive Management Routes
    Route::get('/staff/archives', [App\Http\Controllers\StaffHomeController::class, 'archives'])->name('staff.archives');
    Route::post('/staff/product/{id}/restore', [App\Http\Controllers\StaffHomeController::class, 'restoreProduct'])->name('staff.restore_product');
    Route::post('/staff/achievement/{id}/restore', [App\Http\Controllers\StaffHomeController::class, 'restoreAchievement'])->name('staff.restore_achievement');

    // Profile Settings
    Route::put('/staff/profile/update', [App\Http\Controllers\StaffHomeController::class, 'updateProfile'])->name('staff.update_profile');
});

// Helper route for checking staff ID (AJAX)
Route::get('/check-staff/{id}', [App\Http\Controllers\AuthController::class, 'checkStaffNumber'])->name('check.staff_number');


// =========================
// ADMIN ROUTES
// =========================
Route::middleware(['auth:admin'])->group(function () {
    Route::get('/admin/dashboard', [App\Http\Controllers\AdminController::class, 'index'])->name('admin_view.dashboard');

    // Category
    Route::post('/admin/category', [App\Http\Controllers\AdminController::class, 'storeCategory'])->name('admin.store_category');
    Route::put('/admin/category/{id}', [App\Http\Controllers\AdminController::class, 'updateCategory'])->name('admin.update_category');
    Route::delete('/admin/category/{id}', [App\Http\Controllers\AdminController::class, 'destroyCategory'])->name('admin.destroy_category');

    // Staff
    Route::post('/admin/staff', [App\Http\Controllers\AdminController::class, 'storeStaff'])->name('admin.store_staff');
    Route::put('/admin/staff/{id}/archive', [App\Http\Controllers\AdminController::class, 'archiveStaff'])->name('admin.archive_staff');
    Route::put('/admin/staff/{id}/restore', [App\Http\Controllers\AdminController::class, 'restoreStaff'])->name('admin.restore_staff');

    // Contact Update
    Route::post('/admin/contact/update', [App\Http\Controllers\AdminController::class, 'updateContact'])->name('admin.update_contact');

    // Archive
    Route::delete('/admin/archive/{type}/{id}', [App\Http\Controllers\AdminController::class, 'destroyArchive'])->name('admin.destroy_archive');
    Route::post('/admin/archive/{type}/{id}/restore', [App\Http\Controllers\AdminController::class, 'restoreArchive'])->name('admin.restore_archive');

    // Carousel (Admin access to same logic)
    Route::post('/admin/slide', [App\Http\Controllers\CarouselController::class, 'store'])->name('admin.store_slide');
    Route::put('/admin/slide/{id}', [App\Http\Controllers\CarouselController::class, 'update'])->name('admin.update_slide');
    Route::delete('/admin/slide/{id}', [App\Http\Controllers\CarouselController::class, 'archive'])->name('admin.archive_slide');
    Route::delete('/admin/slide/{id}/force', [App\Http\Controllers\CarouselController::class, 'destroy'])->name('admin.destroy_slide');
});
