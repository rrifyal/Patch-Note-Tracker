# Patch Note Tracker

Aplikasi web sederhana untuk mencatat dan menampilkan patch note game. Dibangun sebagai **Laravel monolith** dengan **Blade + Bootstrap 5 (CDN)**. Semua data diinput manual lewat form CRUD — tidak ada integrasi API game.

## Tech Stack

- Laravel 13
- Blade (tanpa React/Vue/Next.js)
- Bootstrap 5.3 via CDN
- Laravel Breeze (Blade) untuk autentikasi
- SQLite (default, paling simpel)

## Cara Menjalankan

```bash
# 1. Install dependency PHP
composer install

# 2. Siapkan environment (lewati kalau .env sudah ada)
cp .env.example .env          # Linux/macOS
copy .env.example .env        # Windows (cmd)
php artisan key:generate

# 3. Siapkan database SQLite
#    database/database.sqlite tidak ikut di repo, buat file kosong:
touch database/database.sqlite                              # Linux/macOS
New-Item database\database.sqlite -ItemType File -Force     # Windows PowerShell

# 4. Migrate + seed data dummy (wajib: database masih kosong)
php artisan migrate --seed

#    Untuk reset total (hapus semua data lalu seed ulang):
#    php artisan migrate:fresh --seed

# 5. Jalankan server
php artisan serve
```

Catatan: `npm install && npm run build` **tidak diperlukan** — semua tampilan memakai Bootstrap 5 dari CDN dan tidak ada `@vite` di view mana pun.

Buka http://127.0.0.1:8000.

### Akun demo

| Email | Password |
| --- | --- |
| `admin@patchnote.test` | `admin123` |
| `admin@example.com` | `password` |

Kedua akun di atas sama-sama bisa CRUD (tidak ada perbedaan role).

Bisa juga register akun baru lewat halaman `/register` (semua user yang login boleh CRUD, sesuai blueprint tanpa role/permission library).

## Halaman & Route

| URL | Akses | Keterangan |
| --- | --- | --- |
| `/` | Publik | Daftar semua game |
| `/games` | Publik | Daftar semua game |
| `/games/{game}` | Publik | Detail game + timeline patch note, filter tipe perubahan |
| `/patch-notes/{patchNote}` | Publik | Detail patch note, perubahan dikelompokkan per tipe |
| `/games/create` | Login | Tambah game |
| `/games/{game}/edit` | Login | Edit game |
| `/games/{game}/patch-notes/create` | Login | Tambah patch note |
| `/games/{game}/patch-notes/{patchNote}/edit` | Login | Edit patch note |
| `/patch-notes/{patchNote}/changes/create` | Login | Tambah perubahan |
| `/patch-notes/{patchNote}/changes/{change}/edit` | Login | Edit perubahan |
| `/login`, `/register` | Publik | Autentikasi (Breeze) |

## Struktur Data

- **Game** — `nama`, `genre`, `developer`, `gambar` (URL cover opsional)
- **PatchNote** — milik Game; `versi`, `tanggal_rilis`, `judul`, `ringkasan`
- **GameChange** — milik PatchNote; `tipe` (`buff`, `nerf`, `fix`, `fitur_baru`), `target`, `deskripsi`

Relasi memakai cascade delete: menghapus game ikut menghapus patch note & perubahannya.

## Warna Badge Tipe Perubahan

| Tipe | Warna |
| --- | --- |
| `buff` | Hijau (`success`) |
| `nerf` | Merah (`danger`) |
| `fix` | Kuning (`warning`) |
| `fitur_baru` | Biru (`primary`) |

## Testing Manual

Sudah dicoba end-to-end dan lulus:

- [x] Register & login jalan (Breeze)
- [x] Guest hanya bisa melihat; akses CRUD diarahkan ke login dan tombol CRUD tidak muncul
- [x] Tambah game baru muncul di index
- [x] Tambah patch note muncul di detail game (urut tanggal rilis terbaru)
- [x] Tambah perubahan muncul di detail patch note, dikelompokkan per tipe
- [x] Filter tipe perubahan via query string (`?tipe=buff`) jalan
- [x] Edit & hapus di ketiga level jalan
- [x] Logout kembali ke mode guest
