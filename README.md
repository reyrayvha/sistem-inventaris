# Sistem Manajemen Inventaris

Aplikasi web untuk mencatat barang, supplier, dan keluar masuknya stok. Setiap perubahan stok tersimpan di riwayat yang tidak bisa diubah atau dihapus.

Proyek akhir Pengembangan Aplikasi Web, Kelompok 3 Kelas B.

## Fitur

| Fitur | Admin | Petugas |
|---|:---:|:---:|
| Login dan logout | ✅ | ✅ |
| Melihat kategori, barang, dan supplier | ✅ | ✅ |
| Menambah, mengubah, dan menghapus kategori, barang, dan supplier | ✅ | - |
| Mencatat barang masuk, barang keluar, dan penyesuaian stok | ✅ | ✅ |
| Melihat riwayat stok, dashboard, dan peringatan stok minimum | ✅ | ✅ |
| Melihat laporan dan mengunduhnya (PDF dan Excel) | ✅ | ✅ |
| Mengelola akun dan mengatur ulang password | ✅ | - |

**Status:** semua fitur di atas sudah bisa dipakai lewat halaman web.

## Teknologi

| Bagian | Teknologi |
|---|---|
| Backend | Laravel 13, PHP 8.5, Laravel Sanctum |
| Database | MariaDB 12.3 LTS |
| Tampilan | Blade, Tailwind CSS 4, Vite 8 |
| Server | Docker, Nginx |

Alasan pemilihannya ada di [ADR-002](docs/ADR-002-php-dan-vps.md).

## Menjalankan di lokal

Butuh Git, Docker Desktop, dan Node.js 22.12 atau lebih baru. PHP dan Composer tidak perlu dipasang.

Pertama kali, jalankan berurutan:

```bash
docker compose build
docker compose run --rm --no-deps app composer install
cp .env.example .env
docker compose up -d
docker compose exec app php artisan key:generate
docker compose exec app php artisan migrate --seed
npm install
npm run build
```

Buka http://localhost:8080. Untuk memastikan API berjalan, buka http://localhost:8080/api/health.

Selanjutnya cukup `docker compose up -d`. Setelah `git pull`, jalankan juga:

```bash
docker compose exec app composer install
docker compose exec app php artisan migrate
npm install
npm run build
```

### Akun contoh

Dibuat oleh `migrate --seed`, hanya untuk komputer lokal.

| Role | Email | Password |
|---|---|---|
| Admin | `admin@inventaris.id` | `password123` |
| Petugas | `gudang@inventaris.id` | `password123` |

Password ini bisa diganti lewat `SEED_PASSWORD` di `.env` sebelum seeder dijalankan. Di server, `SEED_PASSWORD` wajib diisi.

## Perintah harian

| Perintah | Kegunaan |
|---|---|
| `docker compose up -d` | Menyalakan aplikasi |
| `docker compose down` | Mematikan aplikasi, data tetap tersimpan |
| `docker compose exec app php artisan test` | Menjalankan semua tes |
| `docker compose exec app vendor/bin/pint` | Merapikan format kode PHP |
| `docker compose exec app composer audit` | Mengecek celah keamanan paket |
| `npm run dev` | Memantau perubahan CSS dan JavaScript |

Tes memakai database terpisah, jadi data lokal tidak terhapus.

## Struktur folder

Backend dan tampilan ada dalam satu proyek Laravel, di folder yang berbeda.

```text
app/                 BACKEND
  Http/              Controllers/Api, Middleware, Requests, Resources
  Services/          aturan bisnis stok dan laporan
  Models/ Enums/     data dan pilihan nilai tetap
  Exports/           ekspor Excel
routes/api.php       daftar alamat API
database/            struktur tabel dan data contoh
lang/id/             pesan validasi bahasa Indonesia
tests/               tes otomatis

resources/           TAMPILAN
  views/ css/ js/    halaman, gaya, dan JavaScript
    js/api.js        penghubung halaman ke API
    js/pages/        satu file JavaScript per halaman
routes/web.php       daftar alamat halaman

docker/              konfigurasi lokal
deploy/              konfigurasi server
docs/                dokumentasi
```

Alur dari halaman sampai database dan peta file tiap fitur ada di [Struktur Web](docs/STRUKTUR-WEB.md).

## Dokumentasi

| Dokumen | Isi |
|---|---|
| [Struktur Web](docs/STRUKTUR-WEB.md) | **Baca ini dulu.** Cara tampilan, API, dan database bekerja bersama |
| [Panduan Backend](docs/BACKEND.md) | Cara kerja backend, aturan stok, dan cara mencoba API |
| [API Contract](docs/API-CONTRACT.md) | Semua endpoint, input, respons, dan error |
| [Checklist Backend](docs/CHECKLIST-BACKEND.md) | Yang sudah dan belum selesai |
| [ADR-002](docs/ADR-002-php-dan-vps.md) | Keputusan teknis yang dipakai dan alasannya |
| [ADR-001](docs/ADR-001-techstack-dan-rencana.md) | Rencana awal (React), sudah diganti ADR-002 |
| [Deployment](docs/deployment.md) | Pemasangan di server |

## Aturan kerja tim

1. Jangan commit langsung ke `main`.
2. Buat branch dari `main` terbaru: `feat/`, `fix/`, `docs/`, atau `chore/`, diikuti nama singkat.
3. Pesan commit diawali `feat:`, `fix:`, `docs:`, atau `chore:`.
4. Gabungkan lewat pull request dengan minimal 1 reviewer.
5. Jangan commit file `.env`. Commit `composer.lock` dan `package-lock.json`.

## Domain Proyek

- Domain: `sistemstok.my.id`

## Tim dan Pembagian Peran

| Nama | NIM | Peran |
|---|---|---|
| Farhan Fajar Mutaqien | 1247050117 | Frontend |
| Ferdinan Mahrus | 1247050064 | DevOps |
| Fikri Ahmad Ramdani | 1247050003 | Ketua / Project Manager |
| Lia Nurlaila | 1247040039 | Backend A |
| M. Caesar Rayvha Ul Haque | 1247050130 | Backend B |
| Meutia Hasna Syahida | 1247050079 | Analis Sistem & Database |