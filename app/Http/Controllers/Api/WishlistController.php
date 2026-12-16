<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Item;
use App\Models\Wishlist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * Wishlist: daftar dan toggle (tambah/hapus) — POST /api/wishlist { itemId }.
 */
class WishlistController extends Controller
{
    public function index()
    {
        $me = Auth::user();
        $items = Item::with('pemilik')
            ->whereIn('id', Wishlist::where('user_id', $me->id)->pluck('item_id'))
            ->orderByDesc('created_at')
            ->get();

        return response()->json(['items' => $items->map(fn ($i) => $i->viewUntuk($me))]);
    }

    public function toggle(Request $request)
    {
        $me = Auth::user();
        $data = $request->validate(['itemId' => ['required', 'exists:items,id']]);

        $ada = Wishlist::where('user_id', $me->id)->where('item_id', $data['itemId'])->first();
        if ($ada) {
            $ada->delete();
            $wished = false;
            $pesan = 'Dihapus dari wishlist.';
        } else {
            Wishlist::create(['user_id' => $me->id, 'item_id' => $data['itemId']]);
            $wished = true;
            $pesan = 'Ditambahkan ke wishlist.';
        }

        return response()->json(['wished' => $wished, 'message' => $pesan]);
    }
}
