/* =========================================================
 * BarterBekas — JavaScript bersama (vanilla JS, tanpa framework)
 * Helper fetch API, format, dan komponen kartu barang.
 * ========================================================= */

// Konstanta kategori & status (dipakai lintas halaman)
const CATEGORIES = ["Elektronik", "Sepeda", "Mebel", "Pakaian", "Buku", "Mainan", "Olahraga", "Dapur", "Tanaman", "Musik"];
const CATEGORY_EMOJI = {
  Elektronik: "🔌", Sepeda: "🚲", Mebel: "🪑", Pakaian: "👕", Buku: "📚",
  Mainan: "🧸", Olahraga: "⚽", Dapur: "🍳", Tanaman: "🌱", Musik: "🎸",
};
const STATUS_LABEL = {
  pending: "Menunggu Verifikasi", tersedia: "Tersedia", ditolak: "Ditolak", ditukar: "Sudah Ditukar",
  menunggu: "Menunggu", diterima: "Diterima", dibatalkan: "Dibatalkan", selesai: "Selesai",
};
const STATUS_CLASS = {
  pending: "b-yellow", tersedia: "b-green", ditolak: "b-red", ditukar: "b-gray",
  menunggu: "b-yellow", diterima: "b-green", dibatalkan: "b-gray", selesai: "b-teal",
};

/** Wrapper fetch JSON dengan header CSRF (untuk POST Laravel). */
async function api(url, opts = {}) {
  const headers = {
    "Content-Type": "application/json",
    "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content,
    ...(opts.headers || {}),
  };
  const res = await fetch(url, { ...opts, headers, credentials: "same-origin" });
  const data = await res.json().catch(() => ({}));
  if (!res.ok) throw new Error(data.message || "Terjadi kesalahan pada server.");
  return data;
}

/** Format jarak km -> "850 m" / "12,3 km". */
function fmtKm(km) {
  if (km === null || km === undefined) return "";
  if (km < 1) return `${Math.round(km * 1000)} m`;
  return `${km.toFixed(1).replace(".", ",")} km`;
}

function statusBadge(status) {
  return `<span class="badge ${STATUS_CLASS[status] || "b-gray"}">${STATUS_LABEL[status] || status}</span>`;
}

function ratingStars(n) {
  const bulat = Math.round(n);
  return "★".repeat(bulat) + "☆".repeat(5 - bulat);
}

/** Elemen kartu barang — dipakai beranda, peta, detail, wishlist, rekomendasi. */
function buatKartuBarang(item, { skor = null, onWish = null } = {}) {
  const div = document.createElement("div");
  div.className = "item-card";
  const jarak = item.jarak_km !== null && item.jarak_km !== undefined
    ? `<div class="item-meta">📍 ${fmtKm(item.jarak_km)} dari lokasi Anda</div>` : "";
  const badgeSkor = skor !== null
    ? `<span class="score-badge" title="Skor Cosine Similarity">${Math.round(skor * 100)}% mirip</span>` : "";
  const btnWish = onWish
    ? `<button class="wish-btn" title="${item.wished ? "Hapus dari wishlist" : "Tambah ke wishlist"}">${item.wished ? "❤️" : "🤍"}</button>` : "";
  div.innerHTML = `
    <a href="/barang/${item.id}"><div class="item-thumb">${CATEGORY_EMOJI[item.kategori] ?? "📦"}</div></a>
    ${badgeSkor}${btnWish}
    <div class="item-body">
      <a href="/barang/${item.id}" class="item-title">${item.judul}</a>
      <div class="row" style="gap:6px">
        <span class="chip">${item.kategori}</span>${statusBadge(item.status)}
      </div>
      <div class="item-meta">Kondisi ${item.kondisi} · ${item.pemilik.nama}</div>
      ${jarak}
    </div>`;
  const btn = div.querySelector(".wish-btn");
  if (btn && onWish) btn.addEventListener("click", () => onWish(item.id, btn));
  return div;
}

/** Hitung notifikasi penawaran menunggu untuk ikon lonceng di navigasi. */
async function muatNotifikasi() {
  try {
    const d = await api("/api/me");
    if (!d.user) return;
    const r = await api("/api/offers?arah=masuk");
    const n = (r.offers || []).filter((o) => o.status === "menunggu").length;
    const dot = document.getElementById("bell-dot");
    if (dot) { dot.textContent = n; dot.hidden = n === 0; }
  } catch (e) { /* belum masuk — abaikan */ }
}

muatNotifikasi();
