@extends('layouts.panel', ['active' => 'absensi'])
@section('title','Nilai magang - Magang DIKP')
@section('content')
@php $B = \App\Support\Nilai::BOBOT; $N = \App\Support\Nilai::NAMA; $K = \App\Support\Nilai::KET; $C = \App\Support\Nilai::KOLOM; @endphp
<div class="row between"><div><h1>Nilai magang</h1><div class="muted">Skor 1 sampai 100 dari awal magang sampai hari ini</div></div><a class="btn" href="/panel/absensi/rekap">← Rekap kehadiran</a></div>
@foreach($rows as $x)@php $n = $x['n']; $i = $n['info']; $u = $x['u']; @endphp
<form method="post" action="/panel/nilai/{{ $u->id }}" class="card col rkp">@csrf
 <div class="row between"><div class="row"><x-avatar :user="$u"/><div><b>{{ $u->name }}</b><div class="muted sm">{{ $i['dari']->translatedFormat('d M Y') }} - {{ $i['sampai']->translatedFormat('d M Y') }}</div></div></div>
  <div class="nscore {{ ($n['total'] ?? 0) >= 70 ? 'ok' : (($n['total'] ?? 0) >= 55 ? 'mid' : 'low') }}"><b>{{ $n['total'] ?? '-' }}</b><span>{{ $n['huruf'] }}</span></div></div>
 <div class="col" style="gap:12px">@foreach($B as $k => $w)@php $v = $n['bagian'][$k]; $pv = $v === null ? null : (int) round($v * 100); @endphp
  <div class="nrow"><div class="row between" style="flex-wrap:nowrap;gap:12px"><div><b>{{ $N[$k] }}</b> <span class="muted sm">bobot {{ $w }}%</span>
   <div class="muted sm">{{ isset($C[$k]) && $n['sumber'][$k] === 'mentor' ? 'Diisi mentor' : $K[$k] }}</div></div>
   @if(isset($C[$k]))<input type="number" name="{{ $C[$k] }}" min="1" max="100" value="{{ $u->{$C[$k]} }}" placeholder="{{ $pv ?? '-' }}" class="nin" aria-label="Nilai {{ $N[$k] }}">
   @else<b class="nval">{{ $pv ?? '-' }}</b>@endif</div>
  <div class="bar"><i style="width:{{ $pv ?? 0 }}%"></i></div></div>@endforeach</div>
 <div class="row between" style="gap:10px"><div class="muted sm">Masuk {{ $i['masuk'] }} dari {{ $i['kerja'] }} hari kerja ({{ $i['telat'] }} terlambat) · Tugas selesai {{ $i['selesai'] }} dari {{ $i['tugas'] }}</div><button class="btn s p">Simpan nilai</button></div>
</form>
@endforeach
<div class="card col"><h2>Cara menghitung</h2><div class="muted sm">Empat aspek, masing-masing 25%. Kedisiplinan dan Kehadiran dihitung otomatis dari absensi dan tugas. Keterampilan dan Keahlian diisi mentor (1–100). Kalau dikosongkan, dipakai nilai otomatis: Keterampilan dari tugas yang selesai, Keahlian dari tugas yang diterima tanpa revisi. Huruf: A mulai 85, B mulai 70, C mulai 55, D di bawah 55.</div></div>
@endsection
