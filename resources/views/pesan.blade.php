@extends('layouts.app')

@section('judul', 'Pesan')

@section('konten')
<div class="page-head" style="margin-top:24px">
    <div>
        <h1 class="page-title">Pesan</h1>
        <p class="page-sub">Komunikasi langsung dengan pemilik barang sebelum penukaran.</p>
    </div>
</div>

<div class="chat-layout">
    <div class="chat-list" id="daftar-thread"></div>
    <div class="chat-box">
        <div class="chat-head" id="chat-head">Pilih percakapan…</div>
        <div class="chat-msgs" id="chat-msgs"></div>
        <form class="chat-input" id="form-chat">
            <input type="text" id="chat-teks" placeholder="Tulis pesan…" autocomplete="off" @if(!request()->get('with')) disabled @endif>
            <button class="btn btn-primary" type="submit" @if(!request()->get('with')) disabled @endif>Kirim</button>
        </form>
    </div>
</div>
@endsection

@push('skrip')
<script>
(function () {
  const withAwal = {{ $with ? (int) $with : 'null' }};
  let lawanSaatIni = withAwal;
  let timer = null;

  async function muatThreads() {
    const d = await api("/api/messages/threads");
    const wadah = document.getElementById("daftar-thread");
    wadah.innerHTML = "";
    if (d.threads.length === 0) {
      wadah.innerHTML = '<div style="padding:20px" class="muted">Belum ada percakapan. Buka detail barang lalu tekan "Kirim Pesan".</div>';
      return;
    }
    d.threads.forEach((t) => {
      const el = document.createElement("div");
      el.className = "chat-thread-item" + (t.user_id === lawanSaatIni ? " on" : "");
      el.innerHTML = `
        <div class="name">${t.nama}</div>
        <div class="last">${t.dari_saya ? "Anda: " : ""}${t.terakhir}</div>
        <div class="item-meta">${t.waktu}</div>`;
      el.addEventListener("click", () => bukaChat(t.user_id, t.nama));
      wadah.appendChild(el);
    });
  }

  async function muatPesan() {
    if (!lawanSaatIni) return;
    const d = await api(`/api/messages?with=${lawanSaatIni}`);
    const wadah = document.getElementById("chat-msgs");
    wadah.innerHTML = "";
    d.messages.forEach((m) => {
      const b = document.createElement("div");
      b.className = "bubble " + (m.dari_saya ? "me" : "them");
      b.innerHTML = `${m.teks}<div style="font-size:10px;opacity:.75;text-align:right">${m.waktu}</div>`;
      wadah.appendChild(b);
    });
    wadah.scrollTop = wadah.scrollHeight;
  }

  async function bukaChat(userId, nama) {
    lawanSaatIni = userId;
    document.getElementById("chat-head").textContent = nama;
    document.getElementById("chat-teks").disabled = false;
    document.querySelector("#form-chat button").disabled = false;
    document.querySelectorAll(".chat-thread-item").forEach((el) => el.classList.remove("on"));
    await muatPesan();
    muatThreads();
    clearInterval(timer);
    timer = setInterval(muatPesan, 4000); // pembaruan otomatis tiap 4 detik
  }

  document.getElementById("form-chat").addEventListener("submit", async (ev) => {
    ev.preventDefault();
    const input = document.getElementById("chat-teks");
    if (!input.value.trim() || !lawanSaatIni) return;
    try {
      await api("/api/messages", {
        method: "POST",
        body: JSON.stringify({ ke: lawanSaatIni, teks: input.value.trim() }),
      });
      input.value = "";
      await muatPesan();
      muatThreads();
    } catch (e) { alert(e.message); }
  });

  muatThreads();
  if (withAwal) {
    api(`/api/messages?with=${withAwal}`).then((d) => bukaChat(withAwal, d.lawan.nama));
  }
})();
</script>
@endpush
