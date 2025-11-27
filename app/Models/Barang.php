<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    protected $primaryKey = 'kd_barang';
    protected $keyType = 'string';
    public $incrementing = false;
    protected $fillable = [
        'kd_barang',
        'nama_barang',
        'harga_barang',
        'satuan',
        'stok',
        'photo'
    ];

    public function details()
    {
        return $this->hasMany(Detail::class, 'kd_barang');
    }
}
