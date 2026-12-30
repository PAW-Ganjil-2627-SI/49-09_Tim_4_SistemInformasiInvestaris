<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DaftarBarangController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DaftarController;
use App\Http\Controllers\TataLetakController;
use App\Http\Controllers\ArmadaController;
use App\Http\Controllers\SupplierController;


Route::middleware('guest')->group(function(){
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::get('/daftar', [DaftarController::class, 'showDaftar'])->name('daftar');
    Route::post('/daftar', [DaftarController::class, 'daftar'])->name('daftar.post');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::middleware('auth', 'role:admin,user')->group(function(){
    Route::get('/',function(){
        return view('home.home');
    })->name('home.home');

    Route::get('/inventory', [DaftarBarangController::class, 'index'])->name('inventory.index');
    Route::get('/tata-letak', [TataLetakController::class, 'index'])->name('tata-letak.index');
    Route::get('/armada', [ArmadaController::class, 'index'])->name('armada.index');
    Route::get('/supplier', [SupplierController::class, 'index'])->name('supplier.index');
});

Route::middleware('auth','role:admin')->group(function(){
    Route::post('/simpan', [DaftarBarangController::class, 'store'])->name('inventory.store');
    Route::put('/update/{id}', [DaftarBarangController::class, 'update'])->name('inventory.update');
    Route::delete('/delete/{id}', [DaftarBarangController::class, 'destroy'])->name('inventory.destroy');
    Route::resource('supplier', SupplierController::class)
    ->only(['create', 'store', 'edit', 'update', 'destroy']);
    Route::resource('tata-letak', TataLetakController::class)
    ->only(['create', 'store', 'edit', 'update', 'destroy'])
    ->except('show')
    ->parameters(['tata-letak' => 'tataLetak']);
    Route::resource('armada', ArmadaController::class)
    ->only(['create', 'store', 'edit', 'update', 'destroy'])
    ->middleware('log.armada');
});

// Endpoint API untuk praktikum deployment
Route::get('/api/armada', function () {
    return \App\Models\Armada::all();
});

Route::get('/api/daftar_barang', function () {
    return \App\Models\DaftarBarang::all();
});
