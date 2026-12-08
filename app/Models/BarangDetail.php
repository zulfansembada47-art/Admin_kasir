<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
#[Fillable("barang_stok_id", "deskripsi", "foto", "barcode", "supplier", "tanggal_kadaluarsa")]
class BarangDetail extends Model
{
    public function Barang_stok()
    {
        return $this->belongsTo(Barang_stok::class);
    }
}
