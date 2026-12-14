# API Contract: Sistem Manajemen Inventaris

**Status:** Draf untuk didiskusikan kelompok
**Tanggal:** 4 Desember 2026
**Bahan untuk:** Laporan bagian G

Dokumen ini menggantikan draf API di ADR-001 bagian 7.

## 0. Aturan umum

| Hal | Ketentuan |
|---|---|
| Prefix | `/api` |
| Format | JSON, nama field `snake_case` mengikuti ERD |
| Header | `Accept: application/json` |
| Autentikasi | Cookie session (Laravel Sanctum) |
| CSRF | Sebelum login panggil `GET /sanctum/csrf-cookie`; kirim header `X-XSRF-TOKEN` pada POST, PUT, PATCH, DELETE |
| Role | `ADMIN`, `PETUGAS` |
| Waktu | ISO 8601 UTC; filter tanggal `YYYY-MM-DD` dibaca sebagai WIB, batas awal dan akhir ikut dihitung |
| Halaman | Daftar transaksi dan riwayat: `page` (default 1), `per_page` (default 20, maks 100) |

### Bentuk respons

Sukses:

```json
{ "data": { "id": 1 } }
```

Daftar berhalaman:

```json
{ "data": [], "meta": { "current_page": 1, "per_page": 20, "total": 0, "last_page": 1 } }
```

Gagal (`fields` hanya ada pada error validasi):

```json
{
  "error": {
    "code": "VALIDATION_ERROR",
    "message": "Data tidak valid.",
    "fields": { "jumlah": ["Jumlah harus lebih dari 0."] }
  }
}
```

### Error umum
Berlaku di semua endpoint yang relevan, jadi tidak diulang di tabel.

| Status | `code` | Arti |
|---|---|---|
| 401 | `UNAUTHENTICATED` | Belum login |
| 403 | `FORBIDDEN` | Role tidak berhak |
| 403 | `ACCOUNT_INACTIVE` | Akun dinonaktifkan |
| 404 | `NOT_FOUND` | Data tidak ada |
| 419 | `CSRF_MISMATCH` | Token CSRF tidak cocok |
| 422 | `VALIDATION_ERROR` | Input tidak valid |
| 429 | `TOO_MANY_REQUESTS` | Terlalu banyak percobaan (login 5/menit, ekspor 10/menit, semua endpoint 120/menit) |
| 500 | `SERVER_ERROR` | Kesalahan server; detail tidak ditampilkan |

Pesan di `fields` berbahasa Indonesia, misalnya `"Nama supplier wajib diisi."`.

Di tabel, **Semua** berarti Admin dan Petugas yang sudah login.

## 1. Autentikasi dan Akun

| Method | Endpoint | Akses | Deskripsi | Request body / params | Respons sukses / error |
|---|---|---|---|---|---|
| POST | `/auth/login` | Publik | Login | `email`*, `password`* | 200 User; 422 `INVALID_CREDENTIALS`; 403 `ACCOUNT_INACTIVE` |
| POST | `/auth/logout` | Semua | Logout | - | 204 |
| GET | `/auth/me` | Semua | Profil pengguna aktif | - | 200 User |
| GET | `/users` | Admin | Daftar akun | - | 200 User[] |
| POST | `/users` | Admin | Tambah akun | `nama`*, `email`* (unik), `password`* (min 8), `role`* | 201 User; 422 |
| PATCH | `/users/{id}/status` | Admin | Aktifkan atau nonaktifkan | `is_active`* (boolean) | 200 User; 409 `CANNOT_DEACTIVATE_SELF` |
| PATCH | `/users/{id}/password` | Admin | Atur ulang password; sesi lama user itu dihapus | `password`* (min 8), `password_confirmation`* | 200 User; 422 |

## 2. Kategori (`/categories`)

| Method | Endpoint | Akses | Deskripsi | Request body / params | Respons sukses / error |
|---|---|---|---|---|---|
| GET | `/categories` | Semua | Daftar kategori | - | 200 Category[] |
| POST | `/categories` | Admin | Tambah | `nama_kategori`* (unik), `deskripsi` | 201 Category; 422 |
| PUT | `/categories/{id}` | Admin | Ubah | sama dengan tambah | 200 Category; 422 |
| DELETE | `/categories/{id}` | Admin | Hapus | - | 204; 409 `RESOURCE_IN_USE` jika dipakai barang |

## 3. Supplier (`/suppliers`)

| Method | Endpoint | Akses | Deskripsi | Request body / params | Respons sukses / error |
|---|---|---|---|---|---|
| GET | `/suppliers` | Semua | Daftar supplier | - | 200 Supplier[] |
| POST | `/suppliers` | Admin | Tambah | `nama_supplier`*, `kontak`*, `alamat` | 201 Supplier; 422 |
| PUT | `/suppliers/{id}` | Admin | Ubah | sama dengan tambah | 200 Supplier; 422 |
| DELETE | `/suppliers/{id}` | Admin | Hapus | - | 204; 409 `RESOURCE_IN_USE` jika punya transaksi |

## 4. Barang (`/items`)

| Method | Endpoint | Akses | Deskripsi | Request body / params | Respons sukses / error |
|---|---|---|---|---|---|
| GET | `/items` | Semua | Daftar barang dan stok | `search` (kode/nama), `category_id`, `status` (`AMAN`, `MINIMUM`) | 200 Item[] |
| GET | `/items/{id}` | Semua | Detail barang | - | 200 Item |
| POST | `/items` | Admin | Tambah; stok awal 0 | `kode_barang`* (unik), `nama_barang`*, `category_id`*, `satuan`*, `stok_minimum`* (≥ 0) | 201 Item; 422 |
| PUT | `/items/{id}` | Admin | Ubah data barang | sama dengan tambah | 200 Item; 422 |
| DELETE | `/items/{id}` | Admin | Hapus | - | 204; 409 `RESOURCE_IN_USE` jika punya transaksi |

`stok_saat_ini` tidak bisa diisi lewat endpoint ini; stok hanya berubah lewat transaksi.

## 5. Transaksi dan Pengelolaan Stok (`/transactions`)

| Method | Endpoint | Akses | Deskripsi | Request body / params | Respons sukses / error |
|---|---|---|---|---|---|
| POST | `/transactions/in` | Semua | Barang masuk | `item_id`*, `supplier_id`*, `jumlah`* (bulat > 0), `keterangan` | 201 Transaction; 422 |
| POST | `/transactions/out` | Semua | Barang keluar | `item_id`*, `jumlah`* (bulat > 0), `keterangan`* | 201 Transaction; 409 `INSUFFICIENT_STOCK`; 422 |
| POST | `/transactions/adjustment` | Semua | Penyesuaian stok | `item_id`*, `stok_aktual`* (bulat ≥ 0), `keterangan`* (alasan) | 201 Transaction; 409 `NO_STOCK_CHANGE`; 422 |

Tidak ada endpoint untuk mengubah atau menghapus transaksi.

## 6. Riwayat, Laporan, dan Dashboard

| Method | Endpoint | Akses | Deskripsi | Request body / params | Respons sukses / error |
|---|---|---|---|---|---|
| GET | `/histories` | Semua | Riwayat pergerakan stok, terbaru dulu | `jenis`, `item_id`, `page`, `per_page` | 200 History[] + `meta` |
| GET | `/reports` | Semua | Rekap transaksi | `jenis`, `from`, `to`, `page`, `per_page` | 200 Transaction[] + `meta`; 422 |
| GET | `/reports/export` | Semua | Unduh laporan (tanpa halaman) | `format`* (`pdf`, `xlsx`), `jenis`, `from`, `to` | 200 file; 422 |
| GET | `/dashboard/summary` | Semua | Angka kartu dan stok minimum | - | 200 Summary |

`jenis`: `MASUK`, `KELUAR`, `PENYESUAIAN`. `to` tidak boleh lebih awal dari `from`.

## 7. Bentuk data

**User** (password tidak pernah dikirim)
```json
{ "id": 1, "nama": "Administrator Utama", "email": "admin@example.com", "role": "ADMIN", "is_active": true }
```

**Category**
```json
{ "id": 1, "nama_kategori": "Elektronik", "deskripsi": null }
```

**Supplier**
```json
{ "id": 1, "nama_supplier": "PT Contoh Jaya", "kontak": "080000000000", "alamat": "Bandung" }
```

**Item** (`status` dihitung: `MINIMUM` jika `stok_saat_ini <= stok_minimum`)
```json
{
  "id": 1,
  "kode_barang": "BRG-001",
  "nama_barang": "Mouse Wireless",
  "category": { "id": 1, "nama_kategori": "Elektronik" },
  "satuan": "pcs",
  "stok_saat_ini": 15,
  "stok_minimum": 5,
  "status": "AMAN"
}
```

**Transaction** (`jumlah` selalu positif; `supplier` bernilai `null` selain barang masuk)
```json
{
  "id": 10,
  "jenis_transaksi": "KELUAR",
  "jumlah": 3,
  "tanggal_transaksi": "2026-12-04T03:00:00Z",
  "keterangan": "Permintaan Divisi Operasional",
  "item": { "id": 1, "kode_barang": "BRG-001", "nama_barang": "Mouse Wireless", "satuan": "pcs" },
  "supplier": null,
  "user": { "id": 2, "nama": "Petugas Gudang" },
  "stok_sebelum": 15,
  "stok_sesudah": 12
}
```

**History** (`jumlah_perubahan` bertanda: positif menambah, negatif mengurangi)
```json
{
  "id": 10,
  "tanggal_transaksi": "2026-12-04T03:00:00Z",
  "jenis_transaksi": "KELUAR",
  "item": { "id": 1, "kode_barang": "BRG-001", "nama_barang": "Mouse Wireless", "satuan": "pcs" },
  "jumlah_perubahan": -3,
  "stok_sebelum": 15,
  "stok_sesudah": 12,
  "user": { "id": 2, "nama": "Petugas Gudang" }
}
```

**Summary**
```json
{
  "total_barang": 4,
  "total_supplier": 2,
  "total_riwayat": 6,
  "total_stok_minimum": 1,
  "barang_stok_minimum": []
}
```
`barang_stok_minimum` berisi daftar Item.

Tanda `*` pada request berarti wajib.

## 8. Keputusan kelompok

| No | Pertanyaan | Keputusan |
|---|---|---|
| 1 | Bolehkah Petugas melakukan penyesuaian stok? | Boleh, mengikuti skenario use case |
| 2 | Penyesuaian dengan selisih nol? | Ditolak (`NO_STOCK_CHANGE`) |
| 3 | `keterangan` barang keluar wajib? | Wajib; barang masuk opsional |
| 4 | Admin perlu mengubah data akun atau reset password? | Reset password oleh Admin (`PATCH /users/{id}/password`), karena aplikasi tidak mengirim email. Ubah data akun tidak ada |
| 5 | Kategori dan supplier perlu halaman (`page`)? | Tidak, datanya sedikit |

## 9. Acuan skema

Skema mengikuti ERD di laporan bagian D (Gambar 7), diperiksa 8 Desember 2026. Waktu pada riwayat diambil dari `transactions.tanggal_transaksi`.
