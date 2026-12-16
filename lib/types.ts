export type Role = "user" | "admin";

export interface User {
  id: string;
  name: string;
  email: string;
  password: string;
  role: Role;
  lat: number;
  lng: number;
  alamat: string;
  joinedAt: string;
}

export type ItemStatus = "pending" | "tersedia" | "ditolak" | "ditukar";

export interface Item {
  id: string;
  ownerId: string;
  title: string;
  description: string;
  category: string;
  condition: "Baik" | "Cukup" | "Kurang";
  lat: number;
  lng: number;
  status: ItemStatus;
  rejectReason?: string;
  createdAt: string;
}

export type OfferStatus =
  | "menunggu"
  | "diterima"
  | "ditolak"
  | "dibatalkan"
  | "selesai";

export interface Dispute {
  byUserId: string;
  reason: string;
  openedAt: string;
  resolved: boolean;
  resolution?: string;
}

export interface Offer {
  id: string;
  targetItemId: string; // barang milik pihak penerima
  fromUserId: string; // pengaju penawaran
  offeredItemId: string; // barang milik pengaju
  note: string;
  status: OfferStatus;
  createdAt: string;
  dispute?: Dispute;
}

export interface Message {
  id: string;
  fromUserId: string;
  toUserId: string;
  text: string;
  createdAt: string;
}

export interface WishlistEntry {
  userId: string;
  itemId: string;
  createdAt: string;
}

export interface Rating {
  offerId: string;
  userId: string;
  stars: number;
  createdAt: string;
}

export interface DB {
  users: User[];
  items: Item[];
  offers: Offer[];
  messages: Message[];
  wishlist: WishlistEntry[];
  ratings: Rating[];
}
