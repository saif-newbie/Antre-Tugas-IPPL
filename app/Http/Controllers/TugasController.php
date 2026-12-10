<?php

namespace App\Http\Controllers;

use App\Support\Prioritas;
use Illuminate\Http\Request;

class TugasController extends Controller
{
    private const ZONA = 'Asia/Makassar';

    public function index()
    {
        if (! session()->has('tugas')) {
            session(['tugas' => $this->contoh()]);
        }
        $daftar = Prioritas::urutkan(session('tugas'), now(self::ZONA)->toDateString());

        return view('tugas', ['daftar' => $daftar]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'matkul' => 'required|string|max:100',
            'nama' => 'required|string|max:100',
            'deadline' => 'required|date_format:Y-m-d',
            'jam' => 'required|integer|between:1,40',
        ], [
            'required' => 'Semua isian wajib diisi.',
            'max' => 'Teks maksimal 100 karakter.',
            'date_format' => 'Tanggal deadline tidak valid.',
            'jam.integer' => 'Perkiraan jam harus angka bulat 1 sampai 40.',
            'jam.between' => 'Perkiraan jam harus angka bulat 1 sampai 40.',
        ]);
        $data['jam'] = (int) $data['jam'];
        session()->push('tugas', $data);

        return redirect('/');
    }

    public function reset()
    {
        session()->forget('tugas');

        return redirect('/');
    }

    private function contoh(): array
    {
        $buat = fn ($matkul, $nama, $hari, $jam) => [
            'matkul' => $matkul, 'nama' => $nama, 'jam' => $jam,
            'deadline' => now(self::ZONA)->addDays($hari)->toDateString(),
        ];

        return [
            $buat('Basis Data', 'Rancangan ERD', 12, 3),
            $buat('Pemrograman Web', 'Proyek aplikasi', 14, 15),
            $buat('Statistika', 'Latihan soal', 1, 2),
            $buat('Jaringan Komputer', 'Laporan praktikum', 5, 4),
            $buat('Bahasa Inggris', 'Esai', -1, 2),
        ];
    }
}
