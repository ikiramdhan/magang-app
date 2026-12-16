@extends('layouts.panel', ['active' => 'absensi'])
@section('title','Absensi - Magang DIKP')
@section('content')
<div class="row between"><div><h1>Absensi</h1><div class="muted">Kehadiran anak magang dengan lokasi dan swafoto</div></div>
 <form class="row" method="get"><input type="date" name="tanggal" value="{{ $date->toDateString() }}" onchange="this.form.submit()" style="width:auto">
 <a class="btn" href="/panel/absensi.csv?tanggal={{ $date->toDateString() }}"><x-icon name="download" :size="18"/>Ekspor Excel</a><a class="btn p" href="/panel/absensi/rekap">Rekap bulanan</a><a class="btn" href="/panel/absensi/riwayat">Isi riwayat</a></form></div>
@unless($ready)<div class="flash bad">Titik absensi belum diatur. Admin perlu mengisi koordinat di <a href="/panel/pengaturan"><u>Pengaturan</u></a>.</div>@endunless
<div class="grid g2" style="align-items:start">
 <div class="card"><div class="scroll"><table><thead><tr><th>Nama</th><th>Masuk</th><th>Pulang</th><th>Status</th><th>Jarak</th><th>Swafoto</th></tr></thead><tbody>
 @foreach($rows as $r)@php $a = $r['a']; @endphp
  <tr><td><div class="row"><x-avatar :user="$r['u']"/><b>{{ $r['u']->name }}</b></div></td>
   <td>{{ $a?->check_in_at?->format('H:i') ?? '-' }}</td><td>{{ $a?->check_out_at?->format('H:i') ?? '-' }}</td>
   <td>@if($a)<span class="pill {{ $a->status }}">{{ $a->statusLabel() }}</span>@else<span class="pill">Belum absen</span>@endif</td>
   <td>{{ $a?->in_distance !== null ? $a->in_distance.' m' : '-' }}</td>
   <td>@if($a?->in_selfie)<a class="btn s" data-lb href="/berkas/selfie/{{ $a->id }}/masuk">Lihat</a>@else - @endif</td></tr>
 @endforeach</tbody></table></div></div>
 <div class="card col"><h2>Area absensi {{ $cfg['office_name'] }}</h2>
  <div class="row between"><span class="muted">Titik</span><b>{{ $ready ? $cfg['office_lat'].', '.$cfg['office_lng'] : 'Belum diisi' }}</b></div>
  <div class="row between"><span class="muted">Radius</span><b>{{ $cfg['radius'] }} m</b></div>
  <div class="row between"><span class="muted">Akurasi GPS maksimal</span><b>{{ $cfg['max_accuracy'] }} m</b></div>
  <div class="row between"><span class="muted">Swafoto</span><b>{{ $cfg['selfie_required'] === '1' ? 'Wajib' : 'Opsional' }}</b></div>
  @if(auth()->user()->isAdmin())<a class="btn" href="/panel/pengaturan">Ubah di Pengaturan</a>@endif
 </div>
</div>
@endsection
