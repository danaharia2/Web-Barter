@extends('layouts.app')

@section('judul', 'Beranda')

@section('konten')
<section class="hero">
    <h1>Tukar Barang Bekas, Dekat Rumah Anda</h1>
    <p>
        BarterBekas menghubungkan warga Kabupaten Sidoarjo untuk menukar barang bekas yang masih
        layak pakai. Rekomendasi barang menggunakan content-based filtering (TF-IDF &amp; Cosine
        Similarity) dan pencarian berbasis lokasi (Haversine) — tanpa uang, cukup barang yang saling cocok.
    </p>
    <div class="hero-actions">
        <a href="/peta" class="btn btn-white">🗺️ Lihat Peta Barang</a>
        <a href="/unggah" class="btn btn-ghost">＋ Unggah Barang</a>
    </div>
</section>

<div class="filterbar">
    <span class="lbl">Filter:</span>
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
    <span class="muted" id="info-q" hidden>
        Hasil pencarian: <b id="q-teks"></b>
        <button class="btn btn-outline btn-sm" id="hapus-q">Hapus</button>
    </span>
    <span class="lbl" style="margin-left:auto" id="jumlah-barang">0 barang ditemukan</span>
</div>

<div id="blok-rekomendasi" hidden>
    <h2 class="section-title">Rekomendasi Untuk Kamu <span class="tag">TF-IDF · Cosine Similarity</span></h2>
    <p class="muted" style="margin-top:-8px">Disusun dari kesamaan konten dengan barang milik Anda dan daftar wishlist.</p>
    <div class="grid-cards" id="grid-rekomendasi"></div>
</div>

<h2 class="section-title">Barang Terbaru</h2>
<div id="blok-kosong" class="empty" hidden>
    <div class="big">📭</div>
    Tidak ada barang yang cocok dengan filter. Coba ubah kategori atau radius jarak.
</div>
<div class="grid-cards" id="grid-barang"></div>
@endsection

@push('skrip')
<script>
(function () {
  const q = new URLSearchParams(location.search).get("q") || "";
  const elKategori = document.getElementById("f-kategori");
  const elJarak = document.getElementById("f-jarak");
  const gridBarang = document.getElementById("grid-barang");
  const gridRek = document.getElementById("grid-rekomendasi");

  if (q) {
    document.getElementById("info-q").hidden = false;
    document.getElementById("q-teks").textContent = q;
    document.getElementById("hapus-q").addEventListener("click", () => {
      location.href = "/";
    });
  }

  async function toggleWish(id, btn) {
    try {
      const d = await api("/api/wishlist", { method: "POST", body: JSON.stringify({ itemId: id }) });
      btn.textContent = d.wished ? "❤️" : "🤍";
    } catch (e) { alert(e.message); }
  }

  async function muatBarang() {
    const p = new URLSearchParams();
    if (q) p.set("q", q);
    if (elKategori.value) p.set("kategori", elKategori.value);
    if (elJarak.value) p.set("maxKm", elJarak.value);
    const d = await api(`/api/items?${p}`);
    gridBarang.innerHTML = "";
    document.getElementById("jumlah-barang").textContent = `${d.items.length} barang ditemukan`;
    document.getElementById("blok-kosong").hidden = d.items.length > 0;
    d.items.forEach((i) => gridBarang.appendChild(buatKartuBarang(i, { onWish: toggleWish })));
  }

  async function muatRekomendasi() {
    try {
      const d = await api("/api/recommendations");
      if (!d.items || d.items.length === 0) return;
      document.getElementById("blok-rekomendasi").hidden = false;
      d.items.forEach((s) => gridRek.appendChild(buatKartuBarang(s.item, { skor: s.skor, onWish: toggleWish })));
    } catch (e) { /* belum masuk — abaikan */ }
  }

  elKategori.addEventListener("change", muatBarang);
  elJarak.addEventListener("change", muatBarang);
  muatBarang();
  muatRekomendasi();
})();
</script>
@endpush
