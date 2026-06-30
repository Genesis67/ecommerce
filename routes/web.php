<?php


use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ShopController;
use App\Livewire\Cart;
use App\Livewire\ProductDetail;
use App\Livewire\ProductListing;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application.
| These routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group.
|
*/

// ============================================
// PUBLIC ROUTES (No authentication required)
// ============================================

// Home page - shows product listing with Livewire
Route::get('/', function () {
    return view('welcome');
})->name('home');

// Alternative: If you want a dedicated shop controller
// Route::get('/', [ShopController::class, 'index'])->name('home');

// Product listing page (if you want a separate page)
Route::get('/products', function () {
    return view('products.index');
})->name('products.index');

// ============================================
// CART ROUTES (Livewire handles the UI)
// ============================================

// The Cart component is rendered in the layout
// No explicit routes needed for Livewire actions
// They are handled via wire:click in the component

// Optional: Dedicated cart page
Route::get('/cart', function () {
    return view('cart.index');
})->name('cart.index');

// ============================================
// CHECKOUT ROUTES
// ============================================

// Show checkout page
Route::get('/checkout', [PaymentController::class, 'showCheckout'])->name('checkout');

// Process checkout (form submission)
Route::post('/checkout', [PaymentController::class, 'processCheckout'])->name('checkout.process');

// ============================================
// PAYMENT ROUTES
// ============================================

// Paystack callback (after payment)
Route::get('/payment/callback', [PaymentController::class, 'callback'])->name('payment.callback');

// Payment success page
Route::get('/payment/success/{order}', [PaymentController::class, 'success'])->name('payment.success');

// Payment failed page
Route::get('/payment/failed', [PaymentController::class, 'failed'])->name('payment.failed');

// ============================================
// WEBHOOK ROUTE (External API - No CSRF)
// ============================================

// Paystack webhook (Paystack calls this after payment)
Route::post('/webhook/paystack', [PaymentController::class, 'webhook'])
    ->name('webhook.paystack')
    ->withoutMiddleware(['csrf']); // Important: Paystack needs raw POST data

// ============================================
// AUTHENTICATED ROUTES (require login)
// ============================================

Route::middleware(['auth', 'verified'])->group(function () {
    // Dashboard
    Route::view('dashboard', 'dashboard')->name('dashboard');
    
    // Profile
    Route::view('profile', 'profile')->name('profile');
    
    // Order history (you'll create this later)
    Route::get('/orders', function () {
        return view('orders.index');
    })->name('orders.index');
    
    // Order details
    Route::get('/orders/{order}', function ($order) {
        return view('orders.show', compact('order'));
    })->name('orders.show');
});

// Product detail page
Route::get('/products/{slug}', ProductDetail::class)->name('products.show');
// ============================================
// 🔥 ADMIN ROUTES - TESTING (NO AUTH) 🔥
// ============================================
Route::prefix('admin')->group(function () {
    // Dashboard
    Route::get('/admDash', [App\Http\Controllers\Admin\OrderController::class, 'dashboard'])->name('admin.dashboard');
    
    // Orders
    Route::get('/orders', [App\Http\Controllers\Admin\OrderController::class, 'index'])->name('admin.orders.index');
    Route::get('/orders/{order}', [App\Http\Controllers\Admin\OrderController::class, 'show'])->name('admin.orders.show');
    Route::put('/orders/{order}/status', [App\Http\Controllers\Admin\OrderController::class, 'updateStatus'])->name('admin.orders.status');
    
    // Products
    Route::get('/products', [App\Http\Controllers\Admin\ProductController::class, 'index'])->name('admin.products.index');
    Route::get('/products/create', [App\Http\Controllers\Admin\ProductController::class, 'create'])->name('admin.products.create');
    Route::post('/products', [App\Http\Controllers\Admin\ProductController::class, 'store'])->name('admin.products.store');
    Route::get('/products/{product}/edit', [App\Http\Controllers\Admin\ProductController::class, 'edit'])->name('admin.products.edit');
    Route::put('/products/{product}', [App\Http\Controllers\Admin\ProductController::class, 'update'])->name('admin.products.update');
    Route::delete('/products/{product}', [App\Http\Controllers\Admin\ProductController::class, 'destroy'])->name('admin.products.destroy');
});




// ============================================
// AUTH ROUTES (Auto-generated by Breeze)
// ============================================

require __DIR__.'/auth.php';