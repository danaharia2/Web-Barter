// Data awal (seed) untuk demonstrasi — wilayah Kabupaten Sidoarjo
import type { DB, Item, User } from "./types";

const now = Date.now();
const iso = (dayOffset: number) =>
  new Date(now - dayOffset * 86400000).toISOString();

function user(
  id: string,
  name: string,
  email: string,
  password: string,
  role: User["role"],
  lat: number,
  lng: number,
  alamat: string,
  days: number
): User {
  return { id, name, email, password, role, lat, lng, alamat, joinedAt: iso(days) };
}

function item(
  id: string,
  ownerId: string,
  title: string,
  category: string,
  condition: Item["condition"],
  description: string,
  lat: number,
  lng: number,
  status: Item["status"],
  days: number,
  rejectReason?: string
): Item {
  return {
    id,
    ownerId,
    title,
    category,
    condition,
    description,
    lat,
    lng,
    status,
    createdAt: iso(days),
    rejectReason,
  };
}

export function seedDB(): DB {
  const users: User[] = [
    user("u_dana", "Dana Haria", "dana@barter.id", "123456", "user", -7.4478, 112.7183, "Sidoarjo Kota, Sidoarjo", 120),
    user("u_admin", "Admin BarterBekas", "admin@barter.id", "admin123", "admin", -7.4478, 112.7183, "Kantor Dinas Kominfo Sidoarjo", 180),
    user("u_budi", "Budi Santoso", "budi@barter.id", "123456", "user", -7.4269, 112.7378, "Buduran, Sidoarjo", 90),
    user("u_sari", "Sari Dewi", "sari@barter.id", "123456", "user", -7.4752, 112.7099, "Candi, Sidoarjo", 75),
    user("u_rudi", "Rudi Hartono", "rudi@barter.id", "123456", "user", -7.4664, 112.6494, "Porong, Sidoarjo", 60),
    user("u_maya", "Maya Putri", "maya@barter.id", "123456", "user", -7.4167, 112.7455, "Waru, Sidoarjo", 45),
    user("u_agus", "Agus Wijaya", "agus@barter.id", "123456", "user", -7.5089, 112.7358, "Tanggulangin, Sidoarjo", 30),
  ];

  const items: Item[] = [
    // barang milik Dana (akun demo)
    item("i01", "u_dana", "Sepeda Gunung Pacific Tranz AM 2.0", "Sepeda", "Baik",
      "Sepeda gunung berbunyi 26 inci, frame steel, rem cakram masih rapat, gigi shimano berjalan halus. Layak pakai untuk aktivitas harian dan lintasan sawah.",
      -7.4478, 112.7183, "tersedia", 6),
    item("i02", "u_dana", "Set Alat Masak Stainless Steel", "Dapur", "Cukup",
      "Panci, wajan, dan kukuran stainless steel lengkap satu set. Beberapa bagian ada karat tipis namun masih kuat dan rapi untuk memasak sehari-hari.",
      -7.4478, 112.7183, "tersedia", 4),
    item("i03", "u_dana", "Speaker Aktif Portable 10 Inch", "Elektronik", "Baik",
      "Speaker aktif portable dengan bluetooth, output 10 inch, baterai tahan 5 jam. Suara bass masih mantap, cocok untuk acara hajatan kecil.",
      -7.4478, 112.7183, "pending", 1),
    // barang pengguna lain
    item("i04", "u_budi", "Gitar Akustik Yamaha F310", "Musik", "Baik",
      "Gitar akustik Yamaha F310 original, neck lurus, senar baru, sound jernih. Disertai softcase dan capo.",
      -7.4269, 112.7378, "tersedia", 5),
    item("i05", "u_budi", "Meja Belajar Kayu Jati", "Mebel", "Cukup",
      "Meja belajar kayu jati solid ukuran 120x60 cm, satu laci, cat perlu poles ulang di bagian kaki namun kuat menopang beban berat.",
      -7.4269, 112.7378, "tersedia", 8),
    item("i06", "u_budi", "Printer Inkjet Multifungsi", "Elektronik", "Cukup",
      "Printer inkjet multifungsi scan dan copy, head masih normal setelah dibersihkan, cocok untuk tugas sekolah dan kantor rumah.",
      -7.4269, 112.7378, "tersedia", 3),
    item("i07", "u_sari", "Lemari Plastik 4 Pintu", "Mebel", "Baik",
      "Lemari plastik four pintu warna cokelat, roda bawah masih lancar, tidak ada retak, muat pakaian seluruh keluarga.",
      -7.4752, 112.7099, "tersedia", 7),
    item("i08", "u_sari", "Buku Pelajaran SMA Paket Lengkap", "Buku", "Baik",
      "Paket buku pelajaran SMA lengkap matematika, fisika, kimia, biologi, bahasa Indonesia dan Inggris, catatan minim, cocok untuk persiapan ujian.",
      -7.4752, 112.7099, "tersedia", 9),
    item("i09", "u_sari", "Sepeda Lipat Federal 20 Inci", "Sepeda", "Cukup",
      "Sepeda lipat roda 20 inci, engsel lipat masih kokoh, ban baru diganti, ringan dibawa naik angkutan umum.",
      -7.4752, 112.7099, "tersedia", 2),
    item("i10", "u_rudi", "Mesin Jahit Butterfly Portable", "Elektronik", "Baik",
      "Mesin jahit butterfly portable listrik dan manual, jarum baru, jahitan rapat, disertai kotak peralatan jahit lengkap.",
      -7.4664, 112.6494, "tersedia", 6),
    item("i11", "u_rudi", "Alat Fitness Treadmill Manual", "Olahraga", "Cukup",
      "Treadmill manual dengan rail yang mulus, counter kalori berfungsi, lipat hemat tempat, cocok untuk olahraga di rumah.",
      -7.4664, 112.6494, "tersedia", 4),
    item("i12", "u_rudi", "Koleksi Komik Naruto Volume 1-30", "Buku", "Cukup",
      "Koleksi komik Naruto volume 1 sampai 30, sampul sedikit lecet, halaman lengkap tidak ada yang sobek atau hilang.",
      -7.4664, 112.6494, "ditolak", 5, "Foto barang tidak sesuai dengan deskripsi, silakan unggah ulang foto asli."),
    item("i13", "u_maya", "Stroller Bayi Kereta Dorongan", "Mainan", "Baik",
      "Stroller bayi roda besar, kursi bisa rebahan penuh, sabuk pengaman lengkap, bahan kursi baru dicuci bersih.",
      -7.4167, 112.7455, "tersedia", 3),
    item("i14", "u_maya", "Kulkas 1 Pintu Polytron", "Elektronik", "Cukup",
      "Kulkas satu pintu kapasitas 150 liter, kompresor masih dingin cepat, karet pintu perlu diganti namun berfungsi normal.",
      -7.4167, 112.7455, "tersedia", 5),
    item("i15", "u_maya", "Tanaman Hias Monstera dan Pot", "Tanaman", "Baik",
      "Monstera deliciosa sudah rimbun 7 daun plus pot terakota, media tanam baru, cocok untuk menghias ruang tamu.",
      -7.4167, 112.7455, "tersedia", 2),
    item("i16", "u_agus", "Kursi Kantor Putar Ergonomis", "Mebel", "Cukup",
      "Kursi kantor putar dengan sandaran jaring, silinder angin masih kuat, armrest lengkap, nyaman untuk bekerja di depan komputer.",
      -7.5089, 112.7358, "tersedia", 4),
    item("i17", "u_agus", "Cctv Pack Kamera 4 Channel", "Elektronik", "Cukup",
      "Paket cctv dvr 4 channel dengan 3 kamera indoor outdoor, kabel lengkap, rekaman microsd hingga 128 gb.",
      -7.5089, 112.7358, "tersedia", 6),
    item("i18", "u_agus", "Peralatan Camping Dome Tent 4 Orang", "Olahraga", "Baik",
      "Tend dome kapasitas 4 orang, teleskopik tongkat, flysheet anti air masih tebal, disertai tas bawa.",
      -7.5089, 112.7358, "tersedia", 1),
    item("i19", "u_budi", "Laptop Core i5 Ram 8GB", "Elektronik", "Cukup",
      "Laptop prosesor core i5 generik ke-7, ram 8 gb, ssd 256 gb, baterai sehat, layar jernih tanpa baret, cocok untuk kuliah dan desain ringan.",
      -7.4269, 112.7378, "pending", 1),
    item("i20", "u_sari", "Mesin Cuci 2 Tabung Sharp", "Elektronik", "Cukup",
      "Mesin cuci dua tabung kapasitas 7 kg, motor pengering masih kencang, tabung cuci bersih, hemat listrik untuk keluarga kecil.",
      -7.4752, 112.7099, "tersedia", 1),
  ];

  const offers = [
    {
      id: "o01",
      targetItemId: "i01", // sepeda milik Dana
      fromUserId: "u_budi",
      offeredItemId: "i04", // gitar milik Budi
      note: "Bang, gitar yamaha f310 saya tukar dengan sepeda ya. Gitar masih sehat, senar baru.",
      status: "menunggu",
      createdAt: iso(1),
    },
    {
      id: "o02",
      targetItemId: "i09", // sepeda lipat milik Sari
      fromUserId: "u_dana",
      offeredItemId: "i02", // alat masak milik Dana
      note: "Mbak, set alat masak stainless saya tukar sepeda lipatnya. Datang langsung bisa cek dulu.",
      status: "menunggu",
      createdAt: iso(0.5),
    },
    {
      id: "o03",
      targetItemId: "i15", // tanaman milik Maya
      fromUserId: "u_dana",
      offeredItemId: "i02",
      note: "Tukar set alat masak dengan paket tanaman monstera ya mbak.",
      status: "selesai",
      createdAt: iso(9),
    },
    {
      id: "o04",
      targetItemId: "i02", // alat masak milik Dana (penerima Dana)
      fromUserId: "u_rudi",
      offeredItemId: "i11", // treadmill milik Rudi
      note: "Treadmill manual saya tukar alat masaknya. Bisa kirim lewat kurir setempat.",
      status: "menunggu",
      createdAt: iso(2),
      dispute: {
        byUserId: "u_rudi",
        reason: "Penawar mengaku barang sudah dikirim tetapi tidak pernah sampai, mohon admin menengahi.",
        openedAt: iso(1),
        resolved: false,
      },
    },
    {
      id: "o05",
      targetItemId: "i07",
      fromUserId: "u_agus",
      offeredItemId: "i16",
      note: "Kursi kantor saya tukar lemari plastiknya ya mbak.",
      status: "ditolak",
      createdAt: iso(6),
    },
    {
      id: "o06",
      targetItemId: "i13",
      fromUserId: "u_sari",
      offeredItemId: "i20",
      note: "Mesin cuci dua tabung saya tukar stroller bayi ya bu, untuk istri di rumah.",
      status: "diterima",
      createdAt: iso(3),
    },
  ] as DB["offers"];

  const messages = [
    { id: "m01", fromUserId: "u_budi", toUserId: "u_dana", text: "Halo bang, sepedanya masih ada? Mau saya tukar dengan gitar saya.", createdAt: iso(1) },
    { id: "m02", fromUserId: "u_dana", toUserId: "u_budi", text: "Masih bang, kondisi sepeda langsung lihat di Sidoarjo kota saja.", createdAt: iso(1) },
    { id: "m03", fromUserId: "u_budi", toUserId: "u_dana", text: "Oke, nanti malam saya ajukan penawaran lewat aplikasi ya.", createdAt: iso(1) },
    { id: "m04", fromUserId: "u_sari", toUserId: "u_dana", text: "Mbok set alat masaknya mau ditukar sepeda lipat saya? Ini fotonya nanti saya kirim.", createdAt: iso(0.6) },
    { id: "m05", fromUserId: "u_dana", toUserId: "u_sari", text: "Boleh mbak, penawarannya sudah saya kirim di menu penawaran ya.", createdAt: iso(0.5) },
  ] as DB["messages"];

  const wishlist = [
    { userId: "u_dana", itemId: "i04", createdAt: iso(2) },
    { userId: "u_dana", itemId: "i09", createdAt: iso(1) },
    { userId: "u_dana", itemId: "i15", createdAt: iso(3) },
    { userId: "u_budi", itemId: "i01", createdAt: iso(2) },
  ];

  const ratings = [
    { offerId: "o03", userId: "u_dana", stars: 5, createdAt: iso(8) },
    { offerId: "o03", userId: "u_maya", stars: 5, createdAt: iso(8) },
  ];

  return { users, items, offers, messages, wishlist, ratings };
}
