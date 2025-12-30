<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class material extends Model
{
    use HasFactory;

    protected $table = 'materials';
    protected $fillable = [
        'nama_material',
        'harga_material',
        'satuan_material',
        'total_material',
        'pesanan_id'
    ];

    public function pesanan()
    {
        return $this->belongsTo(Pesanan::class);
    }

    // 🔢 SUBTOTAL (RUNTIME / TIDAK DISIMPAN)
    protected $appends = ['subtotal'];

    public function getSubtotalAttribute()
    {
        return $this->total_material * $this->harga_material;
    }

}
