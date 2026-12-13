<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DaftarBarangController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\TataLetakController;



Route::middleware('guest')->group(function(){
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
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
});

Route::middleware('auth','role:admin')->group(function(){
    Route::post('/simpan', [DaftarBarangController::class, 'store'])->name('inventory.store');
    Route::put('/update/{id}', [DaftarBarangController::class, 'update'])->name('inventory.update');
    Route::delete('/delete/{id}', [DaftarBarangController::class, 'destroy'])->name('inventory.destroy');
    Route::post('/tata-letak/simpan', [TataLetakController::class, 'store'])->name('tata-letak.store');
    Route::put('/tata-letak/update', [TataLetakController::class, 'update'])->name('tata-letak.update');
    Route::delete('/tata-letak/destroy', [TataLetakController::class, 'destroy'])->name('tata-letak.destroy');
});

Route::resource('tata-letak', TataLetakController::class)
    ->except('show')
    ->parameters(['tata-letak' => 'tataLetak']);

?>



