<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pesdikalumni extends Model
{
    protected $table = 'pesdikalumni';
    protected $fillable = ['pesdik_id', 'tanggal', 'keterangan'];

    public function pesdik()
    {
        return $this->belongsTo(Pesdik::class);
    }
}
