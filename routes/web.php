<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{AuthSanctum\AuthController,
    HomeController,
    CategoryController,
    ProductController,
    OrderController,
    ServiceController,
    ServiceRequestController,
    OfficeController,
    ContactRequestController,
    PartnerController,
    CertificateController,
    PostController,
    PostCategoryController
};
use App\Http\Controllers\Front\HomeController as FrontHomeController;
use App\Http\Controllers\Front\PageController;

// FRONT ROUTES
Route::middleware([])->group(function () {
    Route::get('/',         [FrontHomeController::class, 'index']);
    Route::get('/about',    [PageController::class, 'about']);
    Route::get('/contact',  [PageController::class, 'contact']);
});
// END FRONT ROUTES

Route::post('/login', [AuthController::class, 'login']);
/** TEST LOGIN */

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/me', fn(Request $r) => $r->user());
    Route::post('/logout', [AuthController::class, 'logout']);
});


Route::middleware(['auth:sanctum', 'role:Admin'])->group(function () {
//    Route::post('/users', ...); // только админ
});

Route::middleware(['auth:sanctum', 'permission:manage products'])->group(function () {
//    Route::post('/products', ...);
});

Route::middleware(['auth:sanctum', 'role_or_permission:Admin|manage leads'])->group(function () {
//    Route::get('/leads', ...);
});

Route::get('/', [HomeController::class, 'index'])->name('home');

// Admin area (add auth middleware later)
Route::prefix('admin')->name('admin.')->group(function () {
    Route::resource('categories', CategoryController::class);
    Route::resource('products', ProductController::class);
    Route::resource('orders', OrderController::class)->only(['index', 'show', 'destroy']);
    Route::post('orders/{order}/add-item', [OrderController::class, 'addItem'])->name('orders.addItem');
    Route::delete('orders/{order}/remove-item/{item}', [OrderController::class, 'removeItem'])->name('orders.removeItem');

    Route::resource('services', ServiceController::class);
    Route::resource('service-requests', ServiceRequestController::class)->only(['index', 'show', 'destroy']);

    Route::resource('offices', OfficeController::class);
    Route::resource('contacts', ContactRequestController::class)->only(['index', 'show', 'destroy']);

    Route::resource('partners', PartnerController::class);
    Route::resource('certificates', CertificateController::class);

    Route::resource('post-categories', PostCategoryController::class);
    Route::resource('posts', PostController::class);
});

// Public forms
Route::post('/contact', [ContactRequestController::class, 'store'])->name('contact.store');
Route::post('/service-request', [ServiceRequestController::class, 'store'])->name('service-request.store');
Route::post('/order', [OrderController::class, 'store'])->name('order.store');


