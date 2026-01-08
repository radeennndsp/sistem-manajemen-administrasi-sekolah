<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Instansi;

class InstansiTableSeeder extends Seeder
{
    public function run()
    {
        Instansi::create([
            'nama' => 'Nama Sekolah',
            'alamat' => 'Alamat Sekolah',
            'pimpinan' => 'Nama Kepala Sekolah',
            'email' => 'emailsekolah@gmail.com',
            'file' => 'logo.png',
        ]);
    }
}
