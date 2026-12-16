@extends('layouts.app')

@section('judul', 'Peta Barang')

@section('konten')
<div class="page-head" style="margin-top:24px">
    <div>
        <h1 class="page-title">Peta Sebaran Barang Bekas</h1>
        <p class="page-sub">Titik marker menunjukkan lokasi barang tersedia di Kabupaten Sidoarjo. Klik marker untuk melihat detail dan mengajukan penawaran.</p>
    </div>
    <div class="row">
        <select id="f-kategori">
            <option value="">Semua Kategori</option>
            @foreach (\App\Support\UI::CATEGORIES as $c)
                <option value="{{ $c }}">{{ $c }}</option>
            @endforeach
        </select>
        <select id="f-jarak">
            <option value="">Jarak: Semua</option>
            <option value="5">Radius 5 km</option>
            <option value="10" selected>Radius 10 km</option>
            <option value="25">Radius 25 km</option>
        </select>
    </div>
</div>

<div class="map-layout">
    <div class="map-side" id="daftar-barang"></div>
    <div class="map-box"><div id="peta" style="height:100%"></div></div>
</div>
@endsection

@push('skrip')
<script>
(function () {
  // Koordinat pusat Sidoarjo (Location-Based Service)
  const SIDOARJO = [-7.4478, 112.7183];
  const peta = L.map("peta").setView(SIDOARJO, 12);
  L.tileLayer("https://tile.openstreetmap.org/{z}/{x}/{y}.png", {
    attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>',
  }).addTo(peta);

  let markers = [];

  function buatPin(item) {
    return L.divIcon({
      className: "map-pin",
      html: CATEGORY_EMOJI[item.kategori] ?? "📦",
      iconSize: [36, 36],
      iconAnchor: [18, 18],
    });
  }

  function renderPeta(items) {
    markers.forEach((m) => m.remove());
    markers = items.map((i) =>
      L.marker([i.lat, i.lng], { icon: buatPin(i) })
        .addTo(peta)
        .bindPopup(`<strong>${i.judul}</strong><br><a href="/barang/${i.id}">Lihat detail &amp; tawarkan</a>`)
    );
  }

  function renderDaftar(items) {
    const wadah = document.getElementById("daftar-barang");
    wadah.innerHTML = "";
    if (items.length === 0) {
      wadah.innerHTML = '<div class="empty">Tidak ada barang pada radius ini.</div>';
      return;
    }
    items.forEach((i) => {
      const d = document.createElement("a");
      d.className = "card";
      d.href = `/barang/${i.id}`;
      d.style.cssText = "padding:14px;display:block";
      d.innerHTML = `
        <div class="row spread">
          <b>${CATEGORY_EMOJI[i.kategori] ?? "📦"} ${i.judul}</b>
          ${statusBadge(i.status)}
        </div>
        <div class="item-meta">Kondisi ${i.kondisi} · ${i.pemilik.nama}${i.jarak_km !== null ? " · 📍 " + fmtKm(i.jarak_km) : ""}</div>`;
      wadah.appendChild(d);
    });
  }

  async function muat() {
    const p = new URLSearchParams();
    const kat = document.getElementById("f-kategori").value;
    const km = document.getElementById("f-jarak").value;
    if (kat) p.set("kategori", kat);
    if (km) p.set("maxKm", km);
    const d = await api(`/api/items?${p}`);
    renderPeta(d.items);
    renderDaftar(d.items);
  }

  document.getElementById("f-kategori").addEventListener("change", muat);
  document.getElementById("f-jarak").addEventListener("change", muat);
  muat();
})();
</script>
@endpush
