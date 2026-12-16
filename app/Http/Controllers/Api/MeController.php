<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Item;
use App\Models\Message;
use App\Models\Offer;
use App\Models\Wishlist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * GET /api/me — identitas pengguna yang sedang masuk + statistik profil.
 */
class MeController extends Controller
{
    public function index(Request $request)
    {
        $me = Auth::user();
        if (! $me) {
            return response()->json(['user' => null]);
        }

        $milikSaya = Item::where('user_id', $me->id);
        $penawaranMasuk = Offer::whereHas('targetItem', fn ($w) => $w->where('user_id', $me->id))->where('status', 'menunggu');

        return response()->json([
            'user' => [
                'id' => $me->id,
                'name' => $me->name,
                'email' => $me->email,
                'role' => $me->role,
                'alamat' => $me->alamat,
                'lat' => $me->lat,
                'lng' => $me->lng,
                'joined' => $me->created_at?->format('d M Y'),
                'rating' => $me->ratingRata(),
                'stats' => [
                    'barang' => (clone $milikSaya)->count(),
                    'tersedia' => (clone $milikSaya)->where('status', 'tersedia')->count(),
                    'pending' => (clone $milikSaya)->where('status', 'pending')->count(),
                    'ditukar' => (clone $milikSaya)->where('status', 'ditukar')->count(),
                    'wishlist' => Wishlist::where('user_id', $me->id)->count(),
                    'pesan' => Message::where('to_user_id', $me->id)->count(),
                ],
            ],
            'notifikasi' => $penawaranMasuk->count(),
        ]);
    }

    /** POST /api/me/lokasi — geser lokasi pengguna (dipakai peta di halaman profil). */
    public function lokasi(Request $request)
    {
        $me = Auth::user();
        $data = $request->validate([
            'lat' => ['required', 'numeric', 'between:-90,90'],
            'lng' => ['required', 'numeric', 'between:-180,180'],
            'alamat' => ['nullable', 'string', 'max:150'],
        ]);
        $me->update($data);

        return response()->json(['message' => 'Lokasi diperbarui.', 'user' => $me->only(['lat', 'lng', 'alamat'])]);
    }
}
