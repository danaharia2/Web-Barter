<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('judul', 'BarterBekas') — Barter Barang Bekas Sidoarjo</title>
    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>⇄</text></svg>">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <nav class="topnav">
        <div class="topnav-inner">
            <a href="/" class="logo">
                <span class="logo-badge">⇄</span>
                <span>BarterBekas<small>Barter Barang Bekas Sidoarjo</small></span>
            </a>
            @auth
                <div class="tlinks">
                    <a href="/" class="tlink{{ request()->is('/') ? ' on' : '' }}">Beranda</a>
                    <a href="/peta" class="tlink{{ request()->is('peta') ? ' on' : '' }}">Peta</a>
                    <a href="/unggah" class="tlink{{ request()->is('unggah') ? ' on' : '' }}">Unggah</a>
                    <a href="/penawaran" class="tlink{{ request()->is('penawaran') ? ' on' : '' }}">Penawaran</a>
                    <a href="/wishlist" class="tlink{{ request()->is('wishlist') ? ' on' : '' }}">Wishlist</a>
                    <a href="/pesan" class="tlink{{ request()->is('pesan') ? ' on' : '' }}">Pesan</a>
                    <a href="/riwayat" class="tlink{{ request()->is('riwayat') ? ' on' : '' }}">Riwayat</a>
                    <a href="/profil" class="tlink{{ request()->is('profil') ? ' on' : '' }}">Profil</a>
                    @if (auth()->user()->isAdmin())
                        <a href="/admin" class="tlink{{ request()->is('admin') ? ' on' : '' }}">Verifikasi Admin</a>
                    @endif
                </div>
            @endauth
            <form class="nav-search" action="/" method="get">
                <input type="text" name="q" placeholder="Cari barang bekas…" value="{{ request()->get('q') }}" aria-label="Cari barang">
            </form>
            @auth
                <a href="/penawaran" class="icirc" title="Notifikasi penawaran" id="bell">🔔<span class="dot" id="bell-dot" hidden>0</span></a>
                <a href="/profil"><span class="av{{ auth()->user()->isAdmin() ? ' av-admin' : '' }}" title="{{ auth()->user()->name }}">{{ mb_substr(auth()->user()->name, 0, 1) }}</span></a>
                <form action="{{ route('keluar') }}" method="POST">
                    @csrf
                    <button class="btn btn-outline btn-sm" title="{{ auth()->user()->email }}">Keluar</button>
                </form>
            @else
                <a href="/masuk" class="btn btn-primary btn-sm">Masuk</a>
            @endauth
        </div>
    </nav>

    <main class="container" style="min-height: calc(100vh - 60px);">
        @yield('konten')
    </main>

    <footer class="foot">
        BarterBekas — Website Barter Barang Bekas Berbasis Location-Based Service ·
        Wilayah layanan: Kabupaten Sidoarjo · Rekomendasi: Content-Based Filtering (TF-IDF, Cosine Similarity)
    </footer>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
    <script src="{{ asset('js/app.js') }}"></script>
    @stack('skrip')
</body>
</html>
