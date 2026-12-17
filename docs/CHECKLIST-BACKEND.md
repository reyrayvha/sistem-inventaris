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

- [x] Jobdesk kelompok sudah dibagi
- [ ] API Contract disetujui
- [x] Diputuskan: Petugas boleh penyesuaian stok
- [x] Diputuskan: reset password dilakukan oleh Admin
- [ ] Dosen mengizinkan Laravel
- [x] Repo GitHub dan struktur folder
- [x] Docker: PHP, Nginx, MariaDB

## Tahap 1: Skema database (Analis & Database, sudah di `main`)

- [x] Migration semua tabel, seeder, dan trigger riwayat
- [x] Model, relasi, dan enum
- [x] CHECK stok dan jumlah, satu riwayat per transaksi (`feat/transactions`)
- [ ] Selaraskan kolom dengan ERD (`created_at`, `updated_at`, `remember_token`) atau perbarui ERD
- [x] Password akun contoh di produksi wajib dari `SEED_PASSWORD`

## Tahap 2: Login dan hak akses (`feat/auth`)

- [x] Login, logout, profil (`/auth/...`)
- [x] Format respons dan error yang seragam
- [x] Batas percobaan login
- [x] Middleware role Admin
- [x] Tolak akun nonaktif di setiap request
- [x] Tes: salah password, akun nonaktif, Petugas ditolak (403)

## Tahap 3: Kelola akun (`feat/users`)

- [x] Daftar dan tambah akun (Admin)
- [x] Aktifkan/nonaktifkan; tidak bisa menonaktifkan diri sendiri
- [x] Reset password oleh Admin, sesi lama user dihapus (`feat/reset-password`)
- [x] Tes

## Tahap 4: Master data

Kategori dikerjakan pertama sebagai contoh pola untuk dua lainnya.

- [x] CRUD kategori (`feat/categories`)
- [x] CRUD supplier (`feat/suppliers`)
- [x] CRUD barang, pencarian dan filter (`feat/items`)
- [x] Tolak hapus data yang masih dipakai (409)
- [x] Stok tidak bisa diubah lewat CRUD barang
- [x] Tes: Petugas hanya bisa melihat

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

- [x] Riwayat dengan filter dan halaman (`feat/reports`)
- [x] Ringkasan dashboard (`feat/reports`)
- [x] Laporan dengan filter tanggal WIB (`feat/reports`)
- [x] Ekspor PDF
- [x] Ekspor Excel, aman dari formula injection
- [x] Tes

## Tahap 7: Finalisasi

- [x] Pesan validasi bahasa Indonesia (`feat/keamanan`)
- [x] Batas request umum dan error 500 tanpa detail (`feat/keamanan`)
- [x] Sambungkan dengan tampilan (`feat/sambung-tampilan-api`)
- [ ] Semua skenario use case lulus
- [x] `composer audit` bersih (16 Desember 2026, cek ulang sebelum deploy)
- [ ] Salin API Contract ke laporan bagian G

## Deploy (pembagian tugas perlu disepakati)

Sebaiknya dicoba setelah tahap 2, jangan menunggu akhir.

- [ ] VPS dan domain tersedia
- [ ] Nginx, PHP-FPM, MariaDB, firewall, HTTPS
- [ ] `APP_DEBUG=false` dan backup database
