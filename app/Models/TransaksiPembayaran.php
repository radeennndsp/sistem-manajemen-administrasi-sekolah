<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransaksiPembayaran extends Model
{
    protected $table = 'transaksipembayaran';
    protected $fillable = ['tagihan_id', 'users_id', 'pesdik_id', 'rombel_id', 'jumlah_bayar'];

    public function tagihan()
    {
        return $this->belongsTo(Tagihan::class);
    }

    public function users()
    {
        return $this->belongsTo(User::class);
    }

    public function pesdik()
    {
        return $this->belongsTo(Pesdik::class);
    }

    public function rombel()
    {
        return $this->belongsTo(Rombel::class);
    }
}
