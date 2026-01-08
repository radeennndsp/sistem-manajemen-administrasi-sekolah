<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rombel extends Model
{
    protected $table = 'rombel';
    protected $fillable = ['tapel_id','guru_id','kelas','nama_rombel'];

    public function guru()
    {
        return $this->belongsTo(Guru::class);
    }

    public function tapel()
    {
        return $this->belongsTo(Tapel::class);
    }

    public function anggotarombel()
    {
        return $this->hasMany(Anggotarombel::class);
    }
}
