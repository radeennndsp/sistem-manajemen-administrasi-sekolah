<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Klasifikasi extends Model
{
    protected $table = 'klasifikasi';
    protected $fillable = ['nama', 'kode', 'uraian'];

    public function suratmasuk()
    {
        return $this->hasMany(Suratmasuk::class);
    }

    public function suratkeluar()
    {
        return $this->hasMany(Suratkeluar::class);
    }
}
