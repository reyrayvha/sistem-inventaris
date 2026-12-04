# ADR-001: Techstack, Arsitektur, dan Rencana Sistem Manajemen Inventaris

**Status:** Akan digantikan oleh [ADR-002](ADR-002-php-dan-vps.md) (ketentuan baru: PHP, tanpa Vercel)
**Tanggal:** 4 Desember 2026
**Penentu:** Kelompok 3 Kelas B

## 1. Konteks

Proyek akhir PAW: aplikasi web inventaris dengan role Admin dan Petugas Gudang, dikerjakan 6 orang, dan harus bisa diakses lewat domain/subdomain.

**Asumsi yang belum dikonfirmasi.** Kalau salah satu keliru, keputusan ini perlu ditinjau ulang.

1. Dosen tidak mewajibkan atau melarang framework tertentu.
2. Tim lebih nyaman dengan JavaScript daripada PHP.
3. Belum ada hosting berbayar; targetnya gratis.
4. Skala kecil: puluhan pengguna, ribuan transaksi.

### Kebutuhan yang menentukan pilihan

| Kebutuhan (dari laporan) | Dampak teknis |
|---|---|
| Stok tidak boleh negatif | Perlu transaction, penguncian baris, dan CHECK constraint |
| Stok dan riwayat berubah bersamaan | Database harus ACID |
| Riwayat tidak boleh diubah/dihapus | Perlu penjagaan di level database, bukan hanya di UI |
| Data terpakai tidak boleh dihapus | Foreign key dengan `RESTRICT` |
| Hak akses dua role | Pengecekan role di backend |
| Ekspor PDF dan Excel | Library pembuat dokumen |
| Online di domain/subdomain | Hosting frontend, backend, dan database |

## 2. Keputusan

React (Vite) + Express (REST API) + PostgreSQL + Prisma, dalam satu repo (monorepo), memakai JavaScript.

## 3. Opsi yang dipertimbangkan

| Opsi | Kelebihan | Kekurangan |
|---|---|---|
| **A. React + Express** | Satu bahasa; frontend dan backend bisa dikerjakan paralel; cocok dengan rencana API Contract | Auth, validasi, dan struktur harus disusun sendiri; ada dua aplikasi untuk di-deploy |
| **B. Laravel + MySQL** | Auth, ORM, migration, dan validasi sudah bawaan; mudah di cPanel | Perlu menguasai PHP dan konvensi Laravel |
| **C. Next.js fullstack** | Satu aplikasi, satu deploy, tanpa urusan CORS | Batas server/client membingungkan pemula; pembagian kerja kurang tegas |

### Penilaian (skala 1–5, penilaian subjektif, bukan hasil pengukuran)

| Kriteria | Bobot | A | B | C |
|---|---|---|---|---|
| Memenuhi kebutuhan | 25% | 5 | 5 | 5 |
| Mudah dipelajari tim | 25% | 4 | 3 | 3 |
| Kerja paralel 6 orang | 20% | 5 | 3 | 3 |
| Kemudahan deploy | 15% | 3 | 3 | 5 |
| Fitur bawaan | 15% | 3 | 5 | 3 |
| **Total** | | **4,15** | **3,80** | **3,80** |

Selisihnya tipis dan bergantung pada asumsi 2. Kalau tim lebih menguasai PHP (kemudahan belajar A = 3, B = 5), hasilnya berbalik: A = 3,90 dan B = 4,30.

## 4. Alasan per komponen

| Komponen | Alasan | Alternatif yang tidak dipilih |
|---|---|---|
| React + Vite | UI berulang (sidebar, tabel, form) cocok dijadikan komponen; tidak butuh SEO karena semua di balik login | Next.js: fitur SSR tidak diperlukan |
| Tailwind CSS | Cepat meniru mockup; gaya konsisten antar anggota | Bootstrap: perlu banyak override agar sama dengan mockup |
| lucide-react | Ikon di mockup bergaya serupa | Font Awesome |
| React Router | Halaman dan proteksi route per role | - |
| Express 5 | Kecil, banyak contoh, mudah dipahami | NestJS: terlalu berat untuk skala ini |
| PostgreSQL | Transaction, row lock, CHECK, dan trigger kuat | MySQL juga mampu; pilih ini jika hosting cPanel. MongoDB tidak cocok untuk data relasional ini |
| Prisma 7 | Skema terbaca seperti ERD; migration otomatis untuk tim | Sequelize; SQL mentah |
| Zod | Aturan validasi ringkas dan pesan error jelas | express-validator |
| JWT di cookie httpOnly + bcrypt | Token tidak bisa dibaca JavaScript di browser; password di-hash | Token di localStorage: rentan dicuri lewat XSS |
| pdfmake, ExcelJS | Laporan dibuat di server dengan filter yang sama dengan tabel | Ekspor di browser |
| Vitest + Supertest | Menguji aturan stok lewat API | Uji manual saja |

**JavaScript, bukan TypeScript:** mengurangi beban belajar. Konsekuensinya, salah tipe data baru ketahuan saat aplikasi jalan.

**Catatan Prisma 7:** perlu `"type": "module"`, file `prisma.config`, dan driver adapter PostgreSQL. Banyak tutorial lama masih memakai cara versi 6. Prisma 8 masih release candidate, jadi jangan dipakai dulu.

## 5. Arsitektur

```text
Browser ──> Vercel (React)
              │  rewrite /api/*
              v
            Render (Express) ──> Neon (PostgreSQL)
```

Browser hanya berbicara ke satu domain. Tanpa rewrite, domain `vercel.app` dan `onrender.com` dianggap beda situs dan cookie login bisa diblokir browser. Saat development, proxy Vite berperan sama. Cookie memakai `httpOnly`, `Secure` (di produksi), dan `SameSite=Lax`.

Alur backend: `route → middleware (auth, role, validasi) → controller → service → Prisma`. Aturan bisnis stok hanya ada di service.

### Batasan hosting gratis (hasil pencarian, cek ulang di halaman resmi)

- **Render:** layanan tidur setelah 15 menit tanpa trafik, bangun sekitar 1 menit. Buka aplikasi beberapa menit sebelum demo.
- **Neon:** paket gratis dengan 1 GB penyimpanan per proyek dan 100 CU-jam per bulan; cukup untuk skala ini.
- **Vercel:** paket Hobby mendukung rewrite ke API eksternal.

## 6. Desain penting

### 6.1 Stok aman dari input bersamaan
Pada barang keluar, cek dan pengurangan stok dilakukan dalam satu perintah bersyarat di dalam transaction:

```js
await prisma.$transaction(async (tx) => {
  const { count } = await tx.item.updateMany({
    where: { id: itemId, stokSaatIni: { gte: jumlah } },
    data: { stokSaatIni: { decrement: jumlah } },
  });
  if (count === 0) throw new StokTidakCukup();
  // baca stok terbaru, simpan transaction, lalu stock_history
});
```

Penyesuaian stok mengunci baris dengan `SELECT ... FOR UPDATE` sebelum menghitung selisih.

### 6.2 Riwayat permanen
- Tidak ada endpoint ubah/hapus untuk `transactions` dan `stock_histories`.
- Trigger database menolak `UPDATE`, `DELETE`, dan `TRUNCATE` pada kedua tabel. `transactions` ikut dikunci karena laporan membacanya.
- Koreksi salah input dilakukan lewat penyesuaian stok.

### 6.3 Perubahan skema yang diusulkan

| Perubahan | Alasan |
|---|---|
| `users.is_active` | Akun dinonaktifkan, bukan dihapus |
| `categories.deskripsi` (opsional) | Ada di flowchart |
| `stock_histories.created_at` | Waktu catatan riwayat |
| `transactions.jumlah` = nilai mutlak; arah di `jumlah_perubahan` | Selisih penyesuaian bisa minus |
| Penyesuaian dengan selisih 0 ditolak | Menjaga aturan `jumlah > 0` |
| Garis relasi `stock_histories` ke `items` dan `users` dihapus | Sudah terjangkau lewat `transaction_id` |

CHECK constraint dan trigger ditulis manual di file SQL migration.

`status stok` tidak disimpan; dihitung dari `stok_saat_ini <= stok_minimum`.

### 6.4 Keamanan
- Role dicek di backend; menyembunyikan tombol saja tidak cukup.
- `is_active` dicek pada setiap request.
- Batas percobaan login.
- `.env` tidak di-commit; sediakan `.env.example`. Password admin awal dibaca dari environment.
- Waktu disimpan dalam UTC, filter dan tampilan memakai WIB.

## 7. Draf API Contract (bahan bagian G)

Prefix `/api`. Sukses: `{ "data": ... }`. Gagal: `{ "error": { "code", "message" } }`.
Kode status: 400 input salah, 401 belum login, 403 role ditolak, 404 tidak ada, 409 konflik (stok kurang, data masih dipakai, duplikat).

| Method | Endpoint | Akses | Fungsi |
|---|---|---|---|
| POST | `/auth/login` | Publik | Login (email, password) |
| POST | `/auth/logout` | Login | Logout |
| GET | `/auth/me` | Login | Profil aktif |
| GET, POST | `/users` | Admin | Daftar, tambah akun |
| PATCH | `/users/:id/status` | Admin | Aktif/nonaktif |
| GET | `/categories`, `/suppliers`, `/items` | Login | Daftar (`items`: `search`, `categoryId`, `status`) |
| POST | `/categories`, `/suppliers`, `/items` | Admin | Tambah |
| PUT, DELETE | `/categories/:id`, `/suppliers/:id`, `/items/:id` | Admin | Ubah, hapus |
| POST | `/transactions/in` | Login | `itemId, supplierId, jumlah, keterangan` |
| POST | `/transactions/out` | Login | `itemId, jumlah, keterangan` |
| POST | `/transactions/adjustment` | Perlu diputuskan | `itemId, stokAktual, alasan` |
| GET | `/histories` | Login | Filter `jenis` |
| GET | `/reports` | Login | Filter `jenis, from, to` |
| GET | `/reports/export` | Login | `format=pdf` atau `xlsx` |
| GET | `/dashboard/summary` | Login | Angka kartu dan stok minimum |

`PUT /items/:id` tidak boleh mengubah `stok_saat_ini`; stok hanya berubah lewat transaksi. Barang baru mulai dari stok 0.

## 8. Cara kerja tim

- `main` selalu bisa dijalankan; kerja di branch `feat/...` atau `fix/...`, digabung lewat pull request dengan minimal 1 reviewer.
- Pesan commit: `feat:`, `fix:`, `docs:`, `chore:`.
- Database lokal lewat Docker Compose.

| Peran | Orang | Tanggung jawab |
|---|---|---|
| Lead dan DevOps | 1 | Repo, struktur, CI, deploy |
| Backend | 2 | Skema, auth, API, aturan stok |
| Frontend | 2 | Komponen dan halaman |
| QA dan Dokumentasi | 1 | Skenario uji, laporan, mockup yang kurang |

## 9. Tahapan

Belum diberi tanggal karena tenggat belum diketahui. Satu tahap selesai bila kriterianya terpenuhi.

| Tahap | Isi | Kriteria selesai |
|---|---|---|
| 0. Kesepakatan | Jawab pertanyaan terbuka, rapikan ERD, setujui API | Dokumen disetujui tim |
| 1. Fondasi | Repo, struktur, Docker, skema, seed, CI | Anggota lain bisa menjalankan dari README |
| 2. Deploy awal | Aplikasi kosong sudah online | Frontend memanggil `/api/health` di domain publik |
| 3. Auth | Login, role, kelola akun | Petugas ditolak (403) di endpoint admin |
| 4. Master data | Kategori, supplier, barang | Hapus data terpakai ditolak (409) |
| 5. Transaksi | Masuk, keluar, penyesuaian | Uji stok bersamaan tidak pernah minus |
| 6. Pemantauan | Dashboard, riwayat, laporan | PDF dan Excel sesuai filter |
| 7. Finalisasi | Uji menyeluruh, laporan, latihan demo | Semua skenario use case lulus |

Deploy sengaja di tahap 2 supaya masalah hosting tidak muncul menjelang pengumpulan.

### Uji wajib
1. Barang keluar melebihi stok ditolak.
2. Dua barang keluar bersamaan tidak membuat stok minus.
3. Kegagalan di tengah transaction tidak mengubah stok maupun riwayat.
4. `UPDATE`/`DELETE` pada riwayat ditolak database.
5. Petugas tidak bisa mengubah master data.
6. Akun nonaktif tidak bisa mengakses API.

## 10. Risiko

| Risiko | Mitigasi |
|---|---|
| Anggota belum menguasai React/Express | Satu modul contoh utuh (kategori) sebagai pola |
| Konflik merge | Pembagian folder per modul; PR kecil |
| Migration bentrok | Hanya tim backend yang mengubah skema |
| Server tidur saat demo | Panaskan sebelum demo; siapkan versi lokal |
| Lingkup melebar | Fitur di luar laporan ditunda |

## 11. Konsekuensi

- **Lebih mudah:** kerja paralel, satu bahasa, aturan stok terpusat.
- **Lebih sulit:** auth dan struktur dibuat sendiri; dua layanan harus di-deploy.
- **Ditinjau ulang jika:** ada ketentuan dosen, tim lebih menguasai PHP, atau hosting ternyata cPanel.

## 12. Tindak lanjut

- [ ] Konfirmasi empat asumsi di bagian 1
- [ ] Tentukan tenggat dan isi tanggal tiap tahap
- [ ] Putuskan: bolehkah Petugas melakukan penyesuaian stok?
- [ ] Perbaiki NIM kembar di cover laporan
- [ ] Buat mockup login dan kelola pengguna
- [ ] Buat repo GitHub dan struktur folder

## Sumber

- [Render: Deploy for Free](https://render.com/docs/free)
- [Neon: Free plan limits](https://neon.com/faqs/free-plan-limits-and-quotas)
- [Vercel: Rewrites](https://vercel.com/docs/rewrites)
- [Prisma: Upgrade to v7](https://www.prisma.io/docs/guides/upgrade-prisma-orm/v7)
