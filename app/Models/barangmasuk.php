<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class barangmasuk extends Model
{
    protected $table = 'barang_masuks';

    protected $fillable = [
        'barang_id',
        'supplier_id',
        'jumlah',
        'tanggal_masuk'
    ];

    public function barang()
    {
        return $this->belongsTo(barang::class, 'barang_id');
    }

    public function supplier()
    {
        return $this->belongsTo(supplier::class, 'supplier_id');
    }
}
