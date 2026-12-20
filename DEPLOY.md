# Panduan Deploy "Antre Tugas" ke InfinityFree

## Status: sudah terpasang

| Hal | Nilai |
|---|---|
| Alamat situs | https://saifaliteyao.freehosting.dev |
| Akun hosting | if0_43740035 (aktif) |
| PHP server | 8.4.29 |
| Tanggal pasang | 2026-12-20 |
| Cara unggah | FTP `ftpupload.net`, lalu ekstrak ZIP lewat skrip PHP sementara |

Hasil pemeriksaan di server: halaman utama terbuka, tambah tugas berhasil,
label prioritas benar (`Santai` untuk deadline jauh, `Mendesak` untuk deadline
besok), sesi dan cache file bisa ditulis, `public/unzip.php` sudah dihapus, dan
berkas `.env` tidak bisa diunduh dari luar.

Catatan penting: server InfinityFree memakai uji cookie JavaScript (`/aes.js`).
Alat baris perintah seperti `curl` mendapat balasan kosong walau koneksi TCP
berhasil. Pakai peramban sungguhan (Chrome) untuk membuka situs, atau kirim
header `User-Agent` peramban pada `curl`.

Sisa pekerjaan opsional: ganti password FTP setelah unggahan, dan hapus berkas
placeholder `files for your website should be uploaded here!` di `htdocs` bila
ingin folder bersih.

---

Aplikasi ini memakai sesi file, tanpa login, dan tanpa database.
Semua file Laravel diunggah ke dalam `htdocs`. Tidak ada Composer di server.

Paket yang dipakai ada di folder `paket-deploy/` (ikut git):

| Berkas | Isi | Ukuran |
|---|---|---|
| `proyek.zip` | kode aplikasi, `vendor` belum ada, `.htaccess` untuk htdocs, `.env.production.example` | ± 0,08 MB |
| `vendor-1.zip` | `vendor/laravel`, `vendor/symfony`, `vendor/nesbot` | ± 5,25 MB |
| `vendor-2.zip` | sisa `vendor` + `vendor/autoload.php` | ± 3,04 MB |

Urutan mengekstrak: **proyek.zip → vendor-1.zip → vendor-2.zip**, semuanya ke dalam
`htdocs`. Jangan mengekstrak ke subfolder.

## 1. Membuat akun dan memilih PHP

1. Buka infinityfree.com, klik Sign Up, lalu buat akun dengan email aktif.
2. Setelah masuk, buat akun hosting baru (Create Account) dan pilih domain gratis
   (misalnya `namamu.infinityfree.io`) atau domain sendiri.
3. Tunggu sampai status akun aktif (biasanya beberapa menit sampai beberapa jam).
4. Buka Control Panel akun itu, cari menu **PHP Configuration** (atau "Select PHP
   Version"), lalu pilih **PHP 8.3** atau lebih baru.
   `composer.json` meminta `php: ^8.3`, jadi PHP 8.2 ke bawah tidak bisa.
5. Pastikan ekstensi `mbstring`, `openssl`, `pdo`, `fileinfo`, `tokenizer`, `ctype`,
   `json`, dan `session` aktif. Laravel 13 membutuhkannya.

## 2. Mengunggah dan mengekstrak paket

Ada dua cara mengunggah.

**Cara A: lewat FTP (lebih cepat, tanpa klik per berkas).**
Kredensial FTP ada di Control Panel, menu **FTP Accounts** (host biasanya
`ftpupload.net`). Unggah ketiga ZIP ke folder `htdocs`:

```
curl --ftp-create-dirs -T paket-deploy/proyek.zip   ftp://USER:PASS@ftpupload.net/htdocs/
curl --ftp-create-dirs -T paket-deploy/vendor-1.zip ftp://USER:PASS@ftpupload.net/htdocs/
curl --ftp-create-dirs -T paket-deploy/vendor-2.zip ftp://USER:PASS@ftpupload.net/htdocs/
```

Setelah terunggah, ekstrak lewat File Manager (lihat langkah di bawah). FTP tidak
bisa mengekstrak ZIP.

**Cara B: File Manager.**

1. Buka **File Manager** dari Control Panel, masuk ke folder `htdocs`.
2. Hapus dulu isi bawaan `htdocs` (biasanya `index2.html` atau `default.php`),
   supaya tidak menutupi aplikasi.
3. Unggah `proyek.zip` ke `htdocs`, lalu pilih **Extract**.
4. Unggah `vendor-1.zip`, ekstrak ke `htdocs`. Lalu `vendor-2.zip`, ekstrak juga
   ke `htdocs`. Setelah selesai, di `htdocs` harus ada:
   `app/ bootstrap/ config/ database/ public/ resources/ routes/ storage/ vendor/
   artisan composer.json composer.lock .env.production.example .htaccess`
5. Hapus berkas ZIP setelah ekstrak supaya tidak bisa diunduh orang lain.

File Manager punya batas ukuran unggah dan batas jumlah file (inode). Ketiga ZIP
di atas masing-masing di bawah 8 MB. Jumlah file seluruh paket 6.764 file
(48 file proyek + 6.716 file vendor), jauh di bawah batas sekitar 30.000.

## 3. Meletakkan .htaccess di htdocs

Berkas `htdocs/.htaccess` sudah ikut di dalam `proyek.zip`. Isinya harus tepat:

```
RewriteEngine On
RewriteRule (.*) /public/$1 [L]
```

Kalau berkas itu tidak ada (misalnya tersembunyi dan tidak ikut terekstrak),
buat baru lewat File Manager dengan nama `.htaccess` di dalam `htdocs` dan isi
seperti di atas. Jangan mengubah `public/.htaccess` bawaan Laravel.

## 4. Membuat .env

1. Di `htdocs`, salin `.env.production.example` menjadi `.env`.
   Di File Manager: klik file, pilih Copy, beri nama `.env`.
2. Isi `APP_URL` dengan alamat situs, misalnya `https://namamu.infinityfree.io`.
3. Isi `APP_KEY`. Buat nilainya di komputer lokal, bukan di server:

   ```
   php artisan key:generate --show
   ```

   Hasilnya selalu diawali `base64:`. Salin seluruh baris itu ke `APP_KEY=` di
   berkas `.env` pada server. Jangan menyimpan nilai itu di repositori.
4. Nilai penting lain di template sudah benar dan tidak perlu diubah:
   `APP_ENV=production`, `APP_DEBUG=false`, `SESSION_DRIVER=file`,
   `CACHE_STORE=file`, `QUEUE_CONNECTION=sync`.
   `CACHE_STORE` dan `QUEUE_CONNECTION` sengaja memakai file/sync karena tidak ada
   database di hosting ini.

## 5. Folder yang harus bisa ditulis

Hosting harus bisa menulis ke folder berikut. Di InfinityFree hak akses bawaan
biasanya sudah 755 dan bisa ditulis pemilik. Kalau muncul galat izin, ubah
permission folder itu menjadi 775 lewat File Manager:

- `storage/framework/sessions`
- `storage/framework/cache/data`
- `storage/framework/views`
- `storage/logs`
- `bootstrap/cache`

Folder itu sudah disertakan di `proyek.zip` dalam keadaan kosong. Jangan
menghapusnya.

Tidak ada `storage:link` dan tidak ada symlink di paket ini, aplikasi tidak
memerlukannya.

## 6. Memeriksa bila muncul galat

**403 Forbidden**
- Berkas `index.php` tidak ada di `public/`, atau isi ZIP belum terekstrak semua.
- `.htaccess` di `htdocs` salah isi. Cek ejaan `RewriteRule (.*) /public/$1 [L]`.
- Permission folder `public` dan berkas di dalamnya bukan 755/644.

**404 Not Found**
- `.htaccess` di `htdocs` belum ada, jadi permintaan tidak diarahkan ke `public`.
- Folder `public` tidak berada langsung di dalam `htdocs` (mungkin masuk ke
  subfolder lain saat mengekstrak).
- `mod_rewrite` dimatikan. Hubungi dukungan InfinityFree bila semua hal di atas
  sudah benar.

**500 Internal Server Error**
- `.env` belum ada atau `APP_KEY` kosong. Gejalanya antara lain "No application
  encryption key has been specified".
- Nilai `APP_KEY` tidak diawali `base64:` atau terpotong saat menyalin.
- Versi PHP masih di bawah 8.3. Ubah di menu PHP Configuration.
- Folder `storage/...` atau `bootstrap/cache` tidak bisa ditulis.
- Ekstensi PHP wajib ada yang belum aktif.
- Untuk melihat penyebabnya sementara waktu: set `APP_DEBUG=true` di `.env`,
  buka halaman, catat pesan galatnya, lalu kembalikan ke `false`.
  Jangan biarkan `APP_DEBUG=true` di situs yang bisa diakses umum.
- Log galat juga ditulis ke `storage/logs/laravel.log` (bila folder itu bisa
  ditulis). Unduh berkas itu untuk membaca pesan lengkap.

## 7. Batasan yang perlu diketahui

- Sesi disimpan di `storage/framework/sessions`. Hosting gratis bisa menghapus
  berkas lama, jadi data tugas bisa hilang. Ini sesuai sifat aplikasi.
- Semua isi proyek, termasuk `.env` dan `vendor`, berada di `htdocs`. Jangan
  mengunggah ulang `.env` ke tempat umum.
- Paket ini hanya diuji di komputer lokal dengan `php artisan serve`.
- Perilaku di server InfinityFree yang sebenarnya belum diperiksa.
