# Antre Tugas

## Masalah
Mahasiswa dengan banyak tugas dan proyek dari berbagai mata kuliah sering bingung mana yang harus dikerjakan dulu.

## Fitur utama
Mengurutkan tugas berdasarkan deadline dan perkiraan jam. Tanpa login, sudah berisi data contoh.

Tiga fitur yang tersedia:

1. Antrean prioritas: setiap tugas diberi label Terlambat, Mendesak, Segera, atau Santai berdasarkan sisa hari dan perkiraan jam, lalu diurutkan sesuai label tersebut.
2. Checklist langkah per tugas: setiap tugas punya daftar langkah yang bisa ditambah (maksimal 100 karakter) dan dicentang atau dibatalkan centangnya. Antrean menampilkan langkah berikutnya yang belum dicentang.
3. Tandai selesai dan progres: tombol "Selesai" memindahkan tugas ke bagian Selesai, tombol "Batal selesai" mengembalikannya, dan halaman menampilkan ringkasan seperti "2 dari 5 tugas selesai".

## Validasi
Perkiraan jam divalidasi di server: harus angka bulat 1 sampai 40. Input jam berupa teks (bukan `type="number"`), jadi nilai seperti 0 atau 41 tetap dikirim ke server dan ditolak dengan pesan galat dari aplikasi.

| Label (dicek berurutan) | Kondisi |
|---|---|
| Terlambat | deadline sudah lewat |
| Mendesak | sisa 0-2 hari |
| Segera | sisa 3-7 hari, atau butuh 10 jam ke atas |
| Santai | selain itu |

## Cara menjalankan
Butuh PHP 8.3+ dan Composer (Laravel 13).

    composer install
    cp .env.example .env
    php artisan key:generate
    php artisan serve

Atur `SESSION_DRIVER=file` di `.env`, lalu buka http://localhost:8000.

## Batasan
Data disimpan sementara di sesi PHP, jadi bisa hilang setelah sesi berakhir. Tanggal memakai zona WITA.

## Bukti berjalan
![Tampilan aplikasi](/public/bukti-antre-tugas.png)

## Penggunaan LLM
Dibuat dengan bantuan Claude (Anthropic). Salinan sesi chat: `sesi-chat.md`.
