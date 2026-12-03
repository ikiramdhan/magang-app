@extends('layouts.panel', ['active' => 'logbook'])
@section('title','Logbook dan rekap - Magang DIKP')
@section('content')
@php $qs = http_build_query(['magang' => $intern?->id, 'mode' => $mode, 'tanggal' => $ref->toDateString()]); @endphp
<div class="row between"><div><h1>Logbook dan rekap</h1><div class="muted">Rekap kehadiran dan kegiatan, siap diekspor</div></div>
 <div class="row"><a class="btn" href="/panel/logbook.csv?{{ $qs }}"><x-icon name="download" :size="18"/>Ekspor Excel</a><a class="btn p" target="_blank" href="/panel/logbook/cetak?{{ $qs }}"><x-icon name="download" :size="18"/>Ekspor logbook PDF</a></div></div>
<form method="get" class="row">
 <select name="mode" onchange="this.form.submit()" style="width:auto">@foreach(['harian'=>'Harian','mingguan'=>'Mingguan','bulanan'=>'Bulanan'] as $k=>$l)<option value="{{ $k }}" @selected($mode===$k)>{{ $l }}</option>@endforeach</select>
 <select name="magang" onchange="this.form.submit()" style="width:auto">@foreach($interns as $i)<option value="{{ $i->id }}" @selected($intern?->id===$i->id)>{{ $i->name }}</option>@endforeach</select>
 <input type="date" name="tanggal" value="{{ $ref->toDateString() }}" onchange="this.form.submit()" style="width:auto">
</form>
<div class="grid g4">
 <div class="card stat"><b>{{ $sum['hadir'] }}</b><span class="muted sm">Hari hadir</span></div><div class="card stat"><b>{{ $sum['terlambat'] }}</b><span class="muted sm">Terlambat</span></div>
 <div class="card stat"><b>{{ $sum['izin'] }}</b><span class="muted sm">Izin atau sakit</span></div><div class="card stat"><b>{{ $sum['selesai'] }}/{{ $sum['tugas'] }}</b><span class="muted sm">Tugas selesai</span></div>
</div>
<div class="card col"><h2>Logbook kegiatan · {{ $from->translatedFormat('d M') }} - {{ $to->translatedFormat('d M Y') }}</h2>
 <div class="scroll"><table><thead><tr><th>Tanggal</th><th>Jam</th><th>Kegiatan</th><th>Keterangan mentor</th><th>Paraf</th></tr></thead><tbody>
 @forelse($rows as $x)@php $a = $x['a']; @endphp
  <tr><td><b>{{ $a->date->translatedFormat('D, d M') }}</b></td><td>@if($a->check_in_at){{ $a->check_in_at->format('H:i') }} - {{ $a->check_out_at?->format('H:i') ?? '...' }}@else<span class="pill {{ $a->status }}">{{ $a->statusLabel() }}</span>@endif</td>
   <td>{{ $x['acts'] ?: ($a->note ?: '-') }}</td>
   <td colspan="2"><form method="post" action="/panel/logbook/{{ $a->id }}" class="row" style="flex-wrap:nowrap">@csrf<input name="mentor_note" value="{{ $a->mentor_note }}" maxlength="200" placeholder="Catatan" style="min-width:140px"><label class="row sm" style="white-space:nowrap"><input type="checkbox" name="signed" value="1" @checked($a->signed)> Paraf</label><button class="btn s">Simpan</button></form></td></tr>
 @empty<tr><td colspan="5" class="muted">Belum ada data pada periode ini.</td></tr>@endforelse</tbody></table></div></div>
@endsection
