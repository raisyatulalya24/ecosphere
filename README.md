# ECOSPHERE — Interactive Earth & Climate Explorer

Implementasi PRD v1.0 + Rancangan Sistem (ERD, DFD, Activity Diagram) dengan **PHP 8.2, Laravel 12, MySQL 8**.
Tanpa Breeze/Vite/Tailwind (OD-32): CSS & JS statis di `public/`, Chart.js lokal (tanpa CDN), berjalan tanpa internet.

Folder ini adalah **overlay**: berisi hanya berkas aplikasi yang ditimpa ke proyek Laravel 12 baru.

## Instalasi (Laragon/XAMPP, PHP 8.2+, Composer, MySQL 8)

```bash
composer create-project laravel/laravel ecosphere "12.*"
# salin ISI folder overlay ini ke dalam folder ecosphere (timpa jika ditanya):
#   app/  bootstrap/  database/  lang/  public/  resources/  routes/
cd ecosphere
# hapus berkas bawaan yang tidak dipakai (opsional): resources/views/welcome.blade.php
```

1. Buat database kosong `ecosphere` (utf8mb4).
2. Sesuaikan `.env` dengan isi `env.snippet.txt`.
3. Jalankan:

```bash
php artisan key:generate        # jika .env belum punya APP_KEY
php artisan storage:link        # agar gambar unggahan tampil
php artisan migrate:fresh --seed
php artisan serve
```

Buka http://127.0.0.1:8000

| Peran   | Cara masuk |
|---------|------------|
| Admin   | `admin@ecosphere.test` / `Admin12345` — **hanya dari seeder** (tidak bisa didaftarkan dari web) |
| Student | **Daftar sendiri** lewat menu *Daftar* dengan email apa saja (tidak ada akun demo). Setelah daftar langsung login. |

`migrate:fresh --seed` menghasilkan: 5 kategori, **5 ekosistem** (Hutan Hujan Tropis, Terumbu Karang, Gurun, Tundra, Hutan Bakau),
10 materi, **52 simulasi** (2 simulasi PRD + **10 simulasi untuk tiap ekosistem**), 3 kuis × 5 pertanyaan, dan 1 akun Admin.

## Simulasi (10 per ekosistem)
Semua simulasi ekosistem memakai satu mesin (`public/js/sim/engine.js`) dengan 6 jenis model sederhana:
pertumbuhan populasi, pemangsa-mangsa, stok & aliran, tekanan & pemulihan, siklus musiman, dan skor keseimbangan.
Definisi lengkap (nama, deskripsi, parameter, rentang, default) ada di `database/seeders/data/simulations.php` — mudah ditambah/diubah.
Dua simulasi khusus PRD (`food-chain`, `ecosystem-balance`) tetap punya file JS sendiri dan test vector-nya.

## Mengganti ilustrasi dengan foto
Kartu memakai ilustrasi SVG bawaan. Taruh foto berlisensi di `public/img/eco/` (nama = slug, lihat `README.txt` di folder itu),
atau unggah lewat Admin → Ekosistem.

## Peta fitur → berkas

| FR | Lokasi |
|----|--------|
| 001–004 Autentikasi & akses | `AuthController`, `Middleware/EnsureRole`, `bootstrap/app.php` |
| 006–011 Home, Explore, Detail, Learning Room, pencarian, navigasi | `CatalogController`, `home/explore/ecosystem/material.blade.php` |
| 014–016 Simulator | `Student/SimulatorController`, `public/js/sim/engine.js`, `sim-common.js` |
| 019, 024–026 Eksperimen & My Exploration | `Student/ExperimentController`, `ExplorationController` |
| 020–023, 027 Kuis | `Student/QuizController` (skor dihitung di server) |
| 028–034 Admin | `Controllers/Admin/*` (Dashboard, Ekosistem, Materi, Kuis, Pertanyaan, Toggle, Simulasi) |
| 013 Peta SVG (Could Have) | tidak dikerjakan (sesuai prosedur pemangkasan 17.5) |

## Aturan penting yang sudah ditegakkan
- **403/404**: role salah → 403; data pengguna lain & konten nonaktif → 404 (BR-05, BR-06).
- **Kunci jawaban** tidak pernah dikirim ke browser sebelum submit (NFR-008).
- **Kunci pertanyaan** (BR-12): kuis yang sudah punya percobaan tidak bisa diubah/hapus pertanyaannya.
- **Hapus diblokir** bila data masih dipakai (BR-13) + FK `RESTRICT` sebagai pengaman kedua.
- **Markdown** dirender dengan `html_input=strip` dan `allow_unsafe_links=false` (NFR-006).
- Simulasi dihitung di browser; server hanya memvalidasi struktur/key/batas (BR-10).

## Nilai acuan uji regresi (Food Chain, parameter default, langkah 20)
Produsen **709,44**, Herbivora **72,28**, Predator **9,87**. Ecosystem Balance: keempat test vector PRD 9.2 cocok.
Ke-50 simulasi baru telah diuji (810 kombinasi nilai default/min/max) tanpa NaN, Infinity, atau nilai negatif.

## Catatan
- Teks ekosistem ada di `EcosystemSeeder.php`, materi dan kuis di `ContentSeeder.php`; silakan perkaya.
- Perubahan dari PRD v1.0 atas permintaan: simulasi kini bertambah menjadi 52 dan terhubung ke ekosistem (BR-15 tidak lagi berlaku); kolom lokasi/iklim/suhu ditambahkan pada ekosistem.
- Ganti password Admin bila dipakai di luar demo lokal.
