<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\InventoryController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');



Route::get('/hello', function () {
    return view('hello', [
        'nama' => 'Agus Sugianto',
        'goal' => 'Membangun aplikasi web lebih rapih dan terstruktur dengan arsitektur MVC'
    ]);
});

Route::get('/inventory', [InventoryController::class, 'index'])->name('inventory.index');
Route::get('/inventory/{sku}', [InventoryController::class, 'show'])->name('inventory.show');

Route::view('/kategori', 'placeholder', ['title' => 'Kategori'])->name('kategori.index');
Route::view('/barang', 'placeholder', ['title' => 'Barang'])->name('barang.index');
Route::view('/supplier', 'placeholder', ['title' => 'Supplier'])->name('supplier.index');
