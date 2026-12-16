// Konstanta UI yang dipakai sisi klien
export const CATEGORIES = [
  "Elektronik", "Sepeda", "Mebel", "Pakaian", "Buku",
  "Mainan", "Olahraga", "Dapur", "Tanaman", "Musik",
];

export const CATEGORY_EMOJI: Record<string, string> = {
  Elektronik: "🔌",
  Sepeda: "🚲",
  Mebel: "🪑",
  Pakaian: "👕",
  Buku: "📚",
  Mainan: "🧸",
  Olahraga: "⚽",
  Dapur: "🍳",
  Tanaman: "🌱",
  Musik: "🎸",
};

export const CONDITIONS = ["Baik", "Cukup", "Kurang"];

export const STATUS_LABEL: Record<string, string> = {
  pending: "Menunggu Verifikasi",
  tersedia: "Tersedia",
  ditolak: "Ditolak",
  ditukar: "Sudah Ditukar",
  menunggu: "Menunggu",
  diterima: "Diterima",
  dibatalkan: "Dibatalkan",
  selesai: "Selesai",
};

export const STATUS_CLASS: Record<string, string> = {
  pending: "b-yellow",
  tersedia: "b-green",
  ditolak: "b-red",
  ditukar: "b-gray",
  menunggu: "b-yellow",
  diterima: "b-green",
  dibatalkan: "b-gray",
  selesai: "b-teal",
};

export function fmtDate(iso: string): string {
  return new Date(iso).toLocaleDateString("id-ID", {
    day: "numeric", month: "short", year: "numeric",
  });
}

export function fmtKm(km: number | null): string {
  if (km === null) return "";
  if (km < 1) return `${Math.round(km * 1000)} m`;
  return `${km.toFixed(1)} km`;
}
