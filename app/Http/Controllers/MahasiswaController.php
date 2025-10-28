<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Mahasiswa;

class MahasiswaController extends Controller
{
    // Menampilkan form input
    public function form()
    {
        return view('form');
    }

    // Menyimpan data mahasiswa ke database
    public function simpan(Request $request)
    {
        Mahasiswa::create([
            'nama' => $request->nama,
            'nim' => $request->nim,
            'jurusan' => $request->jurusan
        ]);

        return redirect('/daftar-mahasiswa');
    }

    // Menampilkan daftar mahasiswa
    public function daftar()
    {
        $Mahasiswa = Mahasiswa::all(); // Ambil semua data
        return view('mahasiswa', compact('Mahasiswa')); // kirim ke view
    }
}
