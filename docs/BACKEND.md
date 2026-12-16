# Panduan Backend

Untuk anggota tim atau siapa pun yang ingin memahami cara kerja backend. Daftar lengkap endpoint ada di [API-CONTRACT.md](API-CONTRACT.md).

## 1. Gambaran

Backend menyediakan **API**: alamat yang dipanggil tampilan untuk mengambil atau mengubah data. Datanya berbentuk JSON. Tampilan tidak pernah mengakses database langsung.

Setiap request melewati langkah yang sama:

```mermaid
flowchart TD
    A["Tampilan mengirim request"] --> B["routes/api.php: mencari fungsi yang sesuai"]
    B --> C["Middleware: sudah login? akun aktif? Admin?"]
    C --> D["Form Request: inputnya benar?"]
    D --> E["Controller: mengatur jalannya proses"]
    E --> F["Service: menjalankan aturan bisnis"]
    F --> G["Model: membaca dan menyimpan ke database"]
    G --> H["Resource: menyusun balasan JSON"]
```

Request yang gagal di satu langkah langsung ditolak dan tidak sampai ke database. Fitur sederhana seperti kategori tidak memakai Service; Controller langsung memakai Model.

## 2. Letak kode

| Fitur | Controller | Tes |
|---|---|---|
| Login | `AuthController` | `AuthTest` |
| Akun | `UserController` | `UserTest`, `ResetPasswordTest` |
| Kategori | `CategoryController` | `CategoryTest` |
| Barang | `ItemController` | `ItemTest` |
| Supplier | `SupplierController` | `SupplierTest` |
| Transaksi stok | `TransactionController` + `StockService` | `TransactionTest` |
| Riwayat | `HistoryController` | `ReportTest` |
| Dashboard | `DashboardController` | `ReportTest` |
| Laporan dan ekspor | `ReportController` + `ReportService` | `ReportTest` |
| Keamanan umum | - | `SecurityTest` |

Controller ada di `app/Http/Controllers/Api`, service di `app/Services`, dan tes di `tests/Feature`.

## 3. Database

```mermaid
erDiagram
    categories ||--o{ items : "mengelompokkan"
    items ||--o{ transactions : "dicatat di"
    suppliers |o--o{ transactions : "memasok"
    users ||--o{ transactions : "mencatat"
    transactions ||--|| stock_histories : "menghasilkan"
```

- `items.stok_saat_ini` menyimpan stok terbaru.
- `transactions` menyimpan kejadiannya: masuk, keluar, atau penyesuaian.
- `stock_histories` menyimpan stok sebelum dan sesudah setiap transaksi.

## 4. Aturan stok

Stok hanya berubah lewat [`StockService`](../app/Services/StockService.php). Form tambah atau ubah barang tidak bisa mengubah stok.

| Jenis | Yang diisi | Aturan |
|---|---|---|
| Masuk | Barang, supplier, jumlah | Stok bertambah |
| Keluar | Barang, jumlah, keterangan | Ditolak jika jumlah melebihi stok |
| Penyesuaian | Barang, stok aktual, keterangan | Ditolak jika sama dengan stok tercatat |

Contoh: stok 15, lalu keluar 5.

1. Baris barang dikunci (`lockForUpdate`). Transaksi lain untuk barang yang sama harus menunggu.
2. Sistem mengecek stok: 5 tidak melebihi 15, jadi boleh.
3. Transaksi disimpan, stok menjadi 10, dan riwayat mencatat 15 → 10.
4. Kunci dilepas.

Langkah 1 sampai 4 berada dalam satu transaksi database: **berhasil semua atau batal semua**. Tanpa kunci di langkah 1, dua orang yang mengeluarkan barang bersamaan bisa sama-sama membaca stok 15 dan hasil akhirnya salah.

Database juga menjaga aturan ini:
- `CHECK` menolak stok di bawah nol.
- Trigger menolak perubahan atau penghapusan transaksi dan riwayat.

Salah input diperbaiki dengan transaksi **penyesuaian**, bukan dengan mengubah transaksi lama.

## 5. Keamanan

| Perlindungan | Cara kerjanya |
|---|---|
| Password | Disimpan sebagai hash dan tidak pernah dikirim di balasan |
| Login | Cookie session; maksimal 5 percobaan per menit untuk satu email dari satu IP |
| Hak akses | Role dicek di backend pada setiap request |
| Akun nonaktif | Langsung kehilangan akses, walaupun masih login |
| Reset password | Semua sesi login user tersebut dihapus |
| CSRF | Request yang mengubah data wajib membawa token |
| Batas request | 120 per menit untuk semua endpoint, 10 per menit untuk ekspor |
| Ekspor Excel | Teks seperti `=1+1` tetap teks, tidak dijalankan sebagai rumus |
| Error server | Detailnya disembunyikan jika `APP_DEBUG=false` |

## 6. Waktu

Waktu disimpan dan dikirim dalam UTC. Filter tanggal laporan dibaca sebagai WIB, dan hasil ekspor PDF serta Excel juga memakai WIB. Tampilan perlu mengubah UTC ke WIB.

## 7. Mencoba API

Pastikan aplikasi menyala dan data contoh sudah ada (lihat [README](../README.md)). Jalankan berurutan di PowerShell:

```powershell
$web = "http://localhost:8080"
$header = @{ Accept = "application/json"; Origin = $web }

# 1. Ambil token CSRF
Invoke-WebRequest "$web/sanctum/csrf-cookie" -Headers $header -SessionVariable sesi -UseBasicParsing | Out-Null
function Update-Token { $header["X-XSRF-TOKEN"] = [uri]::UnescapeDataString($sesi.Cookies.GetCookies($web)["XSRF-TOKEN"].Value) }
Update-Token

# 2. Login
$akun = @{ email = "gudang@inventaris.id"; password = "password123" } | ConvertTo-Json
Invoke-RestMethod "$web/api/auth/login" -Method Post -Headers $header -WebSession $sesi -ContentType "application/json" -Body $akun
Update-Token

# 3. Lihat daftar barang
(Invoke-RestMethod "$web/api/items" -Headers $header -WebSession $sesi).data | Format-Table kode_barang, nama_barang, stok_saat_ini, status

# 4. Catat barang masuk
$masuk = @{ item_id = 1; supplier_id = 1; jumlah = 5 } | ConvertTo-Json
(Invoke-RestMethod "$web/api/transactions/in" -Method Post -Headers $header -WebSession $sesi -ContentType "application/json" -Body $masuk).data
```

Token diambil ulang setelah login karena login membuat session baru.

## 8. Menambah fitur

1. Tulis endpoint-nya di `API-CONTRACT.md` dan sepakati dengan tim.
2. Buat Form Request, Controller, dan Resource. `CategoryController` bisa dijadikan contoh.
3. Daftarkan alamatnya di `routes/api.php`. Fitur khusus Admin masuk ke grup `admin`.
4. Untuk error aturan bisnis, pakai `throw new ApiException(409, 'KODE_ERROR', 'Pesan.')`.
5. Tulis tes untuk kasus berhasil, input salah (422), dan akses ditolak (403).
6. Jalankan tes dan Pint, coba di Docker, lalu buat pull request.

## 9. Masalah umum

| Gejala | Penyebab dan solusi |
|---|---|
| `service "app" is not running` | Jalankan `docker compose up -d` |
| `Class ... not found` setelah `git pull` | Jalankan `docker compose exec app composer install` |
| 401 `UNAUTHENTICATED` padahal sudah login | Cookie tidak terkirim, atau request tidak membawa header `Origin` atau `Referer` |
| 419 `CSRF_MISMATCH` | Panggil `/sanctum/csrf-cookie`, lalu kirim header `X-XSRF-TOKEN` |
| 403 `FORBIDDEN` | Fitur tersebut khusus Admin |
| 429 `TOO_MANY_REQUESTS` | Tunggu satu menit |
