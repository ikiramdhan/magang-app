@extends('layouts.base')
@section('title','Logbook '.$intern?->name)
@section('body')
@php
 $office = \App\Support\Config::get('office_name');
 $mentors = $intern ? $intern->mentors()->pluck('name')->implode(', ') : '';
 $hariKerja = $rows->count();
@endphp
<div class="docbar noprint">
 <a class="btn s" href="/panel/logbook?magang={{ $intern?->id }}&mode={{ $mode }}&tanggal={{ $ref->toDateString() }}">← Kembali</a>
 <button class="btn p s" onclick="print()"><x-icon name="download" :size="16"/>Cetak / Simpan PDF</button>
</div>
<article class="doc" id="isi">
 <header class="doc-head">
  <div class="doc-kicker">{{ $office ?: 'Magang DIKP' }}</div>
  <h1>Logbook Kegiatan Magang</h1>
  <div class="doc-period">Periode {{ $from->translatedFormat('d F Y') }} &ndash; {{ $to->translatedFormat('d F Y') }}</div>
 </header>
 <section class="doc-id">
  <dl>
   <dt>Nama</dt><dd>{{ $intern?->name ?: '-' }}</dd>
   <dt>Asal sekolah/kampus</dt><dd>{{ $intern?->school ?: '-' }}</dd>
   <dt>Pembimbing</dt><dd>{{ $mentors ?: '-' }}</dd>
  </dl>
  <dl>
   <dt>Hadir</dt><dd>{{ $sum['hadir'] }} hari @if($sum['terlambat'])<span class="doc-sub">({{ $sum['terlambat'] }} terlambat)</span>@endif</dd>
   <dt>Izin atau sakit</dt><dd>{{ $sum['izin'] }} hari</dd>
   <dt>Tugas selesai</dt><dd>{{ $sum['selesai'] }} dari {{ $sum['tugas'] }}</dd>
  </dl>
 </section>
 <table class="doc-table">
  <thead><tr><th class="c" style="width:34px">No</th><th style="width:118px">Tanggal</th><th style="width:96px">Jam</th><th>Kegiatan</th><th style="width:130px">Keterangan mentor</th><th class="c" style="width:48px">Paraf</th></tr></thead>
  <tbody>
  @forelse($rows as $i => $x)@php $a = $x['a']; @endphp
   <tr>
    <td class="c">{{ $i + 1 }}</td>
    <td><b>{{ $a->date->translatedFormat('D') }}</b>, {{ $a->date->format('d/m/Y') }}</td>
    <td>@if($a->check_in_at){{ $a->check_in_at->format('H:i') }} &ndash; {{ $a->check_out_at?->format('H:i') ?? '…' }}@else<span class="doc-tag">{{ $a->statusLabel() }}</span>@endif</td>
    <td>{{ $x['acts'] ?: ($a->note ?: '-') }}</td>
    <td>{{ $a->mentor_note }}</td>
    <td class="c">{{ $a->signed ? '✓' : '' }}</td>
   </tr>
  @empty
   <tr><td colspan="6" class="c" style="padding:28px">Belum ada catatan pada periode ini.</td></tr>
  @endforelse
  </tbody>
 </table>
 <footer class="doc-sign">
  <div><div class="doc-date">&nbsp;</div>Anak magang,<div class="doc-line"></div><b>{{ $intern?->name }}</b></div>
  <div><div class="doc-date">Dicetak {{ now()->translatedFormat('d F Y') }}</div>Pembimbing,<div class="doc-line"></div><b>{{ $mentors ? explode(', ', $mentors)[0] : '(....................................)' }}</b></div>
 </footer>
</article>
@endsection
