<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\SiteController;
use Illuminate\Support\Facades\Route;

// Các đường dẫn giao diện công khai dành cho khách hàng
Route::get('/', [SiteController::class, 'home'])->name('home');
Route::get('/mau-gia-tien', [SiteController::class, 'catalog'])->name('catalog');
Route::get('/mau-gia-tien/{code}', [SiteController::class, 'show'])->name('product.show');
Route::get('/api/search', [SiteController::class, 'searchApi'])->middleware('throttle:60,1')->name('api.search');
Route::post('/api/leads', [SiteController::class, 'storeLead'])->middleware('throttle:10,1')->name('leads.store');
Route::post('/api/tro-ly-ai', [SiteController::class, 'assistantChat'])->middleware('throttle:30,1')->name('api.assistant');
Route::get('/sitemap.xml', [SiteController::class, 'sitemap'])->name('sitemap');
Route::get('/robots.txt', [SiteController::class, 'robots'])->name('robots');

// Đường dẫn quản trị ẩn (cấu hình qua biến ADMIN_SECRET_PATH trong .env — KHÔNG gắn link công khai)
$adminPath = trim((string) config('cloudinary.admin_path', 'quan-tri-noi-bo-kv'), '/');

Route::prefix($adminPath)->group(function () {
    Route::get('/login', [AdminController::class, 'showLogin'])->name('admin.login');
    Route::post('/login', [AdminController::class, 'login'])->middleware('throttle:5,1')->name('admin.login.post');

    Route::middleware('auth')->group(function () {
        Route::post('/logout', [AdminController::class, 'logout'])->name('admin.logout');
        Route::post('/password', [AdminController::class, 'updatePassword'])->name('admin.password.update');
        Route::get('/', [AdminController::class, 'dashboard'])->name('admin.dashboard');
        Route::post('/settings', [AdminController::class, 'updateSettings'])->name('admin.settings.update');
        Route::post('/tiers', [AdminController::class, 'storeTier'])->name('admin.tiers.store');
        Route::post('/tiers/{tier}', [AdminController::class, 'updateTier'])->name('admin.tiers.update');
        Route::delete('/tiers/{tier}', [AdminController::class, 'deleteTier'])->name('admin.tiers.delete');
        Route::post('/products', [AdminController::class, 'storeProduct'])->name('admin.products.store');
        Route::put('/products/{product}', [AdminController::class, 'updateProduct'])->name('admin.products.update');
        Route::post('/products/{product}/price', [AdminController::class, 'updateProductPrice'])->name('admin.products.price');
        Route::delete('/products/{product}', [AdminController::class, 'deleteProduct'])->name('admin.products.delete');
        Route::delete('/product-images/{image}', [AdminController::class, 'deleteProductImage'])->name('admin.product_images.delete');
        Route::post('/product-images/{image}/primary', [AdminController::class, 'setPrimaryProductImage'])->name('admin.product_images.primary');
        Route::post('/images/upload', [AdminController::class, 'uploadImage'])->name('admin.images.upload');
        Route::put('/media/{media}', [AdminController::class, 'updateMedia'])->name('admin.media.update');
        Route::delete('/media/{media}', [AdminController::class, 'deleteMedia'])->name('admin.media.delete');
        Route::post('/leads/{lead}/status', [AdminController::class, 'updateLeadStatus'])->name('admin.leads.status');
        Route::delete('/leads/{lead}', [AdminController::class, 'deleteLead'])->name('admin.leads.delete');
    });
});
