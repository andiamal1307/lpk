<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ModuleController as AdminModuleController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\RegistrationController;
use App\Http\Controllers\Admin\ReportController;
use Illuminate\Support\Facades\Auth;

// ── Publik ──
Route::get('/', function () {
    $modules = \App\Models\Module::with('category')
        ->where('is_active', true)
        ->get();
    return view('home', compact('modules'));
})->name('home');

// ── Auth ──
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

Route::post('/logout', function () {
    Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    return redirect('/login');
})->name('logout');

// ── Dashboard User ──
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        $cartItems = auth()->user()->cartItems()->with('module')->latest()->get();
        return view('dashboard', compact('cartItems'));
    })->name('dashboard');

    // Cart
    Route::post('/cart/{module}', [CartController::class, 'add'])->name('cart.add');
    Route::delete('/cart/{cartItem}', [CartController::class, 'remove'])->name('cart.remove');
});

// ── Dashboard Admin ──
Route::prefix('admin')->middleware(['auth', 'admin'])->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::resource('categories', CategoryController::class)->except(['show']);
    Route::resource('modules', AdminModuleController::class)->except(['show']);
    
    // User Management
    Route::resource('users', UserController::class)->except(['show']);
    
    // Registration Management
    Route::get('/registrations', [RegistrationController::class, 'index'])->name('registrations.index');
    Route::get('/registrations/{registration}', [RegistrationController::class, 'show'])->name('registrations.show');
    
    // Reports
    Route::get('/reports/statistics', [ReportController::class, 'statistics'])->name('reports.statistics');
    Route::get('/reports/financial', [ReportController::class, 'financial'])->name('reports.financial');
});
