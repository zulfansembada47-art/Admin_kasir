<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable('pelanggan_id', 'kode_member','poin', 'level', 'berlaku_sampai')]
class KartuMember extends Model
{
    public function pelanggan()
    {
     return $this->belongsTo(Pelanggan::class);

    } 
}
