<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ArmadaController;
use App\Http\Controllers\DriverController;
use App\Http\Controllers\PenggunaController;
use App\Http\Controllers\PengirimanController;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/login', [AuthController::class, 'index'])
    ->name('login')
    ->middleware('guest');

Route::post('/login', [AuthController::class, 'authenticate'])
    ->name('login-post')
    ->middleware('guest');

Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout')
    ->middleware('auth');

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
});

Route::middleware(['auth', 'role:pengguna'])->group(function () {
    Route::get('/pengguna/dashboard', [PenggunaController::class, 'dashboard'])->name('pengguna.dashboard');
});

Route::middleware(['auth', 'role:driver'])->group(function () {
    Route::get('/driver/dashboard', [DriverController::class, 'dashboard'])->name('driver.dashboard');
});

Route::get('/lacak', [PengirimanController::class, 'formLacak'])->name('pengiriman.lacak.form');
Route::post('/lacak', [PengirimanController::class, 'lacak'])->name('pengiriman.lacak.submit');

Route::group(['prefix' => 'admin', 'middleware' => 'auth'], function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');

    Route::get('/armada', [ArmadaController::class, 'index'])->name('admin.armada');
    Route::get('/armada/create', [ArmadaController::class, 'create'])->name('admin.armada.create');
    Route::post('/armada', [ArmadaController::class, 'store'])->name('admin.armada.store');
    Route::get('/armada/{armada}/edit', [ArmadaController::class, 'edit'])->name('admin.armada.edit');
    Route::put('/armada/{armada}', [ArmadaController::class, 'update'])->name('admin.armada.update');
    Route::delete('/armada/{armada}', [ArmadaController::class, 'destroy'])->name('admin.armada.destroy');

    Route::get('/pengiriman', [PengirimanController::class, 'index'])->name('pengiriman');
    Route::get('/pengiriman/tambah', [PengirimanController::class, 'create'])->name('pengiriman_add');
    Route::post('/pengiriman/simpan', [PengirimanController::class, 'store'])->name('pengiriman_store');
    Route::get('/pengiriman/edit/{id}', [PengirimanController::class, 'edit'])->name('pengiriman_edit');
    Route::put('/pengiriman/update/{id}', [PengirimanController::class, 'update'])->name('pengiriman_update');
    Route::delete('/pengiriman/delete/{id}', [PengirimanController::class, 'destroy'])->name('pengiriman_delete');
});
