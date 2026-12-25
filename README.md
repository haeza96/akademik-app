# Akademik App (Laravel 12)

Aplikasi web terpadu berbasis **Laravel 12** yang menggabungkan dua modul praktikum:

1. **CRUD Data Mahasiswa AJAX** — Pengelolaan data mahasiswa tanpa reload halaman menggunakan **Vanilla JavaScript (ES6+)** dan **Fetch API**.
2. **Upload & File Storage** — Pengelolaan dokumen privat beserta multi-lampiran menggunakan disk `local` (`storage/app/private`) dan foto profil menggunakan disk `public` (`storage/app/public`).

---

## Fitur Utama

### 1. CRUD Mahasiswa AJAX (`/mahasiswa-ajax`)
- **Read, Search, Filter, & Pagination**: Pencarian (`nim`, `nama`, `email`, `telepon`) dengan debounce `300ms`, filter program studi, pembatalan request lama memakai `AbortController`, dan pagination 10 data per halaman.
- **Create, Update, & Delete tanpa reload**: Menggunakan `fetch()` dengan header `Accept: application/json` dan `X-CSRF-TOKEN`.
- **Validasi 422 & Proteksi 409**: Pesan error validasi ditampilkan langsung di bawah masing-masing input; penghapusan mahasiswa yang masih memiliki KRS ditolak dengan status `409`.
- **XSS-safe DOM**: Rendering baris tabel menggunakan `textContent`.

### 2. Pengelolaan Dokumen, Lampiran, & Foto Profil
- **Dokumen Privat (`/dokumen`)**: Upload dokumen (`pdf`, `doc`, `docx`, maks 5 MB) ke disk `local`, edit metadata/ganti file dengan pembersihan file lama otomatis (`FileStorageService`), pencarian judul/nama file, filter kategori (`Proposal`, `Laporan`, `Surat`, `Lainnya`), serta download terotorisasi melalui `DokumenPolicy` (hanya pemilik atau `admin`).
- **Multi-Lampiran (`/dokumen/{dokumen}/lampiran`)**: Upload hingga 5 lampiran sekaligus (`pdf`, `jpg`, `jpeg`, `png`, maks 5 MB per file), download, dan hapus per lampiran.
- **Foto Profil Publik (`/foto-profil`)**: Upload foto (`jpg`, `jpeg`, `png`, `webp`, maks 2 MB, min `300x300` px) ke disk `public` dengan preview real-time sebelum upload (`URL.createObjectURL`).

### 3. Autentikasi
- Login dan logout berbasis session Laravel (`/login`, `/logout`).

---

## Teknologi

- **Backend:** PHP 8.2+ (diuji pada PHP 8.5.4), Laravel Framework 12.77.0, SQLite
- **Frontend:** Blade Templates, Vanilla JavaScript ES6+ (`Fetch API`, `AbortController`, `URLSearchParams`, `URL.createObjectURL`)
- **Testing:** PHPUnit (`RefreshDatabase`, `Storage::fake()`)

---

## Cara Instalasi & Menjalankan

```bash
git clone https://github.com/haeza96/akademik-app.git
cd akademik-app

composer install
cp .env.example .env
php artisan key:generate

touch database/database.sqlite
php artisan migrate --seed
php artisan storage:link

php artisan serve
```

Buka `http://127.0.0.1:8000` di browser.

### Akun Demo (dari `DatabaseSeeder`)

| Role | Email | Password |
| :--- | :--- | :--- |
| Admin | `admin@akademik.test` | `password` |
| User | `user@akademik.test` | `password` |

---

## Pengujian Otomatis

```bash
php artisan test
```

Cakupan test (`tests/Feature/`):
- `MahasiswaAjaxTest.php` — autentikasi, CRUD JSON, validasi duplikat (`422`), filter pencarian, pagination, dan `404` setelah hapus.
- `FileUploadStorageTest.php` — validasi ukuran/tipe file, upload dokumen ke disk `local`, otorisasi download (`403` vs `200`), replace file, multi-lampiran, hapus dokumen beserta lampiran, dan upload foto profil ke disk `public`.
