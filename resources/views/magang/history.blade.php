@extends('layouts.magang', ['active' => 'riwayat'])
@section('title','Riwayat absensi - Magang DIKP')
@section('content')
<div><h1>Riwayat absensi</h1><div class="muted">31 hari terakhir</div></div>
<div class="row"><div class="tile"><b>{{ $sum['hadir'] }}</b><span class="sm muted">Hadir</span></div><div class="tile"><b>{{ $sum['terlambat'] }}</b><span class="sm muted">Terlambat</span></div><div class="tile"><b>{{ $sum['izin'] }}</b><span class="sm muted">Izin/sakit</span></div><div class="tile"><b>{{ $sum['alpa'] }}</b><span class="sm muted">Alpa</span></div></div>
@forelse($rows as $a)
<div class="task"><div class="grow"><b>{{ $a->date->translatedFormat('l, d M Y') }}</b><div class="muted sm">@if($a->check_in_at){{ $a->check_in_at->format('H:i') }} - {{ $a->check_out_at?->format('H:i') ?? 'belum pulang' }}@else{{ $a->note ?: 'Tidak ada jam tercatat' }}@endif</div></div><span class="pill {{ $a->status }}">{{ $a->statusLabel() }}</span></div>
@empty<div class="empty">Belum ada riwayat absensi.</div>@endforelse
@endsection
