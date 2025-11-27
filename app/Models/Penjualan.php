<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penjualan extends Model
{
    protected $primaryKey = 'no_bon';
    protected $keyType = 'string';
    public $incrementing = false;
    protected $fillable = [
        'no_bon',
        'id_kasir',
        'id_member',
        'tgl',
        'diskon',
        'total',
        'bayar',
        'kembalian'
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'id_kasir');
    }

    public function member()
    {
        return $this->belongsTo(Member::class, 'id_member');
    }

    public function details()
    {
        return $this->hasMany(Detail::class,'no_bon');
    }
}
