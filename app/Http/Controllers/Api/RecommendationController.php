<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Item;
use App\Models\Wishlist;
use App\Services\Recommender;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * GET /api/recommendations — rekomendasi content-based filtering.
 *
 * Tanpa parameter  : rekomendasi personal (profil = barang milik + wishlist).
 * ?itemId={id}     : barang serupa dengan barang tersebut (dipakai halaman detail).
 */
class RecommendationController extends Controller
{
    public function index(Request $request)
    {
        $me = Auth::user();
        if (! $me) {
            return response()->json(['items' => []]);
        }

        $pool = Item::with('pemilik')->where('status', 'tersedia')->orderByDesc('created_at')->get();

        if ($itemId = $request->query('itemId')) {
            $target = Item::findOrFail($itemId);
            $hasil = collect(Recommender::rekomendasiSerupa($target, $pool))
                ->map(fn ($s) => ['item' => $s['item']->viewUntuk($me), 'skor' => round($s['skor'], 4)]);

            return response()->json(['items' => $hasil, 'mode' => 'serupa']);
        }

        $wishlistIds = Wishlist::where('user_id', $me->id)->pluck('item_id');
        $profil = Item::where('user_id', $me->id)->get()->merge(
            Item::whereIn('id', $wishlistIds)->get()
        );

        $hasil = collect(Recommender::rekomendasiPengguna($profil, $pool, $me->id))
            ->map(fn ($s) => ['item' => $s['item']->viewUntuk($me), 'skor' => round($s['skor'], 4)]);

        return response()->json(['items' => $hasil, 'mode' => 'profil']);
    }
}
