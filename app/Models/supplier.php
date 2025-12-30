<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class supplier extends Model
{
    use HasFactory;
    protected $table = 'suppliers';
    protected $fillable = [
        'nama_supplier',
        'nama_pemilik',
        'email_supplier',
        'no_hp_supplier',
        'alamat_supplier',
    ];

    public function material()
    {
        return $this->hasMany(material::class, 'id_supplier');
    }

    public function pesanan()
    {
        return $this->hasMany(pesanan::class, 'id_supplier');
    }
}
