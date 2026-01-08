<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Login;
use App\Models\Pesdik;
use App\Models\Tendik;
use App\Models\Pengumuman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(User $pengguna)
    {

        $data_login = Login::orderByRaw('created_at DESC')->limit(25)->get();
        $data_admin = User::where('role', "admin")->get();
        $data_petugas = Tendik::all();
        $data_pengumuman = Pengumuman::orderByRaw('created_at DESC')->limit(5)->get();
        return view('dashboard', compact('data_admin', 'data_login', 'data_pengumuman', 'data_petugas'));
    }

    public function siswadashboard(User $pengguna, $id)
    {
        $pesdik = Pesdik::where('id', $id)->get();
        $id_pesdik_login = $pesdik->first();

        $data_login = Login::orderByRaw('created_at DESC')->limit(20)->get();
        $data_admin = User::where('role', "admin")->get();
        $data_petugas = Tendik::all();
        $data_pengumuman = Pengumuman::orderByRaw('created_at DESC')->limit(5)->get();
        return view('dashboard', compact('data_admin', 'data_login', 'data_pengumuman', 'data_petugas', 'id_pesdik_login'));
    }
}
