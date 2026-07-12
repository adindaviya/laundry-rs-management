<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\PegawaiController;
use App\Http\Controllers\ProfileController;

// Auth Routes
Route::get('/', [AuthController::class, 'showLogin'])->name('index');
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Profile Routes (accessible to all authenticated users)
Route::middleware(['auth'])->group(function () {
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
});

// Admin Group (requires auth and role:admin middleware)
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/linens', [AdminController::class, 'linens'])->name('linens');
    Route::get('/laundry', [AdminController::class, 'laundry'])->name('laundry');
    Route::get('/stok', [AdminController::class, 'stok'])->name('stok');
    Route::get('/distribusi', [AdminController::class, 'distribusi'])->name('distribusi');
    
    // Laporan & Exports
    Route::get('/laporan', [AdminController::class, 'laporan'])->name('laporan');
    Route::get('/laporan/pdf', [AdminController::class, 'laporanPdf'])->name('laporan.pdf');
    Route::get('/laporan/excel', [AdminController::class, 'laporanExcel'])->name('laporan.excel');

    // Mesin CRUD
    Route::get('/mesin', [AdminController::class, 'mesinIndex'])->name('mesin');
    Route::get('/mesin/create', [AdminController::class, 'mesinCreate'])->name('mesin.create');
    Route::post('/mesin', [AdminController::class, 'mesinStore'])->name('mesin.store');
    Route::get('/mesin/{mesin}/edit', [AdminController::class, 'mesinEdit'])->name('mesin.edit');
    Route::put('/mesin/{mesin}', [AdminController::class, 'mesinUpdate'])->name('mesin.update');
    Route::delete('/mesin/{mesin}', [AdminController::class, 'mesinDestroy'])->name('mesin.destroy');

    // Users CRUD
    Route::get('/users', [AdminController::class, 'userIndex'])->name('users');
    Route::get('/users/create', [AdminController::class, 'userCreate'])->name('users.create');
    Route::post('/users', [AdminController::class, 'userStore'])->name('users.store');
    Route::get('/users/{user}/edit', [AdminController::class, 'userEdit'])->name('users.edit');
    Route::put('/users/{user}', [AdminController::class, 'userUpdate'])->name('users.update');
    Route::delete('/users/{user}', [AdminController::class, 'userDestroy'])->name('users.destroy');
});

// Pegawai Group (requires auth and role:pegawai middleware)
Route::middleware(['auth', 'role:pegawai'])->prefix('pegawai')->name('pegawai.')->group(function () {
    Route::get('/dashboard', [PegawaiController::class, 'dashboard'])->name('dashboard');

    // Linens CRUD
    Route::get('/linens', [PegawaiController::class, 'linens'])->name('linens');
    Route::get('/linens/create', [PegawaiController::class, 'linensCreate'])->name('linens.create');
    Route::post('/linens', [PegawaiController::class, 'linensStore'])->name('linens.store');
    Route::get('/linens/{linen}/edit', [PegawaiController::class, 'linensEdit'])->name('linens.edit');
    Route::put('/linens/{linen}', [PegawaiController::class, 'linensUpdate'])->name('linens.update');
    Route::patch('/linens/{linen}/status', [PegawaiController::class, 'linensUpdateStatus'])->name('linens.status');
    Route::delete('/linens/{linen}', [PegawaiController::class, 'linensDestroy'])->name('linens.destroy');

    // Laundry Batch State Machine
    Route::get('/laundry', [PegawaiController::class, 'laundry'])->name('laundry');
    Route::post('/laundry/{batch}/start', [PegawaiController::class, 'laundryStartBatch'])->name('laundry.start');
    Route::post('/laundry/{batch}/next', [PegawaiController::class, 'laundryNextState'])->name('laundry.next');

    // Stok CRUD & Adjustment
    Route::get('/stok', [PegawaiController::class, 'stok'])->name('stok');
    Route::get('/stok/create', [PegawaiController::class, 'stokCreate'])->name('stok.create');
    Route::post('/stok', [PegawaiController::class, 'stokStore'])->name('stok.store');
    Route::get('/stok/{item}/edit', [PegawaiController::class, 'stokEdit'])->name('stok.edit');
    Route::put('/stok/{item}', [PegawaiController::class, 'stokUpdate'])->name('stok.update');
    Route::post('/stok/{item}/increment', [PegawaiController::class, 'stokIncrement'])->name('stok.increment');
    Route::post('/stok/{item}/decrement', [PegawaiController::class, 'stokDecrement'])->name('stok.decrement');

    // Distribusi Linen
    Route::get('/distribusi', [PegawaiController::class, 'distribusi'])->name('distribusi');
    Route::get('/distribusi/create', [PegawaiController::class, 'distribusiCreate'])->name('distribusi.create');
    Route::post('/distribusi', [PegawaiController::class, 'distribusiStore'])->name('distribusi.store');
    Route::get('/distribusi/{distribusi}/edit', [PegawaiController::class, 'distribusiEdit'])->name('distribusi.edit');
    Route::put('/distribusi/{distribusi}', [PegawaiController::class, 'distribusiUpdate'])->name('distribusi.update');
    Route::delete('/distribusi/{distribusi}', [PegawaiController::class, 'distribusiDestroy'])->name('distribusi.destroy');
});
