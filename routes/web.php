<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\HomeController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\LanguageController;

Route::get('/', function () {
    if(auth()->check()) {
        if(auth()->user()->role === 'admin') {
            return redirect('admin/home');
        }
        return redirect('/home');
    }
    return redirect('/login');
});

// Language
Route::get('/language/{lang}', [LanguageController::class, 'switch'])->name('language.switch');

// Admin Route
Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function() {
    Route::get('/home', [AdminController::class, 'index'])->name('admin.home');

    Route::get('/products/create', [AdminController::class, 'create'])->name('admin.create');
    Route::post('/products', [AdminController::class, 'store'])->name('admin.store');
    Route::get('/products/{product}/edit', [AdminController::class, 'edit'])->name('admin.edit');
    Route::put('/products/{product}', [AdminController::class, 'update'])->name('admin.update');
    Route::delete('/products/{product}', [AdminController::class, 'destroy'])->name('admin.destroy');

});


// User Route
Route::middleware(['auth', 'role:user'])->group(function () {
    Route::get('/home', [HomeController::class, 'index'])->name('user.home');
    Route::get('/success', [HomeController::class, 'success'])->name('success');

    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/add/{product}', [CartController::class, 'add'])->name('cart.add');
    Route::patch('/cart/update/{cart}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/delete/{cart}', [CartController::class, 'destroy'])->name('cart.destroy');
    Route::post('/cart/checkout', [CartController::class, 'checkout'])->name('cart.checkout');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
