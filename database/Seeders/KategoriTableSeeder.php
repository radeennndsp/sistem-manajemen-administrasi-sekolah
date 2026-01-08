<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Kategori;

class KategoriTableSeeder extends Seeder
{
    public function run()
    {
        Kategori::create([
            'jenis_kategori' => '1',
            'nama_kategori' => 'Pembayaran Siswa',
        ]);
    }
}
