@extends('layouts.panel', ['active' => 'pengaturan'])
@section('title','Pengaturan - Magang DIKP')
@section('content')
<form method="post" action="/panel/pengaturan" class="col" style="gap:20px">@csrf
<div class="row between"><div><h1>Pengaturan</h1><div class="muted">Lokasi dan jam absensi</div></div><button class="btn p">Simpan perubahan</button></div>
<div class="grid g2" style="align-items:start">
 <div class="card col"><h2>Lokasi absensi</h2>
  <label class="f">Nama titik<input name="office_name" value="{{ old('office_name', $cfg['office_name']) }}" required></label>
  <div class="row"><label class="f grow">Latitude<input name="office_lat" inputmode="decimal" value="{{ old('office_lat', $cfg['office_lat']) }}" placeholder="Belum diisi" id="lat"></label><label class="f grow">Longitude<input name="office_lng" inputmode="decimal" value="{{ old('office_lng', $cfg['office_lng']) }}" placeholder="Belum diisi" id="lng"></label></div>
  <button type="button" class="btn" onclick="navigator.geolocation.getCurrentPosition(p=>{lat.value=p.coords.latitude.toFixed(7);lng.value=p.coords.longitude.toFixed(7)},e=>alert('Lokasi tidak bisa dibaca: '+e.message),{enableHighAccuracy:true})">Pakai lokasi saya sekarang</button>
  <div class="row"><label class="f grow">Radius (meter)<input name="radius" value="{{ old('radius', $cfg['radius']) }}" required></label><label class="f grow">Akurasi GPS maks. (meter)<input name="max_accuracy" value="{{ old('max_accuracy', $cfg['max_accuracy']) }}" required></label></div>
  <label class="row"><input type="checkbox" name="selfie_required" value="1" @checked($cfg['selfie_required']==='1')> Swafoto wajib saat absen</label></div>
 <div class="card col"><h2>Jam kerja</h2>
  <div class="row"><label class="f grow">Jam masuk<input type="time" name="work_start" value="{{ old('work_start', $cfg['work_start']) }}"></label><label class="f grow">Batas terlambat<input type="time" name="late_after" value="{{ old('late_after', $cfg['late_after']) }}"></label><label class="f grow">Pulang paling awal<input type="time" name="earliest_out" value="{{ old('earliest_out', $cfg['earliest_out']) }}"></label></div>
  <div class="f" style="font-size:13px;font-weight:600;color:#3D4366">Hari kerja<div class="chips" style="margin-top:6px">@foreach([1=>'Sen',2=>'Sel',3=>'Rab',4=>'Kam',5=>'Jum',6=>'Sab',7=>'Min'] as $n=>$l)<label class="chip row" style="gap:6px"><input type="checkbox" name="work_days[]" value="{{ $n }}" @checked(in_array($n,$days))> {{ $l }}</label>@endforeach</div></div>
  <div class="muted sm">Yang tidak absen di hari kerja ditandai alpa otomatis tiap malam (perlu cron, lihat README).</div></div>
</div>
<div class="card col"><h2>Akun dan pembimbing</h2><a href="/panel/akun">Kelola akun pengguna, pembagian mentor (maks. 2 per anak magang), dan periode magang →</a></div>
</form>
@endsection
