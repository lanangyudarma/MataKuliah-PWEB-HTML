<?php

namespace App\Http\Controllers;

use App\Models\Pegawai;
use Illuminate\Http\Request;

class PegawaiController extends Controller
{
    public const POSISI = [
        'Project Manager',
        'Software Engineer',
        'UI/UX Designer',
        'Quality Assurance',
        'Data Analyst',
        'HRD',
    ];

    public function index()
    {
        $pegawais = Pegawai::orderBy('id')->get();
        return view('home', compact('pegawais'));
    }

    public function create()
    {
        return view('tambah', ['posisiList' => self::POSISI]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama'   => 'required|string|max:255',
            'posisi' => 'required|in:' . implode(',', self::POSISI),
            'gaji'   => 'required|integer|min:0',
        ]);

        Pegawai::create($request->only('nama', 'posisi', 'gaji'));

        return redirect()->route('home')->with('success', 'Data berhasil ditambahkan');
    }
}