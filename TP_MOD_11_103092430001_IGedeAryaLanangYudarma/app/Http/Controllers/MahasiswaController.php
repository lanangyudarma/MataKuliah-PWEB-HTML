<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    // Menampilkan form
    public function create()
    {
        return view('mahasiswa.form');
    }

    // Memvalidasi dan menyimpan input
    public function store(Request $request)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:100',
            'nim'  => 'required|digits_between:8,15',
        ]);

        Mahasiswa::simpan($request, $data);

        return redirect()->route('mahasiswa.show');
    }

    // Menampilkan data dari session
    public function show(Request $request)
    {
        return view('mahasiswa.tampil', [
            'mahasiswa' => Mahasiswa::ambil($request),
        ]);
    }
}