<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Offer extends Model
{
    protected $fillable = [
        'target_item_id', 'from_user_id', 'offered_item_id', 'catatan', 'status',
        'dispute_by_user_id', 'dispute_alasan', 'dispute_at',
        'dispute_selesai', 'penyelesaian',
    ];

    protected function casts(): array
    {
        return [
            'dispute_at' => 'datetime',
            'dispute_selesai' => 'boolean',
        ];
    }

    public function targetItem()
    {
        return $this->belongsTo(Item::class, 'target_item_id');
    }

    public function offeredItem()
    {
        return $this->belongsTo(Item::class, 'offered_item_id');
    }

    public function pengaju()
    {
        return $this->belongsTo(User::class, 'from_user_id');
    }

    public function sengketaOleh()
    {
        return $this->belongsTo(User::class, 'dispute_by_user_id');
    }

    /**
     * Array JSON untuk klien: kedua barang, pihak, dan status sengketa.
     */
    public function viewUntuk(?User $me): array
    {
        $target = $this->targetItem()->with('pemilik')->first();
        $offered = $this->offeredItem()->with('pemilik')->first();

        return [
            'id' => $this->id,
            'status' => $this->status,
            'catatan' => $this->catatan,
            'dibuat' => $this->created_at?->format('d M Y H:i'),
            'target_item' => [
                'id' => $target->id, 'judul' => $target->judul,
                'kategori' => $target->kategori, 'kondisi' => $target->kondisi,
                'status' => $target->status,
                'pemilik' => ['id' => $target->pemilik->id, 'nama' => $target->pemilik->name],
            ],
            'offered_item' => [
                'id' => $offered->id, 'judul' => $offered->judul,
                'kategori' => $offered->kategori, 'kondisi' => $offered->kondisi,
                'status' => $offered->status,
                'pemilik' => ['id' => $offered->pemilik->id, 'nama' => $offered->pemilik->name],
            ],
            'pengaju' => ['id' => $this->pengaju->id, 'nama' => $this->pengaju->name],
            'dari_saya' => $me ? $this->from_user_id === $me->id : false,
            'untuk_saya' => $me ? $target->user_id === $me->id : false,
            'sengketa' => $this->dispute_by_user_id ? [
                'oleh' => $this->sengketaOleh?->name,
                'alasan' => $this->dispute_alasan,
                'waktu' => $this->dispute_at?->format('d M Y H:i'),
                'selesai' => (bool) $this->dispute_selesai,
                'penyelesaian' => $this->penyelesaian,
            ] : null,
            'sudah_dinilai' => $me ? $this->ratings()->where('penilai_id', $me->id)->exists() : false,
        ];
    }

    public function ratings()
    {
        return $this->hasMany(Rating::class);
    }
}
