<div align="center">

<<<<<<< HEAD
# 🏘️ EstateControl
=======
# 🏘️ SiteFlow
>>>>>>> d23036895d5916ed43e939a90cfaa20760944293
### Sistem Kontrol Perumahan

Platform manajemen konstruksi perumahan berbasis web — mendigitalisasi seluruh alur kerja yang sebelumnya dikelola manual lewat Excel, mulai dari gudang material, keuangan proyek, hingga monitoring progres pembangunan unit.

![Laravel](https://img.shields.io/badge/Laravel-13-FF2D20?style=flat&logo=laravel&logoColor=white)
![React](https://img.shields.io/badge/React-Inertia.js-61DAFB?style=flat&logo=react&logoColor=black)
![PostgreSQL](https://img.shields.io/badge/PostgreSQL-16-4169E1?style=flat&logo=postgresql&logoColor=white)
![Docker](https://img.shields.io/badge/Docker-Compose-2496ED?style=flat&logo=docker&logoColor=white)
![TailwindCSS](https://img.shields.io/badge/TailwindCSS-3-38B2AC?style=flat&logo=tailwind-css&logoColor=white)
![Status](https://img.shields.io/badge/status-in%20development-yellow)

</div>

---

## 📖 Tentang Proyek

Sebelumnya, seluruh pendataan proyek perumahan — mulai dari stok material, keluar-masuk barang gudang, hingga progres pembangunan unit — dikelola manual menggunakan file Excel (`Sistem_Kontrol_Perumahan.xlsx`) dengan belasan sheet saling terhubung lewat rumus manual. Proses ini rawan human error, sulit diaudit, dan tidak bisa diakses banyak pengguna secara bersamaan secara real-time.

**SiteFlow** dibangun untuk menggantikan alur kerja tersebut dengan sistem web terpusat yang:
- Mengotomatisasi seluruh perhitungan yang sebelumnya berupa rumus Excel (stok gudang, rata-rata harga, pemakaian material vs standar, dsb) menjadi logika di level backend.
- Menyediakan kontrol akses berbasis peran, sehingga tiap aktor hanya bisa melakukan aksi sesuai wewenangnya.
- Memberi visibilitas real-time atas kondisi proyek — baik dari sisi operasional gudang & progres lapangan, maupun sisi keuangan.

---

## 👥 Aktor & Peran

| Peran | Deskripsi |
|---|---|
| **Super Admin** | Kontrol penuh atas sistem, termasuk manajemen user & role. |
| **Admin** | Mengelola operasional harian: pendataan master data, transaksi gudang, serta mengubah parameter sistem (mis. standar rata-rata pemakaian material per unit, status unit, dll). |
| **Owner** | Akses monitoring — melihat rekap progres, laporan keuangan, dan dashboard tanpa hak input transaksi. |
| **AdminKeuangan**| Mengelola kas keuangan harian: pendataan kas masuk, pendataan kas keluar, mengatur alur keuangan disistem 
---

## 🧩 Modul Sistem

Setiap modul di bawah ini merupakan hasil migrasi langsung dari sheet kerja pada file Excel referensi, dengan rumus manual yang sudah diterjemahkan menjadi logika backend otomatis.

### Manajemen Unit & Material
- **Master Unit** — Data unit rumah (nama unit, zona, status) untuk keperluan monitoring progres dan HPP. Kolom tukang, tanggal mulai, dan keterangan hanya terisi saat unit memasuki tahap pembangunan.
- **Master Material** — Data induk material proyek: satuan dan harga acuan yang menjadi referensi seluruh transaksi gudang.

### Gudang & Inventori
- **Log Masuk Gudang** — Pencatatan material masuk dari supplier (tanggal, jumlah, harga, satuan), otomatis menambah stok gudang.
- **Log Keluar Harian** — Pencatatan material keluar dari gudang untuk kebutuhan unit rumah maupun infrastruktur kawasan, otomatis mengurangi stok.
- **Stok Gudang** — Posisi stok material real-time, dihitung otomatis dari seluruh transaksi masuk-keluar menggunakan metode **moving average cost**.

### Monitoring Proyek
- **Monitoring Progres** — Rekap perkembangan pembangunan seluruh unit & infrastruktur, sekaligus merekap pemakaian material aktual dibanding standar rata-rata (avg) yang ditentukan admin — menghasilkan status efisiensi pemakaian (boros/aman) secara otomatis.
- **Matrix Progress Material** — Monitoring tahapan pekerjaan tiap unit rumah berdasarkan progres lapangan, sebagai acuan validasi pemakaian material per tahap.

### Keuangan Proyek
- **Master Akun** — Referensi akun untuk seluruh transaksi kas.
- **Kas Masuk** — Pencatatan dana masuk proyek (investor, pemilik, dsb).
- **Kas Keluar** — Pencatatan pengeluaran proyek di luar pembelian material gudang, terintegrasi otomatis dengan Log Masuk Gudang untuk transaksi pembelian material.
- **SPJ (Surat Pertanggungjawaban)** — Rekap laporan pertanggungjawaban keuangan dengan tampilan tab: Neraca, Laba Rugi, dan Kas Flow.

> Modul lanjutan seperti **HPP Unit**, **Kartu Material Unit**, dan **Dashboard Owner** direncanakan menyusul sebagai pengembangan lanjutan dari fondasi modul-modul di atas.

---

## ⚙️ Fitur Utama

- ✅ Perhitungan stok gudang otomatis dengan **moving average cost**
- ✅ Validasi & kalkulasi otomatis (bukan seluruhnya input manual) — meniru logika rumus Excel pada level sistem
- ✅ Role-based access control dengan **Spatie Laravel-Permission**
- ✅ Multi-unit dispatch pada transaksi Log Keluar (satu transaksi bisa mendistribusikan ke banyak unit sekaligus)
- ✅ Konversi satuan & harga otomatis untuk transaksi gudang
- ✅ Integrasi Kas Keluar ↔ Log Masuk Gudang untuk transaksi pembelian material
- ✅ Parameter sistem (standar rata-rata pemakaian material, status, dsb) dapat diubah admin tanpa perlu ubah kode

---

## 🛠️ Tech Stack

| Layer | Teknologi |
|---|---|
| Backend | Laravel 13 (PHP 8.5) |
| Frontend | React (JSX) via Inertia.js |
| Styling | Tailwind CSS |
| Database | PostgreSQL 16 |
| Build Tool | Vite |
| Autentikasi | Laravel Breeze (stack React/Inertia) |
| Otorisasi | Spatie Laravel-Permission |
| Routing (FE↔BE) | Ziggy |
| Environment | Docker Compose |

---

## 🚀 Instalasi & Menjalankan Proyek

Proyek ini berjalan sepenuhnya di dalam **Docker Compose** (service: `app`, `nginx`, `postgres`, `node`).

### Prasyarat
- Docker & Docker Compose terpasang
- Git

### Langkah Instalasi

```bash
# 1. Clone repository
git clone https://github.com/ThoriqAbdillahhh/sistem-kontrol-perumahan.git
cd sistem-kontrol-perumahan

# 2. Salin file environment
cp .env.example .env

# 3. Build & jalankan container
docker compose up -d --build

# 4. Install dependency PHP
docker compose exec app composer install

# 5. Generate application key
docker compose exec app php artisan key:generate

# 6. Jalankan migrasi & seeder
docker compose exec app php artisan migrate --seed

# 7. Install dependency frontend
docker compose exec node npm install

# 8. Jalankan Vite dev server
docker compose exec node npm run dev
```

Aplikasi dapat diakses melalui `[http://localhost](https://sistem-kontrol-perumahan-production.up.railway.app/login)` (atau port yang dikonfigurasi pada `docker-compose.yml`).

> **Catatan:** Semua perintah Artisan/Composer/NPM wajib dijalankan melalui `docker compose exec ...`, bukan langsung di host.

---

## 📁 Struktur Proyek (ringkas)

```
├── app/
│   ├── Http/Controllers/     # Controller per modul
│   ├── Services/              # Business logic (mis. StokGudangService)
│   └── Models/
├── database/
│   ├── migrations/
│   └── seeders/
├── resources/
│   └── js/
│       ├── Pages/              # Halaman React per modul (Inertia)
│       └── Components/
├── routes/
│   └── web.php
└── docker-compose.yml
```

---

## 🌿 Alur Kontribusi (Git)

- Setiap anggota tim bekerja pada branch masing-masing per modul.
- Push perubahan ke branch masing-masing, lalu ajukan **Pull Request** ke `main` untuk review sebelum merge.
- Hindari merge langsung ke `main` tanpa review untuk mencegah konflik pada file yang dimiliki bersama (mis. komponen Sidebar).

---

## 📌 Status Pengembangan

Proyek ini masih dalam tahap pengembangan aktif. Modul inti (Master Unit, Master Material, Log Gudang, Stok Gudang, Monitoring Progres, Matrix Progress, dan Keuangan) sudah pada tahap implementasi/penyempurnaan, sementara modul pendukung lain (HPP Unit, Kartu Material, Dashboard) direncanakan pada tahap berikutnya.

---

<div align="center">

Dibangun sebagai bagian dari pengembangan produk internal.

</div>
