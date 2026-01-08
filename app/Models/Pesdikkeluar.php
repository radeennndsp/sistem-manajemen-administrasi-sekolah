<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pesdikkeluar extends Model
{
    protected $table = 'pesdikkeluar';
    protected $fillable = ['pesdik_id', 'tanggal', 'alasan'];

    public function pesdik()
    {
        return $this->belongsTo(Pesdik::class);
    }
}
