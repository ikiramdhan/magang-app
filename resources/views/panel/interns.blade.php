@extends('layouts.panel', ['active' => 'magang'])
@section('title','Anak magang - Magang DIKP')
@section('content')
<div class="row between"><div><h1>Anak magang</h1><div class="muted">{{ $interns->count() }} anak magang aktif</div></div>
 @if(auth()->user()->isAdmin())<a class="btn p" href="/panel/akun/baru"><x-icon name="plus" :size="18"/>Tambah anak magang</a>@endif</div>
<form method="get"><input name="q" value="{{ request('q') }}" placeholder="Cari nama, email, atau asal kampus"></form>
<div class="grid g3">
@foreach($interns as $i)@php $s = $stat[$i->id] ?? null; $pct = $s && $s->total ? round($s->done/$s->total*100) : 0; @endphp
 <a class="card col" href="/panel/magang/{{ $i->id }}">
  <div class="row"><x-avatar :user="$i" size="lg"/><div><b style="font-size:17px">{{ $i->name }}</b><div><span class="pill hadir">Aktif</span></div></div></div>
  <div class="sm col" style="gap:6px"><div><span class="muted">Email</span> <b>{{ $i->email }}</b></div><div><span class="muted">HP</span> <b>{{ $i->phone ?: '-' }}</b></div>
   <div><span class="muted">Asal</span> <b>{{ $i->school ?: '-' }}</b></div>
   <div><span class="muted">Periode</span> <b>{{ $i->start_date?->format('d M Y') ?? '-' }} - {{ $i->end_date?->format('d M Y') ?? '-' }}</b></div>
   <div><span class="muted">Mentor</span> <b>{{ $i->mentors->pluck('name')->implode(', ') ?: '-' }}</b></div></div>
  <div class="row"><div class="bar grow"><i style="width:{{ $pct }}%"></i></div><span class="sm">Tugas {{ $s ? $s->done.'/'.$s->total : '-' }}</span></div>
 </a>
@endforeach
</div>
@endsection
