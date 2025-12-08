<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class kategori_barang extends Model
{
    protected $fillable = ['nama'];

    public function barangs()
    {
        return $this->hasMany(barang::class, 'kategori_id');
    }
}
