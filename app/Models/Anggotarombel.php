<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Anggotarombel extends Model
{
    protected $table = 'anggotarombel';
    protected $fillable = ['pesdik_id','rombel_id'];

    public function pesdik()
    {
        return $this->belongsTo(Pesdik::class);
    }

    public function rombel()
    {
        return $this->belongsTo(Rombel::class);
    }
}
