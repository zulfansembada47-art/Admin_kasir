<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pelanggan extends Model
{
    public function kartumember()
    {
     return $this->hasOne(KartuMember::class);
    }
}
