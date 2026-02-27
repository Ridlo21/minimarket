<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class Suppliers extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        abort_if(!Auth::check(), 403);
        abort_if(Auth::user()->role === 'kasir', 404);

        $title = 'Suppliers';
        $search = $request->search;

        $data = Supplier::where('nama', 'like', "%$search%")->orderBy('id', 'DESC')
            ->paginate(10)
            ->withQueryString();
        return view('suppliers.index', compact('title', 'data', 'user'));
    }

    public function store(Request $request)
    {
        Supplier::create([
            'nama' => strtoupper($request->nama),
            'alamat' => strtoupper($request->alamat),
            'telepon' => $request->telepon,
        ]);

        return response()->json(['status' => 'success', 'message' => 'Data Supplier berhasil ditambahkan.']);
    }

    public function edit($id)
    {
        $data = Supplier::findOrFail($id);
        return response()->json($data);
    }

    public function update(Request $request)
    {
        Supplier::where('id', $request->id)->update([
            'nama' => strtoupper($request->nama),
            'alamat' => strtoupper($request->alamat),
            'telepon' => $request->telepon,
        ]);

        return response()->json(['status' => 'success', 'message' => 'Data Supplier berhasil diubah.']);
    }
}
