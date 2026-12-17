<?php

namespace App\Modules\Commerce;

use App\Modules\Commerce\Contracts\PaymentGateway;
use App\Modules\Commerce\Http\Controllers\BuyerOrderController;
use App\Modules\Commerce\Http\Controllers\OrderController;
use App\Modules\Commerce\Http\Controllers\ProductController;
use App\Modules\Commerce\Http\Controllers\StorefrontController;
use App\Modules\Commerce\Payments\SimulatedPaymentGateway;
use App\Modules\ModuleServiceProvider;
use Illuminate\Support\Facades\Route;

class CommerceServiceProvider extends ModuleServiceProvider
{
    public function register(): void
    {
        $this->app->bind(PaymentGateway::class, SimulatedPaymentGateway::class);
    }

    public function boot(): void
    {
        Route::middleware('web')->group(function (): void {
            Route::get('/store', [StorefrontController::class, 'index'])->name('store.index');
            Route::post('/store/cart/items', [StorefrontController::class, 'addToCart'])
                ->middleware('throttle:30,1')
                ->name('store.cart.items.store');
            Route::get('/store/cart', [StorefrontController::class, 'cart'])->name('store.cart');
            Route::delete('/store/cart/items/{product}', [StorefrontController::class, 'removeFromCart'])->name('store.cart.items.destroy');
            Route::get('/store/checkout', [StorefrontController::class, 'checkout'])->name('store.checkout');
            Route::post('/store/checkout', [StorefrontController::class, 'placeOrder'])
                ->middleware('throttle:10,1')
                ->name('store.checkout.store');
            Route::get('/store/orders/{orderNumber}', [StorefrontController::class, 'receipt'])->name('store.receipt');

            Route::middleware('auth')->prefix('owner/store')->name('owner.store.')->group(function (): void {
                Route::get('/products', [ProductController::class, 'index'])->name('products.index');
                Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');
                Route::post('/products', [ProductController::class, 'store'])->name('products.store');
                Route::get('/products/{product}/edit', [ProductController::class, 'edit'])->name('products.edit');
                Route::put('/products/{product}', [ProductController::class, 'update'])->name('products.update');
                Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
                Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
                Route::patch('/orders/{order}/status', [OrderController::class, 'updateStatus'])->name('orders.status');
            });

            Route::middleware('auth')->prefix('buyer')->name('buyer.')->group(function (): void {
                Route::get('/orders', [BuyerOrderController::class, 'index'])->name('orders.index');
                Route::get('/orders/{order}', [BuyerOrderController::class, 'show'])->name('orders.show');
            });
        });
    }
}
