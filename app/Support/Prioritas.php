<?php

namespace App\Support;

use DateTime;

class Prioritas
{
    const URUTAN = ['Terlambat' => 1, 'Mendesak' => 2, 'Segera' => 3, 'Santai' => 4];

    public static function tentukanPrioritas(int $sisaHari, int $jam): string
    {
        if ($sisaHari < 0) return 'Terlambat';
        if ($sisaHari <= 2) return 'Mendesak';
        if ($sisaHari <= 7 || $jam >= 10) return 'Segera';
        return 'Santai';
    }

    /** Urutkan: label, lalu deadline terdekat, lalu jam terbanyak. */
    public static function urutkan(array $daftar, string $hariIni): array
    {
        foreach ($daftar as &$t) {
            $t['sisa'] = (int) (new DateTime($hariIni))->diff(new DateTime($t['deadline']))->format('%r%a');
            $t['label'] = self::tentukanPrioritas($t['sisa'], $t['jam']);
        }
        unset($t);
        usort($daftar, fn ($a, $b) =>
            [self::URUTAN[$a['label']], $a['sisa'], -$a['jam']] <=> [self::URUTAN[$b['label']], $b['sisa'], -$b['jam']]);
        return $daftar;
    }
}
