<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class WarehouseStockController extends Controller
{
    public function store(Request $request)
    {
        // Validasi request
        $request->validate([
            'produk_id' => 'required|exists:produk,id',
            'jumlah' => 'required|integer|min:1',
        ]);

        // Simpan logika untuk menambahkan stok gudang
        // Misal: menambahkan ke tabel stock_gudang atau update tabel produk

        return redirect()->route('warehouse.index')->with('success', 'Stok berhasil ditambahkan');
    }
}
