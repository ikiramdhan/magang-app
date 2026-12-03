@extends('layouts.panel', ['active' => 'dashboard'])
@section('title','Dashboard - Magang DIKP')
@section('content')
<div><h1>Dashboard</h1><div class="muted">{{ now()->translatedFormat('l, d F Y') }} · {{ $stat['total'] }} anak magang</div></div>
<div class="grid g4">
 <div class="card stat"><i class="si"><x-icon name="absensi" :size="20"/></i><b>{{ $stat['hadir'] }}/{{ $stat['total'] }}</b><span class="muted sm">Hadir hari ini ({{ $stat['terlambat'] }} terlambat)</span></div>
 <div class="card stat"><i class="si"><x-icon name="riwayat" :size="20"/></i><b>{{ $stat['izin'] }}</b><span class="muted sm">Izin atau sakit</span></div>
 <div class="card stat"><i class="si"><x-icon name="profil" :size="20"/></i><b>{{ $stat['belum'] }}</b><span class="muted sm">Belum absen</span></div>
 <div class="card stat"><i class="si"><x-icon name="review" :size="20"/></i><b>{{ $stat['review'] }}</b><span class="muted sm">Menunggu review</span></div>
</div>
<div class="hero">
 <div class="sm" style="opacity:.85">Progres tugas hari ini</div>
 <div style="font-size:26px;font-weight:700">{{ $stat['selesai'] }} dari {{ $stat['tugas'] }} tugas selesai</div>
 @php $pct = $stat['tugas'] ? round($stat['selesai']/$stat['tugas']*100) : 0; @endphp
 <div class="bar" style="margin-top:12px"><i style="width:{{ $pct }}%"></i></div>
 <div class="sm" style="margin-top:6px">{{ $pct }}%</div>
</div>
<div class="grid g2">
 <div class="card col"><h2>Antrean review</h2>
  @forelse($queue as $t)
   <a class="task" href="/panel/review?task={{ $t->id }}"><x-avatar :user="$t->assignee"/><div class="grow"><b>{{ $t->title }}</b><div class="muted sm">{{ $t->assignee->name }} · {{ $t->submitted_at?->diffForHumans() }}</div></div></a>
  @empty<div class="empty">Tidak ada tugas yang menunggu review.</div>@endforelse
 </div>
 <div class="card col"><h2>Perlu perhatian</h2>
  @forelse($attention as $a)<div class="task">{{ $a }}</div>@empty<div class="empty">Semua aman, tidak ada yang perlu ditindaklanjuti.</div>@endforelse
 </div>
</div>
<div class="card col"><h2>Anak magang hari ini</h2>
 <div class="scroll"><table><thead><tr><th>Nama</th><th>Masuk</th><th>Status</th><th>Tugas</th></tr></thead><tbody>
 @foreach($rows as $r)
  <tr><td><a class="row" href="/panel/magang/{{ $r['u']->id }}"><x-avatar :user="$r['u']"/><b>{{ $r['u']->name }}</b></a></td>
   <td>{{ $r['att']?->check_in_at?->format('H:i') ?? '-' }}</td>
   <td>@if($r['att'])<span class="pill {{ $r['att']->status }}">{{ $r['att']->statusLabel() }}</span>@else<span class="pill">Belum absen</span>@endif</td>
   <td>{{ $r['done'] }}/{{ $r['total'] }}</td></tr>
 @endforeach</tbody></table></div>
</div>
@endsection
