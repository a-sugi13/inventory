<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class InventoryController extends Controller
{
    //Ini adalah data Dummy
    // Data contoh sementara. Pertemuan 3 akan menggantinya dengan data dari database.
    private array $items = [
        ['sku' => 'ATK-001', 'name' => 'Kertas HVS A4', 'stock' => 25, 'min_stock' => 10],
        ['sku' => 'ATK-002', 'name' => 'Pulpen Hitam', 'stock' => 4, 'min_stock' => 12],
        ['sku' => 'ATK-003', 'name' => 'Pulpen Biru', 'stock' => 18, 'min_stock' => 10],
        ['sku' => 'ATK-004', 'name' => 'Pensil 2B', 'stock' => 6, 'min_stock' => 10],
        ['sku' => 'ATK-005', 'name' => 'Penghapus Karet', 'stock' => 15, 'min_stock' => 8],
        ['sku' => 'ATK-006', 'name' => 'Penggaris 30 cm', 'stock' => 9, 'min_stock' => 5],
        ['sku' => 'ATK-007', 'name' => 'Spidol Whiteboard Hitam', 'stock' => 3, 'min_stock' => 6],
        ['sku' => 'ATK-008', 'name' => 'Stabilo Kuning', 'stock' => 14, 'min_stock' => 6],
        ['sku' => 'ATK-009', 'name' => 'Buku Catatan A5', 'stock' => 20, 'min_stock' => 10],
        ['sku' => 'ATK-010', 'name' => 'Stapler Kecil', 'stock' => 5, 'min_stock' => 5],
        ['sku' => 'ATK-011', 'name' => 'Isi Staples No. 10', 'stock' => 30, 'min_stock' => 15],
        ['sku' => 'ATK-012', 'name' => 'Map Plastik L', 'stock' => 7, 'min_stock' => 15],
        ['sku' => 'ELK-001', 'name' => 'Mouse USB', 'stock' => 8, 'min_stock' => 5],
    ];
    
    # Ini adalah Data index
    public function index(Request $request)
    {
        $q = $request->query('q'); // isi dari ?q=... di URL, atau null jika kosong
        $items = [];
        foreach ($this->items as $item) {
            // Tanpa kata kunci: semua barang masuk.
            // Dengan kata kunci: hanya barang yang namanya mengandung kata itu.
            if (! $q || str_contains(strtolower($item['name']), strtolower($q))) {
                $items[] = $item;
            }
        }
        return view('inventory.index', ['items' => $items]);
    }
    public function show(string $sku)
    {
        foreach ($this->items as $item) {
            if ($item['sku'] === $sku) {
                return view('inventory.show', ['item' => $item]);
            }
        }
        abort(404); // SKU tidak ditemukan → halaman 404
    }
}
