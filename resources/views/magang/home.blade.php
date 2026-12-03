@extends('layouts.magang', ['active' => 'home'])
@section('title','Beranda - Magang DIKP')
@section('content')
@php
 $u = auth()->user();
 $izin = in_array($att?->status, ['izin','sakit']);
 $type = ($att && $att->check_in_at) ? 'pulang' : 'masuk';
 $canAbsen = $ready && !$izin && !$att?->check_out_at;
@endphp
<div class="row"><x-avatar :user="$u"/><div><div class="muted sm">Halo,</div><b style="font-size:18px">{{ $u->name }}</b></div></div>

@if($notifs->count())
<section class="card col" style="gap:var(--s2)" aria-label="Pemberitahuan">
 <div class="row between"><b>Pemberitahuan</b><form method="post" action="/magang/notif/baca" style="margin:0">@csrf<button class="btn s">Tandai dibaca</button></form></div>
 @foreach($notifs as $n)<a class="notif" href="/magang/notif/{{ $n->id }}/buka"><b>{{ $n->title }}</b><span class="muted sm">{{ \Illuminate\Support\Str::limit($n->body, 90) }}</span></a>@endforeach
</section>
@endif
<section class="callout row" id="pushask" hidden style="justify-content:space-between"><span class="sm">Aktifkan notifikasi supaya tahu kalau tugas direvisi atau selesai.</span><button type="button" class="btn p s" id="pushgo">Aktifkan</button></section>

<section class="hero col" style="gap:var(--s3)" aria-label="Absensi hari ini">
 <div class="sm" style="opacity:.9">{{ now()->translatedFormat('l, d F Y') }}</div>
 @if(!$ready)<div style="font-size:18px;font-weight:700">Lokasi absensi belum diatur admin.</div>
 @elseif($izin)<div style="font-size:20px;font-weight:700">Hari ini: {{ $att->statusLabel() }}</div>
 @elseif(!$att?->check_in_at)<div style="font-size:20px;font-weight:700">Kamu belum absen masuk</div>
 @else<div style="font-size:20px;font-weight:700">Masuk {{ $att->check_in_at->format('H:i') }}@if($att->check_out_at) · Pulang {{ $att->check_out_at->format('H:i') }}@endif</div>
  @if($att->status === 'terlambat')<div class="sm" style="opacity:.9">Tercatat terlambat</div>@endif @endif
 @if($canAbsen)
  <form method="post" action="/magang/absen" enctype="multipart/form-data" id="absen" class="col">@csrf
   <input type="hidden" name="type" value="{{ $type }}"><input type="hidden" name="lat" id="lat"><input type="hidden" name="lng" id="lng"><input type="hidden" name="accuracy" id="acc">
   <input type="file" name="selfie" id="selfie" accept="image/*" capture="user" hidden>
   <div class="gps" id="gps" role="status" aria-live="polite"><i></i><span id="gpstext">Mencari lokasi...</span><button type="button" class="btn s" id="gpsretry" hidden>Coba lagi</button></div>
   <button type="button" class="btn big" id="go" disabled>@if($cfg['selfie_required'] === '1')<x-icon name="camera" :size="22"/>@endif Absen {{ $type }}</button>
  </form>
 @endif
</section>

@if(!$att)
<details class="card"><summary><b>Tidak masuk? Kirim izin atau sakit</b></summary>
 <form method="post" action="/magang/izin" class="col" style="margin-top:var(--s3)">@csrf
  <label class="f">Jenis<select name="status"><option value="izin">Izin</option><option value="sakit">Sakit</option></select></label>
  <label class="f">Keterangan<input name="note" placeholder="Contoh: keperluan keluarga" required maxlength="200"></label><button class="btn p">Kirim</button></form></details>
@endif

<div class="row" style="flex-wrap:nowrap"><div class="tile"><b>{{ $count['selesai'] }}</b><span class="sm muted">Selesai</span></div><div class="tile"><b>{{ $count['dikerjakan'] }}</b><span class="sm muted">Dikerjakan</span></div><div class="tile"><b>{{ $count['review'] }}</b><span class="sm muted">Review</span></div></div>

<h2>Tugas hari ini</h2>
@forelse($tasks as $t)<a class="task" href="/magang/tugas/{{ $t->id }}"><div class="grow"><b>{{ $t->title }}</b><div class="muted sm">{{ $t->source === 'self' ? 'Tugas mandiri' : 'Dari mentor' }}@if($t->due_date) · tenggat {{ $t->due_date->format('d M') }}@endif</div></div><span class="pill {{ $t->status }}">{{ $t->statusLabel() }}</span></a>
@empty<div class="empty">Belum ada tugas. Tambahkan tugasmu sendiri di bawah, atau tunggu tugas dari mentor.</div>@endforelse
<details class="card"><summary><b><x-icon name="plus" :size="18"/> Tambah tugas sendiri</b></summary>
 <form method="post" action="/magang/tugas" class="col" style="margin-top:var(--s3)">@csrf
  <label class="f">Judul<input name="title" required maxlength="150"></label><label class="f">Deskripsi (opsional)<textarea name="description" rows="2"></textarea></label>
  <label class="f">Prioritas<select name="priority"><option value="rendah">Rendah</option><option value="sedang" selected>Sedang</option><option value="tinggi">Tinggi</option></select></label><button class="btn p">Tambah tugas</button></form></details>
@endsection

@push('scripts')
<script>
(() => {
 const go = document.getElementById('go'); if (!go) return;
 const f = document.getElementById('absen'), sel = document.getElementById('selfie'), box = document.getElementById('gps'), txt = document.getElementById('gpstext');
 const need = {{ $cfg['selfie_required'] === '1' ? 'true' : 'false' }};
 const O = { lat: {{ (float) ($cfg['office_lat'] ?: 0) }}, lng: {{ (float) ($cfg['office_lng'] ?: 0) }}, r: {{ (int) $cfg['radius'] }}, acc: {{ (int) $cfg['max_accuracy'] }}, name: @json($cfg['office_name']) };
 const rad = d => d * Math.PI / 180;
 const dist = (a, b, c, d) => { const x = Math.sin(rad(c - a) / 2) ** 2 + Math.cos(rad(a)) * Math.cos(rad(c)) * Math.sin(rad(d - b) / 2) ** 2; return Math.round(12742000 * Math.atan2(Math.sqrt(x), Math.sqrt(1 - x))); };
 const state = (cls, msg, ok) => { box.className = 'gps ' + cls; txt.textContent = msg; go.disabled = !ok; };
 if (!navigator.geolocation) return state('no', 'Browser tidak mendukung lokasi.', false);
 const retry = document.getElementById('gpsretry'); let wid = null;
 const ok = p => {
  retry.hidden = true;
  const c = p.coords, d = dist(c.latitude, c.longitude, O.lat, O.lng);
  document.getElementById('lat').value = c.latitude; document.getElementById('lng').value = c.longitude; document.getElementById('acc').value = c.accuracy;
  if (c.accuracy > O.acc) state('', 'Sinyal GPS belum akurat (±' + Math.round(c.accuracy) + ' m). Pindah ke tempat terbuka.', false);
  else if (d > O.r) state('no', 'Kamu ' + d + ' m dari ' + O.name + '. Batas ' + O.r + ' m, dekati lokasi.', false);
  else state('ok', 'Di dalam area ' + O.name + ' (' + d + ' m). Siap absen.', true);
 };
 const start = high => {
  if (wid !== null) navigator.geolocation.clearWatch(wid);
  wid = navigator.geolocation.watchPosition(ok, e => {
   if (e.code === 1) { retry.hidden = false; return state('no', 'Izin lokasi ditolak. Ketuk ikon gembok di sebelah alamat, izinkan Lokasi, lalu Coba lagi.', false); }
   if (e.code === 3 && high) { state('', 'GPS lambat, mencoba lewat jaringan...', false); return start(false); }
   retry.hidden = false;
   state('no', e.code === 2 ? 'Lokasi tidak tersedia. Nyalakan Lokasi/GPS di perangkat, lalu Coba lagi.' : 'Lokasi tidak bisa dibaca. Coba lagi di tempat terbuka.', false);
  }, { enableHighAccuracy: high, maximumAge: 5000, timeout: 15000 });
 };
 retry.onclick = () => { retry.hidden = true; state('', 'Mencari lokasi...', false); start(true); };
 start(true);
 go.onclick = () => need ? sel.click() : f.submit();
 sel.onchange = async () => {
  const file = sel.files[0]; if (!file) return;
  const img = await createImageBitmap(file), k = Math.min(1, 900 / Math.max(img.width, img.height));
  const c = document.createElement('canvas'); c.width = img.width * k; c.height = img.height * k; c.getContext('2d').drawImage(img, 0, 0, c.width, c.height);
  c.toBlob(b => { const dt = new DataTransfer(); dt.items.add(new File([b], 'selfie.jpg', { type: 'image/jpeg' })); sel.files = dt.files; go.disabled = true; go.textContent = 'Mengirim...'; f.submit(); }, 'image/jpeg', .8);
 };
})();
</script>
@endpush
