# Hasil Uji Jalur Eksekusi — `Prioritas::tentukanPrioritas`

Acuan: `analysis-uas.md` (spesifikasi bagian 2, CFG bagian 4–5, jalur bagian 8,
kasus uji bagian 9). Hasil yang diharapkan diambil dari dokumen itu, bukan dari
keluaran kode. Tidak ada kode aplikasi yang diubah.

## 1. Metode dan persiapan

- Kode fungsi dibaca ulang: `app/Support/Prioritas.php` baris 11–17. Isinya sama
  dengan yang dianalisis, jadi pengujian dilanjutkan.
- Uji pemanggilan langsung: `tests/uas-jalur.php`, dijalankan dengan
  `php tests/uas-jalur.php`. Skrip memanggil `Prioritas::tentukanPrioritas()`
  langsung untuk 5 jalur dan 8 nilai tepi.
- Pengamatan cabang otomatis: **tidak tersedia**. Pemeriksaan memberi hasil
  `ekstensi pcov: TIDAK ADA`, `ekstensi xdebug: TIDAK ADA`,
  `xdebug_start_code_coverage(): tidak tersedia`. Karena itu tidak ada
  pengumpulan coverage per baris, dan tidak ada perintah cetak yang disisipkan
  ke kode aplikasi. Cabang untuk tiap masukan diturunkan dengan penalaran dari
  kondisi pada baris 13, 14, dan 15 (lihat kolom "Cabang teramati").
- Uji antarmuka web: Chrome 159 headless dikendalikan lewat Chrome DevTools
  Protocol dari `tests/uas-web.cjs`. Halaman `http://127.0.0.1:8127` dibuka,
  kolom form diisi, lalu tombol **"Tambah ke antrean"** diklik. Tidak ada
  permintaan langsung ke route. Isian kolom dilakukan dengan mengisi nilai
  elemen form di halaman (bukan mengetik per huruf), lalu formulir dikirim
  lewat tombol.
- Tanggal hari ini yang dipakai: **2026-12-20** (zona Asia/Makassar, WITA,
  UTC+8; dicatat pukul 12.59 WITA). Tanggal deadline dihitung dari tanggal ini
  dengan PHP dan zona yang sama.
- Data sesi: sesi file baru pada profil Chrome baru, sehingga antrean diawali 5
  data contoh.

## 2. Tabel jalur (lima jalur independen)

Semua nilai pada kolom "Hasil diharapkan" disalin dari `analysis-uas.md`
bagian 9.

| Jalur | Urutan simpul diharapkan | Masukan (sisaHari, jam) | Hasil diharapkan | Hasil aktual | Cabang teramati / alasan | Status | Bukti |
|---|---|---|---|---|---|---|---|
| J1 | N1 → N2 → N3 → N10 | (−1, 5) | `Terlambat` | `Terlambat` | Tidak teramati otomatis (tanpa pcov/xdebug). Penalaran: baris 13 `-1 < 0` benar → N2 BENAR → N3 → N10. Sama dengan jalur diharapkan. | LULUS | keluaran skrip J1; `deploy/uas-jalur.log` |
| J2 | N1 → N2 → N4 → N5 → N10 | (1, 5) | `Mendesak` | `Mendesak` | Tidak teramati otomatis. Penalaran: baris 13 `1 < 0` salah → N4; baris 14 `1 <= 2` benar → N5 → N10. Sama. | LULUS | keluaran skrip J2 |
| J3 | N1 → N2 → N4 → N6 → N8 → N10 | (5, 5) | `Segera` | `Segera` | Tidak teramati otomatis. Penalaran: baris 14 salah → N6; baris 15 `5 <= 7` benar → N8 → N10; N7 tidak dinilai (short-circuit `\|\|`). Sama. | LULUS | keluaran skrip J3 |
| J4 | N1 → N2 → N4 → N6 → N7 → N8 → N10 | (9, 10) | `Segera` | `Segera` | Tidak teramati otomatis. Penalaran: baris 14 salah → N6; `9 <= 7` salah → N7; `10 >= 10` benar → N8 → N10. Sama. | LULUS | keluaran skrip J4 |
| J5 | N1 → N2 → N4 → N6 → N7 → N9 → N10 | (9, 5) | `Santai` | `Santai` | Tidak teramati otomatis. Penalaran: baris 14 salah → N6; `9 <= 7` salah → N7; `5 >= 10` salah → N9 (baris 16) → N10. Sama. | LULUS | keluaran skrip J5 |

Catatan: kelima jalur menghasilkan urutan simpul hasil penalaran yang persis
sama dengan urutan yang diharapkan. Angka ini berasal dari kondisi pada kode,
bukan dari alat coverage.

## 3. Tabel nilai tepi (di luar lima jalur)

Hasil diharapkan diturunkan dari spesifikasi `analysis-uas.md` bagian 2:
`sisaHari < 0` → Terlambat; `<= 2` → Mendesak; `<= 7` atau `jam >= 10` →
Segera; selain itu Santai.

| Kode | sisaHari | jam | Hasil diharapkan | Hasil aktual | Status | Cabang menurut kondisi kode |
|---|---|---|---|---|---|---|
| T1 | −1 | 5 | `Terlambat` | `Terlambat` | LULUS | N2 BENAR → N3 |
| T2 | 0 | 5 | `Mendesak` | `Mendesak` | LULUS | N2 SALAH, N4 BENAR → N5 |
| T3 | 2 | 5 | `Mendesak` | `Mendesak` | LULUS | N2 SALAH, N4 BENAR → N5 |
| T4 | 3 | 5 | `Segera` | `Segera` | LULUS | N4 SALAH, N6 BENAR → N8 |
| T5 | 7 | 5 | `Segera` | `Segera` | LULUS | N4 SALAH, N6 BENAR → N8 |
| T6 | 8 | 5 | `Santai` | `Santai` | LULUS | N6 SALAH, N7 SALAH → N9 |
| T7 | 8 | 9 | `Santai` | `Santai` | LULUS | N6 SALAH, N7 SALAH → N9 |
| T8 | 8 | 10 | `Segera` | `Segera` | LULUS | N6 SALAH, N7 BENAR → N8 |

Tidak ada satu pun nilai tepi yang menyimpang dari spesifikasi. Ambang `<= 2`,
`<= 7`, dan `>= 10` berperilaku tepat seperti tertulis di dokumen analisis.

## 4. Uji antarmuka web

Tanggal hari ini: **2026-12-20** (Asia/Makassar). Deadline dihitung dari tanggal
ini: 19 Desember = kemarin, 20 Desember = hari ini, 29 Desember = 9 hari lagi.

| Kode | Jalur | Masukan (sisaHari, jam) | Deadline diisi | Hasil diharapkan | Hasil aktual di halaman | Status | Bukti |
|---|---|---|---|---|---|---|---|
| W1 | J1 | (−1, 5) | 2026-12-19 | `Terlambat` | Tugas baru muncul di urutan 1: "Terlambat: lewat 1 hari, perkiraan 5 jam"; kelas elemen `Terlambat`; tidak ada pesan galat; antrean 5 → 6 | LULUS | `bukti/uas/uas-W1.png` |
| W2 | J2 | (0, 5) | 2026-12-20 | `Mendesak` | Tugas baru muncul di urutan 3: "Mendesak: hari ini, perkiraan 5 jam"; kelas `Mendesak`; tanpa galat; antrean 6 → 7 | LULUS | `bukti/uas/uas-W2.png` |
| W3 | J5 | (9, 5) | 2026-12-29 | `Santai` | Tugas baru muncul di urutan 7: "Santai: 9 hari lagi, perkiraan 5 jam"; kelas `Santai`; tanpa galat; antrean 7 → 8 | LULUS | `bukti/uas/uas-W3.png` |

Nama tugas yang dipakai: `UAS jalur J1 Terlambat`, `UAS jalur J2 Mendesak`,
`UAS jalur J5 Santai`; mata kuliah `Pengujian Perangkat Lunak` untuk ketiganya.
Label di halaman dibaca dari DOM setelah pengiriman, dan tangkapan layar halaman
penuh memperlihatkan label yang sama (sudah saya lihat langsung: W1 dan W3).
Urutan tampil juga sesuai label: semua `Terlambat` di atas, lalu `Mendesak`,
lalu `Segera`, lalu `Santai`.

## 5. Koreksi pada analysis-uas.md

Saat membaca ulang, satu kalimat di `analysis-uas.md` bagian 11 butir 2 tidak
cocok dengan kode: kalimat itu menyebut masukan (3, 5) menghasilkan `Santai`.
Kode baris 15 memberi `Segera` karena `3 <= 7` benar, dan spesifikasi bagian 2
juga memberi `Segera`. Yang salah adalah kalimat pengamatan itu, bukan
spesifikasi, dan bukan kode.

- Kalimat itu sudah diperbaiki: sekarang menyebut bahwa 3 sampai 7 hari
  menghasilkan `Segera`, dan lompatan ke `Santai` terjadi pada 8 hari.
- Hasil yang diharapkan pada bagian 2 dan 9 tidak diubah.
- Kode aplikasi tidak diubah.

## 6. Ringkasan

- Lima jalur: **5 LULUS, 0 GAGAL**.
- Delapan nilai tepi: **8 LULUS, 0 GAGAL**.
- Tiga kasus antarmuka web: **3 LULUS, 0 GAGAL**.
- Jumlah seluruh kasus: 16, **16 LULUS, 0 GAGAL**.
- Tidak ada kegagalan yang perlu dianalisis, jadi tidak ada perbaikan kode dan
  tidak ada uji ulang.
- **Tidak ditemukan cacat pada kasus yang diuji.** Pernyataan ini terbatas pada
  16 kasus di atas, bukan jaminan bahwa fungsi bebas cacat.

## 7. Keluaran lengkap skrip uji jalur

Perintah: `php tests/uas-jalur.php` (PHP 8.4.28, Windows).

```text
=== Pemeriksaan alat pengamatan cabang ===
ekstensi pcov   : TIDAK ADA
ekstensi xdebug : TIDAK ADA
xdebug_start_code_coverage(): tidak tersedia
PHP 8.4.28

=== Kelima jalur independen (analysis-uas.md bagian 8) ===
Kode | Urutan simpul seharusnya                |  Masukan |  jam | Harusnya  | Aktual    | Status | Jalur menurut kondisi kode
-------------------------------------------------------------------------------------------------------
J1   | N1 -> N2 -> N3 -> N10                   |     (-1) |    5 | Terlambat | Terlambat | LULUS | N1 -> N2 -> N3 -> N10
J2   | N1 -> N2 -> N4 -> N5 -> N10             |      (1) |    5 | Mendesak  | Mendesak  | LULUS | N1 -> N2 -> N4 -> N5 -> N10
J3   | N1 -> N2 -> N4 -> N6 -> N8 -> N10       |      (5) |    5 | Segera    | Segera    | LULUS | N1 -> N2 -> N4 -> N6 -> N8 -> N10
J4   | N1 -> N2 -> N4 -> N6 -> N7 -> N8 -> N10 |      (9) |   10 | Segera    | Segera    | LULUS | N1 -> N2 -> N4 -> N6 -> N7 -> N8 -> N10
J5   | N1 -> N2 -> N4 -> N6 -> N7 -> N9 -> N10 |      (9) |    5 | Santai    | Santai    | LULUS | N1 -> N2 -> N4 -> N6 -> N7 -> N9 -> N10

=== Nilai tepi di luar lima jalur ===
Kode | Urutan simpul seharusnya |  Masukan |  jam | Harusnya  | Aktual    | Status | Jalur menurut kondisi kode
----------------------------------------------------------------
T1   |  |     (-1) |    5 | Terlambat | Terlambat | LULUS | N1 -> N2 -> N3 -> N10
T2   |  |      (0) |    5 | Mendesak  | Mendesak  | LULUS | N1 -> N2 -> N4 -> N5 -> N10
T3   |  |      (2) |    5 | Mendesak  | Mendesak  | LULUS | N1 -> N2 -> N4 -> N5 -> N10
T4   |  |      (3) |    5 | Segera    | Segera    | LULUS | N1 -> N2 -> N4 -> N6 -> N8 -> N10
T5   |  |      (7) |    5 | Segera    | Segera    | LULUS | N1 -> N2 -> N4 -> N6 -> N8 -> N10
T6   |  |      (8) |    5 | Santai    | Santai    | LULUS | N1 -> N2 -> N4 -> N6 -> N7 -> N9 -> N10
T7   |  |      (8) |    9 | Santai    | Santai    | LULUS | N1 -> N2 -> N4 -> N6 -> N7 -> N9 -> N10
T8   |  |      (8) |   10 | Segera    | Segera    | LULUS | N1 -> N2 -> N4 -> N6 -> N7 -> N8 -> N10

=== Ringkasan ===
Lulus: 13, Gagal: 0
Tanda * pada kolom terakhir berarti jalur hasil penalaran tidak sama dengan jalur yang diharapkan.
```

Keluaran pemeriksaan antarmuka web tersimpan di `bukti/uas/hasil-web.json`
(isi form yang terkirim, pesan galat, jumlah antrean sebelum dan sesudah, teks
tugas, kelas label, dan ukuran tangkapan layar).

## 8. Yang tidak bisa saya periksa

- **Cabang tidak teramati otomatis.** Tidak ada pcov atau xdebug di PHP lokal,
  jadi tidak ada coverage per baris. Urutan simpul pada tabel adalah hasil
  penalaran dari kondisi di kode, bukan bukti eksekusi per baris. Untuk bukti
  yang lebih kuat, uji perlu diulang di PHP dengan xdebug atau pcov.
- **Perilaku di hosting online** (misalnya InfinityFree) tidak diuji. Semua uji
  berjalan di PHP 8.4.28 lokal.
- **`urutkan()` dan tampilan** tidak diuji per cabang. Uji web hanya memeriksa
  label yang tampil untuk tiga masukan.
- **Isi tangkapan layar** tidak dibaca ulang dengan OCR; nilai pada tabel dibaca
  dari DOM halaman, lalu dicocokkan dengan gambar yang saya lihat.
- **Nilai `jam` di luar 1–40** hanya diuji lewat fungsi langsung, tidak lewat
  form, karena validasi controller menolak nilai itu (sudah diuji pada tahap
  lain di `hasil-uji.md`).
- Uji web memakai sesi file pada satu profil Chrome; hasilnya terikat pada sesi
  itu, bukan pada sesi pengguna lain.
