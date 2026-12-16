"use client";

import Link from "next/link";
import { CATEGORY_EMOJI, fmtKm, STATUS_LABEL, STATUS_CLASS } from "@/lib/ui";

export interface ItemView {
  id: string;
  title: string;
  category: string;
  condition: string;
  status: string;
  ownerName: string;
  distanceKm: number | null;
  wished: boolean;
}

export default function ItemCard({
  item,
  score,
  onWish,
}: {
  item: ItemView;
  score?: number;
  onWish?: (id: string) => void;
}) {
  return (
    <div className="item-card">
      <Link href={`/barang/${item.id}`} style={{ display: "contents" }}>
        <div className="item-thumb">{CATEGORY_EMOJI[item.category] ?? "📦"}</div>
      </Link>
      {score !== undefined && (
        <span className="score-badge" title="Skor Cosine Similarity">
          {(score * 100).toFixed(0)}% mirip
        </span>
      )}
      {onWish && (
        <button
          className="wish-btn"
          onClick={() => onWish(item.id)}
          title={item.wished ? "Hapus dari wishlist" : "Tambah ke wishlist"}
        >
          {item.wished ? "❤️" : "🤍"}
        </button>
      )}
      <div className="item-body">
        <Link href={`/barang/${item.id}`} className="item-title">
          {item.title}
        </Link>
        <div className="row" style={{ gap: 6 }}>
          <span className="chip">{item.category}</span>
          <span className={`badge ${STATUS_CLASS[item.status] ?? "b-gray"}`}>
            {STATUS_LABEL[item.status] ?? item.status}
          </span>
        </div>
        <div className="item-meta">
          Kondisi {item.condition} · {item.ownerName}
        </div>
        {item.distanceKm !== null && (
          <div className="item-meta">📍 {fmtKm(item.distanceKm)} dari lokasi Anda</div>
        )}
      </div>
    </div>
  );
}
