<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class pesanan extends Model
{
    use HasFactory;

    protected $table = 'pesanans';
    protected $fillable = [
        'proyek_id',
        'supplier_id',
        'total_harga',
    ];

    public function proyek()
    {
        return $this->belongsTo(Proyek::class);
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    public function materials()
    {
        return $this->hasMany(Material::class);
    }
    // 🔢 GRAND TOTAL RAB (TIDAK DISIMPAN)
    protected $appends = ['grand_total'];

    public function getGrandTotalAttribute()
    {
        return $this->materials->sum(
            fn ($m) => $m->total_material * $m->harga_material
        );
    }
}
