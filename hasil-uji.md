# Hasil Uji — Analisis Nilai Batas "Perkiraan jam" (1–40)

Aplikasi: Antre Tugas (`php artisan serve`, `http://127.0.0.1:8125`)
Metode: antarmuka web sungguhan dengan Chrome 159 via Playwright (klik tombol, isi form, kirim). Tidak ada permintaan langsung ke route dan tidak ada manipulasi sesi manual.

## Persiapan

- Halaman utama dibuka, tombol **"Kembalikan data contoh"** diklik.
- Ringkasan awal setelah reset: **"0 dari 5 tugas selesai"**.
- Jumlah tugas di bagian **Antrean** saat itu: **5**.
- Isian lain untuk semua kasus: Mata kuliah `Basis Data`, Nama tugas `Uji batas jam`, Deadline `2027-01-15`.
- Kolom jam pada form dirender sebagai `<input type="text" inputmode="numeric" name="jam">` tanpa atribut `min`, `max`, atau `type="number"`, sehingga nilai apa pun tetap terkirim ke server.

## Tabel hasil

| No | Masukan (jam) | Hasil yang diharapkan | Hasil aktual | Status | Bukti |
|----|---------------|-----------------------|--------------|--------|-------|
| 1 | 0 | Ditolak. Muncul pesan "Perkiraan jam harus angka bulat 1 sampai 40." Jumlah tugas tidak bertambah. | Ditolak. Pesan galat tampil persis: "Perkiraan jam harus angka bulat 1 sampai 40." Jumlah tugas di Antrean tetap 5 → 5. Tidak ada tugas "Uji batas jam" dengan perkiraan 0 jam di antrean. | LULUS | bukti/kasus-1.png |
| 2 | 1 | Diterima. Tugas muncul di Antrean, jumlah tugas bertambah 1. | Diterima. Tidak ada pesan galat. Jumlah tugas 5 → 6. Tugas "Uji batas jam (Basis Data)" dengan "perkiraan 1 jam" muncul di Antrean. | LULUS | bukti/kasus-2.png |
| 3 | 2 | Diterima. Jumlah tugas bertambah 1. | Diterima. Tidak ada pesan galat. Jumlah tugas 6 → 7. Tugas dengan "perkiraan 2 jam" muncul di Antrean. | LULUS | bukti/kasus-3.png |
| 4 | 39 | Diterima. Jumlah tugas bertambah 1. | Diterima. Tidak ada pesan galat. Jumlah tugas 7 → 8. Tugas dengan "perkiraan 39 jam" muncul di Antrean. | LULUS | bukti/kasus-4.png |
| 5 | 40 | Diterima. Jumlah tugas bertambah 1. | Diterima. Tidak ada pesan galat. Jumlah tugas 8 → 9. Tugas dengan "perkiraan 40 jam" muncul di Antrean. | LULUS | bukti/kasus-5.png |
| 6 | 41 | Ditolak. Pesan galat yang sama. Jumlah tugas tidak bertambah. | Ditolak. Pesan galat tampil persis: "Perkiraan jam harus angka bulat 1 sampai 40." Jumlah tugas di Antrean tetap 9 → 9. Tidak ada tugas "Uji batas jam" dengan perkiraan 41 jam di antrean. | LULUS | bukti/kasus-6.png |

## Ringkasan

- Jumlah kasus: 6 — **6 LULUS, 0 GAGAL**.
- Perilaku aplikasi **sesuai aturan batas 1 sampai 40**: 0 dan 41 ditolak dengan pesan galat "Perkiraan jam harus angka bulat 1 sampai 40." dan tidak masuk antrean; 1, 2, 39, dan 40 diterima dan masing-masing menambah tepat satu tugas di Antrean.
- Karena kolom jam tidak memakai validasi bawaan browser (teks, tanpa `min`/`max`), penolakan untuk 0 dan 41 benar-benar berasal dari validasi server dan pesannya ditampilkan aplikasi di bagian atas halaman.

## Yang tidak bisa dilakukan / diperiksa

- Tangkapan layar diambil sebagai PNG halaman penuh (1000 px lebar, tinggi 2604–3685 px, bertambah tiap kasus). Isi gambar tidak dibaca ulang dengan OCR; angka pada tabel di atas dibaca dari DOM halaman setelah tiap pengiriman (pesan galat, jumlah item Antrean, teks tugas), bukan dari gambar.
- Penghitung jumlah tugas memakai elemen daftar Antrean (`ol > li`) di halaman; bagian "Selesai" tidak memakai `ol`, jadi tidak ikut terhitung. Tidak ada tugas yang diselesaikan selama pengujian.
- Data uji dibiarkan menumpuk sesuai instruksi, sehingga di akhir sesi Antrean berisi 9 tugas (5 data contoh + 4 tugas uji yang diterima).
- `.env` memakai `SESSION_DRIVER=file`, jadi hasil ini terikat pada sesi browser yang dipakai saat pengujian, bukan pada keadaan sesi lain.
