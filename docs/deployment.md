# Dokumentasi Deployment: Sistem Manajemen Inventaris

**Tanggal:** 17 Desember 2026  
**Domain:** `sistemstok.my.id`  
**URL Produksi:** `https://sistemstok.my.id`  
**Direktori Proyek:** `/var/www/inventaris`  
**User Aktif:** `deploy@inv`  
**Status Keseluruhan:** **BERHASIL (Active & Running)**

---

## Ringkasan Layanan yang Berhasil & Menyala

| Komponen                      | Layanan / Container                      | Status               | Keterangan                                                              |
| :---------------------------- | :--------------------------------------- | :------------------- | :---------------------------------------------------------------------- |
| **Web Server (Container)**    | `inventaris_web` (`nginx:stable-alpine`) | **Up / Running**     | Diekspos pada port lokal `127.0.0.1:8080->80/tcp`                       |
| **Aplikasi Laravel**          | `inventaris_app` (`deploy-app`)          | **Up / Running**     | PHP 8.5-FPM berjalan di port internal `9000/tcp`                        |
| **Database**                  | `inventaris_db` (`mariadb:12.3`)         | **Up (Healthy)**     | Berjalan normal di port internal `3306/tcp` (volume `db_data`)          |
| **Reverse Proxy (Host)**      | `nginx.service`                          | **Active (Running)** | Meneruskan trafik `sistemstok.my.id` ke `127.0.0.1:8080`                |
| **Firewall (UFW)**            | `ufw`                                    | **Active**           | Port `22` (OpenSSH), `80` (HTTP), `443` (HTTPS) diizinkan               |
| **Sertifikat SSL / HTTPS**    | Certbot (Let's Encrypt)                  | **Active**           | Aktif untuk `https://sistemstok.my.id` (auto-redirect HTTP → HTTPS)     |
| **Security Headers & Upload** | Konfigurasi Nginx Host                   | **Active**           | `client_max_body_size 20M`, `X-Frame-Options`, `X-Content-Type-Options` |

---

## Tata Cara Deployment Lengkap di VPS Ubuntu & Penjelasan Setiap Perintah

### Tahap 1: Persiapan Awal & Hardening Keamanan Server VPS

1. **Login awal sebagai administrator sistem (root):**

    ```bash
    ssh root@IP_PUBLIC_VPS
    ```

    _Arti:_ Menginisiasi koneksi _remote shell_ terenkripsi via SSH menggunakan kredensial tertinggi (`root`) ke alamat IP publik server VPS.

2. **Pembaruan indeks repositori dan instalasi paket esensial:**

    ```bash
    apt update && apt upgrade -y
    apt install -y git nginx certbot python3-certbot-nginx ufw curl
    ```

    _Arti:_ `apt update` menyinkronkan daftar dependensi terbaru dari server repositori Ubuntu. `apt upgrade -y` melakukan pembaruan seluruh sistem operasi dan _patch_ keamanan yang tersedia. Perintah `apt install` memasang Git untuk _cloning_ kode sumber, Nginx sebagai _reverse proxy_ layer luar, Certbot untuk otomatisasi sertifikat SSL Let's Encrypt, UFW sebagai manajemen _firewall_, serta cURL untuk utilitas transfer data.

3. **Pembuatan user non-root (`deploy`) dan replikasi otorisasi SSH:**

    ```bash
    adduser deploy
    usermod -aG sudo deploy
    rsync --archive --chown=deploy:deploy ~/.ssh /home/deploy
    ```

    _Arti:_ `adduser deploy` membuat akun pengguna sistem baru guna mengurangi risiko operasional langsung di bawah `root`. `usermod -aG sudo deploy` mendaftarkan user ke grup administratif `sudo`. `rsync` mereplikasi direktori kunci otentikasi SSH publik milik akun `root` ke direktori _home_ user `deploy` disertai penyesuaian hak kepemilikan secara rekursif.

4. **Hardening protokol SSH:**  
   Buka file konfigurasi SSH dengan editor `nano`:
    ```bash
    nano /etc/ssh/sshd_config
    ```
    Cari baris `PermitRootLogin` dan ubah nilainya menjadi:
    ```text
    PermitRootLogin no
    ```
    Simpan file, lalu restart daemon SSH:
    ```bash
    systemctl restart ssh
    ```
    _Arti:_ Menonaktifkan izin otentikasi akun `root` via SSH untuk mengeliminasi potensi serangan _brute-force_ berbasis _username_ default. Me-restart daemon SSH menerapkan konfigurasi tersebut secara langsung. Buka terminal baru untuk memverifikasi login via `ssh deploy@IP_PUBLIC_VPS`.

---

### Tahap 2: Instalasi Docker & Pengaturan Firewall (UFW)

1. **Pemasangan Docker Engine via Skrip Resmi:**

    ```bash
    curl -fsSL [https://get.docker.com](https://get.docker.com) | sudo sh
    sudo usermod -aG docker $USER
    newgrp docker
    ```

    _Arti:_ Mengunduh dan mengeksekusi _installer_ otomatis Docker CE beserta plugin Compose. `usermod -aG docker $USER` menambahkan user aktif (`deploy`) ke grup sistem `docker` agar eksekusi perintah container tidak memerlukan prefix `sudo`. `newgrp docker` memperbarui konteks keanggotaan grup sesi terminal tanpa perlu _logout_.

2. **Konfigurasi Firewall Host (UFW):**
    ```bash
    sudo ufw allow OpenSSH
    sudo ufw allow 'Nginx Full'
    sudo ufw --force enable
    ```
    _Arti:_ `allow OpenSSH` membuka port 22 agar sesi SSH tidak terputus. `allow 'Nginx Full'` membuka akses port 80 (HTTP) dan port 443 (HTTPS). `--force enable` mengaktifkan _packet filtering_ UFW dan memblokir port lain di luar yang diizinkan (termasuk memblokir eksposur database MariaDB).

---

### Tahap 3: Mengunduh Kode Aplikasi & Mengatur `.env`

1. **Persiapan Direktori dan Clone Repository:**

    ```bash
    sudo mkdir -p /var/www/inventaris
    sudo chown -R $USER:$USER /var/www/inventaris
    git clone <URL_REPO_GITHUB> /var/www/inventaris
    cd /var/www/inventaris
    ```

    _Arti:_ Membuat direktori penampung aplikasi di `/var/www/inventaris` dan menyerahkan kepemilikan hak akses direktori kepada user aktif (`deploy`). Perintah `git clone` mengunduh basis data kode dari repositori Git, kemudian `cd` memindahkan pointer _working directory_ ke dalam proyek.

2. **Penyusunan Berkas Environment Produksi:**
    ```bash
    cp deploy/.env.prod.example .env
    nano .env
    ```
    _Arti:_ Menduplikasi file contoh konfigurasi ke berkas operasional `.env` di root direktori proyek. Selanjutnya perintah `nano` membuka berkas untuk pengisian variabel domain asli (`sistemstok.my.id`), kredensial MariaDB, enkripsi _session_, dan konfigurasi SMTP/mail produksi.

---

### Tahap 4: Membangun Container Docker & Inisialisasi Laravel

1. **Eksekusi Build dan Menjalankan Service Container:**

    ```bash
    docker compose --env-file .env -f deploy/compose.prod.yaml up -d --build
    ```

    _Arti:_ Menginstruksikan Docker Compose memuat variabel environment dari file `.env`, menggunakan file orkestrasi khusus produksi `deploy/compose.prod.yaml`, mengompilasi image PHP kustom sesuai `deploy/php/Dockerfile`, dan menjalankan seluruh container di latar belakang (_detached mode_).

    **Hasil Verifikasi Container (`docker ps`):**
    | Container ID | Image | Port Mapping | Nama Container | Status |
    | :--- | :--- | :--- | :--- | :--- |
    | `cad43ad49000` | `nginx:stable-alpine` | `127.0.0.1:8080->80/tcp` | `inventaris_web` | Up 18 minutes |
    | `be808e770386` | `deploy-app` | `9000/tcp` | `inventaris_app` | Up 18 minutes |
    | `f6f93d4ebb66` | `mariadb:12.3` | `3306/tcp` | `inventaris_db` | Up 18 minutes (healthy) |

2. **Instalasi Paket Dependensi & Kompilasi Aset:**

    ```bash
    docker compose -f deploy/compose.prod.yaml exec app composer install --no-dev --optimize-autoloader
    docker compose -f deploy/compose.prod.yaml exec app npm ci
    docker compose -f deploy/compose.prod.yaml exec app npm run build
    ```

    _Arti:_ Menjalankan perintah di dalam container `app`. `composer install` memasang modul dependensi PHP murni produksi tanpa _package development/testing_ serta mengoptimalkan _class loader mapping_. `npm ci` menginstal modul Node.js secara deterministik sesuai `package-lock.json`, dan `npm run build` mengeksekusi kompilasi Vite untuk memproduksi _bundle_ final Tailwind CSS 4 dan JavaScript di direktori `public/build`.

3. **Inisialisasi Database dan Optimasi Framework:**
    ```bash
    docker compose -f deploy/compose.prod.yaml exec app php artisan key:generate
    docker compose -f deploy/compose.prod.yaml exec app php artisan migrate --seed --force
    docker compose -f deploy/compose.prod.yaml exec app php artisan storage:link
    docker compose -f deploy/compose.prod.yaml exec app php artisan optimize
    ```
    _Arti:_ `key:generate` menghasilkan string kriptografis `APP_KEY` untuk enkripsi data. `migrate --seed --force` membangun skema tabel database dan menyuntikkan data _seeder_ awal (flag `--force` wajib diberikan pada `APP_ENV=production` sebagai konfirmasi eksekusi). `storage:link` membuat _symlink_ dari `storage/app/public` ke direktori publik. `optimize` mengompilasi cache konfigurasi, _events_, _routes_, dan Blade _views_ ke dalam file _flat_ untuk mempercepat waktu respons eksekusi request.

---

### Tahap 5: Konfigurasi Reverse Proxy Nginx & Sertifikat SSL HTTPS

1. **Penerapan Virtual Host Nginx pada Host:**

    ```bash
    sudo cp deploy/nginx/inventaris.conf /etc/nginx/sites-available/sistemstok.my.id
    sudo sed -i 's/DOMAIN_KAMU/sistemstok.my.id/g' /etc/nginx/sites-available/sistemstok.my.id
    sudo ln -s /etc/nginx/sites-available/sistemstok.my.id /etc/nginx/sites-enabled/
    sudo rm -f /etc/nginx/sites-enabled/default
    sudo nginx -t && sudo systemctl reload nginx
    ```

    _Arti:_ Menyalin template konfigurasi Nginx ke direktori virtual host sistem. Perintah `sed` mengganti teks _placeholder_ `DOMAIN_KAMU` dengan domain aktual (`sistemstok.my.id`). `ln -s` membuat tautan simbolik untuk mengaktifkan site tersebut dan menghapus konfigurasi `default`. `nginx -t` memvalidasi sintaksis konfigurasi (`syntax is ok`, `test is successful`), dan `systemctl reload nginx` memuat ulang _worker process_ Nginx tanpa memutus koneksi aktif (_graceful reload_).

    **Isi Konfigurasi Final (`/etc/nginx/sites-available/sistemstok.my.id`):**

    ```nginx
    server {
        server_name sistemstok.my.id;

        client_max_body_size 20M;

        # Security headers tambahan dari standar Laravel
        add_header X-Frame-Options "SAMEORIGIN" always;
        add_header X-Content-Type-Options "nosniff" always;

        location / {
            proxy_pass [http://127.0.0.1:8080](http://127.0.0.1:8080);
            proxy_set_header Host $host;
            proxy_set_header X-Real-IP $remote_addr;
            proxy_set_header X-Forwarded-For $proxy_add_x_forwarded_for;
            proxy_set_header X-Forwarded-Proto $scheme;
        }

        listen 443 ssl; # managed by Certbot
        listen [::]:443 ssl;
        ssl_certificate /etc/letsencrypt/live/sistemstok.my.id/fullchain.pem; # managed by Certbot
        ssl_certificate_key /etc/letsencrypt/live/sistemstok.my.id/privkey.pem; # managed by Certbot
        include /etc/letsencrypt/options-ssl-nginx.conf; # managed by Certbot
        ssl_dhparam /etc/letsencrypt/ssl-dhparams.pem; # managed by Certbot
    }

    server {
        if ($host = sistemstok.my.id) {
            return 301 https://$host$request_uri;
        } # managed by Certbot

        listen 80;
        listen [::]:80;
        server_name sistemstok.my.id;
        return 404; # managed by Certbot
    }
    ```

2. **Penerbitan Sertifikat Enkripsi SSL/TLS via Certbot:**

    ```bash
    sudo certbot --nginx -d sistemstok.my.id
    ```

    _Arti:_ Menghubungi Certificate Authority Let's Encrypt untuk melakukan _challenge_ validasi domain Nginx secara otomatis, memasang sertifikat enkripsi SSL, dan menyematkan konfigurasi _redirect_ otomatis dari HTTP (port 80) ke HTTPS (port 443).

    **Hasil:**
    - `Successfully deployed certificate for sistemstok.my.id to /etc/nginx/sites-enabled/sistemstok.my.id`
    - `Congratulations! You have successfully enabled HTTPS on https://sistemstok.my.id`

---

## Status Akhir & Hal yang Sudah Berfungsi

- Seluruh container Docker (`inventaris_web`, `inventaris_app`, `inventaris_db`) menyala dan terhubung.
- Database MariaDB 12.3 dalam kondisi `healthy`.
- Firewall UFW aktif mengamankan port server.
- Konfigurasi Nginx host tervalidasi tanpa error (`syntax is ok`).
- Reverse proxy mengarahkan trafik dari `sistemstok.my.id` ke aplikasi Laravel di `http://127.0.0.1:8080`.
- Batas ukuran unggahan (`20M`) dan _security headers_ (`X-Frame-Options`, `X-Content-Type-Options`) sudah aktif.
- HTTPS aktif dan seluruh permintaan HTTP otomatis diarahkan (`301`) ke `https://sistemstok.my.id`.
