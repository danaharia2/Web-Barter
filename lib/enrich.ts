// Helper untuk memperkaya data barang dengan nama pemilik, jarak, dan wishlist
import { loadDB } from "./store";
import { haversineKm } from "./geo";
import type { Item, User } from "./types";

export interface ItemView extends Item {
  ownerName: string;
  distanceKm: number | null;
  wished: boolean;
}

export function toItemViews(
  items: Item[],
  me: User | null
): ItemView[] {
  const db = loadDB();
  const nameOf = (id: string) => db.users.find((u) => u.id === id)?.name ?? "Tanpa nama";
  return items.map((it) => ({
    ...it,
    ownerName: nameOf(it.ownerId),
    distanceKm: me ? haversineKm(me.lat, me.lng, it.lat, it.lng) : null,
    wished: db.wishlist.some((w) => w.userId === me?.id && w.itemId === it.id),
  }));
}

export function ratingOf(userId: string): number | null {
  const db = loadDB();
  const stars = db.ratings.filter((r) => r.userId === userId).map((r) => r.stars);
  if (stars.length === 0) return null;
  return stars.reduce((a, b) => a + b, 0) / stars.length;
}
