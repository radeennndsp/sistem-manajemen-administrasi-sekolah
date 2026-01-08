<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Pengumuman;

class PengumumanTableSeeder extends Seeder
{
    public function run()
    {
        Pengumuman::create([
            'judul' => 'Setting Data Master',
            'isi' => 'Pastikan administrator sudah melakukan setting data master.',
            'users_id' => 1,
        ]);
    }
}
