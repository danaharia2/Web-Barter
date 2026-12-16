# BarterBekas — Website Barter Barang Bekas Sidoarjo

Website barter barang bekas berbasis **Location-Based Service (Haversine)** dengan
rekomendasi **content-based filtering (TF-IDF + Cosine Similarity)** untuk wilayah
layanan **Kabupaten Sidoarjo**. Pengembangan memenuhi rancang bangun pada Bab III
proposal skripsi: analisis kebutuhan, desain basis data (ERD), use case, activity
diagram, sequence diagram, hingga wireframe desktop.

## Fitur

| Peran | Fitur |
|---|---|
| Pengguna | Beranda + rekomendasi personal, pencarian & filter (kategori, radius Haversine), peta sebaran barang (OpenStreetMap/Leaflet), detail barang + barang serupa (TF-IDF), ajukan penawaran barter, terima/tolak/batalkan penawaran, wishlist, pesan antarpengguna, riwayat barter + penilaian mitra (bintang), unggah barang |
| Admin | Verifikasi barang unggahan (terima/tolak dengan alasan — mencegah barang terlarang), penanganan sengketa penukaran, statistik |

## Algoritma

- **Haversine** (`lib/geo.ts`) — jarak dua koordinat di bola rATA-bumi R = 6371 km;
  dipakai untuk radius pencarian dan jarak barang dari lokasi pengguna.
- **TF-IDF** (`lib/recommend.ts`) — tokenisasi judul + kategori + deskripsi
  (stopword bahasa Indonesia), `idf = ln(N/(1+df)) + 1`, vektor `(1+ln tf) × idf`.
- **Cosine Similarity** — kemiripan antar dokumen barang; rekomendasi halaman detail
  (barang serupa) dan rekomendasi profil pengguna (barang milik + wishlist).

## Teknologi

- Next.js 16 (App Router, TypeScript) + React 19
- Leaflet + react-leaflet, tile OpenStreetMap (tanpa API key)
- Penyimpanan data: file JSON (`data/db.json`) yang di-seed otomatis saat pertama dijalankan
- Autentikasi: cookie session sederhana (untuk demo)

## Cara Menjalankan

```bash
npm install
npm run dev
# buka http://localhost:3000
```

## Akun Demo

| Peran | Email | Kata Sandi |
|---|---|---|
| Pengguna | `dana@barter.id` | `123456` |
| Admin | `admin@barter.id` | `admin123` |
| Pengguna lain | `budi@barter.id`, `sari@barter.id`, `rudi@barter.id`, `maya@barter.id`, `agus@barter.id` | `123456` |

Data contoh berisi 20 barang di berbagai kecamatan Sidoarjo (Sidoarjo Kota, Buduran,
Candi, Porong, Waru, Tanggulangin), 6 penawaran (termasuk 1 sengketa aktif), percakapan,
wishlist, dan penilaian.

## Struktur Proyek

```
app/                    halaman (App Router) + API routes
  api/                  auth, items, recommendations, offers, messages, wishlist, history, admin
  barang/[id]/          detail barang + rekomendasi TF-IDF
  admin/                verifikasi & sengketa
lib/
  geo.ts                rumus Haversine + pusat Sidoarjo
  recommend.ts          TF-IDF + Cosine Similarity
  seed.ts               data contoh
  store.ts / session.ts / enrich.ts / types.ts / ui.ts
components/             TopNav, ItemCard, MapClient
```

> Catatan: implementasi referensi proposal menargetkan Laravel; repositori ini adalah
> implementasi fungsional berbasis Next.js dengan algoritma yang identik
> (Haversine, TF-IDF, Cosine Similarity) untuk demonstrasi sidang.
