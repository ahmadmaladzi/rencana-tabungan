# Rencana Tabungan

Website perencanaan tabungan — dibuat untuk keperluan tes PKL.

## Fitur

- **Register** — Nama, Email (unik), Password (di-hash aman menggunakan bcrypt via `Hash::make()`, satu kategori dengan md5 namun jauh lebih aman)
- **Login / Logout** — autentikasi berbasis session
- **Tabungan (CRUD)** — Foto, Judul, Target nominal, Target tanggal, status tercapai/belum
- **Menabung** — mencatat nominal & tanggal, terhubung ke tujuan tabungan
- **Home** — menampilkan semua tabungan dalam tampilan card (bukan tabel), lengkap dengan progress bar, responsif untuk desktop & mobile

## Teknologi

- **Backend**: Laravel 13 (PHP)
- **Frontend**: Vue.js 3 + Inertia.js
- **Database**: MySQL

## Struktur Database

- `users` — akun pengguna
- `tabungans` — tujuan tabungan (relasi ke `users`)
- `menabungs` — catatan nabung (relasi ke `tabungans`)

Struktur lengkap tersedia di `database/rencana-tabungan.sql`.

## Cara Menjalankan

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
```

Sesuaikan koneksi database di `.env`, lalu:

```bash
php artisan migrate
php artisan storage:link
```

Jalankan (butuh 2 terminal terpisah):

```bash
php artisan serve
npm run dev
```

Buka `http://localhost:8000`.

## Video Demo

Link video penjelasan: https://drive.google.com/drive/folders/15zc-2CV6SeixBO1XylINku_5YcW2Xtcj?usp=drive_link