# crud_uas_241011750132_

Aplikasi UAS Rekayasa Web untuk pengelolaan ekstrakurikuler. Laravel 12, Blade, CSS, Bootstrap 5 CDN, jQuery + DataTables CDN, autentikasi manual (`AuthController` + `Auth::attempt()`), serta `barryvdh/laravel-dompdf`. Tidak memakai starter kit atau paket admin. Tidak membutuhkan npm/Vite.

## Menjalankan pada komputer ini

Dependency, APP_KEY, database, migration, lima kegiatan beserta gambar PNG lokal, dan `public/storage` sudah disiapkan.

```sh
cd crud_uas_241011750132
./bin/start-mysql.sh
php artisan serve
```

Buka http://127.0.0.1:8000. Server development yang sudah aktif tidak perlu dijalankan dua kali.

- Login admin: http://127.0.0.1:8000/login
- Username: `admin`
- Password: `admin123`
- Nama: `Admin Ekstrakurikuler`
- Database: `db_uas_241011750132`
- Host database: `127.0.0.1`, port `3307`
- User database: `uas_admin`, password lokal: `uas_local_241011750132`

MySQL-compatible MariaDB bawaan XAMPP dijalankan sebagai instance khusus project. Data berada di `.local/mysql` dan socket di `/private/tmp/uas_241011750132.sock`; instance ini tidak mengubah database XAMPP lain. Untuk menghentikannya: `./bin/stop-mysql.sh`. Script ini khusus instalasi XAMPP macOS pada `/Applications/XAMPP/xamppfiles`.

## Instalasi pada komputer lain / MySQL biasa

PHP >= 8.2, Composer, MySQL/MariaDB dan ekstensi PDO MySQL, GD, mbstring, DOM, fileinfo, XML, serta ZIP diperlukan. Internet dibutuhkan untuk instalasi Composer dan aset CDN di browser.

```sh
composer install
cp .env.example .env
php artisan key:generate
```

Buat database melalui MySQL:

```sql
CREATE DATABASE db_uas_241011750132 CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Sesuaikan `DB_HOST`, `DB_PORT` (biasanya `3306`), `DB_USERNAME`, dan `DB_PASSWORD` dalam `.env` dengan server Anda, lalu jalankan:

```sh
php artisan config:clear
php artisan storage:link
php artisan migrate --seed
php artisan serve
```

Seeder dapat dijalankan ulang tanpa menggandakan data atau mereset password admin yang sudah ada. Jika pernah menjalankan aplikasi dari lokasi lain dan symlink lama tidak cocok, jalankan `php artisan storage:unlink` lalu `php artisan storage:link`.

## Fitur dan route

| Metode | URL | Akses / fungsi |
| --- | --- | --- |
| GET | `/` | Publik, daftar cards kegiatan |
| GET / POST | `/login` | Login username/password; dibatasi 5 percobaan per menit |
| POST | `/logout` | Logout, invalidasi session, kembali ke beranda |
| GET | `/ekskul` | Admin, tabel DataTables dengan search/sorting/pagination |
| GET | `/ekskul/create` | Admin, form tambah |
| POST | `/ekskul` | Admin, simpan kegiatan |
| GET | `/ekskul/export-pdf` | Admin, download laporan A4 landscape |
| GET | `/ekskul/{id}` | Admin, detail |
| GET | `/ekskul/{id}/edit` | Admin, form edit |
| PUT / PATCH | `/ekskul/{id}` | Admin, perbarui |
| DELETE | `/ekskul/{id}` | Admin, hapus kegiatan dan gambar |

ID adalah primary key string maksimal 20 karakter, non-incrementing, unik; dapat diedit. Format ID menerima huruf, angka, tanda hubung dan underscore. Hari dipilih dari Senin–Minggu. Waktu berupa string (contoh `15.00 - 17.00 WIB`). Upload menerima JPG/JPEG/PNG maksimal 2 MB. Gambar wajib saat tambah dan opsional saat edit. Gambar lama dihapus setelah penggantian berhasil atau saat kegiatan dihapus. Form memakai CSRF dan method spoofing Laravel.

Gambar disimpan di `storage/app/public/ekskul`. Halaman publik/admin menggunakan `asset('storage/...')`. PDF menggunakan `public_path('storage/...')` sehingga tidak memerlukan akses internet untuk gambar. Nama unduhan: `laporan-kegiatan-ekstrakurikuler.pdf`. Bootstrap dan DataTables memerlukan akses CDN; PDF tidak memakai CSS CDN.

## Pengujian

```sh
php artisan test
php artisan route:list --except-vendor
php artisan view:cache
```

Tes fitur memakai SQLite in-memory agar data MySQL lokal tidak berubah. Cakupan: seed berulang, akses publik, proteksi route admin, login/logout, CRUD dengan perubahan ID, validasi file/ID/hari, penghapusan gambar, detail tidak ditemukan, serta PDF landscape yang memuat lima gambar.

Rujukan implementasi: [autentikasi manual Laravel 12](https://laravel.com/docs/12.x/authentication#authenticating-users), [Laravel Dompdf](https://github.com/barryvdh/laravel-dompdf).

## Demo online

https://uas-rekayasa-web-kevino-prianda.wasmer.app
