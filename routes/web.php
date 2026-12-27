<?php

use App\Http\Controllers\BranchStockController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MeasurementUnitController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SupplierController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', DashboardController::class)
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/products', [ProductController::class, 'index'])->name('products.index');
    Route::get('/products/create', [ProductController::class, 'create'])->name('products.create')->middleware('admin');
    Route::post('/products', [ProductController::class, 'store'])->name('products.store')->middleware('admin');
    Route::get('/products/{product}', [ProductController::class, 'show'])->name('products.show');
    Route::get('/products/{product}/edit', [ProductController::class, 'edit'])->name('products.edit')->middleware('admin');
    Route::put('/products/{product}', [ProductController::class, 'update'])->name('products.update')->middleware('admin');
    Route::delete('/products/{product}', [ProductController::class, 'destroy'])
        ->middleware('admin')->name('products.destroy');

    Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
    Route::resource('categories', CategoryController::class)->except(['index', 'show'])->middleware('admin');
    Route::patch('/categories/{category}/restore', [CategoryController::class, 'restore'])
        ->withTrashed()->middleware('admin')->name('categories.restore');
    Route::get('/categories/{category}', [CategoryController::class, 'show'])->name('categories.show');

    Route::get('/measurement-units', [MeasurementUnitController::class, 'index'])->name('measurement-units.index');
    Route::resource('measurement-units', MeasurementUnitController::class)
        ->parameters(['measurement-units' => 'unit'])->except(['index', 'show'])->middleware('admin');
    Route::get('/measurement-units/{unit}', [MeasurementUnitController::class, 'show'])->name('measurement-units.show');

    Route::get('/suppliers', [SupplierController::class, 'index'])->name('suppliers.index');
    Route::resource('suppliers', SupplierController::class)->except('index')->middleware('admin');

    Route::get('/branch-stocks', [BranchStockController::class, 'index'])->name('branch-stocks.index');
    Route::resource('branch-stocks', BranchStockController::class)
        ->only(['create', 'store', 'edit', 'update'])->middleware('admin');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
