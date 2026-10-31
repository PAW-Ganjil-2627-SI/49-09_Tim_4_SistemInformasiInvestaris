
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SupplierController;

Route::get('/', function () {
    return redirect()->route('supplier.index');
});

Route::resource('supplier', SupplierController::class);
