<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class proyek extends Model
{
    use HasFactory;

    protected $table = 'proyeks';
    protected $fillable = [
        'jenis_proyek',
        'nama_proyek',
        'lokasi_proyek',
        'pelaksana_proyek',
        'anggaran_proyek',
        'tgl_mulai_proyek',
        'tgl_selesai_proyek'
    ];

    public function pesanan()
    {
        return $this->hasMany(Pesanan::class);
    }
}
