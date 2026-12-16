"use client";

import Link from "next/link";
import { usePathname, useRouter } from "next/navigation";
import { useEffect, useState } from "react";

interface Me {
  id: string;
  name: string;
  role: "user" | "admin";
}

const LINKS = [
  { href: "/", label: "Beranda" },
  { href: "/peta", label: "Peta" },
  { href: "/unggah", label: "Unggah" },
  { href: "/penawaran", label: "Penawaran" },
  { href: "/wishlist", label: "Wishlist" },
  { href: "/pesan", label: "Pesan" },
  { href: "/riwayat", label: "Riwayat" },
  { href: "/profil", label: "Profil" },
];

export default function TopNav() {
  const [me, setMe] = useState<Me | null>(null);
  const [notif, setNotif] = useState(0);
  const [q, setQ] = useState("");
  const path = usePathname();
  const router = useRouter();

  useEffect(() => {
    fetch("/api/auth/me")
      .then((r) => r.json())
      .then((d) => {
        setMe(d.user);
        if (d.user) {
          fetch("/api/offers")
            .then((r) => r.json())
            .then((o) => setNotif((o.masuk ?? []).filter((x: { status: string }) => x.status === "menunggu").length))
            .catch(() => {});
        }
      })
      .catch(() => {});
  }, [path]);

  const submit = (e: React.FormEvent) => {
    e.preventDefault();
    router.push(q.trim() ? `/?q=${encodeURIComponent(q.trim())}` : "/");
  };

  return (
    <nav className="topnav">
      <div className="topnav-inner">
        <Link href="/" className="logo">
          <span className="logo-badge">⇄</span>
          <span>
            BarterBekas
            <small>Barter Barang Bekas Sidoarjo</small>
          </span>
        </Link>
        {me && (
          <div className="tlinks">
            {LINKS.map((l) => (
              <Link key={l.href} href={l.href} className={`tlink${path === l.href ? " on" : ""}`}>
                {l.label}
              </Link>
            ))}
            {me.role === "admin" && (
              <Link href="/admin" className={`tlink${path === "/admin" ? " on" : ""}`}>
                Verifikasi Admin
              </Link>
            )}
          </div>
        )}
        <form className="nav-search" onSubmit={submit}>
          <input
            placeholder="Cari barang bekas…"
            value={q}
            onChange={(e) => setQ(e.target.value)}
            aria-label="Cari barang"
          />
        </form>
        {me ? (
          <>
            <Link href="/penawaran" className="icirc" title="Notifikasi penawaran">
              🔔
              {notif > 0 && <span className="dot">{notif}</span>}
            </Link>
            <Link href="/profil">
              <span className={`av${me.role === "admin" ? " av-admin" : ""}`} title={me.name}>
                {me.name.charAt(0).toUpperCase()}
              </span>
            </Link>
          </>
        ) : (
          <Link href="/masuk" className="btn btn-primary btn-sm">
            Masuk
          </Link>
        )}
      </div>
    </nav>
  );
}
