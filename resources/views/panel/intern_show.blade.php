@extends('layouts.panel', ['active' => 'magang'])
@section('title', $u->name.' - Magang DIKP')
@section('content')
<a class="muted" href="/panel/magang">← Anak magang</a>
<div class="card prof">
 <div class="ihead"><x-avatar :user="$u" size="lg"/><div class="grow"><h1>{{ $u->name }}</h1><span class="pill hadir">Aktif</span></div></div>
 <dl class="kv">
  <dt>Email</dt><dd>{{ $u->email }}</dd>
  <dt>HP</dt><dd>{{ $u->phone ?: '-' }}</dd>
  <dt>Asal</dt><dd>{{ $u->school ?: '-' }}</dd>
  <dt>Mentor</dt><dd>{{ $u->mentors->pluck('name')->implode(', ') ?: '-' }}</dd>
 </dl>
 @if($p)<div class="iprog"><div class="row between sm"><span class="muted">Hari ke-{{ $p['day'] }} dari {{ $p['total'] }}</span><b>sisa {{ $p['left'] }} hari</b></div><div class="bar"><i style="width:{{ round($p['day']/max(1,$p['total'])*100) }}%"></i></div></div>@endif
 <div class="pbtn"><a class="btn" href="/panel/logbook?magang={{ $u->id }}"><x-icon name="logbook" :size="18"/>Logbook</a>@if(auth()->user()->isAdmin())<a class="btn" href="/panel/akun/{{ $u->id }}">Ubah</a>@endif</div>
</div>
<div class="grid g2" style="align-items:start">
 <div class="card col"><h2>Absensi terakhir</h2><table><tbody>@foreach($atts as $a)<tr><td>{{ $a->date->format('d M Y') }}</td><td>{{ $a->check_in_at?->format('H:i') ?? '-' }} - {{ $a->check_out_at?->format('H:i') ?? '-' }}</td><td><span class="pill {{ $a->status }}">{{ $a->statusLabel() }}</span></td></tr>@endforeach</tbody></table></div>
 <div class="card col"><h2>Tugas terakhir</h2><table><tbody>@foreach($tasks as $t)<tr><td>{{ $t->title }}<div class="muted sm">{{ $t->task_date->format('d M') }}</div></td><td><span class="pill {{ $t->status }}">{{ $t->statusLabel() }}</span></td></tr>@endforeach</tbody></table></div>
</div>
@endsection
