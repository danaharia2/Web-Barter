@extends('layouts.app')

@section('judul', 'Masuk / Daftar')

@section('konten')
<div style="max-width:440px;margin:40px auto">
    <div class="tabs" style="justify-content:center">
        <button class="tab on" id="tab-masuk">Masuk</button>
        <button class="tab" id="tab-daftar">Daftar Baru</button>
    </div>

    {{-- Form Masuk --}}
    <div class="card" id="panel-masuk">
        <h2 style="margin-top:0">Masuk ke BarterBekas</h2>
        <form method="POST" action="{{ route('masuk') }}">
            @csrf
            <label class="fld">Email
                <input type="email" name="email" value="{{ old('email') }}" required placeholder="nama@email.com">
            </label>
            <label class="fld">Kata Sandi
                <input type="password" name="password" required placeholder="••••••">
            </label>
            @if ($errors->any())
                <div class="alert alert-err">{{ $errors->first() }}</div>
            @endif
            <button class="btn btn-primary btn-lg" style="width:100%;justify-content:center">Masuk</button>
        </form>
        <div class="mt muted">
            Akun demo: <code>dana@barter.id / 123456</code> · Admin: <code>admin@barter.id / admin123</code>
        </div>
    </div>

    {{-- Form Daftar --}}
    <div class="card" id="panel-daftar" hidden>
        <h2 style="margin-top:0">Daftar Akun Baru</h2>
        <form method="POST" action="{{ route('daftar') }}">
            @csrf
            <label class="fld">Nama Lengkap
                <input type="text" name="name" value="{{ old('name') }}" required maxlength="100">
            </label>
            <label class="fld">Email
                <input type="email" name="email" value="{{ old('email') }}" required>
            </label>
            <label class="fld">Kata Sandi
                <input type="password" name="password" required minlength="6">
                <span class="hint">Minimal 6 karakter.</span>
            </label>
            <label class="fld">Alamat / Kelurahan <span class="hint">(wilayah Sidoarjo)</span>
                <input type="text" name="alamat" value="{{ old('alamat', 'Sidoarjo Kota, Sidoarjo') }}" maxlength="150">
            </label>
            @if ($errors->any())
                <div class="alert alert-err">{{ $errors->first() }}</div>
            @endif
            <button class="btn btn-primary btn-lg" style="width:100%;justify-content:center">Daftar &amp; Masuk</button>
        </form>
        <p class="muted mt">Akun baru otomatis berlokasi di pusat Sidoarjo. Anda bisa menyesuaikan titik lokasi dari halaman profil.</p>
    </div>
</div>
@endsection

@push('skrip')
<script>
(function () {
  const tabMasuk = document.getElementById("tab-masuk");
  const tabDaftar = document.getElementById("tab-daftar");
  const panelMasuk = document.getElementById("panel-masuk");
  const panelDaftar = document.getElementById("panel-daftar");

  function pilih(masuk) {
    tabMasuk.classList.toggle("on", masuk);
    tabDaftar.classList.toggle("on", !masuk);
    panelMasuk.hidden = !masuk;
    panelDaftar.hidden = masuk;
  }
  tabMasuk.addEventListener("click", () => pilih(true));
  tabDaftar.addEventListener("click", () => pilih(false));
})();
</script>
@endpush
