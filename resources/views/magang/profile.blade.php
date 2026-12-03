@extends('layouts.magang', ['active' => 'profil'])
@section('title','Profil - Magang DIKP')
@section('content')
<div class="card col" style="align-items:center;text-align:center"><x-avatar :user="$u" size="lg"/><h2>{{ $u->name }}</h2><span class="pill hadir">Magang aktif</span>
 <form method="post" action="/magang/profil/foto" enctype="multipart/form-data" class="row" style="justify-content:center">@csrf<input type="file" name="photo" accept="image/*" id="ph" hidden onchange="this.form.submit()"><button type="button" class="btn s" onclick="ph.click()">Ganti foto</button></form>
 @if($u->avatar)<form method="post" action="/magang/profil/foto">@csrf @method('DELETE')<button class="btn s r">Hapus foto</button></form>@endif</div>
<div class="card col sm" style="gap:10px">
 <div class="row between"><span class="muted">Email</span><b>{{ $u->email }}</b></div><div class="row between"><span class="muted">Nomor HP</span><b>{{ $u->phone ?: '-' }}</b></div>
 <div class="row between"><span class="muted">Asal sekolah/kampus</span><b>{{ $u->school ?: '-' }}</b></div>
 <div class="row between"><span class="muted">Mulai</span><b>{{ $u->start_date?->translatedFormat('d F Y') ?? '-' }}</b></div><div class="row between"><span class="muted">Selesai</span><b>{{ $u->end_date?->translatedFormat('d F Y') ?? '-' }}</b></div>
 @if($p)<div><div class="bar"><i style="width:{{ round($p['day']/$p['total']*100) }}%"></i></div><div class="muted">Hari ke-{{ $p['day'] }} dari {{ $p['total'] }}, sisa {{ $p['left'] }} hari</div></div>@endif
 <div class="row between"><span class="muted">Mentor</span><b>{{ $u->mentors->pluck('name')->implode(', ') ?: '-' }}</b></div></div>
<details class="card"><summary><b>Ganti password</b></summary>
 <form method="post" action="/magang/profil/password" class="col" style="margin-top:var(--s3)">@csrf
  <label class="f">Password lama<input type="password" name="current_password" autocomplete="current-password" required></label>
  <label class="f">Password baru (min. 8 karakter)<input type="password" name="password" minlength="8" autocomplete="new-password" required></label>
  <label class="f">Ulangi password baru<input type="password" name="password_confirmation" autocomplete="new-password" required></label>
  <button class="btn p">Simpan password</button></form></details>
<button type="button" class="btn big" id="pushbtn" hidden><x-icon name="review" :size="18"/><span>Aktifkan notifikasi</span></button>
<button type="button" class="btn big" data-install hidden><x-icon name="download" :size="18"/>Pasang aplikasi</button>
<form method="post" action="/keluar">@csrf<button class="btn r big">Keluar</button></form>
@endsection
