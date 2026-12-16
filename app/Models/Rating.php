<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rating extends Model
{
    protected $fillable = ['offer_id', 'user_id', 'penilai_id', 'bintang'];

    public function offer()
    {
        return $this->belongsTo(Offer::class);
    }

    public function dinilai()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
