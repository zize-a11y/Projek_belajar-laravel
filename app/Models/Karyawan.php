<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Karyawan extends Model
{
    protected $table = 'karyawans'; // Jika nama tabel sesuai, ini bisa dihilangkan
    protected $fillable = ['nama', 'alamat'];
}
