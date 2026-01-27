<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class barang extends Model
{
    protected $fillable = [
        'kategori_id',
        'nama',
        'barcode',
        'harga_jual',
        'stok'
    ];

    public function kategori()
    {
        return $this->belongsTo(kategori_barang::class, 'kategori_id');
    }

    public function barangmasuks()
    {
        return $this->hasMany(barangmasuk::class, 'barang_id');
    }
}
