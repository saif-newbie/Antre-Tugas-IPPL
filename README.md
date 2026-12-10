# Antre Tugas

## Masalah
Mahasiswa dengan banyak tugas dan proyek dari berbagai mata kuliah sering bingung mana yang harus dikerjakan dulu.

## Fitur utama
Mengurutkan tugas berdasarkan deadline dan perkiraan jam. Tanpa login, sudah berisi data contoh.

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
![Tampilan aplikasi](bukti.png)

## Penggunaan LLM
Dibuat dengan bantuan Claude (Anthropic). Salinan sesi chat: `sesi-chat.md`.
