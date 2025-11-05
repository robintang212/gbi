<?php

namespace App\Http\Controllers;

class HomeController extends Controller
{
    public function index()
    {
        $jadwal = [
            ['hari' => 'Minggu', 'jam' => '09:00 WIB', 'kegiatan' => 'Ibadah Raya'],
            ['hari' => 'Rabu', 'jam' => '19:00 WIB', 'kegiatan' => 'Ibadah Doa'],
            ['hari' => 'Jumat', 'jam' => '19:00 WIB', 'kegiatan' => 'Ibadah Pemuda'],
        ];

        $renungan = [
            'judul' => 'Kasih yang Mengubahkan',
            'teks'  => '“Sebab begitu besar kasih Allah akan dunia ini ...” (Yoh 3:16)',
            'link'  => route('renungan'),
        ];

        return view('home', compact('jadwal', 'renungan'));
    }
}
