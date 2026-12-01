@extends('layouts.magang', ['active' => 'home'])
@section('title','Beranda - Magang DIKP')
@section('content')
@php $u = auth()->user(); @endphp
<div class="row"><x-avatar :user="$u"/><div><div class="muted sm">Halo,</div><b style="font-size:18px">{{ $u->name }}</b></div></div>
<div class="hero col" style="gap:10px">
 <div class="sm" style="opacity:.85">{{ now()->translatedFormat('l, d F Y') }}</div>
 @if(!$ready)<div>Lokasi absensi belum diatur admin.</div>
 @elseif(!$att || (!$att->check_in_at && !in_array($att->status,['izin','sakit'])))
  <div style="font-size:20px;font-weight:700">Kamu belum absen masuk</div>
 @elseif(in_array($att->status,['izin','sakit']))<div style="font-size:20px;font-weight:700">Hari ini: {{ $att->statusLabel() }}</div>
 @else<div style="font-size:20px;font-weight:700">Masuk {{ $att->check_in_at->format('H:i') }}@if($att->check_out_at) · Pulang {{ $att->check_out_at->format('H:i') }}@endif</div>@endif
 @if($ready && !in_array($att?->status,['izin','sakit']) && !$att?->check_out_at)
  @php $type = ($att && $att->check_in_at) ? 'pulang' : 'masuk'; @endphp
  <form method="post" action="/magang/absen" enctype="multipart/form-data" id="absen" class="col">@csrf
   <input type="hidden" name="type" value="{{ $type }}"><input type="hidden" name="lat" id="lat"><input type="hidden" name="lng" id="lng"><input type="hidden" name="accuracy" id="acc">
   <input type="file" name="selfie" id="selfie" accept="image/*" capture="user" hidden>
   <div class="sm" id="gps" style="opacity:.9">Mencari lokasi...</div>
   <button type="button" class="btn" id="go" disabled style="background:#fff">Absen {{ $type }}</button>
  </form>
 @endif
</div>
@if(!$att)
<details class="card"><summary><b>Izin atau sakit hari ini</b></summary>
 <form method="post" action="/magang/izin" class="col" style="margin-top:12px">@csrf
  <select name="status"><option value="izin">Izin</option><option value="sakit">Sakit</option></select><input name="note" placeholder="Keterangan singkat" required maxlength="200"><button class="btn">Kirim</button></form></details>
@endif
<div class="row"><div class="tile"><b>{{ $count['selesai'] }}</b><span class="sm muted">Selesai</span></div><div class="tile"><b>{{ $count['dikerjakan'] }}</b><span class="sm muted">Dikerjakan</span></div><div class="tile"><b>{{ $count['review'] }}</b><span class="sm muted">Review</span></div></div>
<h2>Tugas hari ini</h2>
@forelse($tasks as $t)<a class="task" href="/magang/tugas/{{ $t->id }}"><div class="grow"><b>{{ $t->title }}</b><div class="muted sm">{{ $t->source === 'self' ? 'Tugas mandiri' : 'Dari mentor' }}@if($t->due_date) · tenggat {{ $t->due_date->format('d M') }}@endif</div></div><span class="pill {{ $t->status }}">{{ $t->statusLabel() }}</span></a>
@empty<div class="muted">Belum ada tugas.</div>@endforelse
<details class="card"><summary><b>+ Tambah tugas sendiri</b></summary>
 <form method="post" action="/magang/tugas" class="col" style="margin-top:12px">@csrf
  <input name="title" placeholder="Judul tugas" required maxlength="150"><textarea name="description" rows="2" placeholder="Deskripsi (opsional)"></textarea>
  <select name="priority"><option value="rendah">Prioritas rendah</option><option value="sedang" selected>Prioritas sedang</option><option value="tinggi">Prioritas tinggi</option></select><button class="btn p">Tambah</button></form></details>
@endsection
@push('scripts')
<script>
(() => {
 const go = document.getElementById('go'); if (!go) return;
 const f = document.getElementById('absen'), sel = document.getElementById('selfie'), gps = document.getElementById('gps');
 const need = {{ $cfg['selfie_required'] === '1' ? 'true' : 'false' }};
 navigator.geolocation.watchPosition(p => {
  lat.value = p.coords.latitude; lng.value = p.coords.longitude; acc.value = p.coords.accuracy;
  gps.textContent = 'Lokasi siap, akurasi ±' + Math.round(p.coords.accuracy) + ' m'; go.disabled = false;
 }, e => { gps.textContent = 'Lokasi tidak bisa dibaca: ' + e.message + '. Aktifkan izin lokasi.'; }, { enableHighAccuracy: true, maximumAge: 5000, timeout: 20000 });
 go.onclick = () => need ? sel.click() : f.submit();
 sel.onchange = async () => { // kecilkan foto sebelum diunggah
  const file = sel.files[0]; if (!file) return;
  const img = await createImageBitmap(file), k = Math.min(1, 900 / Math.max(img.width, img.height));
  const c = document.createElement('canvas'); c.width = img.width * k; c.height = img.height * k; c.getContext('2d').drawImage(img, 0, 0, c.width, c.height);
  c.toBlob(b => { const dt = new DataTransfer(); dt.items.add(new File([b], 'selfie.jpg', { type: 'image/jpeg' })); sel.files = dt.files; go.disabled = true; f.submit(); }, 'image/jpeg', .8);
 };
})();
</script>
@endpush
