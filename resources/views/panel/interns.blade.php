@extends('layouts.panel', ['active' => 'magang'])
@section('title','Anak magang - Magang DIKP')
@section('content')
<div class="row between"><div><h1>Anak magang</h1><div class="muted">{{ $interns->count() }} anak magang aktif</div></div>
 @if(auth()->user()->isAdmin())<a class="btn p" href="/panel/akun/baru"><x-icon name="plus" :size="18"/>Tambah anak magang</a>@endif</div>
<form method="get" class="search"><x-icon name="profil" :size="18"/><input name="q" value="{{ request('q') }}" placeholder="Cari nama, email, atau asal kampus"></form>
<div class="grid gcard">
@foreach($interns as $i)@php $s = $stat[$i->id] ?? null; $pct = $s && $s->total ? round($s->done/$s->total*100) : 0; $p = $i->periodProgress(); @endphp
 <a class="card icard" href="/panel/magang/{{ $i->id }}">
  <div class="ihead"><x-avatar :user="$i" size="lg"/><div class="grow"><b>{{ $i->name }}</b><div class="muted sm">{{ $i->school ?: '-' }}</div></div><span class="pill {{ ($p['state'] ?? 'jalan') === 'selesai' ? '' : 'hadir' }}">{{ ($p['state'] ?? 'jalan') === 'selesai' ? 'Selesai' : (($p['state'] ?? '') === 'belum' ? 'Belum mulai' : 'Aktif') }}</span></div>
  @if($p)<div class="cdown {{ $p['state'] }}"><div><b>{{ $p['state'] === 'belum' ? $p['mulai'] : $p['left'] }}</b><span>hari lagi</span></div>
   <div class="grow"><div class="sm"><b>{{ $p['state'] === 'selesai' ? 'Magang sudah selesai' : ($p['state'] === 'belum' ? 'Menuju hari pertama' : 'Sisa magang · '.$p['kerja'].' hari kerja') }}</b></div>
   <div class="muted sm">Hari ke-{{ min($p['day'], $p['total']) }} dari {{ $p['total'] }}</div><div class="bar"><i style="width:{{ round($p['day']/max(1,$p['total'])*100) }}%"></i></div></div></div>@endif
  <dl class="kv">
   <dt>Email</dt><dd>{{ $i->email }}</dd>
   <dt>HP</dt><dd>{{ $i->phone ?: '-' }}</dd>
   <dt>Periode</dt><dd>{{ $i->start_date?->format('d M Y') ?? '-' }} - {{ $i->end_date?->format('d M Y') ?? '-' }}</dd>
   <dt>Mentor</dt><dd>{{ $i->mentors->pluck('name')->implode(', ') ?: '-' }}</dd>
  </dl>
  <div class="iprog"><div class="row between sm"><span class="muted">Tugas selesai</span><b>{{ $s ? $s->done.'/'.$s->total : '-' }}</b></div><div class="bar"><i style="width:{{ $pct }}%"></i></div></div>
 </a>
@endforeach
</div>
@endsection
