<?php
use App\Http\Controllers\Admin;
use App\Http\Controllers\{ContactController, GalleryController, HomeController, ProductController};
use Illuminate\Support\Facades\Route;

// Public routes
Route::get('/',                          [HomeController::class,   'index'])->name('home');
Route::get('/about',                     [HomeController::class,   'about'])->name('about');
Route::get('/products',                  [ProductController::class,'index'])->name('products.index');
Route::get('/products/{product:slug}',   [ProductController::class,'show'])->name('products.show');
Route::get('/inspiration',               [GalleryController::class,'index'])->name('gallery.index');
Route::get('/contact',                   [ContactController::class,'index'])->name('contact.index');
Route::post('/contact',                  [ContactController::class,'store'])->name('contact.store');

require __DIR__.'/auth.php';

// Admin routes
Route::prefix('admin')->name('admin.')->middleware(['auth','admin'])->group(function () {
    Route::get('/',                      [Admin\DashboardController::class,'index'])->name('dashboard');
    Route::resource('products',           Admin\ProductController::class);
    Route::resource('categories',         Admin\CategoryController::class);
    Route::resource('gallery',            Admin\GalleryController::class);
    Route::get('contacts',               [Admin\ContactController::class,'index'])->name('contacts.index');
    Route::get('contacts/{contact}',     [Admin\ContactController::class,'show'])->name('contacts.show');
    Route::patch('contacts/{contact}',   [Admin\ContactController::class,'update'])->name('contacts.update');
    Route::delete('contacts/{contact}',  [Admin\ContactController::class,'destroy'])->name('contacts.destroy');
});