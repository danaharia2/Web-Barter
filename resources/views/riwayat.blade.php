@extends('layouts.app')

@section('judul', 'Riwayat')

@section('konten')
<div class="page-head" style="margin-top:24px">
    <div>
        <h1 class="page-title">Riwayat Penukaran</h1>
        <p class="page-sub">Seluruh barter yang sudah selesai atau sengketanya diselesaikan oleh admin.</p>
    </div>
</div>
<div id="isi"></div>
@endsection

@push('skrip')
<script>
(async function () {
  const d = await api("/api/history");
  const isi = document.getElementById("isi");
  if (d.history.length === 0) {
    isi.innerHTML = '<div class="empty"><div class="big">📚</div>Belum ada riwayat penukaran. Riwayat muncul setelah penawaran diterima dan penilaian diberikan.</div>';
    return;
  }
  const wrap = document.createElement("div");
  wrap.className = "tbl-wrap";
  wrap.innerHTML = `
    <table class="tbl">
      <thead><tr><th>Barang Anda</th><th>Barang Mitra</th><th>Mitra</th><th>Tanggal</th><th>Status</th><th>Penilaian Anda</th></tr></thead>
      <tbody id="tbody"></tbody>
    </table>`;
  const tbody = wrap.querySelector("tbody");
  d.history.forEach((h) => {
    const milikSaya = h.dari_saya ? h.offered_item : h.target_item;
    const milikMitra = h.dari_saya ? h.target_item : h.offered_item;
    const mitra = h.dari_saya ? h.target_item.pemilik : h.offered_item.pemilik;
    const tr = document.createElement("tr");
    tr.innerHTML = `
      <td><a href="/barang/${milikSaya.id}">${CATEGORY_EMOJI[milikSaya.kategori] ?? "📦"} ${milikSaya.judul}</a></td>
      <td><a href="/barang/${milikMitra.id}">${CATEGORY_EMOJI[milikMitra.kategori] ?? "📦"} ${milikMitra.judul}</a></td>
      <td>${mitra.nama}</td>
      <td>${h.dibuat}</td>
      <td>${statusBadge(h.status)}</td>
      <td>${h.sudah_dinilai ? '<span class="stars" style="cursor:default;font-size:14px">✔ sudah dinilai</span>' : '<button class="btn btn-outline btn-sm" data-nilai="' + h.id + '">⭐ Nilai</button>'}</td>`;
    tbody.appendChild(tr);
  });
  isi.appendChild(wrap);

  isi.querySelectorAll("[data-nilai]").forEach((btn) => {
    btn.addEventListener("click", () => {
      const b = prompt("Beri penilaian mitra barter (bintang 1-5):", "5");
      if (b === null) return;
      api(`/api/offers/${btn.dataset.nilai}/aksi`, { method: "POST", body: JSON.stringify({ aksi: "nilai", bintang: Number(b) }) })
        .then((d) => { alert(d.message); location.reload(); })
        .catch((e) => alert(e.message));
    });
  });
})();
</script>
@endpush
