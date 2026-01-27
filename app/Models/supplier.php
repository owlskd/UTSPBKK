<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class supplier extends Model
{
    protected $fillable = [
        'nama',
        'alamat',
        'telepon'
    ];

    public function barangmasuks()
    {
        return $this->hasMany(barangmasuk::class, 'supplier_id');
    }
}
