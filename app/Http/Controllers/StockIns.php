<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockIn;
use Illuminate\Http\Request;

class StockIns extends Controller
{
    public function show($id)
    {
        $data = Product::with('supplier')->findOrFail($id);
        return response()->json($data);
    }

    public function store(Request $request)
    {
        StockIn::create([
            'product_id'  => $request->product_id,
            'supplier_id' => $request->supplier_id,
            'qty'         => $request->stok,
            'harga_beli'  => $request->harga_beli,
            'tanggal'     => now(),
        ]);

        $product = Product::findOrFail($request->product_id);
        $product->increment('stok', $request->stok);

        return response()->json(['status' => 'success', 'message' => 'Data Stok berhasil ditambahkan.']);
    }
}
