<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    protected $fillable = ['from_user_id', 'to_user_id', 'teks'];

    public function pengirim()
    {
        return $this->belongsTo(User::class, 'from_user_id');
    }

    public function penerima()
    {
        return $this->belongsTo(User::class, 'to_user_id');
    }
}
