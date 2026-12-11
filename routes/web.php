
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FishLinkController;

// FishLink homepage
Route::get('/', [FishLinkController::class, 'index'])->name('home');

// Login and logout
Route::get('/login', [FishLinkController::class, 'loginForm'])->name('login');
Route::post('/login', [FishLinkController::class, 'login'])->name('login.submit');
Route::post('/logout', [FishLinkController::class, 'logout'])->name('logout');

// Buyer and seller modes
Route::post('/mode/{mode}', [FishLinkController::class, 'switchMode'])->name('mode');
Route::post('/language/{language}', [FishLinkController::class, 'switchLanguage'])->name('language');

// Products
Route::get('/products/create', [FishLinkController::class, 'createProduct'])->name('products.create');
Route::post('/products', [FishLinkController::class, 'storeProduct'])->name('products.store');
Route::get('/products/{product}/edit', [FishLinkController::class, 'editProduct'])->name('products.edit');
Route::put('/products/{product}', [FishLinkController::class, 'updateProduct'])->name('products.update');
Route::delete('/products/{product}', [FishLinkController::class, 'deleteProduct'])->name('products.destroy');
Route::get('/products/{product}', [FishLinkController::class, 'showProduct'])->name('products.show');

// Orders
Route::post('/products/{product}/orders', [FishLinkController::class, 'storeOrder'])->name('orders.store');
Route::get('/orders', [FishLinkController::class, 'orders'])->name('orders');
Route::patch('/orders/{order}/status', [FishLinkController::class, 'updateOrderStatus'])->name('orders.updateStatus');

// Seller dashboard
Route::get('/seller', [FishLinkController::class, 'sellerDashboard'])->name('seller');

// Reviews
Route::get('/reviews', [FishLinkController::class, 'reviews'])->name('reviews');
Route::post('/reviews', [FishLinkController::class, 'storeReview'])->name('reviews.store');

// Reports
Route::get('/report', [FishLinkController::class, 'reportForm'])->name('reports.create');
Route::post('/report', [FishLinkController::class, 'storeReport'])->name('reports.store');

// Other pages
Route::get('/about', [FishLinkController::class, 'about'])->name('about');
Route::get('/chats', [FishLinkController::class, 'chats'])->name('chats');
Route::get('/profile', [FishLinkController::class, 'profile'])->name('profile');
