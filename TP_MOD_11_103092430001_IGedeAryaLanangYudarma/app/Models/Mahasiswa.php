<?php

namespace App\Models;

use Illuminate\Http\Request;

class Mahasiswa
{
    // Menyimpan data ke session
    public static function simpan(Request $request, array $data): void
    {
        $request->session()->put('mahasiswa', $data);
    }

    // Mengambil data dari session
    public static function ambil(Request $request): ?array
    {
        return $request->session()->get('mahasiswa');
    }
}