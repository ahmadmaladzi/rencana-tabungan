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

## Konfigurasi Email (Gmail SMTP)

Supaya email reset password benar-benar terkirim, atur SMTP Gmail di `.env`:

1. Aktifkan **Verifikasi 2 Langkah** di akun Google yang dipakai.
2. Buat **App Password** 16 digit di <https://myaccount.google.com/apppasswords>.
3. Isi `.env`:

```env
MAIL_MAILER=smtp
MAIL_SCHEME=null
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=alamat@gmail.com
MAIL_PASSWORD=app-password-16-digit
MAIL_FROM_ADDRESS=alamat@gmail.com
MAIL_FROM_NAME="RencanaTabungan"
```

`MAIL_USERNAME` dan `MAIL_FROM_ADDRESS` harus alamat Gmail yang sama. Setelah mengubah `.env`, jalankan `php artisan config:clear`.

## Video Demo

Link video penjelasan: https://drive.google.com/drive/folders/15zc-2CV6SeixBO1XylINku_5YcW2Xtcj?usp=drive_link