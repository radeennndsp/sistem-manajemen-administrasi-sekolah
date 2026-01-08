<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tarik extends Model
{
    protected $table = 'tarik';
    protected $fillable = ['pesdik_id', 'rombel_id', 'tanggal', 'jumlah', 'keterangan', 'users_id'];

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
