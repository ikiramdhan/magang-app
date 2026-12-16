@extends('layouts.panel', ['active' => 'absensi'])
@section('title','Nilai magang - Magang DIKP')
@section('content')
@php $B = \App\Support\Nilai::BOBOT; $N = \App\Support\Nilai::NAMA; @endphp
<div class="row between"><div><h1>Nilai magang</h1><div class="muted">Skor 1 sampai 100 dari awal magang sampai hari ini</div></div><a class="btn" href="/panel/absensi/rekap">← Rekap kehadiran</a></div>
@foreach($rows as $x)@php $n = $x['n']; $i = $n['info']; @endphp
<div class="card col rkp"><div class="row between"><div class="row"><x-avatar :user="$x['u']"/><div><b>{{ $x['u']->name }}</b><div class="muted sm">{{ $i['dari']->translatedFormat('d M Y') }} - {{ $i['sampai']->translatedFormat('d M Y') }}</div></div></div>
 <div class="row"><div class="nscore {{ ($n['total'] ?? 0) >= 70 ? 'ok' : (($n['total'] ?? 0) >= 55 ? 'mid' : 'low') }}"><b>{{ $n['total'] ?? '-' }}</b><span>{{ $n['huruf'] }}</span></div></div></div>
 <div class="col" style="gap:10px">@foreach($B as $k => $w)@php $v = $n['bagian'][$k]; @endphp
  <div class="nrow"><div class="row between"><span>{{ $N[$k] }} <span class="muted sm">bobot {{ $w }}</span></span><b>{{ $v === null ? 'belum ada data' : round($v * 100) }}</b></div>
  <div class="bar"><i style="width:{{ $v === null ? 0 : round($v * 100) }}%"></i></div></div>@endforeach</div>
 <div class="muted sm">Masuk {{ $i['masuk'] }} dari {{ $i['kerja'] }} hari kerja ({{ $i['telat'] }} terlambat) · Tugas selesai {{ $i['selesai'] }} dari {{ $i['tugas'] }} · {{ $i['revisi'] }} tugas pernah direvisi{{ $n['lengkap'] ? '' : ' · Komponen tanpa data tidak dihitung, bobot dibagi ulang' }}</div></div>
@endforeach
<div class="card col"><h2>Cara menghitung</h2><div class="muted sm">Kehadiran 40%: masuk dihitung 1, izin atau sakit 0,5, alpa dan belum tercatat 0, dibagi hari kerja. Ketepatan jam masuk 10%. Tugas selesai 30%. Kualitas 10%: tugas selesai yang tidak pernah direvisi. Tepat tenggat 10%: tugas selesai yang dikumpulkan sebelum atau pada tenggat. Revisi baru tercatat sejak fitur ini aktif. Huruf: A mulai 85, B mulai 70, C mulai 55, D di bawah 55.</div></div>
@endsection
