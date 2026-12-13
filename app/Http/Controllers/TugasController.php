<?php

namespace App\Http\Controllers;

use App\Support\Prioritas;
use Illuminate\Http\Request;

class TugasController extends Controller
{
    private const ZONA = 'Asia/Makassar';

    public function index()
    {
        $semua = $this->daftarTugas();
        $hariIni = now(self::ZONA)->toDateString();

        $antrean = Prioritas::urutkan(
            array_values(array_filter($semua, fn ($t) => ! $t['selesai'])),
            $hariIni
        );
        $selesai = Prioritas::urutkan(
            array_values(array_filter($semua, fn ($t) => $t['selesai'])),
            $hariIni
        );

        return view('tugas', [
            'antrean' => $antrean,
            'selesai' => $selesai,
            'jumlahSelesai' => count($selesai),
            'jumlahSemua' => count($semua),
        ]);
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

        $daftar = $this->daftarTugas();
        $data['id'] = $this->idBaru($daftar);
        $data['selesai'] = false;
        $data['langkah'] = [];
        $daftar[] = $data;
        $this->simpan($daftar);

        return redirect('/');
    }

    public function selesai(int $id)
    {
        return $this->ubahStatus($id, true);
    }

    public function batal(int $id)
    {
        return $this->ubahStatus($id, false);
    }

    public function tambahLangkah(Request $request, int $id)
    {
        $daftar = $this->daftarTugas();
        $posisi = $this->posisi($daftar, $id);

        if ($posisi === null) {
            return redirect('/');
        }

        $data = $request->validate([
            'langkah' => 'required|string|max:100',
        ], [
            'langkah.required' => 'Teks langkah wajib diisi.',
            'langkah.max' => 'Teks maksimal 100 karakter.',
        ]);

        $daftar[$posisi]['langkah'][] = ['teks' => $data['langkah'], 'selesai' => false];
        $this->simpan($daftar);

        return redirect('/');
    }

    public function centang(int $id, int $n)
    {
        $daftar = $this->daftarTugas();
        $posisi = $this->posisi($daftar, $id);

        if ($posisi === null || ! isset($daftar[$posisi]['langkah'][$n - 1])) {
            return redirect('/');
        }

        $daftar[$posisi]['langkah'][$n - 1]['selesai'] = ! $daftar[$posisi]['langkah'][$n - 1]['selesai'];
        $this->simpan($daftar);

        return redirect('/');
    }

    public function reset()
    {
        session()->forget('tugas');

        return redirect('/');
    }

    private function ubahStatus(int $id, bool $selesai)
    {
        $daftar = $this->daftarTugas();
        $posisi = $this->posisi($daftar, $id);

        if ($posisi === null) {
            return redirect('/');
        }

        $daftar[$posisi]['selesai'] = $selesai;
        $this->simpan($daftar);

        return redirect('/');
    }

    /** Ambil daftar tugas dari sesi; sesi lama tanpa id direset ke data contoh. */
    private function daftarTugas(): array
    {
        $daftar = session('tugas');

        if (! is_array($daftar)) {
            $daftar = $this->contoh();
            $this->simpan($daftar);

            return $daftar;
        }

        foreach ($daftar as $t) {
            if (! is_array($t) || ! isset($t['id'])) {
                $daftar = $this->contoh();
                $this->simpan($daftar);

                return $daftar;
            }
        }

        foreach ($daftar as $i => $t) {
            if (! isset($t['selesai'])) {
                $daftar[$i]['selesai'] = false;
            }
            if (! isset($t['langkah']) || ! is_array($t['langkah'])) {
                $daftar[$i]['langkah'] = [];
            }
        }

        return $daftar;
    }

    private function simpan(array $daftar): void
    {
        session(['tugas' => $daftar]);
    }

    private function posisi(array $daftar, int $id): ?int
    {
        foreach ($daftar as $i => $t) {
            if ((int) $t['id'] === $id) {
                return $i;
            }
        }

        return null;
    }

    private function idBaru(array $daftar): int
    {
        $maks = 0;
        foreach ($daftar as $t) {
            $maks = max($maks, (int) $t['id']);
        }

        return $maks + 1;
    }

    private function contoh(): array
    {
        $buat = fn ($id, $matkul, $nama, $hari, $jam, $langkah) => [
            'id' => $id, 'matkul' => $matkul, 'nama' => $nama, 'jam' => $jam,
            'deadline' => now(self::ZONA)->addDays($hari)->toDateString(),
            'selesai' => false,
            'langkah' => array_map(
                fn ($teks, $selesai) => ['teks' => $teks, 'selesai' => $selesai],
                array_keys($langkah),
                array_values($langkah)
            ),
        ];

        return [
            $buat(1, 'Basis Data', 'Rancangan ERD', 12, 3, [
                'Kumpulkan daftar entitas' => true,
                'Gambar relasi antar tabel' => false,
                'Periksa kardinalitas' => false,
            ]),
            $buat(2, 'Pemrograman Web', 'Proyek aplikasi', 14, 15, [
                'Tentukan fitur utama' => true,
                'Buat halaman daftar' => true,
                'Uji alur tambah data' => false,
            ]),
            $buat(3, 'Statistika', 'Latihan soal', 1, 2, [
                'Kerjakan soal 1-5' => false,
            ]),
            $buat(4, 'Jaringan Komputer', 'Laporan praktikum', 5, 4, [
                'Susun tabel pengamatan' => true,
                'Tulis analisis' => false,
            ]),
            $buat(5, 'Bahasa Inggris', 'Esai', -1, 2, []),
        ];
    }
}
