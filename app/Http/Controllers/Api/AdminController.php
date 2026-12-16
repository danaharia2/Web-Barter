<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Item;
use App\Models\Offer;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

/**
 * Endpoint JSON khusus admin (middleware "admin"):
 * verifikasi barang unggahan dan penanganan sengketa.
 */
class AdminController extends Controller
{
    /** GET /api/admin/ringkasan — statistik dashboard admin. */
    public function ringkasan()
    {
        return response()->json([
            'menunggu' => Item::where('status', 'pending')->count(),
            'tersedia' => Item::where('status', 'tersedia')->count(),
            'sengketa_aktif' => Offer::whereNotNull('dispute_by_user_id')->where('dispute_selesai', false)->count(),
            'pengguna' => User::where('role', 'user')->count(),
        ]);
    }

    /** GET /api/admin/items?status=pending — daftar barang sesuai status. */
    public function items(Request $request)
    {
        $status = $request->query('status', 'pending');
        $items = Item::with('pemilik')
            ->when($status !== 'semua', fn ($q) => $q->where('status', $status))
            ->orderByDesc('created_at')
            ->get();

        return response()->json(['items' => $items->map(fn ($i) => $i->viewUntuk(Auth::user()))]);
    }

    /** POST /api/admin/items/{item}/verifikasi — terima / tolak barang. body: { keputusan, alasan? } */
    public function verifikasi(Request $request, Item $item)
    {
        $data = $request->validate([
            'keputusan' => ['required', Rule::in(['terima', 'tolak'])],
            'alasan' => ['nullable', 'string', 'max:300'],
        ]);

        if ($item->status !== 'pending') {
            return response()->json(['message' => 'Barang ini sudah diverifikasi sebelumnya.'], 422);
        }

        if ($data['keputusan'] === 'terima') {
            $item->update(['status' => 'tersedia', 'alasan_tolak' => null]);
            $pesan = 'Barang disetujui dan kini tersedia di beranda serta peta.';
        } else {
            $alasan = trim((string) ($data['alasan'] ?? ''));
            if ($alasan === '') {
                return response()->json(['message' => 'Alasan penolakan wajib diisi untuk mencegah barang terlarang lolos.'], 422);
            }
            $item->update(['status' => 'ditolak', 'alasan_tolak' => $alasan]);
            $pesan = 'Barang ditolak dengan alasan yang dicatat.';
        }

        return response()->json(['message' => $pesan, 'item' => $item->fresh()->viewUntuk(Auth::user())]);
    }

    /** GET /api/admin/sengketa — daftar sengketa (aktif & selesai). */
    public function sengketa()
    {
        $offers = Offer::with(['targetItem.pemilik', 'offeredItem.pemilik', 'pengaju', 'sengketaOleh'])
            ->whereNotNull('dispute_by_user_id')
            ->orderByDesc('dispute_at')
            ->get();

        return response()->json(['sengketa' => $offers->map(fn ($o) => $o->viewUntuk(Auth::user()))]);
    }

    /** POST /api/admin/sengketa/{offer}/selesaikan — body: { penyelesaian, batalkan? } */
    public function selesaikan(Request $request, Offer $offer)
    {
        $data = $request->validate([
            'penyelesaian' => ['required', 'string', 'max:400'],
            'batalkan' => ['nullable', 'boolean'],
        ]);

        if (! $offer->dispute_by_user_id) {
            return response()->json(['message' => 'Penawaran ini tidak memiliki sengketa.'], 422);
        }

        $offer->update([
            'dispute_selesai' => true,
            'penyelesaian' => $data['penyelesaian'],
        ]);

        // Jika admin membatalkan penukaran, kedua barang dikembalikan ke tersedia.
        if ($request->boolean('batalkan')) {
            $offer->update(['status' => 'dibatalkan']);
            Item::where('id', $offer->target_item_id)->where('status', 'ditukar')->update(['status' => 'tersedia']);
            Item::where('id', $offer->offered_item_id)->where('status', 'ditukar')->update(['status' => 'tersedia']);
        }

        return response()->json([
            'message' => $request->boolean('batalkan')
                ? 'Sengketa selesai; penukaran dibatalkan dan barang kembali tersedia.'
                : 'Sengketa ditandai selesai.',
            'sengketa' => $offer->fresh()->viewUntuk(Auth::user()),
        ]);
    }
}
