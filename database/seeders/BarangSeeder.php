<?php

namespace Database\Seeders;

use App\Models\Barang_stok;
use Illuminate\Database\Seeder;

class BarangSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $barangList = [
            // Kopi
            ['kode_barang' => 'KPI-001', 'nama_barang' => 'Espresso Single', 'kategori' => 'Kopi', 'satuan' => 'cup', 'harga_beli' => 7000, 'harga_jual' => 15000, 'stok' => 45, 'min_stok' => 10, 'status' => 'tersedia'],
            ['kode_barang' => 'KPI-002', 'nama_barang' => 'Americano Hot', 'kategori' => 'Kopi', 'satuan' => 'cup', 'harga_beli' => 8000, 'harga_jual' => 18000, 'stok' => 40, 'min_stok' => 10, 'status' => 'tersedia'],
            ['kode_barang' => 'KPI-003', 'nama_barang' => 'Iced Americano', 'kategori' => 'Kopi', 'satuan' => 'cup', 'harga_beli' => 8500, 'harga_jual' => 20000, 'stok' => 50, 'min_stok' => 10, 'status' => 'tersedia'],
            ['kode_barang' => 'KPI-004', 'nama_barang' => 'Caffe Latte', 'kategori' => 'Kopi', 'satuan' => 'cup', 'harga_beli' => 11000, 'harga_jual' => 24000, 'stok' => 38, 'min_stok' => 10, 'status' => 'tersedia'],
            ['kode_barang' => 'KPI-005', 'nama_barang' => 'Cappuccino', 'kategori' => 'Kopi', 'satuan' => 'cup', 'harga_beli' => 11000, 'harga_jual' => 24000, 'stok' => 32, 'min_stok' => 10, 'status' => 'tersedia'],
            ['kode_barang' => 'KPI-006', 'nama_barang' => 'Caramel Macchiato', 'kategori' => 'Kopi', 'satuan' => 'cup', 'harga_beli' => 13000, 'harga_jual' => 28000, 'stok' => 28, 'min_stok' => 8, 'status' => 'tersedia'],
            ['kode_barang' => 'KPI-007', 'nama_barang' => 'Kopi Susu Gula Aren', 'kategori' => 'Kopi', 'satuan' => 'cup', 'harga_beli' => 10000, 'harga_jual' => 22000, 'stok' => 60, 'min_stok' => 15, 'status' => 'tersedia'],
            ['kode_barang' => 'KPI-008', 'nama_barang' => 'V60 Arabika Gayo', 'kategori' => 'Kopi', 'satuan' => 'cup', 'harga_beli' => 12000, 'harga_jual' => 26000, 'stok' => 20, 'min_stok' => 5, 'status' => 'tersedia'],
            ['kode_barang' => 'KPI-009', 'nama_barang' => 'Cold Brew Original', 'kategori' => 'Kopi', 'satuan' => 'botol', 'harga_beli' => 11500, 'harga_jual' => 25000, 'stok' => 18, 'min_stok' => 6, 'status' => 'tersedia'],
            ['kode_barang' => 'KPI-010', 'nama_barang' => 'Mocha Latte', 'kategori' => 'Kopi', 'satuan' => 'cup', 'harga_beli' => 12500, 'harga_jual' => 27000, 'stok' => 24, 'min_stok' => 8, 'status' => 'tersedia'],

            // Makanan
            ['kode_barang' => 'MKN-001', 'nama_barang' => 'Butter Croissant', 'kategori' => 'Makanan', 'satuan' => 'pcs', 'harga_beli' => 10000, 'harga_jual' => 22000, 'stok' => 25, 'min_stok' => 5, 'status' => 'tersedia'],
            ['kode_barang' => 'MKN-002', 'nama_barang' => 'Pain au Chocolat', 'kategori' => 'Makanan', 'satuan' => 'pcs', 'harga_beli' => 11500, 'harga_jual' => 25000, 'stok' => 18, 'min_stok' => 5, 'status' => 'tersedia'],
            ['kode_barang' => 'MKN-003', 'nama_barang' => 'Roti Bakar Cokelat Keju', 'kategori' => 'Makanan', 'satuan' => 'porsi', 'harga_beli' => 9500, 'harga_jual' => 20000, 'stok' => 30, 'min_stok' => 8, 'status' => 'tersedia'],
            ['kode_barang' => 'MKN-004', 'nama_barang' => 'Club Sandwich', 'kategori' => 'Makanan', 'satuan' => 'porsi', 'harga_beli' => 16000, 'harga_jual' => 32000, 'stok' => 15, 'min_stok' => 5, 'status' => 'tersedia'],
            ['kode_barang' => 'MKN-005', 'nama_barang' => 'French Fries', 'kategori' => 'Makanan', 'satuan' => 'porsi', 'harga_beli' => 8000, 'harga_jual' => 18000, 'stok' => 35, 'min_stok' => 10, 'status' => 'tersedia'],
            ['kode_barang' => 'MKN-006', 'nama_barang' => 'Nasi Goreng Spesial', 'kategori' => 'Makanan', 'satuan' => 'porsi', 'harga_beli' => 15000, 'harga_jual' => 30000, 'stok' => 20, 'min_stok' => 5, 'status' => 'tersedia'],
            ['kode_barang' => 'MKN-007', 'nama_barang' => 'Spaghetti Carbonara', 'kategori' => 'Makanan', 'satuan' => 'porsi', 'harga_beli' => 17000, 'harga_jual' => 35000, 'stok' => 16, 'min_stok' => 5, 'status' => 'tersedia'],
            ['kode_barang' => 'MKN-008', 'nama_barang' => 'Chicken Rice Bowl', 'kategori' => 'Makanan', 'satuan' => 'porsi', 'harga_beli' => 15500, 'harga_jual' => 32000, 'stok' => 22, 'min_stok' => 6, 'status' => 'tersedia'],
            ['kode_barang' => 'MKN-009', 'nama_barang' => 'Banana Bread Slice', 'kategori' => 'Makanan', 'satuan' => 'pcs', 'harga_beli' => 8500, 'harga_jual' => 19000, 'stok' => 14, 'min_stok' => 5, 'status' => 'tersedia'],
            ['kode_barang' => 'MKN-010', 'nama_barang' => 'Burnt Cheesecake', 'kategori' => 'Makanan', 'satuan' => 'slice', 'harga_beli' => 16000, 'harga_jual' => 34000, 'stok' => 12, 'min_stok' => 4, 'status' => 'tersedia'],
        ];

        foreach ($barangList as $barang) {
            Barang_stok::updateOrCreate(
                ['kode_barang' => $barang['kode_barang']],
                $barang
            );
        }
    }
}
