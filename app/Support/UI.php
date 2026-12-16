<?php

namespace App\Support;

/**
 * Konstanta tampilan yang dipakai Blade dan controller.
 */
class UI
{
    public const CATEGORIES = [
        'Elektronik', 'Sepeda', 'Mebel', 'Pakaian', 'Buku',
        'Mainan', 'Olahraga', 'Dapur', 'Tanaman', 'Musik',
    ];

    public const CONDITIONS = ['Baik', 'Cukup', 'Kurang'];

    public const STATUS_LABEL = [
        'pending' => 'Menunggu Verifikasi',
        'tersedia' => 'Tersedia',
        'ditolak' => 'Ditolak',
        'ditukar' => 'Sudah Ditukar',
        'menunggu' => 'Menunggu',
        'diterima' => 'Diterima',
        'dibatalkan' => 'Dibatalkan',
        'selesai' => 'Selesai',
    ];
}
