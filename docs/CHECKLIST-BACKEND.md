# Checklist Backend

Acuan: [API-CONTRACT.md](API-CONTRACT.md) dan [ADR-002](ADR-002-php-dan-vps.md).

## Alur tiap tahap

1. Buat branch `feat/...` dari `main` terbaru.
2. Pahami aturan fiturnya.
3. Tulis kode: migration/model → request → service → controller → route.
4. Tulis tes.
5. Jalankan di Docker dan coba kasus berhasil serta gagal.
6. Commit, push, pull request, review, gabung.

Satu tahap dianggap **selesai** jika semua kotaknya tercentang dan `php artisan test` lolos.

## Sebelum mulai

- [ ] Jobdesk kelompok sudah dibagi
- [ ] API Contract disetujui
- [ ] Diputuskan: Petugas boleh penyesuaian stok atau tidak
- [ ] Diputuskan: perlu reset password atau tidak
- [ ] Dosen mengizinkan Laravel
- [x] Repo GitHub dan struktur folder
- [x] Docker: PHP, Nginx, MariaDB

## Tahap 1: Skema database (Analis & Database, sudah di `main`)

- [x] Migration semua tabel, seeder, dan trigger riwayat
- [x] Model, relasi, dan enum
- [x] CHECK stok dan jumlah, satu riwayat per transaksi (`feat/transactions`)
- [ ] Selaraskan kolom dengan ERD (`created_at`, `updated_at`, `remember_token`) atau perbarui ERD
- [ ] Password akun contoh tidak ditulis di kode

## Tahap 2: Login dan hak akses (`feat/auth`)

- [x] Login, logout, profil (`/auth/...`)
- [x] Format respons dan error yang seragam
- [x] Batas percobaan login
- [x] Middleware role Admin
- [x] Tolak akun nonaktif di setiap request
- [x] Tes: salah password, akun nonaktif, Petugas ditolak (403)

## Tahap 3: Kelola akun (`feat/users`)

- [ ] Daftar dan tambah akun (Admin)
- [ ] Aktifkan/nonaktifkan; tidak bisa menonaktifkan diri sendiri
- [ ] Tes

## Tahap 4: Master data

Kategori dikerjakan pertama sebagai contoh pola untuk dua lainnya.

- [ ] CRUD kategori (`feat/categories`)
- [x] CRUD supplier (`feat/suppliers`)
- [ ] CRUD barang, pencarian dan filter (`feat/items`)
- [ ] Tolak hapus data yang masih dipakai (409)
- [ ] Stok tidak bisa diubah lewat CRUD barang
- [ ] Tes: Petugas hanya bisa melihat

## Tahap 5: Transaksi stok (`feat/transactions`)

Bagian paling penting.

- [x] `StockService`: satu transaksi database dengan `lockForUpdate()`
- [x] Barang masuk
- [x] Barang keluar, tolak jika stok kurang
- [x] Penyesuaian stok, tolak selisih nol
- [x] Setiap perubahan menulis `stock_histories`
- [ ] Riwayat terkunci: trigger sudah ada, user database terpisah belum
- [x] Tes: stok tidak pernah minus, termasuk input bersamaan
- [x] Tes: gagal di tengah proses tidak mengubah apa pun
- [x] Tes: ubah/hapus riwayat ditolak database

## Tahap 6: Pemantauan dan laporan

- [ ] Riwayat dengan filter dan halaman (`feat/histories`)
- [ ] Ringkasan dashboard (`feat/dashboard`)
- [ ] Laporan dengan filter tanggal WIB (`feat/reports`)
- [ ] Ekspor PDF
- [ ] Ekspor Excel
- [ ] Tes

## Tahap 7: Finalisasi

- [ ] Sambungkan dengan tampilan bersama tim frontend
- [ ] Semua skenario use case lulus
- [ ] `composer audit` bersih
- [ ] Salin API Contract ke laporan bagian G

## Deploy (pembagian tugas perlu disepakati)

Sebaiknya dicoba setelah tahap 2, jangan menunggu akhir.

- [ ] VPS dan domain tersedia
- [ ] Nginx, PHP-FPM, MariaDB, firewall, HTTPS
- [ ] `APP_DEBUG=false` dan backup database
