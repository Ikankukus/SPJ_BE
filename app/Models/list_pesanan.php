<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class list_pesanan extends Model
{
    use HasFactory;

    protected $table = 'list_pesanans';
    protected $fillable = [
        'pesanan_id',
        'material_id',
        'jumlah_material',
        'total_harga_material',
    ];

    public function pesanan()
    {
        return $this->belongsTo(Pesanan::class);
    }

    public function material()
    {
        return $this->belongsTo(Material::class);
    }
}
