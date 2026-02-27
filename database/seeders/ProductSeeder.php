<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Supplier;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $supplier = Supplier::first();

        Product::create([
            'kode_barang' => 'SW001',
            'nama' => 'Sandal Swallow',
            'harga_beli' => 18000,
            'harga_jual' => 25000,
            'stok' => 0,
            'supplier_id' => $supplier->id,
        ]);
    }
}
