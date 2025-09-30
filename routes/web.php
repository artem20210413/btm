<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{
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

Route::get('/', [HomeController::class, 'index'])->name('home');

// Admin area (add auth middleware later)
Route::prefix('admin')->name('admin.')->group(function () {
    Route::resource('categories', CategoryController::class);
    Route::resource('products', ProductController::class);
    Route::resource('orders', OrderController::class)->only(['index','show','destroy']);
    Route::post('orders/{order}/add-item', [OrderController::class, 'addItem'])->name('orders.addItem');
    Route::delete('orders/{order}/remove-item/{item}', [OrderController::class, 'removeItem'])->name('orders.removeItem');

    Route::resource('services', ServiceController::class);
    Route::resource('service-requests', ServiceRequestController::class)->only(['index','show','destroy']);

    Route::resource('offices', OfficeController::class);
    Route::resource('contacts', ContactRequestController::class)->only(['index','show','destroy']);

    Route::resource('partners', PartnerController::class);
    Route::resource('certificates', CertificateController::class);

    Route::resource('post-categories', PostCategoryController::class);
    Route::resource('posts', PostController::class);
});

// Public forms
Route::post('/contact', [ContactRequestController::class, 'store'])->name('contact.store');
Route::post('/service-request', [ServiceRequestController::class, 'store'])->name('service-request.store');
Route::post('/order', [OrderController::class, 'store'])->name('order.store');
