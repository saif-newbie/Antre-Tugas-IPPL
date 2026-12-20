<?php
// Uji jalur eksekusi Prioritas::tentukanPrioritas untuk laporan UAS.
// Skrip ini hanya memanggil fungsi; tidak mengubah kode aplikasi.
// Hasil yang diharapkan diambil dari analysis-uas.md bagian 2 dan 9.

require __DIR__ . '/../vendor/autoload.php';

use App\Support\Prioritas;

$hasil = [
    ['J1', 'N1 -> N2 -> N3 -> N10', -1, 5, 'Terlambat'],
    ['J2', 'N1 -> N2 -> N4 -> N5 -> N10', 1, 5, 'Mendesak'],
    ['J3', 'N1 -> N2 -> N4 -> N6 -> N8 -> N10', 5, 5, 'Segera'],
    ['J4', 'N1 -> N2 -> N4 -> N6 -> N7 -> N8 -> N10', 9, 10, 'Segera'],
    ['J5', 'N1 -> N2 -> N4 -> N6 -> N7 -> N9 -> N10', 9, 5, 'Santai'],
];

// Nilai tepi: hasil diharapkan diturunkan dari spesifikasi analysis-uas.md bagian 2.
// Kolom jalur dikosongkan: jalur diharapkan untuk nilai tepi tidak ditetapkan di analisis.
$tepi = [
    ['T1', '', -1, 5, 'Terlambat'],
    ['T2', '', 0, 5, 'Mendesak'],
    ['T3', '', 2, 5, 'Mendesak'],
    ['T4', '', 3, 5, 'Segera'],
    ['T5', '', 7, 5, 'Segera'],
    ['T6', '', 8, 5, 'Santai'],
    ['T7', '', 8, 9, 'Santai'],
    ['T8', '', 8, 10, 'Segera'],
];

/**
 * Menelusuri jalur menurut kondisi pada kode, dengan masukan yang sama.
 * Ini bukan pengumpulan coverage, hanya penalaran manual yang ditulis sebagai kode.
 */
function jalurMenurutKondisi(int $sisaHari, int $jam): string
{
    if ($sisaHari < 0) return 'N1 -> N2 -> N3 -> N10';

    $jalur = 'N1 -> N2 -> N4';
    if ($sisaHari <= 2) return $jalur . ' -> N5 -> N10';

    $jalur .= ' -> N6';
    if ($sisaHari <= 7) return $jalur . ' -> N8 -> N10';

    $jalur .= ' -> N7';
    if ($jam >= 10) return $jalur . ' -> N8 -> N10';

    return $jalur . ' -> N9 -> N10';
}

function baris(array $k, string $judul): void
{
    if (empty($k)) return;
    $sempit = 4;
    foreach ($k as $r) $sempit = max($sempit, strlen($r[0]));
    $lebarJalur = max(array_map(fn ($r) => strlen($r[1]), $k));

    printf("%-{$sempit}s | %-{$lebarJalur}s | %8s | %4s | %-9s | %-9s | %-5s | %s\n",
        'Kode', 'Urutan simpul seharusnya', 'Masukan', 'jam', 'Harusnya', 'Aktual', 'Status', 'Jalur menurut kondisi kode');
    echo str_repeat('-', $sempit + $lebarJalur + 60) . "\n";

    foreach ($k as $r) {
        [$kode, $harapJalur, $sisaHari, $jam, $harap] = $r;
        $aktual = Prioritas::tentukanPrioritas($sisaHari, $jam);
        $status = $aktual === $harap ? 'LULUS' : 'GAGAL';
        $amati = jalurMenurutKondisi($sisaHari, $jam);
        $tanda = ($harapJalur !== '' && $amati !== $harapJalur) ? ' *' : '';
        printf("%-{$sempit}s | %-{$lebarJalur}s | %8s | %4d | %-9s | %-9s | %-5s | %s%s\n",
            $kode, $harapJalur, "($sisaHari)", $jam, $harap, $aktual, $status, $amati, $tanda);
    }
}

$lulus = 0;
$gagal = 0;
foreach (array_merge($hasil, $tepi) as $r) {
    Prioritas::tentukanPrioritas($r[2], $r[3]) === $r[4] ? $lulus++ : $gagal++;
}

echo "=== Pemeriksaan alat pengamatan cabang ===\n";
echo 'ekstensi pcov   : ' . (extension_loaded('pcov') ? 'ada' : 'TIDAK ADA') . PHP_EOL;
echo 'ekstensi xdebug : ' . (extension_loaded('xdebug') ? 'ada' : 'TIDAK ADA') . PHP_EOL;
echo 'xdebug_start_code_coverage(): ' . (function_exists('xdebug_start_code_coverage') ? 'tersedia' : 'tidak tersedia') . PHP_EOL;
echo 'PHP ' . PHP_VERSION . PHP_EOL . PHP_EOL;

echo "=== Kelima jalur independen (analysis-uas.md bagian 8) ===\n";
baris($hasil, 'jalur');
echo "\n=== Nilai tepi di luar lima jalur ===\n";
baris($tepi, 'tepi');

echo "\n=== Ringkasan ===\n";
echo "Lulus: {$lulus}, Gagal: {$gagal}\n";
echo "Tanda * pada kolom terakhir berarti jalur hasil penalaran tidak sama dengan jalur yang diharapkan.\n";
