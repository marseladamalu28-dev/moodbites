# 🍜 MoodBites

Aplikasi web rekomendasi makanan & minuman sesuai mood lengkap dengan **jurnal catatan rasa pribadi**, dashboard statistik, mode terang/gelap, dan dukungan **Docker**.

- **Web Server**: PHP 8.2 + Apache (`moodbites-web`)
- **Database Server**: MySQL 8.0 (`moodbites-db`)
- **Orkestrasi**: Docker Compose (+ phpMyAdmin opsional)

## ✨ Fitur Utama
- **Beranda Interaktif**: Hero modern dengan preview rekomendasi otomatis berganti dan 7 kartu mood berwarna unik (Senang, Sedih, Stres, Lelah, Marah, Bosan, Cemas)
- **Jelajah Semua Menu (`jelajah.php`)**: Telusuri seluruh 35+ menu makanan & minuman lintas mood dengan filter instan & pencarian langsung
- **Fitur "Kejutkan Saya!"**: Pemilih menu acak interaktif dalam modal animasi saat bingung menentukan pilihan
- **Autentikasi Aman**: Register & Login split-card modern, `password_hash`, proteksi CSRF, session cookie `HttpOnly` & `SameSite=Lax`, PDO prepared statements
- **Dashboard Catatan Saya (`catatan.php`)**:
  - 4 kartu ringkasan KPI (Total Catatan, Rata-rata Rating, Mood Terbanyak, Rasio Makanan/Minuman)
  - Grafik batang distribusi mood & bar rasio makanan vs minuman
  - Filter mood, filter jenis, pencarian catatan, toggle tampilan **Kartu / Tabel**
  - Modal konfirmasi hapus modern (tanpa popup bawaan browser)
- **Form Catatan Visual (`catatan_form.php`)**: Pemilih mood berbasis kartu emoji, toggle Makanan/Minuman, rating bintang interaktif dengan label dinamis
- **Dark Mode**: Toggle mode terang & mode gelap hangat (tersimpan di browser)
- **Healthcheck API (`health.php`)**: Endpoint JSON status web server & koneksi MySQL untuk monitoring container di Docker Desktop

## 🐳 Menjalankan di Docker Desktop

Prasyarat: **Docker Desktop** sudah aktif.

```bash
git clone https://github.com/USERNAME_GITHUB/moodbites.git
cd moodbites
docker compose up -d --build
```

Akses di browser:
- **Aplikasi Web**: http://localhost:8082
- **Healthcheck API**: http://localhost:8082/health.php
- **phpMyAdmin (opsional)**: jalankan `docker compose --profile tools up -d`, lalu buka http://localhost:8083 (user `root`, sandi `root_rahasia`)

> Port dapat diubah kapan saja melalui file `.env` (`WEB_PORT` dan `PMA_PORT`).

Menghentikan container:
```bash
docker compose down        # data database tetap tersimpan
docker compose down -v     # hapus beserta volume database
```

## 📦 Menjalankan Langsung dari Docker Hub (Tanpa Build)

```bash
cp .env.example .env       # isi DOCKERHUB_USER dengan username Docker Hub
docker compose pull
docker compose up -d
```

## 🚀 Upload ke Docker Hub

```bash
cp .env.example .env       # isi DOCKERHUB_USER dengan username Docker Hub
docker login
docker compose build
docker compose push
```

Image yang diunggah:
- `DOCKERHUB_USER/moodbites-web:latest`
- `DOCKERHUB_USER/moodbites-db:latest`

## 🐙 Upload ke GitHub & CI/CD Otomatis

```bash
git init
git add .
git commit -m "MoodBites: aplikasi web rekomendasi makanan sesuai mood berbasis Docker"
git branch -M main
git remote add origin https://github.com/USERNAME_GITHUB/moodbites.git
git push -u origin main
```

GitHub Actions di `.github/workflows/docker-publish.yml` otomatis membangun dan mengunggah kedua image ke Docker Hub setiap kali push ke branch `main`.
Tambahkan secrets di repository GitHub (`Settings → Secrets and variables → Actions`):
- `DOCKERHUB_USERNAME`
- `DOCKERHUB_TOKEN`

## 📁 Struktur Proyek

```text
moodbites/
├── docker-compose.yml
├── .env.example
├── .dockerignore
├── .gitignore
├── app/                          # Web Server (PHP 8.2 + Apache)
│   ├── Dockerfile
│   └── src/
│       ├── .htaccess
│       ├── config.php
│       ├── helpers.php
│       ├── health.php
│       ├── header.php
│       ├── footer.php
│       ├── index.php
│       ├── rekomendasi.php
│       ├── jelajah.php
│       ├── catatan.php
│       ├── catatan_form.php
│       ├── catatan_hapus.php
│       ├── login.php
│       ├── register.php
│       ├── logout.php
│       └── assets/
│           ├── style.css
│           └── app.js
├── db/                           # Database Server (MySQL 8.0)
│   ├── Dockerfile
│   ├── my.cnf
│   └── init.sql
└── .github/workflows/
    └── docker-publish.yml
```

## ⚠️ Catatan Keamanan
- Skema tabel dan data awal (7 mood & 35 rekomendasi) dibuat otomatis saat container MySQL pertama kali dijalankan.
- Jika mengubah `db/init.sql`, jalankan `docker compose down -v` lalu `docker compose up -d --build`.
- Selalu ganti kata sandi default di file `.env` untuk penggunaan produksi.
