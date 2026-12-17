# Dokumen Pengujian Sistem Manajemen Inventaris

Proyek akhir Pengembangan Aplikasi Web (PAW), Kelompok 3 Kelas B.

| Keterangan | Isi |
|---|---|
| Penguji | Meutia Hasna Syahida (Analis Sistem dan Database) |
| Tanggal pengujian | 17 Desember 2026 |
| Versi aplikasi (commit) | 4c5ce66 (dari `git rev-parse --short HEAD`) |
| Browser | Chrome |
| Lingkungan uji | Lokal (`http://localhost:8080`) dan online (`https://sistemstok.my.id`) |

Dokumen ini membuktikan bahwa fitur yang dirancang di Bab 1 laporan sudah diuji dengan skenario normal (harus berhasil) dan skenario negatif (harus ditolak). Ringkasannya dimasukkan ke Tabel 4.2 di laporan.

---

## 1. Persiapan

Akun contoh dibuat oleh seeder (password dapat berbeda jika `SEED_PASSWORD` diatur di `.env`).

| Peran | Email | Password |
|---|---|---|
| Administrator | `admin@inventaris.id` | `password123` |
| Petugas Gudang | `gudang@inventaris.id` | `password123` |

Reset data ke kondisi awal sebelum mulai (lokal):

```bash
docker compose up -d
docker compose exec app php artisan migrate:fresh --seed
```

Data awal dari seeder:

| Kode | Nama Barang | Kategori | Stok | Stok Minimum |
|---|---|---|---|---|
| BRG-001 | Mouse Wireless Logitech | Elektronik | 15 pcs | 5 |
| BRG-002 | Keyboard Mechanical | Elektronik | 0 pcs | 5 |
| BRG-003 | Kertas A4 80gsm | ATK | 25 rim | 10 |
| BRG-004 | Pensil | ATK | 4 pcs | 20 |

Supplier: PT Sumber Makmur Jaya dan CV Mitra Kertas Nusantara.

> **Penting:** skenario di Bagian 3 dijalankan **berurutan** karena stok berubah dari satu skenario ke skenario berikutnya. Nilai "hasil diharapkan" sudah dihitung berdasarkan urutan tersebut, mulai dari data awal di atas.

---

## 2. Pengujian Otomatis (PHPUnit)

Perintah:

```bash
docker compose exec app php artisan test
```

Pengujian berjalan pada basis data terpisah sehingga data lokal tidak terhapus. Berkas tes ada di folder `tests/Feature`:

| Berkas | Yang diuji |
|---|---|
| `AuthTest.php` | Login, password salah, akun nonaktif, pembatasan login, logout |
| `UserTest.php`, `ResetPasswordTest.php` | Kelola akun, nonaktifkan akun, reset password dan sesi lama dihapus |
| `CategoryTest.php`, `ItemTest.php`, `SupplierTest.php` | CRUD master data, hak akses Petugas, hapus data terpakai (409) |
| `TransactionTest.php` | Barang masuk/keluar/penyesuaian, stok tidak negatif, rollback, riwayat tidak dapat diubah |
| `ReportTest.php` | Riwayat, dashboard, filter tanggal, ekspor PDF dan Excel |
| `PageTest.php`, `SecurityTest.php` | Akses halaman per peran, pesan validasi, error tanpa detail, batas request, seeder |

**Hasil eksekusi:**

| Item | Nilai |
|---|---|
| Jumlah tes | 68 |
| Lulus | 68 (336 assertions, durasi 103.67s) |
| Gagal | 0 |
| Bukti | `bukti/phpunit.png` |

---

## 3. Pengujian Fungsional (Black-Box)

Cara mengisi: jalankan langkah, bandingkan dengan "Hasil diharapkan", tulis yang benar-benar terlihat di "Hasil sebenarnya", lalu beri tanda pada Status (Sesuai atau Tidak sesuai) dan simpan screenshot di folder `bukti/`.

### A. Login dan Sesi (Skenario 1)

| ID | Skenario | Langkah | Hasil diharapkan | Hasil sebenarnya | Status | Bukti |
|---|---|---|---|---|---|---|
| T-01 | Login valid | Buka halaman login, masuk sebagai Admin dengan password benar | Masuk ke dashboard, nama "Administrator Utama" tampil di sidebar | Masuk ke Dashboard, nama "Administrator Utama" tampil di sidebar | Sesuai | `bukti/T-01.png` |
| T-02 | Login password salah | Masuk dengan email Admin dan password salah | Ditolak, muncul pesan kredensial salah (422 `INVALID_CREDENTIALS`) | Ditolak, muncul pesan "Email atau password salah" | Sesuai | `bukti/T-02.png` |
| T-03 | Pembatasan percobaan login | Ulangi login dengan password salah beberapa kali berturut-turut (mis. 6 sampai 10 kali) | Setelah batas tercapai, muncul pesan pembatasan percobaan login | Setelah percobaan login salah berulang kali, muncul pesan "Terlalu banyak percobaan. Coba lagi nanti." | Sesuai | `bukti/T-03.png` |
| T-04 | Logout | Klik "Keluar", lalu buka kembali halaman dashboard lewat alamat langsung | Kembali ke halaman login, dashboard tidak dapat dibuka tanpa login | Saat ubah alamat ke /dashboard, langsung otomatis berubah jadi /login | Sesuai | `bukti/T-04.png` |

### B. Hak Akses / RBAC (Skenario 2)

| ID | Skenario | Langkah | Hasil diharapkan | Hasil sebenarnya | Status | Bukti |
|---|---|---|---|---|---|---|
| T-05 | Petugas membuka Pengelola User | Login sebagai Petugas, buka alamat `/users` langsung | Akses ditolak (403); menu Pengelola User tidak ada di sidebar | Menu Pengelola User tidak ada di sedebar, dan bagian /users akses ditolak | Sesuai | `bukti/T-05a.png`, `bukti/T-05b.png` |
| T-06 | Petugas pada data master | Login sebagai Petugas, buka Barang & Kategori dan Supplier | Data tampil mode lihat saja, tanpa tombol tambah/ubah/hapus | Data tampil mode lihat, tanpa tombol tambah/ubah/hapus | Sesuai | `bukti/T-06a.png`, `bukti/T-06b.png` |

### C. CRUD Data Master (Skenario 3)

Login sebagai Administrator.

| ID | Skenario | Langkah | Hasil diharapkan | Hasil sebenarnya | Status | Bukti |
|---|---|---|---|---|---|---|
| T-07 | Tambah kategori dan barang | Tambah kategori "Uji Coba". Tambah barang BRG-099 "Barang Uji", kategori Uji Coba, satuan pcs, stok minimum 3 | Data tersimpan; stok awal BRG-099 = 0 | Tersimpan dan stok awal 0 | Sesuai | `bukti/T-07.png` |
| T-08 | Ubah barang tidak mengubah stok | Ubah nama BRG-099 menjadi "Barang Uji 2" | Nama berubah, stok tetap 0 | Nama berubah dan stok tetap 0 | Sesuai | `bukti/T-08.png` |
| T-09 | Tambah dan ubah supplier | Tambah supplier "CV Uji", lalu ubah kontaknya | Data supplier tersimpan dan berubah sesuai input | Data supplier tersimpan dan berubah sesuai input | Sesuai | `bukti/T-09.png` |
| T-10 | Hapus kategori yang dipakai | Hapus kategori "Elektronik" | Ditolak (409 `RESOURCE_IN_USE`), kategori tetap ada | Ditolak, muncul pesan "Kategori masih digunakan oleh barang." | Sesuai | `bukti/T-10.png` |
| T-11 | Hapus supplier yang punya transaksi | Hapus "PT Sumber Makmur Jaya" | Ditolak (409 `RESOURCE_IN_USE`), supplier tetap ada | Ditolak, muncul pesan "Supplier sudah punya transaksi." | Sesuai | `bukti/T-11.png` |
| T-12 | Hapus data yang belum dipakai | Hapus barang BRG-099, lalu kategori "Uji Coba", lalu supplier "CV Uji" | Ketiganya terhapus dari daftar | Ketiganya berhasil terhapus | Sesuai | `bukti/T-12a.png`, `bukti/T-12b.png`, `bukti/T-12c.png` |

### D. Transaksi Stok (Skenario 4, 5, 6)

Mulai dari stok BRG-001 = 15 dan BRG-003 = 25 (data awal). Dapat dijalankan oleh Admin atau Petugas.

| ID | Skenario | Langkah | Hasil diharapkan | Hasil sebenarnya | Status | Bukti |
|---|---|---|---|---|---|---|
| T-13 | Barang masuk | Barang Masuk: supplier PT Sumber Makmur Jaya, BRG-001, jumlah 10 | Notifikasi berhasil; stok BRG-001 jadi 25; riwayat MASUK +10 (15 menjadi 25) | Muncul notifikasi berhasil, stok  jadi 25, riwayat MASUK +10 (15 -> 25) | Sesuai | `bukti/T-13a.png`, `bukti/T-13b.png` |
| T-14 | Barang masuk jumlah tidak valid | Barang Masuk BRG-001 dengan jumlah 0 | Ditolak (422), stok tetap 25 | Ditolak oleh validasi form dengan pesan "Nilai harus lebih besar daripada atau sama dengan 1.", stok tetap 25 | Sesuai | `bukti/T-14.png` |
| T-15 | Barang keluar valid | Barang Keluar: BRG-001, jumlah 5, keterangan "Uji" | Berhasil; stok BRG-001 jadi 20; riwayat KELUAR -5 (25 menjadi 20) | Berhasil; stok jadi 20, riwayat KELUAR -5 (25 -> 20) | Sesuai | `bukti/T-15a.png`, `bukti/T-15b.png` |
| T-16 | Anti-stok negatif | Barang Keluar: BRG-001, jumlah 999 | Ditolak (409 `INSUFFICIENT_STOCK`); stok tetap 20; tidak ada riwayat baru | Ditolak dengan pesan "Stok tidak cukup. Stok saat ini 20." | Sesuai | `bukti/T-16.png` |
| T-17 | Peringatan stok minimum | Barang Keluar: BRG-003 (Kertas A4), jumlah 15 | Stok jadi 10 (sama dengan batas minimum); BRG-003 berstatus "Stok Minimum" di Pengelolaan Stok dan masuk daftar peringatan di dashboard | Stok jadi 10, di Pengelolaan Stok berstatus "Stok Minimum", dan muncul di daftar Peringatan Stok Minimum pada Dashboard. | Sesuai | `bukti/T-17a.png`, `bukti/T-17b.png` |
| T-18 | Penyesuaian stok | Pengelolaan Stok: BRG-001, stok fisik aktual 18, alasan "Stok opname" | Stok jadi 18; riwayat PENYESUAIAN -2 (20 menjadi 18) | Stok jadi 18, riwayat PENYESUAIAN -2 (20 -> 18) | Sesuai | `bukti/T-18a.png`, `bukti/T-18b.png` |
| T-19 | Penyesuaian ditolak | (a) BRG-001 stok aktual 18 (sama dengan stok sistem). (b) BRG-001 stok aktual -1 | (a) Ditolak (409 `NO_STOCK_CHANGE`). (b) Ditolak (422). Stok tetap 18 | (a) Ditolak dengan pesan "Stok aktual sama dengan stok tercatat", (b) Ditolak oleh validasi form dengan pesan "Nilai harus lebih besar daripada atau sama dengan 0.", | Sesuai | `bukti/T-19a.png`, `bukti/T-19b.png` |

### E. Riwayat dan Laporan (Skenario 7, 8)

| ID | Skenario | Langkah | Hasil diharapkan | Hasil sebenarnya | Status | Bukti |
|---|---|---|---|---|---|---|
| T-20 | Riwayat read-only | Buka Riwayat Pergerakan sebagai Admin, lalu sebagai Petugas | Riwayat urut terbaru dulu, memuat waktu, barang, jenis, perubahan, stok sebelum/sesudah, petugas; tidak ada tombol edit/hapus untuk kedua peran | Riwayat urut terbaru dulu, memuat waktu, barang, jenis, perubahan, stok sebelum/sesudah, petugas; tidak ada tombol edit/hapus untuk kedua peran | Sesuai | `bukti/T-20a.png`, `bukti/T-20b.png` |
| T-21 | Ekspor laporan | Buka Laporan, pilih rentang tanggal hari ini, klik Unduh PDF lalu Unduh Excel | Kedua berkas terunduh dan isinya sesuai transaksi pada periode (T-13 sampai T-18) | Kedua berkas terunduh dan isinya sesuai transaksi | Sesuai | `bukti/T-21a.png`, `bukti/T-21b.png` |

### F. Kelola Akun (tambahan)

Login sebagai Administrator.

| ID | Skenario | Langkah | Hasil diharapkan | Hasil sebenarnya | Status | Bukti |
|---|---|---|---|---|---|---|
| T-22 | Tambah akun | Tambah akun baru dengan password 5 karakter, lalu ulangi dengan password 8 karakter | Password pendek ditolak (422); password 8 karakter berhasil, akun dapat dipakai login | Password pendek ditolak oleh validasi form dengan pesan "Perpanjang teks ini hingga 8 karakter atau lebih (saat ini Anda menggunakan 5 karakter), password 8 karakter berhasil, dan akun baru tersebut dapat dipakai login | Sesuai | `bukti/T-22a.png`, `bukti/T-22b.png`, `bukti/T-22c.png` |
| T-23 | Nonaktifkan akun | Nonaktifkan akun Petugas, lalu coba login dengan akun itu | Login ditolak (403 `ACCOUNT_INACTIVE`). Aktifkan kembali setelah uji | Ditolak dengan pesan "Akun Anda dinonaktifkan." | Sesuai | `bukti/T-23a.png`, `bukti/T-23b.png` |
| T-24 | Tidak boleh menonaktifkan diri sendiri | Admin menonaktifkan akunnya sendiri | Ditolak (409 `CANNOT_DEACTIVATE_SELF`) | Tombol Nonaktifkan tidak ditampilkan pada baris akun Administrator Utama yang sedang aktif digunakan, sehingga admin tidak dapat menonaktifkan akunnya sendiri | Sesuai | `bukti/T-24.png` |
| T-25 | Reset password | Login Petugas di browser B. Di browser A (Admin), reset password Petugas. Di browser B muat ulang halaman. Login lagi dengan password baru | Sesi lama Petugas berakhir dan harus login ulang; password baru berfungsi, password lama tidak | Berhasil login dengan password baru (password lama tidak berfungsi) | Sesuai | `bukti/T-25a.png`, `bukti/T-25b.png` |

### G. Lainnya

| ID | Skenario | Langkah | Hasil diharapkan | Hasil sebenarnya | Status | Bukti |
|---|---|---|---|---|---|---|
| T-26 | Tampilan responsif | Ubah ukuran jendela browser ke lebar desktop, tablet (~768 px), dan ponsel (~375 px) pada dashboard dan satu halaman form | Tata letak menyesuaikan, tidak ada konten terpotong | Lebar desktop dan tablet menyesuaikan, lebar ponsel ada konten terpotong | Tidak sesuai | `bukti/T-26.png` |
| T-27 | Pengujian online | Ulangi T-01, T-13, T-16, dan T-21 di `https://sistemstok.my.id` | Hasil sama dengan lokal; alamat memakai HTTPS (gembok valid) | Login dan HTTPS, input barang masuk (+10 pada BRG-001), ditolak barang keluar karena melebihi stok (999), dan ekspor PDF berhasil, tetapi, ekspor Excel gagal dengan pesan 'Terjadi kesalahan pada server. Coba lagi nanti.' | Tidak sesuai | `bukti/T-27a.png`, `bukti/T-27b.png` |

---

## 4. Rekap untuk Tabel 4.2 Laporan

Status di laporan dinyatakan **Sesuai** hanya jika semua skenario terkait di Bagian 3 berstatus Sesuai.

| No Tabel 4.2 | Modul | Skenario terkait | Status untuk laporan |
|---|---|---|---|
| 1 | Login & Logout | T-01 sampai T-04 | Sesuai |
| 2 | Hak Akses (RBAC) | T-05, T-06 | Sesuai |
| 3 | CRUD Data Master | T-07 sampai T-12 | Sesuai |
| 4 | Barang Masuk | T-13, T-14 | Sesuai |
| 5 | Validasi Anti-Stok Negatif | T-16 | Sesuai |
| 6 | Peringatan Stok Minimum | T-17 | Sesuai |
| 7 | Immutability Riwayat | T-20 (dan tes otomatis `test_transaksi_dan_riwayat_tidak_bisa_diubah_atau_dihapus`) | Sesuai |
| 8 | Ekspor Laporan | T-21 | Sesuai |

---

## 5. Temuan dan Tindak Lanjut

| No | Temuan | ID terkait | Penanggung jawab | Status perbaikan |
|---|---|---|---|---|
| 1 | Tampilan belum menyesuaikan layar ponsel (375px) sehingga ada konten yang terpotong | T-26 | Frontend | Belum |
| 2 | Ekspor laporan Excel gagal di lingkungan online (sistemstok.my.id), sedangkan PDF berhasil dan di lokal keduanya aman | T-27 | Backend | Belum |


## 6. Kesimpulan

Dari 27 skenario fungsional yang diuji, 25 skenario berstatus Sesuai dan 2 berstatus Tidak sesuai. Pengujian otomatis: 68 tes lulus dari 68 tes (336 assertions). 