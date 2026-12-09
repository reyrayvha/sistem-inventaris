# ADR-002: Laravel dan Deploy Mandiri di VPS

**Status:** Diterima untuk framework (Laravel); rincian lain masih usulan
**Tanggal:** 4 Desember 2026
**Penentu:** Kelompok 3 Kelas B

## 1. Konteks

- Dosen tidak memperbolehkan Vercel karena terlalu mudah; tim diminta membangun dari awal.
- Bahasa yang dipakai PHP, dengan framework Laravel.
- Teknologi harus versi terbaru yang masih mendapat perbaikan keamanan.

**Perlu dipastikan ke dosen:** penggunaan Laravel sesuai dengan maksud "dari awal", dan apakah hosting wajib VPS.

## 2. Versi (diperiksa 4 Desember 2026)

| Bagian | Versi | Catatan |
|---|---|---|
| Laravel | 13.x | Perbaikan keamanan sampai 17 Maret 2028. Laravel 11 ke bawah sudah tidak didukung |
| PHP | 8.5.x | Dalam rentang dukungan Laravel 13 (8.3–8.5). PHP 8.6 baru rilis November 2026, belum dipakai |
| MariaDB | 12.3 LTS | Didukung sampai Juni 2029. Seri 13.x bukan LTS |
| Tailwind CSS | 4.x | |
| Vite | 8.x | Hanya untuk membangun aset |
| Server | Ubuntu Server LTS, Nginx | Pakai rilis yang masih didukung saat server dibuat |

Versi persis dikunci oleh `composer.lock` dan `package-lock.json`.

### Menjaga tetap aman
Versi baru saja tidak cukup.

1. Commit file lock; semua anggota memakai versi yang sama.
2. Jalankan `composer audit` dan `npm audit` sebelum rilis.
3. Ambil patch rutin (`composer update`), lalu jalankan tes.
4. `APP_DEBUG=false` di server; `.env` tidak di-commit.
5. Aktifkan pembaruan keamanan otomatis di server.

## 3. Keputusan

| Bagian | Pilihan | Alasan |
|---|---|---|
| Tampilan | Blade, Tailwind, JavaScript (`fetch`) | Satu aplikasi, mengikuti mockup |
| API | `/api/*` berformat JSON | Bagian G laporan meminta API Contract |
| Autentikasi | Laravel Sanctum mode cookie session; login ditulis sendiri | Tanpa registrasi publik; akun hanya dibuat Admin |
| Hak akses | Middleware role dan Policy | Dicek di server |
| Validasi | Form Request | Aturan terpisah dari controller |
| Database | Eloquent, migration, seeder | Bawaan Laravel |
| PDF dan Excel | `barryvdh/laravel-dompdf`, `maatwebsite/excel` | Terpasang (dompdf 3.1, excel 4.0); pembuatan laporan belum diuji |
| Pengujian | Pest atau PHPUnit | Bawaan Laravel |
| Lokal | Docker Compose (PHP-FPM, Nginx, MariaDB) | Lingkungan sama untuk semua anggota |

### Opsi yang tidak dipilih
- **PHP native:** keamanan dasar harus dibuat sendiri.
- **Starter kit Livewire:** cepat, tetapi tidak menghasilkan REST API dan membawa fitur registrasi yang tidak dibutuhkan.
- **Shared hosting:** kemungkinan tidak memenuhi tujuan dosen.

## 4. Arsitektur

```text
Browser ──HTTPS──> Nginx ──> PHP-FPM (Laravel) ──> MariaDB

Route → Middleware → Form Request → Controller → Service → Model
```

Aturan stok hanya ada di Service.

## 5. Struktur folder (tambahan di atas bawaan Laravel)

```text
app/
├── Enums/                 Role, JenisTransaksi
├── Http/
│   ├── Controllers/Api/
│   ├── Controllers/Web/
│   ├── Middleware/
│   └── Requests/
├── Models/
├── Policies/
└── Services/
resources/views/           layouts/, components/, satu folder per fitur
routes/                    web.php, api.php
database/                  migrations/, seeders/
tests/                     Feature/, Unit/
docker/                    konfigurasi lokal
deploy/                    konfigurasi Nginx, skrip deploy dan backup
docs/
```

## 6. Aturan penting

Skema database mengikuti ERD di laporan bagian D (Gambar 7), menggantikan usulan ADR-001 bagian 6.3. Draf API diganti [API-CONTRACT.md](API-CONTRACT.md). Cara kerja git, uji wajib, dan tahapan tetap berlaku.

| Hal | Cara |
|---|---|
| Stok bersamaan | `DB::transaction` dengan `lockForUpdate()` |
| Riwayat permanen | User database aplikasi hanya diberi `SELECT` dan `INSERT` pada `transactions` dan `stock_histories`, ditambah trigger penolak `UPDATE`/`DELETE`. Migration memakai user terpisah |
| Akun nonaktif | Dicek di setiap request |
| CSRF dan XSS | Proteksi CSRF bawaan; Blade `{{ }}`; di JavaScript pakai `textContent` |
| Login | Rate limit; session diperbarui setelah login |
| Pembagian peran | 1 lead dan server, 2 backend, 2 tampilan, 1 QA dan dokumentasi |

## 7. Rencana deploy

1. Siapkan VPS dan arahkan domain/subdomain.
2. User non-root, SSH key, firewall (port 22, 80, 443).
3. Pasang Nginx, PHP-FPM, MariaDB, Composer, Git.
4. MariaDB hanya menerima koneksi lokal.
5. Clone repo, `composer install --no-dev`, buat `.env`, `php artisan key:generate`, migration.
6. Bangun aset, arahkan root Nginx ke `public/`.
7. HTTPS dengan Certbot.
8. `php artisan optimize`, jadwalkan backup database.

## 8. Tindak lanjut

- [x] Ganti kerangka React + Express dengan proyek Laravel
- [ ] Konfirmasi ke dosen soal Laravel dan VPS
- [ ] Tentukan VPS, domain, dan penanggung biaya
- [ ] Buat repo GitHub

## Sumber

- [Laravel: Release Notes](https://laravel.com/docs/master/releases)
- [PHP: End-of-life dates](https://www.herodevs.com/blog-posts/php-end-of-life-dates-support-timeline-for-every-version-2026)
- [MariaDB 12.3 LTS](https://mariadb.org/mariadb-server-12-3-lts-released/)
