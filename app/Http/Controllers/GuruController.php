<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;

class GuruController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $data_guru = Guru::orderByRaw('nama ASC')->get();
        return response()->view('guru.index', ['data_guru' => $data_guru]);
    }

    //function untuk tambah
    public function tambah(Request $request)
    {
        $request->validate([
            'nama' => 'min:5',
            'tempat_lahir' => 'min:5',
            'alamat' => 'min:10',
            'no_hp' => 'unique:guru|min:12|max:13',
            'email' => 'required|unique:guru|email',
        ]);

        //Menambah data ke table guru
        $guru = new Guru();
        $guru->nama   = $request->input('nama');
        $guru->jenis_kelamin   = $request->input('jk');
        $guru->tempat_lahir   = $request->input('tempatlahir');
        $guru->tanggal_lahir   = $request->input('tgllahir');
        $guru->alamat = $request->input('alamat');
        $guru->no_hp = $request->input('no_hp');
        $guru->email = $request->input('email');
        $guru->save();

        // //Menambah acount user dengan role guru
        // $role="Guru";
        // $pengguna = User::create([
        //     'name' => $request->input('nama'),
        //     'email' => $request->input('email'),
        //     'password' => Hash::make($request->input('no_hp')),
        //     'role' => $role,
        // ]);
        session()->flash('sukses', "Data Guru Berhasil Ditambahkan");
        return response()->make('', 302)->header('Location', url('/guru/index'));
    }
    //function untuk masuk ke view edit
    public function edit($id_guru)
    {
        $guru = Guru::find($id_guru);
        return response()->view('guru/edit', ['guru' => $guru]);
    }
    public function update(Request $request, $id_guru)
    {
        $request->validate([
            'nama' => 'min:5',
            'tempat_lahir' => 'min:5',
            'alamat' => 'min:10',
            'no_hp' => 'min:12|max:13',
            'email' => 'email',
        ]);
        $guru = Guru::find($id_guru);
        $guru->update($request->all());
        $guru->save();
        session()->flash('sukses', 'Data Guru Berhasil Diedit');
        return response()->make('', 302)->header('Location', url('guru/index'));
    }

    //function untuk hapus
    public function delete($id)
    {
        try {
            $guru = Guru::find($id);
            $guru->delete();
            session()->flash('sukses', 'Data Guru Berhasil Dihapus');
            return response()->make('', 302)->header('Location', url('guru/index'));
        } catch (\Illuminate\Database\QueryException $ex) {
            session()->flash('warning', 'Maaf data  tidak dapat dihapus, masih terdapat data pada tabel lain yang terpaut dengan data ini !');
            return response()->make('', 302)->header('Location', url()->previous());
        }
    }
}
