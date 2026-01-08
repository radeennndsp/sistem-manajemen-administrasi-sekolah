<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Disposisi extends Model
{
    protected $fillable = ['tujuan', 'isi', 'sifat', 'batas_waktu', 'catatan', 'users_id', 'suratmasuk_id'];

    public function suratmasuk()
    {
        return $this->belongsTo(Suratmasuk::class);
    }

    public function users()
    {
        return $this->belongsTo(User::class);
    }
}
