@extends('layouts.app')

@section('judul', 'Wishlist')

@section('konten')
<div class="page-head" style="margin-top:24px">
    <div>
        <h1 class="page-title">Wishlist Saya</h1>
        <p class="page-sub">Barang yang Anda simpan sebagai calon penukaran.</p>
    </div>
</div>
<div id="isi"></div>
@endsection

@push('skrip')
<script>
(async function () {
  const d = await api("/api/wishlist");
  const isi = document.getElementById("isi");
  if (d.items.length === 0) {
    isi.innerHTML = '<div class="empty"><div class="big">🤍</div>Wishlist masih kosong. Tekan ikon hati pada kartu barang untuk menyimpannya.</div>';
    return;
  }
  const grid = document.createElement("div");
  grid.className = "grid-cards";
  d.items.forEach((i) =>
    grid.appendChild(buatKartuBarang(i, {
      onWish: async (id, btn) => {
        try {
          const r = await api("/api/wishlist", { method: "POST", body: JSON.stringify({ itemId: id }) });
          if (!r.wished) btn.closest(".item-card").remove();
          else btn.textContent = "❤️";
        } catch (e) { alert(e.message); }
      },
    }))
  );
  isi.appendChild(grid);
})();
</script>
@endpush
