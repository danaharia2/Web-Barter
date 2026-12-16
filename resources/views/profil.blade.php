@extends('layouts.app')

@section('judul', 'Profil')

@section('konten')
<div class="page-head" style="margin-top:24px">
    <div>
        <h1 class="page-title">Profil Saya</h1>
        <p class="page-sub">Statistik aktivitas barter, barang unggahan, dan titik lokasi Anda di Sidoarjo.</p>
    </div>
</div>

<div class="stat-grid" id="stat-grid"></div>

<div class="detail-layout" style="grid-template-columns:340px 1fr">
    <div>
        <div class="card">
            <div class="row">
                <span class="av" id="av">?</span>
                <div>
                    <b id="nama">…</b>
                    <div class="item-meta" id="email"></div>
                    <div class="item-meta" id="alamat"></div>
                    <div class="item-meta" id="sejak"></div>
                </div>
            </div>
            <div class="mt item-meta" id="rating"></div>
        </div>
        <div class="card mt">
            <h3 style="margin-top:0">Lokasi Saya di Peta</h3>
            <p class="muted" style="font-size:13px">Klik peta untuk menggeser titik lokasi Anda — jarak barang dihitung dari titik ini (Haversine).</p>
            <div style="height:240px;border-radius:10px;overflow:hidden" id="peta-saya"></div>
            <div class="alert alert-ok mt" id="lokasi-alert" hidden>Lokasi berhasil diperbarui.</div>
        </div>
    </div>
    <div>
        <h2 class="section-title" style="margin-top:0">Barang Saya</h2>
        <div class="tbl-wrap">
            <table class="tbl">
                <thead><tr><th>Barang</th><th>Kategori</th><th>Kondisi</th><th>Status</th><th>Diposting</th></tr></thead>
                <tbody id="tbody-barang"><tr><td colspan="5" class="muted">Memuat…</td></tr></tbody>
            </table>
        </div>
        <div id="blok-tolak-info"></div>
    </div>
</div>
@endsection

@push('skrip')
<script>
(function () {
  const SIDOARJO = [-7.4478, 112.7183];
  const peta = L.map("peta-saya").setView(SIDOARJO, 12);
  L.tileLayer("https://tile.openstreetmap.org/{z}/{x}/{y}.png", { maxZoom: 19 }).addTo(peta);
  let pin = null;

  // ===== Profil & statistik =====
  api("/api/me").then((d) => {
    const u = d.user;
    document.getElementById("av").textContent = u.name.charAt(0).toUpperCase();
    document.getElementById("nama").textContent = u.name;
    document.getElementById("email").textContent = u.email;
    document.getElementById("alamat").textContent = u.alamat || "Sidoarjo";
    document.getElementById("sejak").textContent = "Anggota sejak " + u.joined;
    document.getElementById("rating").innerHTML = u.rating
      ? `Rating dari mitra: <span class="stars" style="cursor:default;font-size:15px">${ratingStars(u.rating)}</span> ${u.rating}/5`
      : "Belum ada penilaian dari mitra barter.";

    const s = u.stats;
    document.getElementById("stat-grid").innerHTML = `
      <div class="stat"><div class="num">${s.barang}</div><div class="lbl">Total Barang</div></div>
      <div class="stat"><div class="num">${s.tersedia}</div><div class="lbl">Tersedia</div></div>
      <div class="stat"><div class="num">${s.pending}</div><div class="lbl">Menunggu Verifikasi</div></div>
      <div class="stat"><div class="num">${s.ditukar}</div><div class="lbl">Sudah Ditukar</div></div>
      <div class="stat"><div class="num">${s.wishlist}</div><div class="lbl">Wishlist</div></div>`;

    // Pin lokasi pengguna
    peta.setView([u.lat, u.lng], 13);
    pin = L.marker([u.lat, u.lng], { draggable: true }).addTo(peta);
    async function simpanLokasi(lat, lng) {
      try {
        await api("/api/me/lokasi", { method: "POST", body: JSON.stringify({ lat, lng }) });
        document.getElementById("lokasi-alert").hidden = false;
        setTimeout(() => { document.getElementById("lokasi-alert").hidden = true; }, 2500);
      } catch (err) { alert(err.message); }
    }
    peta.on("click", (e) => {
      pin.setLatLng(e.latlng);
      simpanLokasi(e.latlng.lat, e.latlng.lng);
    });
    pin.on("dragend", () => {
      const ll = pin.getLatLng();
      simpanLokasi(ll.lat, ll.lng);
    });
  });

  // ===== Barang milik sendiri =====
  api("/api/items?mine=1").then((d) => {
    const tbody = document.getElementById("tbody-barang");
    const blokTolak = document.getElementById("blok-tolak-info");
    tbody.innerHTML = "";
    if (d.items.length === 0) {
      tbody.innerHTML = '<tr><td colspan="5" class="muted">Belum ada barang. <a href="/unggah">Unggah barang pertama Anda</a>.</td></tr>';
      return;
    }
    d.items.forEach((i) => {
      const tr = document.createElement("tr");
      tr.innerHTML = `
        <td><a href="/barang/${i.id}">${CATEGORY_EMOJI[i.kategori] ?? "📦"} ${i.judul}</a></td>
        <td>${i.kategori}</td>
        <td>${i.kondisi}</td>
        <td>${statusBadge(i.status)}</td>
        <td>${i.dibuat}</td>`;
      tbody.appendChild(tr);
      if (i.status === "ditolak" && i.alasan_tolak) {
        const div = document.createElement("div");
        div.className = "alert alert-warn mt";
        div.innerHTML = `⚠️ <b>${i.judul}</b> ditolak admin: ${i.alasan_tolak}`;
        blokTolak.appendChild(div);
      }
    });
  });
})();
</script>
@endpush
