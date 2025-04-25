<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\HomeController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\VirtualTryOnController;
use App\Http\Controllers\CategoryController;

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

/*------------------------------------------
--------------------------------------------
All Normal Users Routes List
--------------------------------------------
--------------------------------------------*/
Route::middleware(['auth', 'user-access:user'])->group(function () {

    Route::get('/home', [HomeController::class, 'index'])->name('home');
});

/*------------------------------------------
--------------------------------------------
All Admin Routes List
--------------------------------------------
--------------------------------------------*/
Route::middleware(['auth', 'user-access:admin'])->group(function () {

    Route::get('/admin/home', [HomeController::class, 'adminHome'])->name('admin.home');
    Route::get('/admin/dashboard', [DashboardController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/admin/customer', [DashboardController::class, 'customerData'])->name('admin.customersData');
    Route::get('/admin/products', [ProductController::class, 'products'])->name('admin.products');
    Route::get('/admin/product/create', [ProductController::class, 'createProduct'])->name('admin.product.create');
    Route::post('admin/products/store', [ProductController::class, 'productStore'])->name('admin.product.store');

    Route::get('/admin/product/edit/{id}', [ProductController::class, 'editProduct'])->name('admin.product.edit');
    Route::put('/admin/products/update/{id}', [ProductController::class, 'productUpdate'])->name('admin.product.update');

    Route::get('/admin/orders', [OrderController::class, 'orders'])->name('admin.orders');
    Route::get('/admin/order/detail', [OrderController::class, 'orderDetail'])->name('admin.orders.orderDetail');

    Route::get('/admin/reviews', [DashboardController::class, 'reviews'])->name('admin.reviews');

    Route::delete('/admin/products/{id}', [ProductController::class, 'deleteProduct'])->name('admin.product.delete');

    Route::get('/admin/categories', [CategoryController::class, 'index'])->name('admin.categories');
    Route::post('/admin/categories/store', [CategoryController::class, 'store'])->name('admin.categories.store');
    Route::delete('/admin/categories/{id}', [CategoryController::class, 'destroy'])->name('admin.categories.destroy');

});

Route::get('/virtual-try-on/{product_id}', [VirtualTryOnController::class, 'index'])->name('virtual.try.on');



