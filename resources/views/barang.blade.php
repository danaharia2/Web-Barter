@extends('layouts.app')

@section('judul', 'Detail Barang')

@section('konten')
<div class="detail-layout">
    <div>
        <div class="detail-thumb" id="thumb">📦</div>
        <div class="card mt" id="deskripsi-kartu">
            <div class="row spread">
                <h1 class="page-title" id="judul">Memuat…</h1>
                <span id="status"></span>
            </div>
            <div class="row" style="margin:8px 0">
                <span class="chip" id="kategori"></span>
                <span class="muted" id="kondisi"></span>
            </div>
            <p id="deskripsi"></p>
            <div class="item-meta" id="jarak"></div>
            <div id="blok-tolak" class="alert alert-warn mt" hidden></div>
            <div id="blok-aksi" class="row offer-actions mt"></div>
        </div>

        <div id="blok-serupa" class="mt" hidden>
            <h2 class="section-title">Barang Serupa <span class="tag">TF-IDF · Cosine Similarity</span></h2>
            <p class="muted" style="margin-top:-8px">Diurutkan berdasarkan skor kemiripan konten deskripsi.</p>
            <div class="grid-cards" id="grid-serupa"></div>
        </div>
    </div>

    <div>
        <div class="card">
            <h3 style="margin-top:0">Pemilik Barang</h3>
            <div id="pemilik-kartu" class="row">
                <span class="av" id="pemilik-av">?</span>
                <div>
                    <b id="pemilik-nama">…</b>
                    <div class="item-meta" id="pemilik-alamat"></div>
                    <div class="item-meta" id="pemilik-rating"></div>
                </div>
            </div>
            <div class="mt">
                <button class="btn btn-outline" id="btn-pesan" style="width:100%">💬 Kirim Pesan</button>
            </div>
        </div>
        <div class="card mt">
            <h3 style="margin-top:0">Lokasi Barang</h3>
            <div style="height:220px;border-radius:10px;overflow:hidden" id="mini-peta"></div>
        </div>
    </div>
</div>

<!-- Dialog ajukan penawaran -->
<dialog id="dlg-tawar" style="border:none;border-radius:14px;max-width:480px;width:92%;padding:0">
    <div class="card" style="border:none">
        <h3 style="margin-top:0">Ajukan Penawaran Barter</h3>
        <p class="muted">Pilih salah satu barang milik Anda untuk ditukar dengan
            <b id="tawar-target"></b>.</p>
        <div id="tawar-list" class="mt"></div>
        <label class="fld mt">Catatan untuk pemilik
            <textarea id="tawar-catatan" rows="3" placeholder="Tulis pesan singkat, misal jadwal &amp; tempat penukaran…"></textarea>
        </label>
        <div class="alert alert-err" id="tawar-err" hidden></div>
        <div class="row" style="justify-content:flex-end">
            <button class="btn btn-outline" id="tawar-batal">Batal</button>
            <button class="btn btn-primary" id="tawar-kirim">Kirim Penawaran</button>
        </div>
    </div>
</dialog>
@endsection

@push('skrip')
<script>
(function () {
  const itemId = {{ $itemId }};
  let barang = null;
  let milikSaya = null;

  // Mini peta lokasi barang
  const mini = L.map("mini-peta").setView([-7.4478, 112.7183], 13);
  L.tileLayer("https://tile.openstreetmap.org/{z}/{x}/{y}.png", { maxZoom: 19 }).addTo(mini);
  let pinMini = null;

  // Muat identitas dulu, baru render detail (hindari race condition)
  api("/api/me")
    .then((d) => { milikSaya = d.user; return api(`/api/items/${itemId}`); })
    .then((d) => {
    barang = d.item;
    document.getElementById("judul").textContent = barang.judul;
    document.getElementById("thumb").textContent = CATEGORY_EMOJI[barang.kategori] ?? "📦";
    document.getElementById("status").innerHTML = statusBadge(barang.status);
    document.getElementById("kategori").textContent = barang.kategori;
    document.getElementById("kondisi").textContent = "Kondisi " + barang.kondisi;
    document.getElementById("deskripsi").textContent = barang.deskripsi;
    document.getElementById("jarak").textContent =
      barang.jarak_km !== null ? `📍 ${fmtKm(barang.jarak_km)} dari lokasi Anda · ${barang.pemilik.alamat}` : barang.pemilik.alamat;

    if (barang.status === "ditolak" && barang.alasan_tolak) {
      const b = document.getElementById("blok-tolak");
      b.hidden = false;
      b.textContent = "⚠️ Barang ditolak admin: " + barang.alasan_tolak;
    }

    // Kartu pemilik
    document.getElementById("pemilik-av").textContent = barang.pemilik.nama.charAt(0).toUpperCase();
    document.getElementById("pemilik-nama").textContent = barang.pemilik.nama;
    document.getElementById("pemilik-alamat").textContent = barang.pemilik.alamat;
    document.getElementById("pemilik-rating").innerHTML = barang.pemilik.rating
      ? `Rating mitra: <span class="stars" style="cursor:default;font-size:14px">${ratingStars(barang.pemilik.rating)}</span> ${barang.pemilik.rating}/5`
      : "Belum ada penilaian";

    // Mini peta
    mini.setView([barang.lat, barang.lng], 14);
    pinMini = L.marker([barang.lat, barang.lng], {
      icon: L.divIcon({ className: "map-pin", html: CATEGORY_EMOJI[barang.kategori] ?? "📦", iconSize: [36, 36], iconAnchor: [18, 18] }),
    }).addTo(mini);

    // Aksi utama
    const blok = document.getElementById("blok-aksi");
    const btnWish = document.createElement("button");
    btnWish.className = "btn btn-outline";
    btnWish.textContent = barang.wished ? "❤️ Di Wishlist" : "🤍 Tambah Wishlist";
    btnWish.addEventListener("click", async () => {
      try {
        const r = await api("/api/wishlist", { method: "POST", body: JSON.stringify({ itemId }) });
        btnWish.textContent = r.wished ? "❤️ Di Wishlist" : "🤍 Tambah Wishlist";
      } catch (e) { alert(e.message); }
    });
    blok.appendChild(btnWish);

    if (milikSaya && !barang.milik_saya && barang.status === "tersedia") {
      const btnTawar = document.createElement("button");
      btnTawar.className = "btn btn-primary";
      btnTawar.textContent = "⇄ Ajukan Penawaran";
      btnTawar.addEventListener("click", bukaDialog);
      blok.appendChild(btnTawar);
    }
    if (!milikSaya) {
      const btnMasuk = document.createElement("a");
      btnMasuk.className = "btn btn-primary";
      btnMasuk.href = "/masuk";
      btnMasuk.textContent = "Masuk untuk menawarkan barang";
      blok.appendChild(btnMasuk);
    }

    // Barang serupa (TF-IDF + Cosine Similarity)
    if (d.serupa.length > 0) {
      document.getElementById("blok-serupa").hidden = false;
      d.serupa.forEach((s) =>
        document.getElementById("grid-serupa").appendChild(buatKartuBarang(s.item, { skor: s.skor }))
      );
    }
  });

  document.getElementById("btn-pesan").addEventListener("click", () => {
    if (!milikSaya) { location.href = "/masuk"; return; }
    if (barang.milik_saya) { alert("Ini barang milik Anda sendiri."); return; }
    location.href = `/pesan?with=${barang.pemilik.id}`;
  });

  // ===== Dialog penawaran =====
  const dlg = document.getElementById("dlg-tawar");

  async function bukaDialog() {
    document.getElementById("tawar-target").textContent = barang.judul;
    const wadah = document.getElementById("tawar-list");
    wadah.innerHTML = "<p class='muted'>Memuat barang Anda…</p>";
    const d = await api("/api/items?mine=1");
    const kandidat = d.items.filter((i) => i.status === "tersedia");
    if (kandidat.length === 0) {
      wadah.innerHTML = "<div class='alert alert-warn'>Anda belum punya barang berstatus tersedia. Unggah barang dan tunggu verifikasi admin dulu.</div>";
    } else {
      wadah.innerHTML = "";
      kandidat.forEach((i) => {
        const row = document.createElement("label");
        row.className = "row";
        row.style.cssText = "padding:10px;border:1px solid var(--line);border-radius:10px;margin-bottom:8px;cursor:pointer";
        row.innerHTML = `<input type="radio" name="tawar-item" value="${i.id}"> ${CATEGORY_EMOJI[i.kategori] ?? "📦"} <b>${i.judul}</b> <span class="muted">${i.kondisi}</span>`;
        wadah.appendChild(row);
      });
    }
    dlg.showModal();
  }

  document.getElementById("tawar-batal").addEventListener("click", () => dlg.close());
  document.getElementById("tawar-kirim").addEventListener("click", async () => {
    const dipilih = dlg.querySelector('input[name="tawar-item"]:checked');
    const err = document.getElementById("tawar-err");
    err.hidden = true;
    if (!dipilih) {
      err.textContent = "Pilih salah satu barang Anda terlebih dahulu.";
      err.hidden = false;
      return;
    }
    try {
      await api("/api/offers", {
        method: "POST",
        body: JSON.stringify({
          targetItemId: itemId,
          offeredItemId: Number(dipilih.value),
          catatan: document.getElementById("tawar-catatan").value,
        }),
      });
      dlg.close();
      alert("Penawaran berhasil dikirim! Pantau statusnya di menu Penawaran.");
      location.href = "/penawaran";
    } catch (e) {
      err.textContent = e.message;
      err.hidden = false;
    }
  });
})();
</script>
@endpush
