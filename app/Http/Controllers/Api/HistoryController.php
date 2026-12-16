<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Offer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * GET /api/history — riwayat penukaran:
 * penawaran berstatus selesai, atau diterima yang sengketanya sudah diselesaikan.
 */
class HistoryController extends Controller
{
    public function index(Request $request)
    {
        $me = Auth::user();

        $offers = Offer::with(['targetItem.pemilik', 'offeredItem.pemilik', 'pengaju', 'ratings'])
            ->where(function ($w) use ($me) {
                // penukaran selesai milik saya
                $w->where('status', 'selesai')
                    ->where(function ($p) use ($me) {
                        $p->where('from_user_id', $me->id)
                            ->orWhereHas('targetItem', fn ($t) => $t->where('user_id', $me->id));
                    });
            })
            ->orWhere(function ($w) use ($me) {
                // atau diterima yang sengketanya sudah diselesaikan admin
                $w->where('status', 'diterima')->where('dispute_selesai', true)
                    ->where(function ($p) use ($me) {
                        $p->where('from_user_id', $me->id)
                            ->orWhereHas('targetItem', fn ($t) => $t->where('user_id', $me->id));
                    });
            })
            ->orderByDesc('updated_at')
            ->get();

        return response()->json(['history' => $offers->map(fn ($o) => $o->viewUntuk($me))]);
    }
}
