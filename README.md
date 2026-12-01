# PortalBerita â€” Tugas Pra-UAS Framework Programming

Aplikasi blog berita Laravel + Tailwind CSS + FlyonUI + Alpine.js.
Mencakup Pertemuan 11 (login admin), Pertemuan 12 (CRUD kategori & berita),
dan Pertemuan 13 (halaman pengunjung: beranda, slider, detail berita, kategori).

## Fitur

- Login admin dengan middleware `role:admin`
- CRUD Kategori (slug otomatis, kategori berisi berita tidak bisa dihapus)
- CRUD Berita (gambar, status terbit/draft, tanda tampil di slider, pratinjau gambar)
- Dashboard statistik
- Beranda dengan slider otomatis Alpine.js (berhenti saat mouse di atas slider)
- Halaman detail berita (slug, waktu baca, berita terkait) dan halaman per kategori
- Pagination berbahasa Indonesia

## Cara menjalankan

```bash
composer install
cp .env.example .env        # Windows: copy .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
npm install
npm run build               # atau: npm run dev
php artisan serve
```

Akun admin: `admin@portalberita.test` / `password`

## Struktur penting

| Bagian | Lokasi |
|---|---|
| Route pengunjung & admin | `routes/web.php` |
| Controller pengunjung | `app/Http/Controllers/NewsController.php` |
| Controller admin | `app/Http/Controllers/Admin/` |
| Middleware role | `app/Http/Middleware/EnsureUserIsAdmin.php` |
| Layout & tampilan | `resources/views/{layouts,front,admin,components}/` |
| Slider Alpine.js | `resources/views/front/home.blade.php` |
| Seeder data contoh | `database/seeders/` |
| Database MySQL (skema + data) | `database/portal_berita.sql` |

## Jawaban tugas

Jawaban pertanyaan Pertemuan 12 & 13 (termasuk screenshot) ada di
`docs/Tugas-Pra-UAS-23210035.pdf`.


