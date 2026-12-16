<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Item;
use App\Models\Wishlist;
use App\Services\Recommender;
use App\Support\Geo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * Endpoint JSON untuk halaman beranda, peta, detail barang, dan unggah.
 */
class ItemController extends Controller
{
    /** GET /api/items — daftar barang (filter pencarian, kategori, radius Haversine). */
    public function index(Request $request)
    {
        $me = Auth::user();
        $q = Item::with('pemilik')->orderByDesc('created_at');

        if ($request->boolean('mine')) {
            $q->where('user_id', $me->id);
        } else {
            $q->where('status', 'tersedia');
        }

        if ($s = trim((string) $request->query('q'))) {
            $q->where(function ($w) use ($s) {
                $w->where('judul', 'like', "%{$s}%")
                    ->orWhere('deskripsi', 'like', "%{$s}%")
                    ->orWhere('kategori', 'like', "%{$s}%");
            });
        }

        if ($kat = $request->query('kategori')) {
            $q->where('kategori', $kat);
        }

        $items = $q->get();

        // Filter radius jarak dengan Location-Based Service (Haversine)
        if (! $request->boolean('mine') && $me && ($maxKm = $request->query('maxKm')) !== null && $maxKm !== '') {
            $items = $items->filter(fn ($i) => Geo::haversineKm($me->lat, $me->lng, $i->lat, $i->lng) <= (float) $maxKm)->values();
        }

        return response()->json([
            'items' => $items->map(fn ($i) => $i->viewUntuk($me)),
        ]);
    }

    /** GET /api/items/{item} — detail barang + barang serupa (TF-IDF). */
    public function show(Request $request, Item $item)
    {
        $me = Auth::user();
        $pool = Item::with('pemilik')->where('status', 'tersedia')->orderByDesc('created_at')->get();

        $serupa = collect(Recommender::rekomendasiSerupa($item, $pool))
            ->map(fn ($s) => ['item' => $s['item']->viewUntuk($me), 'skor' => round($s['skor'], 4)]);

        return response()->json([
            'item' => $item->viewUntuk($me),
            'serupa' => $serupa,
        ]);
    }

    /** POST /api/items — unggah barang baru; status awal "pending" menunggu verifikasi admin. */
    public function store(Request $request)
    {
        $me = Auth::user();
        $data = $request->validate([
            'judul' => ['required', 'string', 'max:120'],
            'deskripsi' => ['required', 'string', 'max:1000'],
            'kategori' => ['required', 'string', 'max:30'],
            'kondisi' => ['required', 'in:Baik,Cukup,Kurang'],
            'lat' => ['required', 'numeric', 'between:-90,90'],
            'lng' => ['required', 'numeric', 'between:-180,180'],
        ], [
            'required' => ':attribute wajib diisi.',
        ]);

        $item = Item::create([
            ...$data,
            'user_id' => $me->id,
            'status' => 'pending',
        ]);

        return response()->json([
            'message' => 'Barang berhasil diunggah dan sedang menunggu verifikasi admin.',
            'item' => $item->viewUntuk($me),
        ], 201);
    }
}
