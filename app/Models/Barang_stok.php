<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['kode_barang', 'nama_barang', 'kategori', 'satuan', 'harga_beli', 'harga_jual', 'stok', 'min_stok', 'status'])]
class Barang_stok extends Model
{
    protected $table = 'barang_stok';

    public function BarangDetail()
    {
        return $this->hasOne(BarangDetail::class);
    }
}


