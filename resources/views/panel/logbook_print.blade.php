@extends('layouts.base')
@section('title','Logbook '.$intern?->name)
@section('body')
<div class="noprint" style="text-align:center;padding:12px"><button class="btn p" onclick="print()">Cetak / Simpan PDF</button></div>
<div class="paper">
 <h2 style="text-align:center">LOGBOOK MAGANG</h2>
 <p style="text-align:center">Nama: <b>{{ $intern?->name }}</b> · Asal: {{ $intern?->school ?: '-' }}<br>Periode: {{ $from->translatedFormat('d F Y') }} - {{ $to->translatedFormat('d F Y') }}</p>
 <table><thead><tr><th>Tanggal</th><th>Jam</th><th>Kegiatan</th><th>Keterangan mentor</th><th>Paraf</th></tr></thead><tbody>
 @foreach($rows as $x)@php $a = $x['a']; @endphp
  <tr><td>{{ $a->date->format('d/m/Y') }}</td><td>{{ $a->check_in_at ? $a->check_in_at->format('H:i').' - '.($a->check_out_at?->format('H:i') ?? '') : $a->statusLabel() }}</td><td>{{ $x['acts'] ?: $a->note }}</td><td>{{ $a->mentor_note }}</td><td style="text-align:center">{{ $a->signed ? '✓' : '' }}</td></tr>
 @endforeach</tbody></table>
 <p style="margin-top:40px;text-align:right">Pembimbing,<br><br><br>(....................................)</p>
</div>
@endsection
