# 🏃 FitTrack

**Perjalanan fitness yang terukur.** Aplikasi web untuk mencatat latihan, memantau kondisi tubuh, dan melihat progres kebugaran, tanpa perlu smartwatch atau smartband.

[![Demo](https://img.shields.io/badge/Demo-fittrack.my.id-39d353?style=flat-square)](https://fittrack.my.id/)
![Laravel](https://img.shields.io/badge/Laravel-13-FF2D20?style=flat-square&logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.3%2B-777BB4?style=flat-square&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL%20%2F%20MariaDB-4479A1?style=flat-square&logo=mysql&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap-5-7952B3?style=flat-square&logo=bootstrap&logoColor=white)

## 📖 Tentang

FitTrack ditujukan untuk mahasiswa dan profesional muda yang ingin mengelola aktivitas olahraga dan kesehatannya. Proyek ini mendukung **SDG 3: Kehidupan Sehat dan Sejahtera**.

## ✨ Fitur

**Akun**
- Daftar dan masuk dengan email, Google, atau GitHub
- Verifikasi email dengan kode 6 digit
- Pengaturan profil, foto, dan kata sandi

**Pencatatan**
- Catatan latihan beserta foto bukti
- Impor catatan latihan dari berkas CSV
- Perkiraan kalori terbakar
- Template latihan yang bisa dipakai ulang
- Pengukuran tubuh dan target kebugaran

**Pemantauan**
- Dashboard ringkasan latihan
- Grafik berat badan dan durasi latihan
- Streak, ringkasan mingguan, dan rekor pribadi
- Ekspor riwayat ke PDF dan Excel

**Tampilan**
- Responsif di ponsel dan desktop
- Mendukung mode gelap

## 🛠️ Teknologi

| Teknologi | Kegunaan |
|---|---|
| Laravel 13 | Framework backend |
| MySQL / MariaDB | Basis data |
| Bootstrap 5 dan Bootstrap Icons | Antarmuka |
| Vite | Bundling aset |
| Chart.js | Visualisasi data |
| Laravel Socialite | Login Google dan GitHub |
| Yajra DataTables | Pengelolaan tabel data |
| SweetAlert | Notifikasi |
| Laravel Excel dan DomPDF | Ekspor Excel dan PDF |

## 🚀 Instalasi

**Kebutuhan:** PHP 8.3+, Composer, Node.js, npm, serta MySQL atau MariaDB.

1. Clone repositori:

   ```bash
   git clone https://github.com/CRE4MMM/fittrack.git
   cd fittrack
   ```

2. Pasang dependensi:

   ```bash
   composer install
   npm install
   ```

3. Buat berkas `.env` (di Windows CMD gunakan `copy` sebagai pengganti `cp`):

   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. Buat basis data bernama `fittrack`, lalu sesuaikan `.env`:

   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=fittrack
   DB_USERNAME=root
   DB_PASSWORD=
   ```

5. Jalankan migrasi, seeder, dan siapkan aset:

   ```bash
   php artisan migrate --seed
   php artisan storage:link
   npm run build
   ```

6. Jalankan aplikasi, lalu buka `http://127.0.0.1:8000`:

   ```bash
   php artisan serve
   ```

### Konfigurasi Opsional

Isi variabel berikut di `.env` agar pengiriman email dan login sosial berfungsi:

```env
MAIL_USERNAME=
MAIL_PASSWORD=

GOOGLE_CLIENT_ID=
GOOGLE_CLIENT_SECRET=

GITHUB_CLIENT_ID=
GITHUB_CLIENT_SECRET=
```

## 👥 Tim Pengembang

| Nama | GitHub |
|---|---|
| Muhammad Haidar Iqbaal | [@CRE4MMM](https://github.com/CRE4MMM) |
| Rafaelino Widya Syahputra | [@SkyDreams21](https://github.com/SkyDreams21) |
| Muhammad Akbar Lutfiansyah | [@akbar271006](https://github.com/akbar271006) |
| Faiz Firjatullah Nuraisma | [@faizfirjatullah](https://github.com/faizfirjatullah) |

---

<p align="center"><b>FitTrack</b>: catat aktivitasmu, pantau progresmu, tetap sehat.</p>
