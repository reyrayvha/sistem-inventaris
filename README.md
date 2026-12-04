# Sistem Manajemen Inventaris

Proyek akhir Pengembangan Aplikasi Web, Kelompok 3 Kelas B.

## Techstack

Laravel 13, PHP 8.5, MariaDB 12.3 LTS, Blade, Tailwind CSS 4, Vite 8, Nginx.

Alasan dan rencana: [docs/ADR-002-php-dan-vps.md](docs/ADR-002-php-dan-vps.md)

## Menjalankan di lokal

Butuh Docker Desktop dan Node.js 22.12 atau lebih baru. PHP dan Composer tidak perlu dipasang.

Pertama kali:

```bash
docker compose build
docker compose run --rm --no-deps app composer install
cp .env.example .env
docker compose up -d
docker compose exec app php artisan key:generate
docker compose exec app php artisan migrate
npm install
npm run build
```

Selanjutnya cukup `docker compose up -d`. Saat mengubah tampilan, jalankan `npm run dev`.

- Web: http://localhost:8080
- API: http://localhost:8080/api/health
- Database: localhost:3307

## Perintah harian

```bash
docker compose exec app php artisan test
docker compose exec app php artisan make:model Item -m
docker compose exec app composer audit
docker compose down
```

## Struktur folder

```text
app/
  Enums/  Models/  Policies/  Services/
  Http/   Controllers/{Api,Web}/  Middleware/  Requests/
resources/views/   satu folder per fitur
routes/            web.php, api.php
database/          migrations/, seeders/
docker/            konfigurasi lokal
deploy/            konfigurasi server (diisi saat deploy)
docs/              dokumen perancangan
```

Aturan bisnis stok ditulis di `app/Services`.

## Aturan kerja tim

1. Jangan commit langsung ke `main` setelah commit awal.
2. Buat branch `feat/nama-fitur` atau `fix/nama-bug`.
3. Pesan commit diawali `feat:`, `fix:`, `docs:`, atau `chore:`.
4. Gabungkan lewat pull request dengan minimal 1 reviewer.
5. Jangan commit file `.env`. Commit `composer.lock` dan `package-lock.json`.
