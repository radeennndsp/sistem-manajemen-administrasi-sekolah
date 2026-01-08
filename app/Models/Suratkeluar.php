<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Suratkeluar extends Model
{
    protected $table = 'suratkeluar';
    protected $fillable = ['klasifikasi_id', 'no_surat', 'tujuan_surat', 'isi', 'tgl_surat', 'tgl_catat', 'filekeluar', 'keterangan', 'users_id'];

    public function users()
    {
        return $this->belongsTo(User::class);
    }

    public function klasifikasi()
    {
        return $this->belongsTo(Klasifikasi::class);
    }
}
