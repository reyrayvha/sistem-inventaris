# Tugas Backend A

Detail endpoint, input, dan error ada di [API-CONTRACT.md](API-CONTRACT.md). Ikuti itu persis, karena Backend B dan Frontend bergantung padanya.

## Urutan dan target

| No | Tugas | Branch | Target |
|---|---|---|---|
| 1 | Pelajari dan review login serta hak akses (sudah ada drafnya) | `feat/auth` | Rabu pagi, 9 Des |
| 2 | CRUD kategori: `/api/categories` | `feat/categories` | Rabu siang, 9 Des |
| 3 | CRUD barang, pencarian dan filter: `/api/items` | `feat/items` | Rabu malam, 9 Des |

Satu fitur satu pull request. Kerjakan kategori dulu, lalu pakai polanya untuk barang.

## Aturan agar cocok dengan Backend B

1. **Jangan mengubah `stok_saat_ini`** lewat tambah atau ubah barang. Barang baru stoknya 0; stok hanya berubah lewat transaksi (Backend B).
2. Lihat daftar dan detail: semua yang sudah login. Tambah, ubah, hapus: Admin saja. Taruh route-nya di grup yang sesuai di `routes/api.php`.
3. Data yang masih dipakai tidak boleh dihapus: balas **409** dengan kode `RESOURCE_IN_USE` (`throw new ApiException(...)`).
4. Pakai model yang sudah ada di `app/Models`. Jangan membuat model atau migration baru untuk tabel yang sama. Perubahan tabel dibicarakan dengan Analis & Database.
5. Validasi ditulis di Form Request (`app/Http/Requests`).
6. Nama field JSON sama dengan nama kolom, mengikuti bentuk **Category** dan **Item** di API Contract. `status` bernilai `MINIMUM` jika `stok_saat_ini <= stok_minimum`.

## Pola file

```text
routes/api.php → Form Request → Controller (app/Http/Controllers/Api) → Model → Resource
```

Contoh yang bisa ditiru: `AuthController`, `LoginRequest`, `UserResource`, `tests/Feature/AuthTest.php`.

## Dianggap selesai jika

- [ ] `docker compose exec app php artisan test` lolos
- [ ] Ada tes: berhasil, input salah (422), Petugas ditolak (403), hapus data terpakai (409)
- [ ] Sudah dicoba di Docker
- [ ] Bisa menjelaskan kodenya sendiri
