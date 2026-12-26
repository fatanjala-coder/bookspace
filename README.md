# Bookspace — Personal Book Management System

**Bookspace** adalah website pengelolaan koleksi buku pribadi yang berfungsi penuh (bukan prototype), dibangun dengan Laravel, Blade, Tailwind CSS, JavaScript, dan MySQL. Setiap pengguna memiliki ruang koleksi sendiri yang terisolasi dengan sistem autentikasi dan otorisasi berlapis.

---

## ✨ Fitur Utama

### Autentikasi & Akun
- Register akun baru dengan validasi nama, email unik, dan password minimal 8 karakter (+ konfirmasi).
- Login menggunakan email & password dengan **password hashing bawaan Laravel** (`Hash::make` / cast `hashed`) dan rate limiting 5 percobaan.
- Logout dengan regenerasi sesi & token CSRF.
- Middleware `auth` melindungi seluruh halaman aplikasi; middleware `guest` melindungi halaman login/register.
- Halaman Profile: ubah nama/email, ganti password dengan verifikasi password saat ini, dan hapus akun beserta koleksi & cover-nya.

### Pengelolaan Buku (CRUD)
Setiap buku memiliki: **ID, Judul, Penulis, Penerbit, Tahun Terbit, ISBN (opsional), Kategori/Genre, Deskripsi, Cover (opsional), Status Membaca, Tanggal Ditambahkan** (`created_at`).
- Tambah buku baru (upload cover opsional dengan pratinjau).
- Lihat detail buku + ubah status membaca cepat.
- Edit informasi buku, ganti atau hapus cover.
- Hapus buku dengan modal konfirmasi (file cover ikut dihapus).
- Pencarian berdasarkan **judul atau penulis**.
- Filter berdasarkan **kategori** dan **status membaca** (bisa digabung).
- **Pagination** 12 buku per halaman dengan query string yang tetap tersimpan.

### Dashboard
- Kartu statistik: Total Buku, Belum Dibaca, Sedang Dibaca, Selesai Dibaca (+ persentase selesai).
- Visualisasi: **donut chart** distribusi status, **bar chart** buku ditambahkan 6 bulan terakhir, dan **bar kategori favorit**.
- Buku terakhir ditambahkan & daftar koleksi terbaru.
- Seluruh data dihitung langsung dari database milik user yang sedang login.

### Status Membaca
| Key | Label |
| --- | --- |
| `unread` | Belum Dibaca |
| `reading` | Sedang Dibaca |
| `finished` | Selesai Dibaca |

---

## 🛠 Teknologi

| Layer | Teknologi |
| --- | --- |
| Backend | Laravel 13 (PHP 8.4+) |
| Frontend | Blade, Tailwind CSS 3, JavaScript (Vite) |
| Database | MySQL 8 (utf8mb4) — SQLite juga didukung untuk testing/development cepat |
| Auth | Laravel Authentication + Policy + Form Request Validation |
| Package | Composer, NPM |
| VCS | Git & GitHub |

---

## 📁 Struktur Database

Relasi: **satu `User` memiliki banyak `Book` (One-to-Many)**, dengan `books.user_id` sebagai foreign key ke `users.id` (`ON DELETE CASCADE`).

### Tabel `users`
| Kolom | Tipe | Keterangan |
| --- | --- | --- |
| `id` | bigint unsigned | Primary key |
| `name` | varchar(255) | Nama pengguna |
| `email` | varchar(255) | Unique |
| `email_verified_at` | timestamp | Nullable |
| `password` | varchar(255) | Hash bcrypt |
| `remember_token` | varchar(100) | Nullable |
| `created_at`, `updated_at` | timestamp | |

### Tabel `books`
| Kolom | Tipe | Keterangan |
| --- | --- | --- |
| `id` | bigint unsigned | Primary key |
| `user_id` | bigint unsigned | FK → `users.id`, cascade delete, indexed |
| `title` | varchar(255) | Wajib |
| `author` | varchar(255) | Wajib |
| `publisher` | varchar(255) | Wajib |
| `publication_year` | smallint unsigned | Wajib (1000 – tahun depan) |
| `isbn` | varchar(20) | Opsional |
| `category` | varchar(100) | Wajib |
| `description` | text | Opsional |
| `cover_path` | varchar(255) | Opsional, path di `storage/app/public/covers` |
| `reading_status` | varchar(20) | Default `unread`, indexed |
| `created_at` | timestamp | Tanggal buku ditambahkan |
| `updated_at` | timestamp | |

Index tambahan: `(user_id, created_at)`, `(user_id, category)`, `(user_id, reading_status)`, `(user_id, title)`.
Tabel pendukung Laravel: `password_reset_tokens`, `sessions`, `cache`, `cache_locks`, `jobs`, `job_batches`, `failed_jobs`, `migrations`.

> File migration ada di `database/migrations/`, factory di `database/factories/`, seeder di `database/seeders/`, dan referensi DDL MySQL di `database/schema.sql`. **Tidak ada database production atau data pribadi yang diunggah ke repository.**

---

## 🚀 Cara Instalasi (Lokal)

### Prasyarat
- PHP **8.4+** dengan ekstensi `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, `gd`, `zip`
- Composer 2+
- Node.js 20+ & NPM
- MySQL 8+ (atau SQLite untuk mode cepat)

### 1. Clone & Install Dependensi
```bash
git clone <URL_REPOSITORY> bookspace
cd bookspace
composer install
npm install
```

### 2. Konfigurasi Environment
```bash
cp .env.example .env
php artisan key:generate
```

Edit `.env` sesuai MySQL Anda:
```env
APP_NAME=Bookspace
APP_URL=http://localhost:8000
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=bookspace
DB_USERNAME=root
DB_PASSWORD=
```

Buat database:
```bash
mysql -u root -p -e "CREATE DATABASE IF NOT EXISTS bookspace CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
```

### 3. Jalankan Migration & Seeder
```bash
php artisan migrate --seed
```
Seeder membuat **akun demo** untuk mencoba aplikasi:
- Email: `demo@bookspace.test`
- Password: `password`

> Untuk produksi, jalankan `php artisan migrate` **tanpa** `--seed`.

### 4. Storage untuk Cover Buku
```bash
php artisan storage:link
```

### 5. Build Aset & Jalankan Aplikasi
```bash
npm run build
php artisan serve
```
Buka **http://localhost:8000**.

Untuk pengembangan frontend dengan hot-reload:
```bash
npm run dev
```

### Alternatif: SQLite (tanpa MySQL)
```env
DB_CONNECTION=sqlite
DB_DATABASE=database/database.sqlite
```
```bash
touch database/database.sqlite   # Windows: New-Item database/database.sqlite
php artisan migrate --seed
```

---

## 🚀 Deploy ke Railway

Aplikasi ini kompatibel dengan **Railpack** (builder default Railway): PHP 8.4 + FrankenPHP, Composer `--no-dev --optimize-autoloader`, dan `npm run build` otomatis saat build.

1. Buat project baru di Railway → **Deploy from GitHub repo** → pilih `fatanjala-coder/bookspace`.
2. Tambahkan service **MySQL** (`New → Database → MySQL`) dalam project yang sama.
3. Set environment variables pada service web (semua kredensial memakai *reference variables* Railway, bukan hardcode):
   ```env
   APP_NAME=Bookspace
   APP_ENV=production
   APP_DEBUG=false
   APP_KEY=<hasil: php artisan key:generate --show>
   APP_URL=https://<domain>.up.railway.app

   DB_CONNECTION=mysql
   DB_HOST=${{MySQL.MYSQLHOST}}
   DB_PORT=${{MySQL.MYSQLPORT}}
   DB_DATABASE=${{MySQL.MYSQLDATABASE}}
   DB_USERNAME=${{MySQL.MYSQLUSER}}
   DB_PASSWORD=${{MySQL.MYSQLPASSWORD}}

   SESSION_DRIVER=database
   CACHE_STORE=database
   QUEUE_CONNECTION=database
   LOG_CHANNEL=stderr
   FILESYSTEM_DISK=public
   ```
4. **Storage cover persisten**: tambahkan **Volume** pada service web dengan mount path `/app/storage/app/public` (1 replica). Railpack otomatis menjalankan `php artisan storage:link` dan `php artisan migrate --force` saat container start; healthcheck memakai `GET /up`.
5. **Jangan** menjalankan `db:seed` di produksi agar tidak membuat akun demo di database publik.
6. Setiap push ke branch `main` memicu redeploy otomatis via GitHub.

> Alternatif storage: gunakan S3-compatible (Cloudflare R2 / AWS S3) dengan `FILESYSTEM_DISK=s3` + variabel `AWS_*` bila tidak memakai volume.

---

## 🧪 Testing

```bash
php artisan test
```
Cakupan otomatis meliputi: registrasi, login/logout, rate limiting & validasi, CRUD buku, upload/hapus cover, pencarian, filter, pagination, dashboard statistik, profile, relasi Eloquent, cascade delete, dan **authorization antar-user (403)**.

---

## 🔐 Keamanan

- **CSRF Protection** pada seluruh form (`@csrf`).
- **Form Request Validation** (`RegisterRequest`, `LoginRequest`, `BookRequest`, validasi inline profile).
- **Password Hashing** otomatis via Laravel (`hashed` cast / `Hash::make`).
- **Authentication Middleware** (`auth`, `guest`) + **`BookPolicy`** memastikan user hanya dapat mengakses buku miliknya.
- **Semua query di-scope ke `auth()->user()->books()`** menggunakan Eloquent ORM (anti SQL Injection).
- **Validasi upload cover**: wajib gambar, format `jpg/jpeg/png/webp`, maksimal 2 MB, disimpan di `storage/app/public/covers` dengan nama acak.
- `.env` dan file upload tidak di-commit ke Git (lihat `.gitignore`).

---

## 📄 Halaman

1. Login (`/login`)
2. Register (`/register`)
3. Dashboard (`/dashboard`)
4. My Books (`/books`)
5. Add New Book (`/books/create`)
6. Edit Book (`/books/{book}/edit`)
7. Book Detail (`/books/{book}`)
8. Profile / Account Settings (`/profile`)

Sidebar responsif: Dashboard, My Books, Add Book, Profile, Logout — dengan drawer untuk tablet & smartphone.

---

## 📄 Lisensi

MIT License. Silakan gunakan, modifikasi, dan kembangkan sesuai kebutuhan.
