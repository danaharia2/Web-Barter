@extends('layouts.app')

@section('judul', 'Penawaran')

@section('konten')
<div class="page-head" style="margin-top:24px">
    <div>
        <h1 class="page-title">Penawaran Barter</h1>
        <p class="page-sub">Kelola penawaran yang masuk dari pengguna lain dan penawaran yang Anda ajukan.</p>
    </div>
</div>

<div class="tabs">
    <button class="tab on" data-arah="masuk">Masuk</button>
    <button class="tab" data-arah="keluar">Keluar</button>
    <button class="tab" data-arah="semua">Semua</button>
</div>

<div id="daftar-offers"></div>

<!-- Dialog sengketa -->
<dialog id="dlg-sengketa" style="border:none;border-radius:14px;max-width:440px;width:92%;padding:0">
    <div class="card" style="border:none">
        <h3 style="margin-top:0">Buka Sengketa</h3>
        <p class="muted">Sampaikan masalah penukaran kepada admin untuk ditengahi.</p>
        <label class="fld">Uraian masalah
            <textarea id="sengketa-alasan" rows="4" placeholder="Contoh: barang yang dikirim tidak sesuai kesepakatan…"></textarea>
        </label>
        <div class="row" style="justify-content:flex-end">
            <button class="btn btn-outline" id="sengketa-batal">Batal</button>
            <button class="btn btn-warn" id="sengketa-kirim">Kirim ke Admin</button>
        </div>
    </div>
</dialog>
@endsection

@push('skrip')
<script>
(function () {
  let arah = "masuk";
  let offerSengketa = null;

  document.querySelectorAll(".tab[data-arah]").forEach((t) => {
    t.addEventListener("click", () => {
      document.querySelectorAll(".tab[data-arah]").forEach((x) => x.classList.remove("on"));
      t.classList.add("on");
      arah = t.dataset.arah;
      muat();
    });
  });

  const dlg = document.getElementById("dlg-sengketa");
  document.getElementById("sengketa-batal").addEventListener("click", () => dlg.close());
  document.getElementById("sengketa-kirim").addEventListener("click", async () => {
    try {
      await api(`/api/offers/${offerSengketa}/aksi`, {
        method: "POST",
        body: JSON.stringify({ aksi: "sengketa", alasan: document.getElementById("sengketa-alasan").value }),
      });
      dlg.close();
      alert("Sengketa dikirim. Admin akan menengahi.");
      muat();
    } catch (e) { alert(e.message); }
  });

  async function aksi(id, payload) {
    try {
      const d = await api(`/api/offers/${id}/aksi`, { method: "POST", body: JSON.stringify(payload) });
      alert(d.message);
      muat();
    } catch (e) { alert(e.message); }
  }

  function sisiBarang(lbl, item) {
    return `<div class="offer-side">
      <div class="lbl">${lbl}</div>
      <a href="/barang/${item.id}"><b>${CATEGORY_EMOJI[item.kategori] ?? "📦"} ${item.judul}</b></a>
      <div class="item-meta">${item.kondisi} · ${item.pemilik.nama}</div>
    </div>`;
  }

  function tombolAksi(o) {
    const b = [];
    if (o.untuk_saya && o.status === "menunggu") {
      b.push(`<button class="btn btn-primary btn-sm" data-act="terima">✓ Terima</button>`);
      b.push(`<button class="btn btn-danger btn-sm" data-act="tolak">✕ Tolak</button>`);
    }
    if (o.dari_saya && o.status === "menunggu") {
      b.push(`<button class="btn btn-outline btn-sm" data-act="batal">Batalkan</button>`);
    }
    if ((o.dari_saya || o.untuk_saya) && (o.status === "diterima" || o.status === "selesai") && !o.sudah_dinilai) {
      b.push(`<button class="btn btn-outline btn-sm" data-act="nilai">⭐ Nilai Mitra</button>`);
    }
    if ((o.dari_saya || o.untuk_saya) && (o.status === "diterima" || o.status === "selesai") && (!o.sengketa || o.sengketa.selesai)) {
      b.push(`<button class="btn btn-warn btn-sm" data-act="sengketa">⚠️ Sengketa</button>`);
    }
    return b.length ? `<div class="offer-actions">${b.join("")}</div>` : "";
  }

  function buatKartu(o) {
    const div = document.createElement("div");
    div.className = "card mb";
    div.innerHTML = `
      <div class="row spread">
        <b>Penawaran #${o.id} · ${o.dari_saya ? "dari Anda" : "dari " + o.pengaju.nama}</b>
        ${statusBadge(o.status)}
      </div>
      <div class="muted" style="font-size:12.5px">${o.dibuat}</div>
      <div class="offer-card mt">
        ${sisiBarang("Barang yang diminta", o.target_item)}
        <div class="offer-arrow">⇄</div>
        ${sisiBarang("Barang yang ditawarkan", o.offered_item)}
      </div>
      ${o.catatan ? `<div class="mt muted">💬 "${o.catatan}"</div>` : ""}
      ${o.sengketa ? `<div class="alert ${o.sengketa.selesai ? "alert-ok" : "alert-warn"} mt">
        ${o.sengketa.selesai ? "✔ Sengketa selesai" : "⚠️ Sengketa aktif"} oleh ${o.sengketa.oleh}: "${o.sengketa.alasan}"
        ${o.sengketa.penyelesaian ? `<br><b>Penyelesaian admin:</b> ${o.sengketa.penyelesaian}` : ""}
      </div>` : ""}
      ${o.status === "diterima" && o.sudah_dinilai ? '<div class="mt muted">✔ Anda sudah menilai mitra barter ini.</div>' : ""}
      ${tombolAksi(o)}
    `;
    div.querySelectorAll("[data-act]").forEach((btn) => {
      btn.addEventListener("click", () => {
        const act = btn.dataset.act;
        if (act === "sengketa") {
          offerSengketa = o.id;
          document.getElementById("sengketa-alasan").value = "";
          dlg.showModal();
        } else if (act === "nilai") {
          const b = prompt("Beri penilaian mitra barter (bintang 1-5):", "5");
          if (b === null) return;
          aksi(o.id, { aksi: "nilai", bintang: Number(b) });
        } else {
          aksi(o.id, { aksi: act });
        }
      });
    });
    return div;
  }

  async function muat() {
    const d = await api(`/api/offers?arah=${arah}`);
    const wadah = document.getElementById("daftar-offers");
    wadah.innerHTML = "";
    if (d.offers.length === 0) {
      wadah.innerHTML = '<div class="empty"><div class="big">📭</div>Belum ada penawaran pada tab ini.</div>';
      return;
    }
    d.offers.forEach((o) => wadah.appendChild(buatKartu(o)));
  }

  muat();
})();
</script>
@endpush
