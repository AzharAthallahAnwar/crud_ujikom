<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Detail extends Model
{
    protected $primaryKey = 'kd_detail';
    protected $keyType = 'string';
    public $incrementing = false;
    protected $fillable = [
        'kd_detail',
        'no_bon',
        'kd_barang',
        'harga',
        'jumlah'
    ];

    public function penjualan()
    {
        return $this->belongsTo(Penjualan::class, 'no_bon');
    }

    public function barang()
    {
        return $this->belongsTo(Barang::class, 'kd_barang');
    }
}
