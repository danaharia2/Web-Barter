// Perhitungan jarak Haversine (Location-Based Service)
// Rumus: d = 2R * arcsin( sqrt( sin²(Δφ/2) + cosφ1·cosφ2·sin²(Δλ/2) ) )
const R = 6371; // radius bumi (km)

export function haversineKm(
  lat1: number,
  lng1: number,
  lat2: number,
  lng2: number
): number {
  const toRad = (v: number) => (v * Math.PI) / 180;
  const dLat = toRad(lat2 - lat1);
  const dLng = toRad(lng2 - lng1);
  const a =
    Math.sin(dLat / 2) ** 2 +
    Math.cos(toRad(lat1)) * Math.cos(toRad(lat2)) * Math.sin(dLng / 2) ** 2;
  return 2 * R * Math.asin(Math.sqrt(a));
}

// Titik pusat wilayah layanan: Kabupaten Sidoarjo
export const SIDOARJO = { lat: -7.4478, lng: 112.7183 };

export function formatKm(km: number): string {
  if (km < 1) return `${Math.round(km * 1000)} m`;
  return `${km.toFixed(1)} km`;
}
