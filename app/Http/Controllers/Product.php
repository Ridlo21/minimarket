<?php

namespace App\Http\Controllers;

use App\Models\Product as ModelsProduct;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class Product extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        abort_if(!Auth::check(), 403);
        abort_if(Auth::user()->role === 'kasir', 404);

        $title = 'Products';
        $search = $request->search;

        $data = ModelsProduct::where('kode_barang', 'like', "%$search%")->orWhere('nama', 'like', "%{$search}%")->orderBy('id', 'DESC')
            ->paginate(10)
            ->withQueryString();
        $supplier = Supplier::orderBy('id', 'DESC')->get();
        return view('products.index', compact('title', 'data', 'supplier', 'user'));
    }

    public function store(Request $request)
    {
        $kodebaru = DB::transaction(function () use ($request) {
            $terakhir = ModelsProduct::lockForUpdate()
                ->orderBy('kode_barang', 'desc')
                ->value('kode_barang');

            return $terakhir ? str_pad(((int)substr($terakhir, 3)) + 1, 4, '0', STR_PAD_LEFT) : '0001';
        });
        ModelsProduct::create([
            'kode_barang' => 'BRG' . $kodebaru,
            'nama' => strtoupper($request->nama),
            'harga_beli' => $request->harga_beli,
            'harga_jual' => $request->harga_jual,
            'stok' => 0,
            'supplier_id' => $request->supplier,
            'stok_minimum' => $request->stok_minimum
        ]);
        return response()->json(['status' => 'success', 'message' => 'Data Product berhasil ditambahkan.']);
    }

    public function edit($id)
    {
        $data = ModelsProduct::findOrFail($id);
        return response()->json($data);
    }

    public function update(Request $request)
    {
        ModelsProduct::where('id', $request->id)->update([
            'nama' => strtoupper($request->nama),
            'harga_beli' => $request->harga_beli,
            'harga_jual' => $request->harga_jual,
            'supplier_id' => $request->supplier,
            'stok_minimum' => $request->stok_minimum
        ]);
        return response()->json(['status' => 'success', 'message' => 'Data Product berhasil diubah.']);
    }
}
