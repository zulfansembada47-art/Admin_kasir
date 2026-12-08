<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    public function pembayaran()
    {
    return $this->hasOne(Pembayaran::class);
    }
}
