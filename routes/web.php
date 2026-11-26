<?php

use App\Http\Controllers\Admin\AdminController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Seller\categoryController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\LiveAuctionController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\UpAuctionController;
use App\Http\Controllers\Seller\categoryController as SellerCategoryController;
use App\Http\Controllers\Seller\SellerController;

// 1. PUBLIC ROUTES
Route::get('/', function () {
    return view('welcome');
})->name('welcome');

Route::get('/user-register', function () {
    return view('register');
});
Route::get('/user/login', [UserController::class, 'login'])->name('userlogin');

Route::post('/login', [UserController::class, 'loginuser'])->name('loginuser');

Route::resource('user', UserController::class)->names([
    'index' => 'user.register',
    'create' => 'user.add',
    'store' => 'user.store',
    'show' => 'user.view',
    'edit' => 'user.edit',
    'update' => 'user.update',
    'destroy' => 'user.delete',
]);

// 2. LOGOUT ROUTE
Route::middleware('auth')->group(function () {
    Route::post('/userlogout', [UserController::class, 'logout'])->name('logout');
});


// 3. BUYER / USER ROUTES  FOR HOME PAGE
Route::get('/home', [HomeController::class, 'index'])->name('UserHome');


// ==========================================
// 3. BUYER & SELLER SHARED ROUTES
// ==========================================
Route::middleware(['auth', 'role:buyer,seller'])->group(function () {

    // User Profile Routes
    Route::get('/my-profile', [UserController::class, 'profile'])->name('user.profile');
    Route::post('/my-profile/update', [UserController::class, 'updateProfile'])->name('user.profile.update');
});

Route::get('/categories/{id?}', [CategoryController::class, 'browseCategories'])->name('categories.browse');





// 4. ALL ADMIN ROUTES 
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/home', function () {
        return view('layouts.adminapp');
    });



    Route::get('/admin/dashboard', [AdminController::class, 'index'])->name('AdminDashboard');
    Route::get('/adminlogout', [AdminController::class, 'logout'])->name('Adminlogout');

    Route::get('/admin/categories', [CategoryController::class, 'index'])->name('admin.categories.index');

    Route::post('/admin/categoryStore', [CategoryController::class, 'store'])->name('admin.categories.store');

    Route::put('/categories/update', [CategoryController::class, 'update'])->name('categories.update');

    Route::get('/admin/usermanage', [CustomerController::class, 'index'])->name('admin.customer.index');

    Route::post('/admin/customer/disable/{id}', [CustomerController::class, 'disableCustomer']);



    // Admin Product Controll Route

    // Admin Auction Approvals Routes
    Route::get('/admin/auction-approvals', [ProductController::class, 'index'])->name('admin.products');
    Route::post('/admin/products/{id}/approve', [ProductController::class, 'approve'])->name('admin.products.approve');
    Route::post('/admin/products/{id}/reject', [ProductController::class, 'reject'])->name('admin.products.reject');

    // Upcoming Auction Route
    Route::get('/upcoming-auctions', [UpAuctionController::class, 'index'])
        ->name('admin.products.upcoming');

    // Live Auction Route
    Route::get('/live-auctions', [LiveAuctionController::class, 'index'])
        ->name('admin.products.live');
});












// 5. ALL SELLER ROUTES 
Route::middleware(['auth', 'role:seller'])->group(function () {
    Route::get('/Sellerhome', [SellerController::class, 'index'])->name('SellerHome');
    Route::post('/products', [SellerController::class, 'store'])->name('products.store');
});
