<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class profil_desa extends Model
{
    use HasFactory;
    protected $table = 'profil_desas';
    protected $fillable = [
        'nama_desa',
        'alamat_desa',
        'nama_kepala_desa',
    ];
}
