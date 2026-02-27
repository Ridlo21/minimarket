<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleDetail;
use App\Models\Supplier;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Request;
use Yajra\DataTables\Facades\DataTables;

class Admin extends Controller
{
    public function index()
    {
        $user = Auth::user();
        abort_if(!Auth::check(), 403);
        abort_if(Auth::user()->role === 'kasir', 404);

        // Hari ini
        $todaySales = Sale::whereDate('tanggal', now())->sum('total');
        $yesterdaySales = Sale::whereDate('tanggal', now()->subDay())->sum('total');

        $dailyPercent = $yesterdaySales > 0
            ? (($todaySales - $yesterdaySales) / $yesterdaySales) * 100
            : 100;

        // Bulanan
        $monthlySales = Sale::whereMonth('tanggal', now()->month)
            ->whereYear('tanggal', now()->year)
            ->sum('total');

        $lastMonthSales = Sale::whereMonth('tanggal', now()->subMonth()->month)
            ->whereYear('tanggal', now()->subMonth()->year)
            ->sum('total');

        $monthlyPercent = $lastMonthSales > 0
            ? (($monthlySales - $lastMonthSales) / $lastMonthSales) * 100
            : 100;

        // Total
        $totalRevenue   = Sale::sum('total');
        $totalTransaksi = Sale::count();
        $dealWon        = Sale::count();

        $title = 'Dashboard';
        return view('admin.dashboard', compact('title', 'user', 'todaySales', 'yesterdaySales', 'dailyPercent', 'monthlySales', 'lastMonthSales', 'monthlyPercent', 'totalRevenue', 'totalTransaksi', 'dealWon'));
    }

    public function stok_data()
    {
        $query = Product::whereColumn('stok', '<=', 'stok_minimum')
            ->orderBy('stok', 'ASC');

        return DataTables::of($query)
            ->addIndexColumn()
            ->editColumn('stok', function ($row) {
                return '<span class="badge bg-danger">' . $row->stok . '</span>';
            })
            ->rawColumns(['stok'])
            ->make(true);
    }

    public function produkTerlaris(Request $request)
    {
        $user = Auth::user();
        abort_if(!Auth::check(), 403);
        abort_if(Auth::user()->role === 'kasir', 404);
        $tgl_awal  = $request->tgl_awal ?? now()->startOfMonth()->toDateString();
        $tgl_akhir = $request->tgl_akhir ?? now()->toDateString();

        $data = \App\Models\SaleDetail::select(
            'product_id',
            DB::raw('SUM(qty) as total_qty'),
            DB::raw('SUM(subtotal) as total_omzet')
        )
            ->whereHas('sale', function ($q) use ($tgl_awal, $tgl_akhir) {
                $q->whereBetween('tanggal', [$tgl_awal, $tgl_akhir]);
            })
            ->with('product')
            ->groupBy('product_id')
            ->orderByDesc('total_qty')
            ->get();

        $title = 'Produk Terlaris';
        return view('admin.produkTerlaris', compact('title', 'user', 'data'));
    }

    public function jumlahTransaksi(Request $request)
    {
        $user = Auth::user();
        abort_if(!Auth::check(), 403);
        abort_if(Auth::user()->role === 'kasir', 404);

        $tgl_awal  = $request->tgl_awal ?? now()->startOfMonth()->toDateString();
        $tgl_akhir = $request->tgl_akhir ?? now()->toDateString();

        $data = \App\Models\Sale::select(
            'tanggal',
            DB::raw('COUNT(id) as jumlah_transaksi')
        )
            ->whereBetween('tanggal', [$tgl_awal, $tgl_akhir])
            ->groupBy('tanggal')
            ->orderBy('tanggal', 'desc')
            ->paginate(10)
            ->withQueryString();

        $totalTransaksi = \App\Models\Sale::whereBetween('tanggal', [$tgl_awal, $tgl_akhir])
            ->count();

        $title = 'Jumlah Transaksi';
        return view('admin.jumlahTransaksi', compact('title', 'user', 'data', 'totalTransaksi'));
    }

    public function omzet(Request $request)
    {
        $user = Auth::user();
        abort_if(!Auth::check(), 403);
        abort_if(Auth::user()->role === 'kasir', 404);
        $title = 'Omzet';

        $tgl_awal  = $request->tgl_awal ?? now()->startOfMonth()->toDateString();
        $tgl_akhir = $request->tgl_akhir ?? now()->toDateString();

        // Rekap per hari
        $data = \App\Models\Sale::select(
            'tanggal',
            DB::raw('COUNT(id) as jumlah_transaksi'),
            DB::raw('SUM(total) as omzet')
        )
            ->whereBetween('tanggal', [$tgl_awal, $tgl_akhir])
            ->groupBy('tanggal')
            ->orderBy('tanggal', 'desc')
            ->paginate(10)
            ->withQueryString();

        // Total keseluruhan
        $totalTransaksi = \App\Models\Sale::whereBetween('tanggal', [$tgl_awal, $tgl_akhir])
            ->count();

        $totalOmzet = \App\Models\Sale::whereBetween('tanggal', [$tgl_awal, $tgl_akhir])
            ->sum('total');

        // Total laba dari sale_details
        $totalLaba = \App\Models\SaleDetail::whereHas('sale', function ($q) use ($tgl_awal, $tgl_akhir) {
            $q->whereBetween('tanggal', [$tgl_awal, $tgl_akhir]);
        })
            ->sum('laba');

        $rataRata = $totalTransaksi > 0 ? $totalOmzet / $totalTransaksi : 0;

        return view('admin.omzet', compact('user', 'title', 'data', 'totalOmzet', 'totalTransaksi', 'rataRata', 'totalLaba'));
    }

    public function detailPenjualan(Request $request)
    {
        $user = Auth::user();
        abort_if(!Auth::check(), 403);
        abort_if(Auth::user()->role === 'kasir', 404);
        $title = 'Omzet';

        $tgl_awal  = $request->tgl_awal ?? now()->startOfMonth()->toDateString();
        $tgl_akhir = $request->tgl_akhir ?? now()->toDateString();

        $data = \App\Models\SaleDetail::with(['product', 'sale.user'])
            ->whereHas('sale', function ($q) use ($tgl_awal, $tgl_akhir) {
                $q->whereBetween('tanggal', [$tgl_awal, $tgl_akhir]);
            })
            ->orderByDesc('id')
            ->get();

        $totalIncome = $data->sum('subtotal');
        $totalLaba   = $data->sum('laba');

        return view('admin.detailPenjualan', compact('user', 'title', 'data', 'totalIncome', 'totalLaba', 'tgl_awal', 'tgl_akhir'));
    }

    public function produkTidakLaku(Request $request)
    {
        $user = Auth::user();
        abort_if(!Auth::check(), 403);
        abort_if(Auth::user()->role === 'kasir', 404);
        $title = 'Produk Tidak Laku';

        $tgl_awal  = $request->tgl_awal ?? now()->startOfMonth()->toDateString();
        $tgl_akhir = $request->tgl_akhir ?? now()->toDateString();

        $data = \App\Models\Product::whereDoesntHave('saleDetails', function ($q) use ($tgl_awal, $tgl_akhir) {
            $q->whereHas('sale', function ($query) use ($tgl_awal, $tgl_akhir) {
                $query->whereBetween('tanggal', [$tgl_awal, $tgl_akhir]);
            });
        })->get();


        return view('admin.produkTidakLaku', compact('user', 'title', 'data'));
    }
}
