<?php

namespace Database\Seeders;

use App\Models\Item;
use App\Models\Message;
use App\Models\Offer;
use App\Models\Rating;
use App\Models\User;
use App\Models\Wishlist;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * Data contoh untuk demonstrasi sidang — wilayah Kabupaten Sidoarjo.
 * 7 pengguna (1 admin), 20 barang, 6 penawaran (1 sengketa aktif),
 * percakapan, wishlist, dan penilaian.
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ===== Pengguna =====
        collect([
            ['id' => 1, 'name' => 'Dana Haria', 'email' => 'dana@barter.id', 'pass' => '123456', 'role' => 'user', 'lat' => -7.4478, 'lng' => 112.7183, 'alamat' => 'Sidoarjo Kota, Sidoarjo'],
            ['id' => 2, 'name' => 'Admin BarterBekas', 'email' => 'admin@barter.id', 'pass' => 'admin123', 'role' => 'admin', 'lat' => -7.4478, 'lng' => 112.7183, 'alamat' => 'Kantor Dinas Kominfo Sidoarjo'],
            ['id' => 3, 'name' => 'Budi Santoso', 'email' => 'budi@barter.id', 'pass' => '123456', 'role' => 'user', 'lat' => -7.4269, 'lng' => 112.7378, 'alamat' => 'Buduran, Sidoarjo'],
            ['id' => 4, 'name' => 'Sari Dewi', 'email' => 'sari@barter.id', 'pass' => '123456', 'role' => 'user', 'lat' => -7.4752, 'lng' => 112.7099, 'alamat' => 'Candi, Sidoarjo'],
            ['id' => 5, 'name' => 'Rudi Hartono', 'email' => 'rudi@barter.id', 'pass' => '123456', 'role' => 'user', 'lat' => -7.4664, 'lng' => 112.6494, 'alamat' => 'Porong, Sidoarjo'],
            ['id' => 6, 'name' => 'Maya Putri', 'email' => 'maya@barter.id', 'pass' => '123456', 'role' => 'user', 'lat' => -7.4167, 'lng' => 112.7455, 'alamat' => 'Waru, Sidoarjo'],
            ['id' => 7, 'name' => 'Agus Wijaya', 'email' => 'agus@barter.id', 'pass' => '123456', 'role' => 'user', 'lat' => -7.5089, 'lng' => 112.7358, 'alamat' => 'Tanggulangin, Sidoarjo'],
        ])->each(fn ($u) => User::forceCreate([
            'id' => $u['id'],
            'name' => $u['name'],
            'email' => $u['email'],
            'password' => Hash::make($u['pass']),
            'role' => $u['role'],
            'lat' => $u['lat'],
            'lng' => $u['lng'],
            'alamat' => $u['alamat'],
            'created_at' => now()->subDays(180 - $u['id'] * 20),
        ]));

        // ===== Barang (20) =====
        $it = fn (int $id, int $userId, string $judul, string $kat, string $kondisi, string $desk, float $lat, float $lng, string $status, int $hari, ?string $tolak = null) => Item::forceCreate([
            'id' => $id, 'user_id' => $userId, 'judul' => $judul, 'kategori' => $kat,
            'kondisi' => $kondisi, 'deskripsi' => $desk, 'lat' => $lat, 'lng' => $lng,
            'status' => $status, 'alasan_tolak' => $tolak,
            'created_at' => now()->subDays($hari),
        ]);

        // barang milik Dana (akun demo, user 1)
        $it(1, 1, 'Sepeda Gunung Pacific Tranz AM 2.0', 'Sepeda', 'Baik', 'Sepeda gunung berbunyi 26 inci, frame steel, rem cakram masih rapat, gigi shimano berjalan halus. Layak pakai untuk aktivitas harian dan lintasan sawah.', -7.4478, 112.7183, 'tersedia', 6);
        $it(2, 1, 'Set Alat Masak Stainless Steel', 'Dapur', 'Cukup', 'Panci, wajan, dan kukuran stainless steel lengkap satu set. Beberapa bagian ada karat tipis namun masih kuat dan rapi untuk memasak sehari-hari.', -7.4478, 112.7183, 'tersedia', 4);
        $it(3, 1, 'Speaker Aktif Portable 10 Inch', 'Elektronik', 'Baik', 'Speaker aktif portable dengan bluetooth, output 10 inch, baterai tahan 5 jam. Suara bass masih mantap, cocok untuk acara hajatan kecil.', -7.4478, 112.7183, 'pending', 1);
        // barang pengguna lain
        $it(4, 3, 'Gitar Akustik Yamaha F310', 'Musik', 'Baik', 'Gitar akustik Yamaha F310 original, neck lurus, senar baru, sound jernih. Disertai softcase dan capo.', -7.4269, 112.7378, 'tersedia', 5);
        $it(5, 3, 'Meja Belajar Kayu Jati', 'Mebel', 'Cukup', 'Meja belajar kayu jati solid ukuran 120x60 cm, satu laci, cat perlu poles ulang di bagian kaki namun kuat menopang beban berat.', -7.4269, 112.7378, 'tersedia', 8);
        $it(6, 3, 'Printer Inkjet Multifungsi', 'Elektronik', 'Cukup', 'Printer inkjet multifungsi scan dan copy, head masih normal setelah dibersihkan, cocok untuk tugas sekolah dan kantor rumah.', -7.4269, 112.7378, 'tersedia', 3);
        $it(7, 4, 'Lemari Plastik 4 Pintu', 'Mebel', 'Baik', 'Lemari plastik empat pintu warna cokelat, roda bawah masih lancar, tidak ada retak, muat pakaian seluruh keluarga.', -7.4752, 112.7099, 'tersedia', 7);
        $it(8, 4, 'Buku Pelajaran SMA Paket Lengkap', 'Buku', 'Baik', 'Paket buku pelajaran SMA lengkap matematika, fisika, kimia, biologi, bahasa Indonesia dan Inggris, catatan minim, cocok untuk persiapan ujian.', -7.4752, 112.7099, 'tersedia', 9);
        $it(9, 4, 'Sepeda Lipat Federal 20 Inci', 'Sepeda', 'Cukup', 'Sepeda lipat roda 20 inci, engsel lipat masih kokoh, ban baru diganti, ringan dibawa naik angkutan umum.', -7.4752, 112.7099, 'tersedia', 2);
        $it(10, 5, 'Mesin Jahit Butterfly Portable', 'Elektronik', 'Baik', 'Mesin jahit butterfly portable listrik dan manual, jarum baru, jahitan rapat, disertai kotak peralatan jahit lengkap.', -7.4664, 112.6494, 'tersedia', 6);
        $it(11, 5, 'Alat Fitness Treadmill Manual', 'Olahraga', 'Cukup', 'Treadmill manual dengan rail yang mulus, counter kalori berfungsi, lipat hemat tempat, cocok untuk olahraga di rumah.', -7.4664, 112.6494, 'tersedia', 4);
        $it(12, 5, 'Koleksi Komik Naruto Volume 1-30', 'Buku', 'Cukup', 'Koleksi komik Naruto volume 1 sampai 30, sampul sedikit lecet, halaman lengkap tidak ada yang sobek atau hilang.', -7.4664, 112.6494, 'ditolak', 5, 'Foto barang tidak sesuai dengan deskripsi, silakan unggah ulang foto asli.');
        $it(13, 6, 'Stroller Bayi Kereta Dorongan', 'Mainan', 'Baik', 'Stroller bayi roda besar, kursi bisa rebahan penuh, sabuk pengaman lengkap, bahan kursi baru dicuci bersih.', -7.4167, 112.7455, 'tersedia', 3);
        $it(14, 6, 'Kulkas 1 Pintu Polytron', 'Elektronik', 'Cukup', 'Kulkas satu pintu kapasitas 150 liter, kompresor masih dingin cepat, karet pintu perlu diganti namun berfungsi normal.', -7.4167, 112.7455, 'tersedia', 5);
        $it(15, 6, 'Tanaman Hias Monstera dan Pot', 'Tanaman', 'Baik', 'Monstera deliciosa sudah rimbun 7 daun plus pot terakota, media tanam baru, cocok untuk menghias ruang tamu.', -7.4167, 112.7455, 'tersedia', 2);
        $it(16, 7, 'Kursi Kantor Putar Ergonomis', 'Mebel', 'Cukup', 'Kursi kantor putar dengan sandaran jaring, silinder angin masih kuat, armrest lengkap, nyaman untuk bekerja di depan komputer.', -7.5089, 112.7358, 'tersedia', 4);
        $it(17, 7, 'Cctv Pack Kamera 4 Channel', 'Elektronik', 'Cukup', 'Paket cctv dvr 4 channel dengan 3 kamera indoor outdoor, kabel lengkap, rekaman microsd hingga 128 gb.', -7.5089, 112.7358, 'tersedia', 6);
        $it(18, 7, 'Peralatan Camping Dome Tent 4 Orang', 'Olahraga', 'Baik', 'Tend dome kapasitas 4 orang, teleskopik tongkat, flysheet anti air masih tebal, disertai tas bawa.', -7.5089, 112.7358, 'tersedia', 1);
        $it(19, 3, 'Laptop Core i5 Ram 8GB', 'Elektronik', 'Cukup', 'Laptop prosesor core i5 generik ke-7, ram 8 gb, ssd 256 gb, baterai sehat, layar jernih tanpa baret, cocok untuk kuliah dan desain ringan.', -7.4269, 112.7378, 'pending', 1);
        $it(20, 4, 'Mesin Cuci 2 Tabung Sharp', 'Elektronik', 'Cukup', 'Mesin cuci dua tabung kapasitas 7 kg, motor pengering masih kencang, tabung cuci bersih, hemat listrik untuk keluarga kecil.', -7.4752, 112.7099, 'tersedia', 1);

        // ===== Penawaran (6) =====
        $of = fn (int $id, int $target, int $dari, int $ditawarkan, string $catatan, string $status, int $hari, ?array $sengketa = null) => Offer::forceCreate(array_merge([
            'id' => $id, 'target_item_id' => $target, 'from_user_id' => $dari,
            'offered_item_id' => $ditawarkan, 'catatan' => $catatan, 'status' => $status,
            'created_at' => now()->subDays($hari),
        ], $sengketa ?? []));

        $of(1, 1, 3, 4, 'Bang, gitar yamaha f310 saya tukar dengan sepeda ya. Gitar masih sehat, senar baru.', 'menunggu', 1);
        $of(2, 9, 1, 2, 'Mbak, set alat masak stainless saya tukar sepeda lipatnya. Datang langsung bisa cek dulu.', 'menunggu', 1);
        $of(3, 15, 1, 2, 'Tukar set alat masak dengan paket tanaman monstera ya mbak.', 'selesai', 9);
        $of(4, 2, 5, 11, 'Treadmill manual saya tukar alat masaknya. Bisa kirim lewat kurir setempat.', 'menunggu', 2, [
            'dispute_by_user_id' => 5,
            'dispute_alasan' => 'Penawar mengaku barang sudah dikirim tetapi tidak pernah sampai, mohon admin menengahi.',
            'dispute_at' => now()->subDays(1),
            'dispute_selesai' => false,
        ]);
        $of(5, 7, 7, 16, 'Kursi kantor saya tukar lemari plastiknya ya mbak.', 'ditolak', 6);
        $of(6, 13, 4, 20, 'Mesin cuci dua tabung saya tukar stroller bayi ya bu, untuk istri di rumah.', 'diterima', 3);

        // ===== Pesan =====
        $msg = fn (int $dari, int $ke, string $teks, float $hari) => Message::forceCreate([
            'from_user_id' => $dari, 'to_user_id' => $ke, 'teks' => $teks,
            'created_at' => now()->subDays($hari),
        ]);

        $msg(3, 1, 'Halo bang, sepedanya masih ada? Mau saya tukar dengan gitar saya.', 1);
        $msg(1, 3, 'Masih bang, kondisi sepeda langsung lihat di Sidoarjo kota saja.', 1);
        $msg(3, 1, 'Oke, nanti malam saya ajukan penawaran lewat aplikasi ya.', 1);
        $msg(4, 1, 'Mbok set alat masaknya mau ditukar sepeda lipat saya? Ini fotonya nanti saya kirim.', 1);
        $msg(1, 4, 'Boleh mbak, penawarannya sudah saya kirim di menu penawaran ya.', 1);

        // ===== Wishlist =====
        Wishlist::forceCreate(['user_id' => 1, 'item_id' => 4, 'created_at' => now()->subDays(2)]);
        Wishlist::forceCreate(['user_id' => 1, 'item_id' => 9, 'created_at' => now()->subDays(1)]);
        Wishlist::forceCreate(['user_id' => 1, 'item_id' => 15, 'created_at' => now()->subDays(3)]);
        Wishlist::forceCreate(['user_id' => 3, 'item_id' => 1, 'created_at' => now()->subDays(2)]);

        // ===== Penilaian (penukaran o03 selesai) =====
        Rating::forceCreate(['offer_id' => 3, 'user_id' => 6, 'penilai_id' => 1, 'bintang' => 5, 'created_at' => now()->subDays(8)]);
        Rating::forceCreate(['offer_id' => 3, 'user_id' => 1, 'penilai_id' => 6, 'bintang' => 5, 'created_at' => now()->subDays(8)]);
    }
}
