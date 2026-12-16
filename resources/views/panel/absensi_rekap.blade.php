@extends('layouts.panel', ['active' => 'absensi'])
@section('title','Rekap kehadiran - Magang DIKP')
@section('content')
@php $b = $ref->format('Y-m'); @endphp
<div class="row between"><div><h1>Rekap kehadiran</h1><div class="muted">Berapa kali masuk, izin, dan libur selama {{ $ref->translatedFormat('F Y') }}</div></div>
 <form class="row" method="get"><input type="month" name="bulan" value="{{ $b }}" onchange="this.form.submit()" style="width:auto">
 <a class="btn" href="/panel/absensi/rekap.csv?bulan={{ $b }}"><x-icon name="download" :size="18"/>Ekspor Excel</a><a class="btn" href="/panel/absensi">← Absensi</a></form></div>
<div class="row sm muted" style="gap:14px;flex-wrap:wrap">
 <span class="row" style="gap:6px"><i class="cd h"></i>Hadir</span><span class="row" style="gap:6px"><i class="cd t"></i>Terlambat</span><span class="row" style="gap:6px"><i class="cd z"></i>Izin</span><span class="row" style="gap:6px"><i class="cd s"></i>Sakit</span><span class="row" style="gap:6px"><i class="cd a"></i>Alpa</span><span class="row" style="gap:6px"><i class="cd l"></i>Libur</span><span class="row" style="gap:6px"><i class="cd n"></i>Belum tercatat</span></div>
@forelse($rows as $x)@php $s = $x['s']; @endphp
<div class="card col rkp"><div class="row between"><div class="row"><x-avatar :user="$x['u']"/><div><b>{{ $x['u']->name }}</b><div class="muted sm">{{ $s['kerja'] }} hari kerja sampai hari ini</div></div></div>
  <div class="pill {{ ($s['persen'] ?? 100) >= 80 ? 'hadir' : (($s['persen'] ?? 100) >= 60 ? 'terlambat' : 'alpa') }}">{{ $s['persen'] === null ? '-' : $s['persen'].'%' }} hadir</div></div>
 <div class="grid g4 rkn">
  <div><b>{{ $s['masuk'] }}</b><span class="muted sm">Masuk</span></div><div><b>{{ $s['izin'] + $s['sakit'] }}</b><span class="muted sm">Izin{{ $s['sakit'] ? ' ('.$s['sakit'].' sakit)' : '' }}</span></div>
  <div><b>{{ $s['libur'] }}</b><span class="muted sm">Libur</span></div><div><b>{{ $s['alpa'] + $s['kosong'] }}</b><span class="muted sm">Alpa / belum tercatat</span></div></div>
 <div class="cal">@foreach($x['days'] as $d)<i class="cd {{ $d['c'] }}" title="{{ $d['l'] }}">{{ $d['d'] }}</i>@endforeach</div>
 @if($s['terlambat'])<div class="muted sm">{{ $s['terlambat'] }} dari {{ $s['masuk'] }} hari masuk terlambat.</div>@endif</div>
@empty<div class="card muted">Belum ada anak magang.</div>@endforelse
@endsection
