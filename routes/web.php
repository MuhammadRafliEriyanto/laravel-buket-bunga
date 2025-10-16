<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LoginController;

// Halaman welcome
Route::get('/', function () {
    return view('welcome');
});

// ======================= Admin Routes =======================
Route::middleware(['auth', 'admin'])->group(function(){
    Route::get('/admin/dashboard', [AdminDashboardController::class,'index'])->name('admin.dashboard');
    Route::resource('/admin/products', ProductController::class);

     // Tambahkan route CRUD user untuk admin
    Route::resource('/admin/users', AdminUserController::class);
});

// ======================= User Routes =======================
Route::middleware(['auth', 'user'])->group(function(){
    Route::get('/dashboard', [UserController::class,'index'])->name('dashboard'); 
    Route::get('/products', [ProductController::class,'index']);
    Route::post('/orders', [OrderController::class,'store']);
});

// ======================= Auth Routes =======================
// Register
Route::get('/register',[RegisterController::class,'showRegisterForm'])->name('register');
Route::post('/register',[RegisterController::class,'register']);

// Login
Route::get('/login',[LoginController::class,'showLoginForm'])->name('login');
Route::post('/login',[LoginController::class,'login']);

// Logout
Route::post('/logout',[LoginController::class,'logout'])->name('logout');
