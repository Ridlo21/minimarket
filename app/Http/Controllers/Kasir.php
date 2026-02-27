<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class Kasir extends Controller
{
    public function index()
    {
        $title = 'Transaksi';

        $user = Auth::user();
        if (!$user) {
            abort(403, 'Unauthorized');
        }

        return view('kasir.dashboard', compact('title', 'user'));
    }

    public function search(Request $request)
    {
        $query = trim($request->query('q'));

        $exact = Product::whereRaw('LOWER(nama) = ?', [strtolower($query)])
            ->select('id', 'nama', 'stok', 'harga_jual')
            ->first();

        if ($exact) {
            return response()->json([$exact]);
        }

        return Product::where('nama', 'like', "%{$query}%")
            ->select('id', 'nama', 'stok', 'harga_jual')
            ->limit(10)
            ->get();
    }

    public function store(Request $request)
    {
        $request->validate([
            'produk_id' => 'required|array',
            'qty'       => 'required|array',
            'total'     => 'required|numeric',
            'bayar'     => 'required|numeric',
        ]);

        try {
            $saleId = DB::transaction(function () use ($request) {

                if ($request->bayar < $request->total) {
                    throw new \Exception('Uang bayar kurang');
                }

                $kembalian = $request->bayar - $request->total;

                $sale = Sale::create([
                    'user_id'   => auth()->id(),
                    'total'     => $request->total,
                    'bayar'     => $request->bayar,
                    'kembalian' => $kembalian,
                    'tanggal'   => now()->toDateString(),
                ]);

                foreach ($request->produk_id as $i => $produk_id) {

                    $qty = (int) $request->qty[$i];

                    $produk = Product::lockForUpdate()->findOrFail($produk_id);

                    if ($produk->stok < $qty) {
                        throw new \Exception("Stok {$produk->nama} tidak mencukupi");
                    }

                    $subtotal = $qty * $produk->harga_jual;
                    $laba     = ($produk->harga_jual - $produk->harga_beli) * $qty;

                    SaleDetail::create([
                        'sale_id'    => $sale->id,
                        'product_id' => $produk_id,
                        'harga_beli' => $produk->harga_beli,
                        'harga_jual' => $produk->harga_jual,
                        'qty'        => $qty,
                        'subtotal'   => $subtotal,
                        'laba'       => $laba,
                    ]);

                    $produk->decrement('stok', $qty);
                }

                return $sale->id;
            });

            return response()->json([
                'status'  => true,
                'message' => 'Transaksi berhasil disimpan',
                'sale_id' => $saleId
            ]);
        } catch (\Exception $e) {

            return response()->json([
                'status'  => false,
                'message' => $e->getMessage()
            ], 422);
        }
    }

    public function struk(Sale $sale)
    {
        $sale->load(['details.product', 'user']);

        return view('kasir.struk', compact('sale'));
    }

    public function history(Request $request)
    {
        $title = 'Riwayat Transaksi';

        $user = Auth::user();
        if (!$user) {
            abort(403, 'Unauthorized');
        }

        $query = Sale::with('details.product')
            ->where('user_id', $user->id);

        // 🔥 FILTER TANGGAL
        if ($request->start_date && $request->end_date) {
            $query->whereBetween('tanggal', [
                $request->start_date,
                $request->end_date
            ]);
        }

        $data = $query->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('kasir.riwayat', compact('title', 'user', 'data'));
    }

    public function show($id)
    {
        $data = SaleDetail::where('sale_id', $id)->with('product')->with('sale')->get();
        return response()->json($data);
    }

    public function profil($id)
    {
        $title = 'Profil';

        $user = Auth::user();
        if (!$user || $user->id != $id) {
            abort(403, 'Unauthorized');
        }

        return view('kasir.profil', compact('title', 'user'));
    }
}
