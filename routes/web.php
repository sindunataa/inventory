<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\InventoryController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard'); 

Route::get('/hello', function() {
    return view('hello', [
        'nama' => 'Sindunata', 
        'goal' => 'membuat aplikasi inventory go live'
    ]);
});

Route::get('/inventory', [InventoryController::class, 'index'])->name('inventory.index'); 
Route::get('/inventory/{sku}', [InventoryController::class, 'show'])->name('inventory.show'); 

