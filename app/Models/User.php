<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name', 'email', 'password', 'role', 'lat', 'lng', 'alamat',
    ];

    protected $hidden = [
        'password', 'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function items()
    {
        return $this->hasMany(Item::class);
    }

    public function ratingRata(): ?float
    {
        $rata = Rating::where('user_id', $this->id)->avg('bintang');
        return $rata !== null ? round((float) $rata, 1) : null;
    }

    /**
     * Reputasi singkat untuk kartu profil pemilik barang.
     */
    public function viewSingkat(): array
    {
        return [
            'id' => $this->id,
            'nama' => $this->name,
            'alamat' => $this->alamat,
            'rating' => $this->ratingRata(),
        ];
    }
}
