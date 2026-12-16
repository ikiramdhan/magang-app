@extends('layouts.panel', ['active' => 'absensi'])
@section('title','Isi riwayat absensi - Magang DIKP')
@section('content')
@php $first = $interns->first(); @endphp
<form method="post" action="/panel/absensi/riwayat" class="col" style="gap:20px">@csrf
<div class="row between"><div><h1>Isi riwayat absensi</h1><div class="muted">Tambahkan absensi hari-hari yang sudah lewat sekaligus</div></div><button class="btn p">Tambahkan</button></div>
<div class="grid g2" style="align-items:start">
 <div class="card col"><h2>Siapa dan kapan</h2>
  <div class="lbl">Anak magang<div class="chips" style="margin-top:6px">@foreach($interns as $i)<label class="pick"><input type="checkbox" name="interns[]" value="{{ $i->id }}" @checked(in_array($i->id, old('interns', [$i->id])))><span>{{ $i->name }}</span></label>@endforeach</div></div>
  <div class="row"><label class="f grow">Mulai<input type="date" name="mulai" required value="{{ old('mulai', $first?->start_date?->toDateString()) }}"></label>
  <label class="f grow">Sampai<input type="date" name="selesai" required max="{{ today()->toDateString() }}" value="{{ old('selesai', today()->toDateString()) }}"></label></div>
  <label class="f">Tanggal libur lain (opsional)<textarea name="libur" rows="2" placeholder="Contoh: 2026-12-25, 2026-10-20">{{ old('libur') }}</textarea></label></div>
 <div class="card col"><h2>Jam dan aturan</h2>
  <div class="row"><label class="f grow">Jam masuk<input type="time" name="jam_masuk" required value="{{ old('jam_masuk', $cfg['work_start'] ?: '08:00') }}"></label>
  <label class="f grow">Jam pulang<input type="time" name="jam_pulang" value="{{ old('jam_pulang', '16:00') }}"></label></div>
  <div class="muted sm">Sabtu dan Minggu otomatis dilewati (mengikuti hari kerja di Pengaturan). Hari yang sudah punya absensi tidak diubah. Status Hadir, atau Terlambat bila jam masuk melewati batas terlambat. Tanggal setelah hari ini tidak dibuat.</div></div>
</div>
</form>
@endsection
