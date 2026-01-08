<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tagihan extends Model
{
    protected $table = 'tagihan';
    protected $fillable = ['rombel_id','rincian','jenis_kelamin','nominal','batas_bayar'];

    public function rombel()
    {
        return $this->belongsTo(Rombel::class);
    }

    public function transaksipembayaran()
    {
        return $this->hasMany(TransaksiPembayaran::class);
    }
}
