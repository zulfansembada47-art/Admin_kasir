<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
#[Fillable('user_id')]

class Pelanggan extends Model
{
    public function kartumember()
    {
     return $this->hasOne(KartuMember::class);
    }
}
