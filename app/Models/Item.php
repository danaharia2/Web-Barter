<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    protected $fillable = [
        'user_id', 'judul', 'deskripsi', 'kategori', 'kondisi',
        'lat', 'lng', 'status', 'alasan_tolak',
    ];

    public function pemilik()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function wishlist()
    {
        return $this->hasMany(Wishlist::class);
    }

    /**
     * Dokumen teks barang untuk TF-IDF: judul + kategori + deskripsi.
     */
    public function dokumen(): string
    {
        return $this->judul.' '.$this->kategori.' '.$this->deskripsi;
    }

    /**
     * Ubah menjadi array JSON untuk klien, diperkaya nama pemilik,
     * jarak Haversine dari pengguna yang sedang masuk, dan status wishlist.
     */
    public function viewUntuk(?User $me): array
    {
        return [
            'id' => $this->id,
            'judul' => $this->judul,
            'deskripsi' => $this->deskripsi,
            'kategori' => $this->kategori,
            'kondisi' => $this->kondisi,
            'lat' => $this->lat,
            'lng' => $this->lng,
            'status' => $this->status,
            'alasan_tolak' => $this->alasan_tolak,
            'dibuat' => $this->created_at?->format('d M Y'),
            'pemilik' => [
                'id' => $this->pemilik->id,
                'nama' => $this->pemilik->name,
                'alamat' => $this->pemilik->alamat,
                'rating' => $this->pemilik->ratingRata(),
            ],
            'jarak_km' => $me ? round(\App\Support\Geo::haversineKm($me->lat, $me->lng, $this->lat, $this->lng), 2) : null,
            'wished' => $me ? $this->wishlist()->where('user_id', $me->id)->exists() : false,
            'milik_saya' => $me ? $this->user_id === $me->id : false,
        ];
    }
}
