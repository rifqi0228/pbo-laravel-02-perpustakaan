<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ReservationController;
use App\Http\Middleware\AdminOnly;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : view('auth.login', ['role' => 'user']);
});

Route::get('/dashboard', [ReportController::class, 'dashboard'])
    ->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/items', [ItemController::class, 'index'])->name('items.index');

    Route::middleware(AdminOnly::class)->group(function () {
        Route::get('/admin/dashboard', [ReportController::class, 'dashboard'])->name('admin.dashboard');

        Route::resource('categories', CategoryController::class)->except(['create', 'show']);
        Route::resource('items', ItemController::class)->except(['index', 'show']);
        Route::resource('members', MemberController::class)->except(['create', 'show']);
        Route::get('/loans', [LoanController::class, 'index'])->name('loans.index');
        Route::post('/loans', [LoanController::class, 'store'])->name('loans.store');
        Route::patch('/loans/{loan}/return', [LoanController::class, 'giveBack'])->name('loans.return');
        Route::delete('/loans/{loan}', [LoanController::class, 'destroy'])->name('loans.destroy');
        Route::patch('/fines/{fine}/pay', [LoanController::class, 'pay'])->name('fines.pay');
        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
        Route::resource('reservations', ReservationController::class)->only(['index', 'store', 'destroy']);
    });
});

require __DIR__.'/auth.php';
