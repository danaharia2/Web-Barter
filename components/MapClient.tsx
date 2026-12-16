"use client";

import { MapContainer, TileLayer, Marker, Popup, useMapEvents } from "react-leaflet";
import L from "leaflet";
import { SIDOARJO } from "@/lib/geo";
import { CATEGORY_EMOJI } from "@/lib/ui";

export interface MapItem {
  id: string;
  title: string;
  lat: number;
  lng: number;
  category: string;
}

function ClickCatcher({ onPick }: { onPick?: (lat: number, lng: number) => void }) {
  useMapEvents({
    click(e) {
      onPick?.(e.latlng.lat, e.latlng.lng);
    },
  });
  return null;
}

export default function MapClient({
  items,
  center,
  onPick,
}: {
  items: MapItem[];
  center?: { lat: number; lng: number };
  onPick?: (lat: number, lng: number) => void;
}) {
  const c = center ?? SIDOARJO;
  return (
    <MapContainer
      center={[c.lat, c.lng]}
      zoom={12}
      scrollWheelZoom
      className="leaflet-container"
    >
      <TileLayer
        attribution='&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>'
        url="https://tile.openstreetmap.org/{z}/{x}/{y}.png"
      />
      {onPick && <ClickCatcher onPick={onPick} />}
      {items.map((it) => (
        <Marker
          key={it.id}
          position={[it.lat, it.lng]}
          icon={L.divIcon({
            className: "map-pin",
            html: CATEGORY_EMOJI[it.category] ?? "📦",
            iconSize: [36, 36],
            iconAnchor: [18, 18],
          })}
        >
          <Popup>
            <strong>{it.title}</strong>
            <br />
            <a href={`/barang/${it.id}`}>Lihat detail &amp; tawarkan</a>
          </Popup>
        </Marker>
      ))}
    </MapContainer>
  );
}
