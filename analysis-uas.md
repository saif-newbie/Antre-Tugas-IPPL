# Analisis Alur Kontrol — `Prioritas::tentukanPrioritas`

Dokumen ini disusun dari kode yang ada di repositori. Tidak ada kode yang diubah
dan tidak ada pengujian yang dijalankan. Hasil aktual pada tabel kasus uji
sengaja dikosongkan.

## 1. Identitas fungsi

| Butir | Isi |
|---|---|
| Nama lengkap | `App\Support\Prioritas::tentukanPrioritas` (metode statis) |
| Berkas | `app/Support/Prioritas.php` |
| Baris | 11 sampai 17 |
| Parameter | `int $sisaHari`, `int $jam` (keduanya wajib, bertipe `int`) |
| Nilai kembali | `string`, salah satu dari `'Terlambat'`, `'Mendesak'`, `'Segera'`, `'Santai'` |
| Pemanggil di kode | `Prioritas::urutkan()` baris 24 (dipakai juga secara tidak langsung oleh daftar tugas) |

## 2. Perilaku yang seharusnya

Spesifikasi ini ditulis sebelum membahas jalur. Hasil yang diharapkan pada
bagian 9 diambil dari sini, bukan dari keluaran program.

Masukan: `sisaHari` = jumlah hari menuju tenggat (boleh negatif bila sudah
lewat), `jam` = perkiraan jam kerja. Keluaran: satu label prioritas.

Aturan diperiksa berurutan. Aturan pertama yang cocok dipakai, aturan
berikutnya tidak diperiksa.

| Urutan | Label | Syarat |
|---|---|---|
| 1 | `Terlambat` | `sisaHari < 0` |
| 2 | `Mendesak` | `sisaHari <= 2` |
| 3 | `Segera` | `sisaHari <= 7` ATAU `jam >= 10` |
| 4 | `Santai` | selain ketiga syarat di atas (yaitu `sisaHari >= 8` dan `jam <= 9`) |

Akibat urutan itu:

- Tugas yang sudah lewat selalu `Terlambat`, berapa pun nilai `jam`.
- `sisaHari` 0, 1, atau 2 selalu `Mendesak`.
- `sisaHari` 3 sampai 7 selalu `Segera`, berapa pun nilai `jam`.
- `sisaHari` 8 atau lebih: `Segera` bila `jam >= 10`, selain itu `Santai`.

Batasan masukan: kode tidak memeriksa batas `jam`. Menurut `TugasController`,
`jam` yang tersimpan sudah divalidasi pada rentang 1 sampai 40. Fungsi ini
sendiri tidak menjaga nilai di luar rentang itu.

## 3. Kode fungsi dengan nomor baris

```php
11    public static function tentukanPrioritas(int $sisaHari, int $jam): string
12    {
13        if ($sisaHari < 0) return 'Terlambat';
14        if ($sisaHari <= 2) return 'Mendesak';
15        if ($sisaHari <= 7 || $jam >= 10) return 'Segera';
16        return 'Santai';
17    }
```

Pemetaan nomor baris ke simpul CFG:

| Baris | Simpul |
|---|---|
| 11 | N1 (masuk fungsi, parameter diterima) |
| 12 | tidak dibuat simpul sendiri, hanya pembuka blok |
| 13 | N2 (keputusan), N3 (pernyataan `return 'Terlambat'`) |
| 14 | N4 (keputusan), N5 (pernyataan `return 'Mendesak'`) |
| 15 | N6 dan N7 (dua predikat), N8 (pernyataan `return 'Segera'`) |
| 16 | N9 (pernyataan `return 'Santai'`) |
| 17 | N10 (keluar fungsi) |

## 4. Tabel simpul

Kondisi majemuk pada baris 15 (`||`) **dipecah menjadi dua simpul predikat
terpisah**, yaitu N6 (`sisaHari <= 7`) dan N7 (`jam >= 10`). Pemecahan ini
mengikuti sifat PHP: operator `||` berhenti menilai (short-circuit) saat
operan kiri sudah benar, jadi N7 hanya dinilai bila N6 bernilai salah.

| Simpul | Isi | Baris | Bentuk |
|---|---|---|---|
| N1 | mulai; terima `sisaHari`, `jam` | 11 | kotak (mulai) |
| N2 | `sisaHari < 0` | 13 | belah ketupat (keputusan) |
| N3 | `return 'Terlambat'` | 13 | kotak (pernyataan) |
| N4 | `sisaHari <= 2` | 14 | belah ketupat (keputusan) |
| N5 | `return 'Mendesak'` | 14 | kotak (pernyataan) |
| N6 | `sisaHari <= 7` (predikat pertama) | 15 | belah ketupat (keputusan) |
| N7 | `jam >= 10` (predikat kedua) | 15 | belah ketupat (keputusan) |
| N8 | `return 'Segera'` | 15 | kotak (pernyataan) |
| N9 | `return 'Santai'` | 16 | kotak (pernyataan) |
| N10 | keluar fungsi | 17 | kotak (keluar) |

Jumlah simpul N = 10.

## 5. Tabel sisi

| No | Dari | Ke | Label |
|---|---|---|---|
| 1 | N1 | N2 | tanpa label |
| 2 | N2 | N3 | BENAR |
| 3 | N2 | N4 | SALAH |
| 4 | N3 | N10 | tanpa label |
| 5 | N4 | N5 | BENAR |
| 6 | N4 | N6 | SALAH |
| 7 | N5 | N10 | tanpa label |
| 8 | N6 | N8 | BENAR |
| 9 | N6 | N7 | SALAH |
| 10 | N7 | N8 | BENAR |
| 11 | N7 | N9 | SALAH |
| 12 | N8 | N10 | tanpa label |
| 13 | N9 | N10 | tanpa label |

Jumlah sisi E = 13.

## 6. Gambar CFG

Gambar ada di `cfg.svg` (sumber) dan `cfg.png` (siap dipakai di laporan).
Bentuk simpul: kotak hijau = mulai dan keluar, kotak biru = pernyataan, belah
ketupat kuning = keputusan. Sisi BENAR berwarna hijau, sisi SALAH berwarna
merah. Label simpul sama dengan tabel pada bagian 4.

Gambar sudah diperiksa dengan cara dilihat langsung: tidak ada teks yang
terpotong dan tidak ada panah yang menimpa simpul.

## 7. Kompleksitas siklomatik

**Cara 1: V(G) = E − N + 2**

```
E = 13 sisi
N = 10 simpul
V(G) = 13 − 10 + 2 = 5
```

**Cara 2: V(G) = P + 1** (P = jumlah simpul predikat)

```
P = 4  (N2, N4, N6, N7)
V(G) = 4 + 1 = 5
```

Kedua cara memberi hasil sama, yaitu **V(G) = 5**.

Catatan cara hitung: bila `||` tidak dipecah, jumlah simpul menjadi 9, jumlah
sisi 11, dan jumlah predikat 3. Hasilnya tetap sama: 11 − 9 + 2 = 4 dan 3 + 1
= 4. Jadi pemecahan kondisi mengubah angka E, N, dan P sekaligus, dan hasil
V(G) ikut naik satu. Dokumen ini memakai versi pecah (V(G) = 5) agar setiap
kondisi tunggal terlihat sebagai satu simpul keputusan.

## 8. Daftar jalur independen

Ada 5 jalur, sesuai V(G) = 5.

| Jalur | Urutan simpul |
|---|---|
| J1 | N1 → N2 → N3 → N10 |
| J2 | N1 → N2 → N4 → N5 → N10 |
| J3 | N1 → N2 → N4 → N6 → N8 → N10 |
| J4 | N1 → N2 → N4 → N6 → N7 → N8 → N10 |
| J5 | N1 → N2 → N4 → N6 → N7 → N9 → N10 |

J3 dan J4 sama-sama berakhir di `Segera` (N8), tetapi berbeda sisi: J3 lewat
sisi BENAR N6, J4 lewat sisi SALAH N6 lalu BENAR N7. Keduanya jalur yang sah.

## 9. Tabel kasus uji per jalur

Hasil yang diharapkan diturunkan dari spesifikasi bagian 2. Kolom hasil aktual
dan status diisi pada tahap pengujian.

| Jalur | Urutan simpul | Masukan (sisaHari, jam) | Hasil yang diharapkan | Hasil aktual | Status |
|---|---|---|---|---|---|
| J1 | N1 → N2 → N3 → N10 | (−1, 5) | `Terlambat` | diisi setelah uji | diisi setelah uji |
| J2 | N1 → N2 → N4 → N5 → N10 | (1, 5) | `Mendesak` | diisi setelah uji | diisi setelah uji |
| J3 | N1 → N2 → N4 → N6 → N8 → N10 | (5, 5) | `Segera` | diisi setelah uji | diisi setelah uji |
| J4 | N1 → N2 → N4 → N6 → N7 → N8 → N10 | (9, 10) | `Segera` | diisi setelah uji | diisi setelah uji |
| J5 | N1 → N2 → N4 → N6 → N7 → N9 → N10 | (9, 5) | `Santai` | diisi setelah uji | diisi setelah uji |

## 10. Kelayakan jalur

Semua jalur bisa dijalankan. Alasan untuk tiap jalur memakai kondisi di kode:

| Jalur | Bisa dijalankan | Alasan |
|---|---|---|
| J1 | ya | `sisaHari < 0` dapat dipenuhi, misalnya `sisaHari = −1`; N2 BENAR langsung menuju N3. |
| J2 | ya | `sisaHari` harus ≥ 0 (N2 SALAH) dan ≤ 2 (N4 BENAR). Contoh `sisaHari = 1`. |
| J3 | ya | `sisaHari ≥ 3`, `sisaHari ≤ 7` (N6 BENAR). Tidak ada syarat lain, jadi `jam` bebas. Contoh `(5, 5)`. |
| J4 | ya | `sisaHari ≥ 8` (N2 dan N4 SALAH, N6 SALAH) dan `jam ≥ 10` (N7 BENAR). Contoh `(9, 10)`. |
| J5 | ya | `sisaHari ≥ 8` dan `jam ≤ 9` (N7 SALAH). Contoh `(9, 5)`. |

Tidak ada jalur yang mustahil berdasarkan kondisi di kode. Tidak ada kondisi
yang saling meniadakan. Semua jalur berakhir di N10, karena setiap cabang
BENAR langsung menjalankan `return`.

## 11. Pengamatan awal (dugaan yang perlu diuji, bukan fakta)

Bagian ini hanya dugaan dari membaca kode. Tidak ada simpulan tentang benar
atau salahnya perilaku, dan tidak ada perubahan kode.

1. **Batas `sisaHari = 2`.** Kode memakai `<= 2`, jadi tenggat dua hari lagi
   masuk `Mendesak`, bukan `Segera`. Ini sesuai spesifikasi. Perlu diuji apakah
   maksud penulis kode memang "sampai dengan 2 hari".
2. **Batas `sisaHari = 3`.** Tiga hari lagi sudah memenuhi `sisaHari <= 7`
   pada baris 15, jadi hasilnya `Segera` berapa pun nilai `jam`. Jarak 3 hari
   sampai 7 hari mendapat label yang sama, dan lompatan ke `Santai` baru terjadi
   pada 8 hari. Perlu diuji apakah pengelompokan itu disengaja. (Kalimat ini
   dikoreksi saat pengujian: versi sebelumnya salah menyebut `Santai` untuk
   masukan (3, 5). Lihat `hasil-uji-uas.md` bagian 5.)
3. **Batas `sisaHari = 7` dan `8`.** `sisaHari = 7`, `jam = 1` menghasilkan
   `Segera`, sedangkan `sisaHari = 8`, `jam = 1` menghasilkan `Santai`. Perlu
   diuji apakah lompatan label pada selisih satu hari itu disengaja.
4. **Batas `jam = 9` dan `jam = 10`.** Dengan `sisaHari = 9`, `jam = 9`
   menghasilkan `Santai` dan `jam = 10` menghasilkan `Segera`. Ini tepat di
   ambang `>= 10`; perlu diuji nilai 9 dan 10 secara berpasangan.
5. **Short-circuit `||`.** `jam` tidak dinilai bila `sisaHari <= 7`. Jadi pada
   `sisaHari = 7`, nilai `jam` yang aneh (misalnya 1000) tidak mengubah hasil.
   Perlu diuji hanya untuk memastikan tidak ada efek samping, bukan karena ada
   dugaan cacat.
6. **Nilai `jam` di luar 1 sampai 40.** Fungsi tidak memeriksa batas ini.
   `jam` negatif dengan `sisaHari >= 8` tetap menghasilkan `Santai`. Batas itu
   dijaga oleh validasi di controller, bukan oleh fungsi ini. Perlu diuji apakah
   ada jalur lain yang bisa mengisi `jam` tanpa validasi (misalnya data sesi
   lama).
7. **Tanda pertidaksamaan.** Semua tanda konsisten dengan spesifikasi bagian 2
   (`< 0`, `<= 2`, `<= 7`, `>= 10`). Tidak ada tanda yang tampak tertukar.
8. **`sisaHari` bukan bilangan bulat `int` murni.** Nilai `sisaHari` di
   `urutkan()` berasal dari `DateTime::diff(...)->format('%r%a')` yang diubah
   dengan `(int)`. Untuk selisih kurang dari satu hari, hasilnya bisa 0. Perlu
   diuji apakah kasus itu masuk hitungan "hari ini" atau "besok".

## 12. Ketidakjelasan yang tidak bisa disimpulkan dari kode

- Kode tidak menyebut alasan ambang `2`, `7`, dan `10`. Apakah ambang itu
  keputusan desain atau sisa percobaan, tidak dapat diketahui dari repositori.
- Kode tidak memuat aturan untuk `sisaHari` pecahan atau `jam` pecahan; tipe
  parameter `int` di PHP akan mengubah nilai pecahan, tetapi perilaku itu
  bergantung pada pemanggil.
- Tidak ada komentar atau dokumen kebutuhan resmi di repositori yang bisa
  dipakai untuk memastikan spesifikasi bagian 2 adalah yang dimaksud penulis.
  Spesifikasi di bagian 2 disusun dari ringkasan tugas UAS dan dari kode.
