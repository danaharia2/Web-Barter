<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Item;
use App\Models\Offer;
use App\Models\Rating;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

/**
 * Penawaran barter: daftar, ajukan, dan aksi
 * (terima, tolak, batal, sengketa, nilai).
 */
class OfferController extends Controller
{
    /** GET /api/offers?arah=masuk|keluar|semua */
    public function index(Request $request)
    {
        $me = Auth::user();
        $arah = $request->query('arah', 'semua');

        $q = Offer::with(['targetItem.pemilik', 'offeredItem.pemilik', 'pengaju'])->orderByDesc('created_at');
        if ($arah === 'masuk') {
            $q->whereHas('targetItem', fn ($w) => $w->where('user_id', $me->id));
        } elseif ($arah === 'keluar') {
            $q->where('from_user_id', $me->id);
        } else {
            $q->where(function ($w) use ($me) {
                $w->where('from_user_id', $me->id)
                    ->orWhereHas('targetItem', fn ($t) => $t->where('user_id', $me->id));
            });
        }

        return response()->json([
            'offers' => $q->get()->map(fn ($o) => $o->viewUntuk($me)),
        ]);
    }

    /** POST /api/offers — ajukan penawaran barter baru. */
    public function store(Request $request)
    {
        $me = Auth::user();
        $data = $request->validate([
            'targetItemId' => ['required', 'exists:items,id'],
            'offeredItemId' => ['required', 'exists:items,id'],
            'catatan' => ['nullable', 'string', 'max:300'],
        ]);

        $target = Item::findOrFail($data['targetItemId']);
        $tawaran = Item::findOrFail($data['offeredItemId']);

        if ($target->user_id === $me->id) {
            return response()->json(['message' => 'Tidak bisa menawarkan barang milik sendiri.'], 422);
        }
        if ($tawaran->user_id !== $me->id) {
            return response()->json(['message' => 'Barang yang ditawarkan harus milik Anda.'], 422);
        }
        if ($target->status !== 'tersedia' || $tawaran->status !== 'tersedia') {
            return response()->json(['message' => 'Kedua barang harus dalam status tersedia.'], 422);
        }
        $duplikat = Offer::where('target_item_id', $target->id)
            ->where('from_user_id', $me->id)
            ->whereIn('status', ['menunggu', 'diterima'])
            ->exists();
        if ($duplikat) {
            return response()->json(['message' => 'Anda sudah memiliki penawaran aktif untuk barang ini.'], 422);
        }

        $offer = Offer::create([
            'target_item_id' => $target->id,
            'from_user_id' => $me->id,
            'offered_item_id' => $tawaran->id,
            'catatan' => $data['catatan'] ?? '',
            'status' => 'menunggu',
        ]);

        return response()->json([
            'message' => 'Penawaran berhasil dikirim.',
            'offer' => $offer->viewUntuk($me),
        ], 201);
    }

    /**
     * POST /api/offers/{offer}/aksi — aksi atas penawaran.
     * body: { aksi: terima|tolak|batal|sengketa|nilai, alasan?, bintang? }
     */
    public function aksi(Request $request, Offer $offer)
    {
        $me = Auth::user();
        $data = $request->validate([
            'aksi' => ['required', Rule::in(['terima', 'tolak', 'batal', 'sengketa', 'nilai'])],
            'alasan' => ['nullable', 'string', 'max:300'],
            'bintang' => ['nullable', 'integer', 'min:1', 'max:5'],
        ]);

        $adalahPenerima = $offer->targetItem->user_id === $me->id;
        $adalahPengaju = $offer->from_user_id === $me->id;

        switch ($data['aksi']) {
            case 'terima':
                if (! $adalahPenerima) {
                    return response()->json(['message' => 'Hanya penerima penawaran yang bisa menerimanya.'], 403);
                }
                if ($offer->status !== 'menunggu') {
                    return response()->json(['message' => 'Penawaran sudah tidak bisa diterima.'], 422);
                }
                if ($offer->targetItem->status !== 'tersedia' || $offer->offeredItem->status !== 'tersedia') {
                    return response()->json(['message' => 'Salah satu barang sudah tidak tersedia.'], 422);
                }
                $offer->update(['status' => 'diterima']);
                Item::where('id', $offer->target_item_id)->update(['status' => 'ditukar']);
                Item::where('id', $offer->offered_item_id)->update(['status' => 'ditukar']);
                $pesan = 'Penawaran diterima. Barang kini berstatus ditukar.';

                break;

            case 'tolak':
                if (! $adalahPenerima) {
                    return response()->json(['message' => 'Hanya penerima penawaran yang bisa menolaknya.'], 403);
                }
                if ($offer->status !== 'menunggu') {
                    return response()->json(['message' => 'Penawaran sudah tidak bisa ditolak.'], 422);
                }
                $offer->update(['status' => 'ditolak']);
                $pesan = 'Penawaran ditolak.';

                break;

            case 'batal':
                if (! $adalahPengaju) {
                    return response()->json(['message' => 'Hanya pengaju penawaran yang bisa membatalkan.'], 403);
                }
                if ($offer->status !== 'menunggu') {
                    return response()->json(['message' => 'Penawaran yang sudah diproses tidak bisa dibatalkan.'], 422);
                }
                $offer->update(['status' => 'dibatalkan']);
                $pesan = 'Penawaran dibatalkan.';

                break;

            case 'sengketa':
                if (! ($adalahPengaju || $adalahPenerima)) {
                    return response()->json(['message' => 'Anda bukan pihak dalam penawaran ini.'], 403);
                }
                if ($offer->dispute_by_user_id && ! $offer->dispute_selesai) {
                    return response()->json(['message' => 'Sengketa sudah pernah dibuka untuk penawaran ini.'], 422);
                }
                $offer->update([
                    'dispute_by_user_id' => $me->id,
                    'dispute_alasan' => $data['alasan'] ?? 'Sengketa penukaran.',
                    'dispute_at' => now(),
                    'dispute_selesai' => false,
                ]);
                $pesan = 'Sengketa dikirim. Admin akan menengahi.';

                break;

            case 'nilai':
                if (! ($adalahPengaju || $adalahPenerima)) {
                    return response()->json(['message' => 'Anda bukan pihak dalam penawaran ini.'], 403);
                }
                if (! in_array($offer->status, ['diterima', 'selesai'], true)) {
                    return response()->json(['message' => 'Penilaian hanya untuk penukaran yang diterima.'], 422);
                }
                if ($offer->ratings()->where('penilai_id', $me->id)->exists()) {
                    return response()->json(['message' => 'Anda sudah menilai mitra barter ini.'], 422);
                }
                Rating::create([
                    'offer_id' => $offer->id,
                    'user_id' => $adalahPengaju ? $offer->targetItem->user_id : $offer->from_user_id,
                    'penilai_id' => $me->id,
                    'bintang' => $data['bintang'] ?? 5,
                ]);
                // Jika kedua pihak sudah menilai, penukaran ditandai selesai
                if ($offer->ratings()->count() >= 2) {
                    $offer->update(['status' => 'selesai']);
                }
                $pesan = 'Terima kasih, penilaian Anda tersimpan.';

                break;
        }

        return response()->json(['message' => $pesan, 'offer' => $offer->fresh()->viewUntuk($me)]);
    }
}
