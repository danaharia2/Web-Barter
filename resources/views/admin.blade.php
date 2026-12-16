@extends('layouts.app')

@section('judul', 'Verifikasi Admin')

@section('konten')
<div class="page-head" style="margin-top:24px">
    <div>
        <h1 class="page-title">Panel Admin</h1>
        <p class="page-sub">Verifikasi barang unggahan (mencegah barang terlarang) dan tangani sengketa penukaran.</p>
    </div>
</div>

<div class="stat-grid" id="stat-grid"></div>

<div class="tabs mt">
    <button class="tab on" data-tab="verifikasi">Verifikasi Barang</button>
    <button class="tab" data-tab="sengketa">Sengketa</button>
    <button class="tab" data-tab="semua">Semua Barang</button>
</div>

<div id="isi"></div>
@endsection

@push('skrip')
<script>
(function () {
  let tab = "verifikasi";

  api("/api/admin/ringkasan").then((d) => {
    document.getElementById("stat-grid").innerHTML = `
      <div class="stat"><div class="num">${d.menunggu}</div><div class="lbl">Menunggu Verifikasi</div></div>
      <div class="stat"><div class="num">${d.tersedia}</div><div class="lbl">Barang Tersedia</div></div>
      <div class="stat"><div class="num">${d.sengketa_aktif}</div><div class="lbl">Sengketa Aktif</div></div>
      <div class="stat"><div class="num">${d.pengguna}</div><div class="lbl">Pengguna Terdaftar</div></div>`;
  });

  document.querySelectorAll(".tab[data-tab]").forEach((t) => {
    t.addEventListener("click", () => {
      document.querySelectorAll(".tab[data-tab]").forEach((x) => x.classList.remove("on"));
      t.classList.add("on");
      tab = t.dataset.tab;
      muat();
    });
  });

  function barisVerifikasi(i) {
    const div = document.createElement("div");
    div.className = "card mb";
    div.innerHTML = `
      <div class="row spread">
        <div>
          <b>${CATEGORY_EMOJI[i.kategori] ?? "📦"} ${i.judul}</b>
          <div class="item-meta">${i.kategori} · Kondisi ${i.kondisi} · ${i.pemilik.nama} (${i.pemilik.alamat}) · ${i.dibuat}</div>
        </div>
        ${statusBadge(i.status)}
      </div>
      <p class="mt" style="margin-bottom:8px">${i.deskripsi}</p>
      ${i.status === "pending" ? `
        <label class="fld">Alasan penolakan <span class="hint">(wajib bila menolak — misal barang terlarang)</span>
          <input type="text" id="alasan-${i.id}" placeholder="Contoh: barang termasuk kategori terlarang / foto tidak sesuai">
        </label>
        <div class="row">
          <button class="btn btn-primary btn-sm" data-act="terima">✓ Setujui &amp; Tampilkan</button>
          <button class="btn btn-danger btn-sm" data-act="tolak">✕ Tolak</button>
        </div>` : ""}
    `;
    if (i.status === "pending") {
      div.querySelectorAll("[data-act]").forEach((btn) => {
        btn.addEventListener("click", async () => {
          try {
            const d = await api(`/api/admin/items/${i.id}/verifikasi`, {
              method: "POST",
              body: JSON.stringify({ keputusan: btn.dataset.act, alasan: document.getElementById(`alasan-${i.id}`)?.value }),
            });
            alert(d.message);
            muat();
          } catch (e) { alert(e.message); }
        });
      });
    }
    return div;
  }

  function kartuSengketa(o) {
    const div = document.createElement("div");
    div.className = "card mb";
    const target = o.target_item, offered = o.offered_item;
    div.innerHTML = `
      <div class="row spread">
        <b>⚠️ Sengketa Penawaran #${o.id}</b>
        ${o.sengketa.selesai ? '<span class="badge b-green">Selesai</span>' : '<span class="badge b-yellow">Aktif</span>'}
      </div>
      <div class="item-meta">Dilaporkan oleh <b>${o.sengketa.oleh}</b> pada ${o.sengketa.waktu}</div>
      <div class="alert alert-warn mt">"${o.sengketa.alasan}"</div>
      <div class="offer-card mt">
        <div class="offer-side"><div class="lbl">Barang diminta (${target.pemilik.nama})</div>
          <b>${CATEGORY_EMOJI[target.kategori] ?? "📦"} ${target.judul}</b><div class="item-meta">${statusBadge(target.status)}</div></div>
        <div class="offer-arrow">⇄</div>
        <div class="offer-side"><div class="lbl">Barang ditawarkan (${offered.pemilik.nama})</div>
          <b>${CATEGORY_EMOJI[offered.kategori] ?? "📦"} ${offered.judul}</b><div class="item-meta">${statusBadge(offered.status)}</div></div>
      </div>
      ${o.sengketa.selesai
        ? `<div class="alert alert-ok mt"><b>Penyelesaian admin:</b> ${o.sengketa.penyelesaian}</div>`
        : `
        <label class="fld mt">Penyelesaian admin
          <textarea id="res-${o.id}" rows="2" placeholder="Contoh: kedua pihak sepakat pembatalan, barang dikembalikan…"></textarea>
        </label>
        <div class="row">
          <button class="btn btn-primary btn-sm" data-selesai="1">✔ Tandai Selesai</button>
          <button class="btn btn-danger btn-sm" data-selesai="0">✕ Selesai + Batalkan Penukaran</button>
        </div>`}
    `;
    div.querySelectorAll("[data-selesai]").forEach((btn) => {
      btn.addEventListener("click", async () => {
        const teks = document.getElementById(`res-${o.id}`).value.trim();
        if (!teks) { alert("Isi penyelesaian terlebih dahulu."); return; }
        try {
          const d = await api(`/api/admin/sengketa/${o.id}/selesaikan`, {
            method: "POST",
            body: JSON.stringify({ penyelesaian: teks, batalkan: btn.dataset.selesai === "0" }),
          });
          alert(d.message);
          muat();
        } catch (e) { alert(e.message); }
      });
    });
    return div;
  }

  async function muat() {
    const isi = document.getElementById("isi");
    isi.innerHTML = "";
    if (tab === "sengketa") {
      const d = await api("/api/admin/sengketa");
      isi.innerHTML = d.sengketa.length === 0
        ? '<div class="empty"><div class="big">🕊️</div>Tidak ada sengketa.</div>'
        : "";
      d.sengketa.forEach((o) => isi.appendChild(kartuSengketa(o)));
    } else {
      const status = tab === "verifikasi" ? "pending" : "semua";
      const d = await api(`/api/admin/items?status=${status}`);
      isi.innerHTML = d.items.length === 0
        ? '<div class="empty"><div class="big">✅</div>Tidak ada barang untuk diproses.</div>'
        : "";
      d.items.forEach((i) => isi.appendChild(barisVerifikasi(i)));
    }
  }

  muat();
})();
</script>
@endpush
