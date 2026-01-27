<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class transaksi extends Model
{
    protected $fillable = [
        'total_harga',
        'tanggal'
    ];

    public function details()
    {
        return $this->hasMany(transaksidetail::class, 'transaksi_id');
    }
}
