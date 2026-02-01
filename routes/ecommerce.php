<?php

use App\Http\Controllers\Admin\Ecommerce\CustomerController;
use App\Http\Controllers\Admin\Ecommerce\Product\BrandController;
use App\Http\Controllers\Admin\Ecommerce\Product\CategoryController;
use App\Http\Controllers\Admin\Ecommerce\Product\ProductController;
use App\Http\Controllers\Admin\Ecommerce\ProductOrderListController;
use App\Http\Controllers\Ecommerce\ProductOrderController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:admin', 'verified'])->group(function () {
    Route::view('/ecommerce/dashboard', 'admin.ecommerce.dashboard')->name('ecommerce.dashboard');
     Route::prefix('/dashboard/ecommerce/product/brand')->controller(BrandController::class)->group(function () {
        Route::get('/', 'index')->name('ecommerce.product.brand.index');
        Route::post('/store', 'store')->name('ecommerce.product.brand.store');
        Route::get('/toggle-status/{id}', 'toggleStatus')->name('ecommerce.product.brand.toggle-status');
        Route::put('/update/{id}', 'update')->name('ecommerce.product.brand.update');
        Route::delete('/destroy/{id}', 'destroy')->name('ecommerce.product.brand.destroy');
    });
     Route::prefix('/dashboard/ecommerce/product/category')->controller(CategoryController::class)->group(function () {
        Route::get('/', 'index')->name('ecommerce.product.category.index');
        Route::post('/store', 'store')->name('ecommerce.product.category.store');
        Route::get('/toggle-status/{id}', 'toggleStatus')->name('ecommerce.product.category.toggle-status');
        Route::put('/update/{id}', 'update')->name('ecommerce.product.category.update');
        Route::delete('/destroy/{id}', 'destroy')->name('ecommerce.product.category.destroy');
    });
    Route::prefix('/dashboard/ecommerce/product')->controller(ProductController::class)->group(function () {
        Route::get('/', 'index')->name('ecommerce.product.index');
        Route::get('/create', 'create')->name('ecommerce.product.create');
        Route::post('/store', 'store')->name('ecommerce.product.store');
        Route::get('/get-subcategories/{id}', 'getSubcategories')->name('ecommerce.product.subcategories');
        Route::get('/toggle-status/{id}', 'toggleStatus')->name('ecommerce.product.toggle-status');
        Route::get('/edit/{id}', 'edit')->name('ecommerce.product.edit');
        Route::put('/update/{id}', 'update')->name('ecommerce.product.update');
        Route::delete('/destroy/{id}', 'destroy')->name('ecommerce.product.destroy');
        Route::delete('/image/{id}',  'deleteImage')->name('ecommerce.product.image.delete');
    });
    Route::prefix('/dashboard/ecommerce/')->controller(CustomerController::class)->group(function () {
        Route::get('/customer', 'customerIndex')->name('ecommerce.customer.index');
    });
    Route::prefix('/dashboard/ecommerce/')->controller(ProductOrderListController::class)->group(function () {
        Route::get('/orders', 'orderListIndex')->name('ecommerce.order.index');
    });

    Route::view('/ecommerce/order/pending', 'admin.ecommerce.order.pending-order')->name('ecommerce.order.pending-order');
    Route::view('/ecommerce/order/return', 'admin.ecommerce.order.returned-order')->name('ecommerce.order.return-order');
    Route::view('/ecommerce/order/cancel', 'admin.ecommerce.order.canceled-order')->name('ecommerce.order.cancel-order');
    Route::view('/ecommerce/order/order-details', 'admin.ecommerce.order.order-details')->name('ecommerce.order.order-details');

    Route::view('/ecommerce/view-profile', 'admin.ecommerce.customer.view-profile')->name('ecommerce.customer.view-profile');

    Route::view('/ecommerce/inventory/supplier', 'admin.ecommerce.inventory.supplier.index')->name('ecommerce.inventory.supplier');
    Route::view('/ecommerce/inventory/purchase', 'admin.ecommerce.inventory.purchase.index')->name('ecommerce.inventory.purchase');
    Route::view('/ecommerce/inventory/purchase/return', 'admin.ecommerce.inventory.purchase.return')->name('ecommerce.inventory.purchase.return');
    Route::view('/ecommerce/inventory/stock', 'admin.ecommerce.inventory.stock.index')->name('ecommerce.inventory.stock');

    Route::view('/ecommerce/promotion/offer', 'admin.ecommerce.promotion.offer.index')->name('ecommerce.promotion.offer');
    Route::view('/ecommerce/promotion/ads', 'admin.ecommerce.promotion.ads.index')->name('ecommerce.promotion.ads');
    Route::view('/ecommerce/promotion/coupon', 'admin.ecommerce.promotion.coupon.index')->name('ecommerce.promotion.coupon');
});

Route::view('/customer/dashboard', 'frontend.customer.dashboard')->name('customer.dashboard');

Route::post('/product/place-order', [ProductOrderController::class, 'store'])->name('product.place-order');
Route::get('/checkout/thank-you', function () {return view('frontend.thank-you');})->name('checkout.thank-you');
Route::get('/cancel', function () {return view('frontend.cancel');})->name('cancel');
