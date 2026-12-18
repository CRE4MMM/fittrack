# FitTrack

Pencatat olahraga dan kesehatan pribadi berbasis web, dibangun dengan Laravel 13.
Final Project (UAS) mata kuliah Pengembangan Aplikasi Web, Telkom University Surabaya.

- **SDG:** 3 (Kehidupan Sehat dan Sejahtera)
- **URL web online:** _belum tersedia_

## Latar belakang

Orang yang rutin berolahraga tanpa band atau jam pintar tidak punya tempat yang rapi untuk mencatat latihan, ukuran tubuh, dan targetnya, sehingga progres tidak terlihat dan motivasi turun. FitTrack menyediakan satu tempat untuk mencatat semuanya, gratis dan tidak terkunci merek perangkat.

**Target pengguna:** mahasiswa dan pekerja muda yang berolahraga (jalan, lari, treadmill, gym, senam, latihan di rumah) tanpa perangkat pelacak otomatis.

## Fitur

Semua pengguna setara, dan setiap pengguna hanya bisa melihat dan mengubah datanya sendiri.

| Fitur |
| --- |
| Sign-up, sign-in, logout |
| Dashboard pribadi (total latihan, durasi, kalori minggu ini) |
| Mode gelap dan tampilan responsif |
| Edit profil dan foto |
| CRUD log latihan dengan foto bukti |
| CRUD pengukuran tubuh |
| CRUD target (status dihitung dari data) |
| Daftar kategori dan latihan |
| Grafik tren berat badan dan durasi latihan per minggu |
| Unduh riwayat sebagai PDF dan Excel |
| Template latihan ("Catat dari template") |
| Streak dan ringkasan mingguan |
| Rekor pribadi |

## Teknologi

- Laravel 13, PHP 8.3 atau lebih baru
- MariaDB (XAMPP), memakai driver `mysql`
- Bootstrap 5 dan Bootstrap Icons lewat Vite
- Package tambahan:
  - `yajra/laravel-datatables-oracle` (tabel data)
  - `realrashid/sweet-alert` (notifikasi)
  - `maatwebsite/excel` (ekspor Excel)
  - `barryvdh/laravel-dompdf` (ekspor PDF)
  - `chart.js` (grafik)

## Rancangan database

Delapan tabel: `users`, `kategori_latihan`, `latihan`, `log_latihan`, `pengukuran_tubuh`, `target`, `template_latihan`, `template_latihan_item`.

Relasi:

- `users` 1-N `log_latihan`, `pengukuran_tubuh`, `target`, dan `template_latihan`
- `kategori_latihan` 1-N `latihan`
- `latihan` 1-N `log_latihan` dan `template_latihan_item`
- `template_latihan` 1-N `template_latihan_item`

## Menjalankan di komputer sendiri

Prasyarat: PHP 8.3+, Composer, Node.js, dan MySQL/MariaDB (misalnya XAMPP).

```bash
git clone https://github.com/CRE4MMM/fittrack.git
cd fittrack
composer install
npm install
copy .env.example .env       # Windows. Di Linux/macOS: cp .env.example .env
php artisan key:generate
```

Buka `.env`, lalu pastikan bagian database seperti ini:

```ini
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=fittrack
DB_USERNAME=root
DB_PASSWORD=
```

Nyalakan MySQL di XAMPP, lalu:

```bash
php artisan storage:link
php artisan migrate --seed
npm run build
php artisan serve
```

Buka http://127.0.0.1:8000. Akun demo: `demo@fittrack.test` dengan password `password`.

## Alur kerja tim

- Setiap fitur dikerjakan di branch sendiri, bukan langsung di `main`.
- Branch digabung ke `main` lewat pull request yang diperiksa anggota lain.

```bash
git switch -c fitur-nama-fitur
git add .
git commit -m "Pesan commit"
git push -u origin fitur-nama-fitur
```

| Anggota | Branch | Cakupan |
| --- | --- | --- |
| 1 | `fitur-log-latihan` | CRUD log, foto bukti, daftar latihan, rekor pribadi |
| 2 | `fitur-pengukuran-grafik` | Pengukuran tubuh, grafik, streak dan ringkasan mingguan |
| 3 | `fitur-target-template` | Target, progres di dashboard, template latihan |
| 4 | `fitur-profil-laporan` | Profil dan foto, unduh PDF dan Excel |

## Anggota kelompok

| Nama | NIM | GitHub |
| --- | --- | --- |
| Muhammad Haidar Iqbaal | 108052500049 | [@CRE4MMM](https://github.com/CRE4MMM) |
| Rafaelino Widya Syahputra | 108052500106 | [@SkyDreams21](https://github.com/SkyDreams21) |
| Muhammad Akbar Lutfiansyah | 108052500084 | [@akbar271006](https://github.com/akbar271006) |
| Faiz Firjatullah Nuraisma | 108052500045 | [@faizfirjatullah](https://github.com/faizfirjatullah) |

Dosen pengampu: Purnama Anaking, S.Kom., M.Kom.
