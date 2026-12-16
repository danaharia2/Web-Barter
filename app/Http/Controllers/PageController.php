<?php

namespace App\Http\Controllers;

use App\Models\Item;
use Illuminate\Http\Request;

/**
 * Controller halaman (Blade). Data halaman diambil oleh JavaScript
 * dari endpoint /api/* — sesuai batasan masalah: PHP Laravel + JavaScript.
 */
class PageController extends Controller
{
    public function beranda()
    {
        return view('beranda');
    }

    public function peta()
    {
        return view('peta');
    }

    public function barang(Request $request, Item $item)
    {
        return view('barang', ['itemId' => $item->id]);
    }

    public function unggah()
    {
        return view('unggah');
    }

    public function penawaran()
    {
        return view('penawaran');
    }

    public function wishlist()
    {
        return view('wishlist');
    }

    public function pesan(Request $request)
    {
        return view('pesan', ['with' => $request->query('with')]);
    }

    public function riwayat()
    {
        return view('riwayat');
    }

    public function profil()
    {
        return view('profil');
    }

    public function admin()
    {
        return view('admin');
    }
}
