@extends('layouts.app')

@section('judul', 'Unggah Barang')

@section('konten')
<div class="page-head" style="margin-top:24px">
    <div>
        <h1 class="page-title">Unggah Barang Bekas</h1>
        <p class="page-sub">Isi detail barang dan klik titik lokasi barang di peta. Barang Anda akan tampil setelah diverifikasi admin (mencegah barang terlarang).</p>
    </div>
</div>

<div class="map-layout">
    <div class="card form-card" style="max-width:none">
        <form id="form-unggah">
            <label class="fld">Judul Barang
                <input type="text" id="judul" required maxlength="120" placeholder="Contoh: Sepeda Gunung Pacific 26 Inci">
            </label>
            <label class="fld">Kategori
                <select id="kategori" required>
                    @foreach (\App\Support\UI::CATEGORIES as $c)
                        <option value="{{ $c }}">{{ $c }}</option>
                    @endforeach
                </select>
            </label>
            <label class="fld">Kondisi
                <select id="kondisi" required>
                    @foreach (\App\Support\UI::CONDITIONS as $c)
                        <option value="{{ $c }}">{{ $c }}</option>
                    @endforeach
                </select>
            </label>
            <label class="fld">Deskripsi <span class="hint">Jelaskan kondisi lengkap — teks ini juga dipakai perhitungan TF-IDF untuk rekomendasi barang serupa.</span>
                <textarea id="deskripsi" rows="5" required maxlength="1000" placeholder="Contoh: rem cakram masih rapat, gigi shimano berjalan halus…"></textarea>
            </label>
            <div class="alert alert-ok" id="lokasi-info">📍 Lokasi barang: <b id="lokasi-teks">belum dipilih — klik peta</b></div>
            <div class="alert alert-err" id="err" hidden></div>
            <button class="btn btn-primary btn-lg" style="width:100%;justify-content:center" type="submit">⬆️ Unggah Barang</button>
        </form>
    </div>
    <div class="map-box"><div id="peta" style="height:100%"></div></div>
</div>
@endsection

@push('skrip')
<script>
(function () {
  const SIDOARJO = [-7.4478, 112.7183];
  const peta = L.map("peta").setView(SIDOARJO, 12);
  L.tileLayer("https://tile.openstreetmap.org/{z}/{x}/{y}.png", {
    attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>',
  }).addTo(peta);

  let titik = null;
  let pin = null;

  // Klik peta untuk memilih titik lokasi barang
  peta.on("click", (e) => {
    titik = { lat: e.latlng.lat, lng: e.latlng.lng };
    if (pin) pin.remove();
    pin = L.marker([titik.lat, titik.lng]).addTo(peta);
    document.getElementById("lokasi-teks").textContent = `${titik.lat.toFixed(5)}, ${titik.lng.toFixed(5)}`;
  });

  document.getElementById("form-unggah").addEventListener("submit", async (ev) => {
    ev.preventDefault();
    const err = document.getElementById("err");
    err.hidden = true;

    if (!titik) {
      err.textContent = "Pilih titik lokasi barang pada peta terlebih dahulu.";
      err.hidden = false;
      return;
    }
    try {
      await api("/api/items", {
        method: "POST",
        body: JSON.stringify({
          judul: document.getElementById("judul").value,
          kategori: document.getElementById("kategori").value,
          kondisi: document.getElementById("kondisi").value,
          deskripsi: document.getElementById("deskripsi").value,
          lat: titik.lat,
          lng: titik.lng,
        }),
      });
      alert("Barang berhasil diunggah! Status: Menunggu Verifikasi Admin. Anda bisa memantau di halaman Profil.");
      location.href = "/profil";
    } catch (e) {
      err.textContent = e.message;
      err.hidden = false;
    }
  });
})();
</script>
@endpush
