<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductCommentController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\RoleAccessController;
use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/products/{product}', [CartController::class, 'store'])->name('cart.store');
    Route::put('/cart/products/{product}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/products/{product}', [CartController::class, 'destroy'])->name('cart.destroy');
    Route::get('/checkout', [CheckoutController::class, 'show'])->name('checkout.show');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
    Route::resource('product-comments', ProductCommentController::class)->except(['show']);
    Route::resource('products', ProductController::class)->except(['show']);
    Route::resource('tasks', TaskController::class)->except(['show']);

    Route::get('/admin/users', [AdminController::class, 'users'])
        ->middleware('role:admin')
        ->name('admin.users');

    Route::middleware('role:admin')->group(function () {
        Route::get('/admin/roles', [RoleAccessController::class, 'index'])->name('admin.roles.index');
        Route::post('/admin/roles', [RoleAccessController::class, 'store'])->name('admin.roles.store');
        Route::put('/admin/roles/{role}/permissions', [RoleAccessController::class, 'updatePermissions'])
            ->name('admin.roles.permissions.update');
        Route::put('/admin/users/{user}/role', [RoleAccessController::class, 'assignUserRole'])
            ->name('admin.users.role.update');
    });
});
