<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
#[Fillable(['no_struk','metode_bayar','nominal_bayar','kembalian','waktu_bayar','transaksi_id'])]
class Pembayaran extends Model
{
    public function transaksi()
    {
        return $this->belongsTo(Transaksi::class);
    }
}
