# BarterBekas — Website Barter Barang Bekas Sidoarjo (Laravel)

Website barter barang bekas berbasis **Location-Based Service (Haversine)** dengan
rekomendasi **content-based filtering (TF-IDF + Cosine Similarity)** untuk wilayah
layanan **Kabupaten Sidoarjo**. Dibangun dengan **PHP — Laravel (Blade) + JavaScript**
sesuai batasan masalah proposal skripsi.

## Fitur

| Peran | Fitur |
|---|---|
| Pengguna | Beranda + rekomendasi personal, pencarian & filter (kategori, radius Haversine), peta sebaran barang (OpenStreetMap/Leaflet), detail barang + barang serupa (TF-IDF), ajukan penawaran barter, terima/tolak/batalkan penawaran, wishlist, pesan antarpengguna, riwayat barter + penilaian mitra (bintang), unggah barang |
| Admin | Verifikasi barang unggahan (terima/tolak dengan alasan — mencegah barang terlarang), penanganan sengketa penukaran, statistik |

## Algoritma

- **Haversine** (`app/Support/Geo.php`) — jarak dua koordinat di bola rata-bumi
  R = 6371 km; dipakai untuk radius pencarian dan jarak barang dari lokasi pengguna.
- **TF-IDF** (`app/Services/Recommender.php`) — tokenisasi judul + kategori + deskripsi
  (stopword bahasa Indonesia), `idf = ln(N/(1+df)) + 1`, vektor `(1+ln tf) × idf`.
- **Cosine Similarity** — kemiripan antar dokumen barang; rekomendasi halaman detail
  (barang serupa) dan rekomendasi profil pengguna (barang milik + wishlist).

## Teknologi

- **PHP 8.2+ / Laravel** (Blade template, Eloquent ORM)
- **JavaScript** murni (vanilla) untuk interaksi klien: fetch API JSON, Leaflet,
  rating bintang, pemilih titik lokasi di peta
- **Leaflet + OpenStreetMap** — tanpa API key
- Autentikasi: session Laravel (guard `web`), middleware `auth` & `admin`
- Basis data: **MySQL** (produksi/XAMPP) atau **SQLite** (percobaan cepat)

## Cara Menjalankan

### Opsi A — SQLite (percobaan cepat, tanpa konfigurasi)

```bash
composer install
php artisan migrate --seed
php artisan serve
# buka http://localhost:8000
```

### Opsi B — MySQL (XAMPP/Laragon)

1. Buat database kosong, misal `barter_bekas`.
2. Salin `.env.example` menjadi `.env`, lalu sesuaikan:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=barter_bekas
DB_USERNAME=root
DB_PASSWORD=
```

3. Jalankan:

```bash
composer install
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

## Akun Demo

| Peran | Email | Kata Sandi |
|---|---|---|
| Pengguna | `dana@barter.id` | `123456` |
| Admin | `admin@barter.id` | `admin123` |
| Pengguna lain | `budi@barter.id`, `sari@barter.id`, `rudi@barter.id`, `maya@barter.id`, `agus@barter.id` | `123456` |

Data contoh berisi 20 barang di berbagai kecamatan Sidoarjo (Sidoarjo Kota, Buduran,
Candi, Porong, Waru, Tanggulangin), 6 penawaran (termasuk 1 sengketa aktif), percakapan,
wishlist, dan penilaian — dibuat oleh `database/seeders/DatabaseSeeder.php`.

## Struktur Proyek

```
app/
  Http/Controllers/Api/     endpoint JSON untuk JavaScript klien
                            (items, offers, messages, wishlist, recommendations,
                            history, admin, me)
  Http/Controllers/         AuthController (masuk/daftar/keluar), PageController (Blade)
  Http/Middleware/Admin.php proteksi halaman admin
  Models/                   User, Item, Offer, Message, Wishlist, Rating
  Services/Recommender.php  TF-IDF + Cosine Similarity
  Support/Geo.php           rumus Haversine + pusat Sidoarjo
database/
  migrations/               users, items, offers, messages, wishlist, ratings
  seeders/                  data demo Sidoarjo
resources/views/            Blade: beranda, peta, barang, unggah, penawaran,
                            wishlist, pesan, riwayat, profil, admin, masuk
public/
  css/app.css               tampilan (sesuai wireframe desktop)
  js/app.js                 JavaScript bersama: fetch API, kartu barang, notifikasi
routes/web.php              rute halaman + rute API JSON
```

## Alur Utama (sesuai sequence diagram Bab III)

1. Pengguna mengunggah barang → status `pending` → **admin memverifikasi** →
   `tersedia` (tampil di beranda & peta) atau `ditolak` (dengan alasan).
2. Pengguna menemukan barang lewat pencarian/peta/rekomendasi TF-IDF → mengajukan
   penawaran dengan salah satu barang miliknya → pemilik menerima → kedua barang
   berstatus `ditukar`.
3. Setelah penukaran, kedua pihak saling memberi penilaian (bintang 1–5) →
   penukaran berstatus `selesai` dan masuk riwayat.
4. Bila terjadi masalah, pihak yang bersengketa membuka **sengketa** → admin
   menengahi: tandai selesai, atau batalkan penukaran (barang kembali tersedia).
