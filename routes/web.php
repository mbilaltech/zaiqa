<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\IngredientController;
use App\Http\Controllers\MenuItemController;
use App\Http\Controllers\POSController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/logout', [AuthController::class, 'logout']);

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Profile
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
    Route::post('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');

    // Admin only routes
    Route::middleware(['role:admin'])->group(function () {
        Route::resource('users', UserController::class);
        Route::resource('categories', CategoryController::class);
        Route::resource('menu-items', MenuItemController::class);
        Route::get('/menu-items/{menuItem}/recipe', [MenuItemController::class, 'recipe'])->name('menu-items.recipe');
        Route::post('/menu-items/{menuItem}/recipe', [MenuItemController::class, 'updateRecipe'])->name('menu-items.updateRecipe');
        Route::resource('ingredients', IngredientController::class);
        Route::post('/ingredients/{ingredient}/stock', [IngredientController::class, 'updateStock'])->name('ingredients.updateStock');
        Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
        Route::post('/settings', [SettingController::class, 'update'])->name('settings.update');
    });

    // Shop Boy & Admin
    Route::middleware(['role:admin,shop_boy'])->group(function () {
        Route::get('/pos', [POSController::class, 'index'])->name('pos.index');
        Route::post('/pos/order', [POSController::class, 'store'])->name('pos.store');
        Route::get('/orders', [POSController::class, 'orders'])->name('orders.index');
        Route::get('/orders/{order}', [POSController::class, 'show'])->name('orders.show');
        Route::patch('/orders/{order}/status', [POSController::class, 'updateStatus'])->name('orders.updateStatus');
        Route::get('/orders/{order}/print', [POSController::class, 'printMerged'])->name('orders.print');
        Route::delete('/orders/{order}', [POSController::class, 'destroy'])->name('orders.destroy');
        Route::resource('expenses', ExpenseController::class);
    });

    // Stakeholder & Admin
    Route::middleware(['role:admin,stakeholder'])->group(function () {
        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
        Route::get('/reports/sales', [ReportController::class, 'sales'])->name('reports.sales');
        Route::get('/reports/expenses', [ReportController::class, 'expenses'])->name('reports.expenses');
        Route::get('/reports/profit', [ReportController::class, 'profit'])->name('reports.profit');
        Route::get('/reports/inventory', [ReportController::class, 'inventory'])->name('reports.inventory');
    });
});
