<div align="center">

# 🌿 ECOSPHERE

### Interactive Earth & Climate Explorer
*Discover. Explore. Understand. Protect.*

Platform belajar lingkungan berbasis web: **jelajahi** ekosistem, **baca** materi, **bereksperimen** lewat simulasi, lalu **uji** pemahamanmu dengan kuis.

![PHP](https://img.shields.io/badge/PHP-8.2+-777BB4?logo=php&logoColor=white)
![Laravel](https://img.shields.io/badge/Laravel-12-FF2D20?logo=laravel&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-8-4479A1?logo=mysql&logoColor=white)
![Chart.js](https://img.shields.io/badge/Chart.js-4-FF6384?logo=chartdotjs&logoColor=white)

**[🌐 Lihat Demo Online](https://ecosphere04.wasmer.app)**

</div>

---

## ✨ Fitur

| | |
|---|---|
| 🗺️ **Jelajahi** | 5 ekosistem (Hutan Hujan Tropis, Terumbu Karang, Gurun, Tundra, Hutan Bakau) dan 5 domain pembelajaran, lengkap dengan pencarian dan filter |
| 📖 **Materi** | Halaman belajar bermaterikan Markdown yang disanitasi, dengan navigasi antarmateri dan penanda progres |
| 🧪 **52 simulasi interaktif** | 10 simulasi untuk **setiap** ekosistem, ditambah Food Chain dan Ecosystem Balance. Semua dihitung di browser |
| 💾 **Simpan eksperimen** | Student menyimpan parameter, hasil, dan catatan, lalu melihatnya lagi di *Eksplorasi Saya* |
| 📝 **Kuis** | Pilihan ganda, skor dihitung di server, ada pembahasan tiap soal, dan riwayat percobaan |
| 🛠️ **Dashboard Admin** | Kelola ekosistem, materi, kuis, pertanyaan, status aktif/nonaktif, dan parameter simulasi tanpa menyentuh kode |
| 🔐 **Keamanan** | Akses berbasis peran (403/404), kunci jawaban tidak dikirim ke browser, CSRF, validasi server, dan sanitasi Markdown |

> Simulasi adalah **model edukasi sederhana**, bukan prediksi ilmiah.

## 🧰 Teknologi

- **Backend:** PHP 8.2+, Laravel 12 (MVC, Eloquent, Form Request/validasi, middleware peran)
- **Database:** MySQL 8 (foreign key + constraint, kolom JSON untuk parameter dan hasil eksperimen)
- **Frontend:** Laravel Blade, CSS kustom, JavaScript murni, Chart.js (file lokal)
- **Tanpa** Breeze, Vite, Tailwind, atau framework JS; seluruh aset statis berada di `public/`

## 🚀 Menjalankan di Komputer Sendiri

**Prasyarat:** PHP 8.2+, Composer, MySQL 8 (Laragon atau XAMPP juga bisa), Git.

```bash
# 1. Ambil kode
git clone https://github.com/raisyatulalya24/ecosphere.git
cd ecosphere

# 2. Pasang dependensi
composer install

# 3. Siapkan konfigurasi
cp .env.example .env
php artisan key:generate
```

Buat database kosong bernama `ecosphere` di MySQL, lalu ubah bagian ini di `.env`:

```env
APP_LOCALE=id
APP_FALLBACK_LOCALE=id

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ecosphere
DB_USERNAME=root
DB_PASSWORD=
```

```bash
# 4. Buat tabel dan isi data awal
php artisan migrate:fresh --seed

# 5. Jalankan
php artisan storage:link
php artisan serve
```

Buka **http://127.0.0.1:8000**.

### Akun

| Peran | Cara masuk |
|-------|------------|
| **Student** | Klik **Daftar** dan pakai email apa saja. Setelah daftar langsung masuk |
| **Admin** | Dibuat oleh seeder (lihat `database/seeders/UserSeeder.php`). **Ganti password-nya sebelum dipakai di server publik** |

## 🧪 Daftar Simulasi

Setiap ekosistem punya 10 simulasi. Tiap simulasi berasal dari satu mesin (`public/js/sim/engine.js`) yang menjalankan 6 jenis model sederhana. Definisinya ada di `database/seeders/data/simulations.php`.

<details>
<summary><b>Hutan Hujan Tropis</b> — 10 simulasi</summary>

| # | Simulasi | Jenis model |
|---|----------|-------------|
| 1 | Populasi Orangutan | Pertumbuhan populasi |
| 2 | Regenerasi Pohon Meranti | Pertumbuhan populasi |
| 3 | Harimau dan Rusa | Pemangsa & mangsa |
| 4 | Serangga dan Burung Pemakan Serangga | Pemangsa & mangsa |
| 5 | Simpanan Karbon Hutan | Stok & aliran |
| 6 | Air Tanah Lantai Hutan | Stok & aliran |
| 7 | Pemulihan Hutan Pasca Penebangan | Tekanan & pemulihan |
| 8 | Dampak Kebakaran Hutan | Tekanan & pemulihan |
| 9 | Kenyamanan Habitat Hutan Hujan | Skor keseimbangan |
| 10 | Pola Curah Hujan Tahunan | Siklus musiman |

</details>

<details>
<summary><b>Terumbu Karang</b> — 10 simulasi</summary>

| # | Simulasi | Jenis model |
|---|----------|-------------|
| 1 | Pemutihan Karang akibat Suhu Laut | Tekanan & pemulihan |
| 2 | Pengasaman Laut dan Pertumbuhan Karang | Tekanan & pemulihan |
| 3 | Kelayakan Hidup Karang | Skor keseimbangan |
| 4 | Populasi Ikan Karang | Pertumbuhan populasi |
| 5 | Ledakan Bintang Laut Pemakan Karang | Pertumbuhan populasi |
| 6 | Ikan Herbivora dan Alga | Pemangsa & mangsa |
| 7 | Hiu Karang dan Ikan Kecil | Pemangsa & mangsa |
| 8 | Kekeruhan Air akibat Sedimen | Stok & aliran |
| 9 | Biomassa Ikan Karang | Stok & aliran |
| 10 | Suhu Permukaan Laut Musiman | Siklus musiman |

</details>

<details>
<summary><b>Gurun</b> — 10 simulasi</summary>

| # | Simulasi | Jenis model |
|---|----------|-------------|
| 1 | Populasi Dromedaris (Unta) | Pertumbuhan populasi |
| 2 | Tutupan Semak Gurun | Pertumbuhan populasi |
| 3 | Tikus Gurun dan Ular | Pemangsa & mangsa |
| 4 | Kelinci Gurun dan Rubah Fennec | Pemangsa & mangsa |
| 5 | Cadangan Air Oasis | Stok & aliran |
| 6 | Desertifikasi: Lahan Terdegradasi | Stok & aliran |
| 7 | Pemulihan Lahan setelah Penggembalaan | Tekanan & pemulihan |
| 8 | Ketahanan Kaktus terhadap Kekeringan | Tekanan & pemulihan |
| 9 | Kesesuaian Habitat Gurun | Skor keseimbangan |
| 10 | Suhu Musiman Gurun | Siklus musiman |

</details>

<details>
<summary><b>Tundra</b> — 10 simulasi</summary>

| # | Simulasi | Jenis model |
|---|----------|-------------|
| 1 | Populasi Rusa Kutub (Karibu) | Pertumbuhan populasi |
| 2 | Siklus Populasi Lemming | Pertumbuhan populasi |
| 3 | Lemming dan Rubah Arktik | Pemangsa & mangsa |
| 4 | Rusa Kutub dan Serigala | Pemangsa & mangsa |
| 5 | Kedalaman Lapisan Aktif Permafrost | Stok & aliran |
| 6 | Karbon Tersimpan di Tanah Beku | Stok & aliran |
| 7 | Pemulihan Lumut setelah Terinjak | Tekanan & pemulihan |
| 8 | Vegetasi Tundra dan Pemanasan | Tekanan & pemulihan |
| 9 | Kelayakan Habitat Tundra | Skor keseimbangan |
| 10 | Suhu Tahunan Tundra | Siklus musiman |

</details>

<details>
<summary><b>Hutan Bakau</b> — 10 simulasi</summary>

| # | Simulasi | Jenis model |
|---|----------|-------------|
| 1 | Regenerasi Bibit Bakau | Pertumbuhan populasi |
| 2 | Populasi Kepiting Bakau | Pertumbuhan populasi |
| 3 | Kepiting dan Burung Bangau | Pemangsa & mangsa |
| 4 | Plankton dan Ikan Juvenil | Pemangsa & mangsa |
| 5 | Kenaikan Muka Air Laut dan Sedimentasi | Stok & aliran |
| 6 | Simpanan Karbon Biru Bakau | Stok & aliran |
| 7 | Pemulihan Bakau setelah Abrasi | Tekanan & pemulihan |
| 8 | Dampak Tumpahan Minyak pada Bakau | Tekanan & pemulihan |
| 9 | Kelayakan Habitat Bakau | Skor keseimbangan |
| 10 | Salinitas Musiman Estuari | Siklus musiman |

</details>

Dua simulasi umum lainnya, **Food Chain** dan **Ecosystem Balance**, punya rumus khusus di `public/js/sim/food-chain.js` dan `ecosystem-balance.js`.

## 🗂️ Struktur Singkat

```
app/
  Http/Controllers/      # Catalog, Auth, Student/*, Admin/*
  Http/Middleware/       # EnsureRole (pembatasan peran)
  Models/                # Ecosystem, Material, Simulation, Quiz, ...
bootstrap/
  polyfills.php          # penyesuaian untuk hosting (mb_split, DB_NAME)
database/
  migrations/            # 10 tabel domain
  seeders/               # kategori, ekosistem, materi, kuis, simulasi
  seeders/data/simulations.php   # definisi 50 simulasi
public/
  css/app.css  js/sim/   # tampilan dan mesin simulasi
  img/eco/               # foto ekosistem, domain, dan hero (opsional)
resources/views/         # Blade: publik, student, admin
```

## 🖼️ Mengganti Gambar

Kartu dan hero memakai ilustrasi SVG bawaan. Untuk foto sungguhan, taruh berkas di `public/img/eco/` dengan nama sesuai slug, misalnya `gurun.jpg`, `hutan-bakau.jpg`, `hero.jpg`. Format `jpg`, `jpeg`, `png`, atau `webp`. Daftar nama lengkap ada di `public/img/eco/README.txt`. Foto yang diunggah lewat Admin juga didukung untuk ekosistem.

> Pakai foto berlisensi bebas atau cantumkan sumbernya.

## ☁️ Deploy ke Wasmer

Aplikasi ini sudah diuji di Wasmer Edge. Beberapa hal yang perlu diperhatikan:

- Atur `APP_KEY`, `APP_LOCALE=id`, dan variabel database di **Environment Variables** (aktifkan *Runtime*). Wasmer menyediakan nama database di `DB_NAME`; `bootstrap/polyfills.php` otomatis menyalinnya ke `DB_DATABASE`.
- Runtime PHP di Wasmer tidak punya `mb_split()`, padahal Laravel 12 memakainya. Fungsi pengganti sudah ada di `bootstrap/polyfills.php`.
- Isi database sekali lewat komputer lokal dengan `php artisan migrate:fresh --seed --force`.
- Disk Wasmer tidak permanen, jadi foto unggahan Admin tidak awet. Taruh foto di `public/img/eco/`.
- Setel `APP_DEBUG=false` di server publik.

## 📄 Catatan Proyek

Proyek ini mengikuti dokumen PRD ECOSPHERE v1.0 dan rancangan sistemnya. Dari PRD awal, jumlah simulasi diperluas (10 per ekosistem) dan kolom lokasi, iklim, serta suhu ditambahkan pada ekosistem.

## 🔒 Keamanan

Jangan pernah meng-commit berkas `.env`. Berkas itu sudah ada di `.gitignore` dan berisi kunci aplikasi serta password database.
