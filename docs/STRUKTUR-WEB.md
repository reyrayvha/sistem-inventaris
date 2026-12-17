# Struktur Web

Untuk semua anggota tim. Isinya menjelaskan bagaimana tampilan, API, dan database bekerja bersama, serta di file mana tiap fitur berada.

## 1. Gambaran

Tampilan dan backend ada dalam satu proyek Laravel, tetapi tugasnya terpisah.

| Bagian | Tugas | Letak |
|---|---|---|
| Halaman (Blade) | Kerangka halaman: judul, form, dan tabel kosong | `resources/views` |
| JavaScript | Mengambil data dari API, mengisi tabel, dan mengirim form | `resources/js` |
| Gaya (Tailwind CSS) | Warna, ukuran, dan tata letak | `resources/css` dan class di file Blade |
| API | Memeriksa hak akses dan input, lalu menjalankan aturan | `routes/api.php` dan `app` |
| Database (MariaDB) | Menyimpan data | Struktur tabel di `database/migrations` |

**Halaman tidak pernah membaca database langsung.** Data selalu diambil lewat API.

## 2. Alur membuka halaman

Satu halaman dibuka dalam dua langkah: kerangkanya dulu, lalu datanya.

```mermaid
sequenceDiagram
    participant B as Browser
    participant L as Laravel
    participant D as MariaDB
    B->>L: Buka /items
    L->>L: Sudah login dan akun aktif?
    L-->>B: Kerangka halaman (HTML)
    B->>L: JavaScript memanggil GET /api/items
    L->>D: Ambil data barang
    D-->>L: Data barang
    L-->>B: Data dalam bentuk JSON
    B->>B: JavaScript mengisi tabel
```

Di depan Laravel ada Nginx, yang menerima semua request dari browser lalu meneruskannya.

JavaScript tahu halaman mana yang sedang dibuka dari `data-page` di tag `<body>`. [`app.js`](../resources/js/app.js) membaca nilai itu, lalu menjalankan file yang sesuai di `resources/js/pages`.

## 3. Peta fitur

Cari fiturnya di sini untuk mengetahui file yang perlu dibuka.

| Fitur | Alamat halaman | Blade (`resources/views`) | JavaScript (`resources/js/pages`) | API (`/api`) | Controller |
|---|---|---|---|---|---|
| Login | `/login` | `auth/login` | `login.js` | `/auth/login` | `AuthController` |
| Dashboard | `/dashboard` | `dashboard/index` | `dashboard.js` | `/dashboard/summary` | `DashboardController` |
| Barang dan kategori | `/items` | `items/index` | `items.js` | `/items`, `/categories` | `ItemController`, `CategoryController` |
| Supplier | `/suppliers` | `suppliers/index` | `suppliers.js` | `/suppliers` | `SupplierController` |
| Barang masuk | `/transactions/stock-in` | `transactions/stock-in` | `transactions.js` | `/transactions/in` | `TransactionController` |
| Barang keluar | `/transactions/stock-out` | `transactions/stock-out` | `transactions.js` | `/transactions/out` | `TransactionController` |
| Stok dan penyesuaian | `/stock` | `stock/index` | `stock.js` | `/items`, `/transactions/adjustment` | `ItemController`, `TransactionController` |
| Riwayat | `/histories` | `histories/index` | `histories.js` | `/histories` | `HistoryController` |
| Laporan | `/reports` | `reports/index` | `reports.js` | `/reports`, `/reports/export` | `ReportController` |
| Kelola user (Admin) | `/users` | `users/index` | `users.js` | `/users` | `UserController` |

Semua nama di kolom Blade berakhiran `.blade.php`. Tombol **Keluar** ada di setiap halaman dan ditangani `app.js`.

### File yang dipakai bersama

| File | Kegunaan |
|---|---|
| `routes/web.php` | Daftar alamat halaman |
| `routes/api.php` | Daftar alamat API |
| `resources/views/components/app-layout.blade.php` | Menu samping dan bingkai semua halaman setelah login |
| `resources/views/components/guest-layout.blade.php` | Bingkai halaman login |
| `resources/js/api.js` | Satu-satunya tempat yang memanggil API |
| `resources/js/ui.js` | Pesan berhasil atau gagal, pengisi tabel, dan form |

## 4. Contoh lengkap: mencatat barang masuk

Petugas mencatat 20 barang masuk, dan stok sebelumnya 4.

| Langkah | Yang terjadi | File |
|---|---|---|
| 1 | Petugas mengisi form, lalu menekan **Simpan Barang Masuk** | `stock-in.blade.php` |
| 2 | JavaScript mengambil isi form | `transactions.js` |
| 3 | Data dikirim ke `POST /api/transactions/in` | `api.js` |
| 4 | Laravel mencari fungsi untuk alamat itu | `routes/api.php` |
| 5 | Diperiksa: sudah login dan akunnya aktif? | `auth:sanctum`, `EnsureAccountIsActive` |
| 6 | Diperiksa: barang dan supplier ada, jumlah minimal 1? | `StockInRequest` |
| 7 | Controller meneruskan data ke service | `TransactionController` |
| 8 | Stok dihitung, 4 + 20 = 24. Transaksi, stok, dan riwayat disimpan bersama | `StockService` |
| 9 | Hasilnya disusun menjadi JSON dan dikirim dengan status 201 | `TransactionResource` |
| 10 | Muncul pesan "Barang masuk berhasil disimpan", lengkap dengan stok 4 → 24 | `transactions.js`, `ui.js` |

Data tidak disimpan kalau ada pemeriksaan yang gagal. Gagal di langkah 5 membuat pengguna kembali ke halaman login. Gagal di langkah 6 menampilkan pesan kesalahan di atas form.

## 5. Hak akses Admin dan Petugas

Hak akses dijaga di tiga tempat:

| Tempat | Contoh untuk Petugas |
|---|---|
| Tampilan | Menu Pengelola User dan tombol tambah, ubah, hapus tidak muncul |
| Alamat halaman | Membuka `/users` ditolak (403) |
| API | Menghapus barang langsung lewat API ditolak (403) |

Menyembunyikan tombol saja tidak cukup, karena API masih bisa dipanggil tanpa lewat tampilan. Jadi pengaman utamanya ada di API.

## 6. Mengubah sesuatu

| Yang ingin diubah | Buka |
|---|---|
| Teks, form, atau warna halaman | File Blade halaman itu |
| Menu samping | `app-layout.blade.php` |
| Isi tabel atau aksi tombol | File di `resources/js/pages` |
| Aturan input | File di `app/Http/Requests` |
| Aturan stok | `app/Services/StockService.php` |
| Struktur tabel | Buat migration baru di `database/migrations` |

Setelah mengubah Blade, JavaScript, atau CSS, jalankan `npm run build`, atau biarkan `npm run dev` menyala selama bekerja.

## 7. Mulai baca dari mana

Semua anggota sebaiknya membaca bagian 1 sampai 5 dokumen ini, lalu lanjut sesuai peran.

| Peran | Lanjut ke |
|---|---|
| Project Manager | [README](../README.md), [Checklist Backend](CHECKLIST-BACKEND.md) |
| Analis Sistem dan Database | [Panduan Backend](BACKEND.md) bagian 3, `database/migrations` |
| Backend | [Panduan Backend](BACKEND.md), [API Contract](API-CONTRACT.md) |
| Frontend | `resources/views`, `resources/js`, [API Contract](API-CONTRACT.md) |
| DevOps | [Deployment](deployment.md), folder `docker` dan `deploy` |
