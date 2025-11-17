<?php

use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\AdminController; // <-- We will create this next

// ... public routes (shop, cart, welcome) ...
// ...

// Regular User Dashboard (default Breeze route)
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
    return view('dashboard');
    })->name('dashboard');


    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Checkout routes stay here (any logged-in user can check out)
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
});

// === ADMIN ROUTES ===
// We group all admin routes under 'auth' and our new 'admin' middleware.
// We also add a prefix '/admin' to all their URLs.
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {

    // Admin Dashboard
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    // Product Management
    // URL will be /admin/products
    Route::resource('products', ProductController::class);

    // Category Management
    // URL will be /admin/categories
    Route::resource('categories', CategoryController::class);

    // Order Management
    Route::get('/orders', [AdminController::class, 'orders'])->name('orders.index');
    Route::get('/orders/{order}', [AdminController::class, 'showOrder'])->name('orders.show');
    Route::patch('/orders/{order}/status', [AdminController::class, 'updateOrderStatus'])->name('orders.updateStatus');
});

require __DIR__.'/auth.php';