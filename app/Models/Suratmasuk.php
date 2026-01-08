<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Suratmasuk extends Model
{
    protected $table = 'suratmasuk';
    protected $fillable = ['klasifikasi_id', 'users_id', 'no_surat', 'asal_surat', 'isi', 'tgl_surat', 'tgl_terima', 'filemasuk', 'keterangan'];

    public function users()
    {
        return $this->belongsTo(User::class);
    }

    public function klasifikasi()
    {
        return $this->belongsTo(Klasifikasi::class);
    }

    public function disposisis()
    {
        return $this->hasMany(Disposisi::class);
    }
}
