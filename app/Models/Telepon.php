<?php

namespace App\Models;

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Telepon extends Model
{
    protected $table = 'telepon';

    public function pengguna()
    {
         return $this->hasOne(Telepon::class, 'pengguna_id');
    }
}