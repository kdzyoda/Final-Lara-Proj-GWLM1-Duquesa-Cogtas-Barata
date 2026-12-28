<?php

use App\Http\Controllers\TransactionNoteController;
use App\Http\Controllers\ShiftController;
use App\Http\Controllers\BranchStockController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MeasurementUnitController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SupplierController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TransactionController;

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
    Route::get('/transactions', [TransactionController::class, 'index'])->name('transactions.index');
    Route::get('/transactions/create', [TransactionController::class, 'create'])->name('transactions.create');
    Route::post('/transactions', [TransactionController::class, 'store'])->name('transactions.store');
    Route::get('/transactions/{transaction}', [TransactionController::class, 'show'])->name('transactions.show');
    Route::get('/transactions/{transaction}/edit', [TransactionController::class, 'edit'])->name('transactions.edit');
    Route::put('/transactions/{transaction}', [TransactionController::class, 'update'])->name('transactions.update');
    Route::patch('/transactions/{transaction}/void', [TransactionController::class, 'void'])->middleware('admin')->name('transactions.void');
    Route::delete('/transactions/{transaction}', [TransactionController::class, 'destroy'])->middleware('admin')->name('transactions.destroy');
    Route::get('/shifts', [ShiftController::class, 'index'])->name('shifts.index');
    Route::post('/shifts', [ShiftController::class, 'store'])->name('shifts.store');
    Route::patch('/shifts/{shift}/close', [ShiftController::class, 'close'])->name('shifts.close');
    Route::get('/shifts/{shift}', [ShiftController::class, 'show'])->name('shifts.show');
    Route::get('/shifts/{shift}/edit', [ShiftController::class, 'edit'])->middleware('admin')->name('shifts.edit');
    Route::put('/shifts/{shift}', [ShiftController::class, 'update'])->middleware('admin')->name('shifts.update');
    Route::delete('/shifts/{shift}', [ShiftController::class, 'destroy'])->middleware('admin')->name('shifts.destroy');
    Route::post('/transactions/{transaction}/notes', [TransactionNoteController::class, 'store'])->name('notes.store');
    Route::delete('/notes/{note}', [TransactionNoteController::class, 'destroy'])->middleware('admin')->name('notes.destroy');
});

require __DIR__.'/auth.php';
