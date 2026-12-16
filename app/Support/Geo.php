<?php

namespace App\Support;

/**
 * Location-Based Service: perhitungan jarak dua koordinat
 * menggunakan rumus Haversine (jarak lingkaran besar di bola rata-bumi).
 *
 * d = 2R * arcsin( sqrt( sin²(Δφ/2) + cos φ1 · cos φ2 · sin²(Δλ/2) ) )
 */
class Geo
{
    /** Radius bumi dalam kilometer */
    public const R = 6371;

    /** Titik pusat wilayah layanan: Kabupaten Sidoarjo */
    public const SIDOARJO = ['lat' => -7.4478, 'lng' => 112.7183];

    /** Jarak dua titik koordinat dalam kilometer. */
    public static function haversineKm(float $lat1, float $lng1, float $lat2, float $lng2): float
    {
        $dLat = deg2rad($lat2 - $lat1);
        $dLng = deg2rad($lng2 - $lng1);

        $a = sin($dLat / 2) ** 2
            + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLng / 2) ** 2;

        return 2 * self::R * asin(sqrt($a));
    }

    /** Format jarak untuk tampilan: "850 m" atau "12,3 km". */
    public static function formatKm(float $km): string
    {
        if ($km < 1) {
            return round($km * 1000).' m';
        }

        return number_format($km, 1, ',', '.').' km';
    }
}
