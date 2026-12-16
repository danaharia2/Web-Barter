<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Message;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * Pesan antarpengguna: daftar percakapan, isi percakapan, kirim pesan.
 */
class MessageController extends Controller
{
    /** GET /api/messages/threads — daftar percakapan saya. */
    public function threads()
    {
        $me = Auth::user();

        $msgs = Message::where('from_user_id', $me->id)
            ->orWhere('to_user_id', $me->id)
            ->orderBy('created_at')
            ->get();

        $threads = [];
        foreach ($msgs as $m) {
            $lawanId = $m->from_user_id === $me->id ? $m->to_user_id : $m->from_user_id;
            $threads[$lawanId] = [
                'user_id' => $lawanId,
                'terakhir' => $m->teks,
                'waktu' => $m->created_at->format('d M H:i'),
                'dari_saya' => $m->from_user_id === $me->id,
            ];
        }

        $lawanIds = array_keys($threads);
        $users = User::whereIn('id', $lawanIds)->get()->keyBy('id');

        $hasil = collect($threads)->map(fn ($t, $id) => [
            ...$t,
            'nama' => $users[$id]->name ?? 'Pengguna',
        ])->values()->sortByDesc('waktu')->values();

        return response()->json(['threads' => $hasil]);
    }

    /** GET /api/messages?with={userId} — isi percakapan dengan satu pengguna. */
    public function index(Request $request)
    {
        $me = Auth::user();
        $withId = (int) $request->query('with');
        $lawan = User::findOrFail($withId);

        $msgs = Message::where(function ($q) use ($me, $withId) {
            $q->where('from_user_id', $me->id)->where('to_user_id', $withId);
        })->orWhere(function ($q) use ($me, $withId) {
            $q->where('from_user_id', $withId)->where('to_user_id', $me->id);
        })->orderBy('created_at')->get();

        return response()->json([
            'lawan' => ['id' => $lawan->id, 'nama' => $lawan->name],
            'messages' => $msgs->map(fn ($m) => [
                'id' => $m->id,
                'teks' => $m->teks,
                'waktu' => $m->created_at->format('H:i'),
                'dari_saya' => $m->from_user_id === $me->id,
            ]),
        ]);
    }

    /** POST /api/messages — kirim pesan. body: { ke: userId, teks } */
    public function store(Request $request)
    {
        $me = Auth::user();
        $data = $request->validate([
            'ke' => ['required', 'exists:users,id'],
            'teks' => ['required', 'string', 'max:500'],
        ]);

        if ((int) $data['ke'] === $me->id) {
            return response()->json(['message' => 'Tidak bisa mengirim pesan ke diri sendiri.'], 422);
        }

        $m = Message::create([
            'from_user_id' => $me->id,
            'to_user_id' => (int) $data['ke'],
            'teks' => $data['teks'],
        ]);

        return response()->json([
            'message' => $m->teks,
            'data' => ['id' => $m->id, 'teks' => $m->teks, 'waktu' => $m->created_at->format('H:i'), 'dari_saya' => true],
        ], 201);
    }
}
