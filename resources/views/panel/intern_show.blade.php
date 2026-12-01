@extends('layouts.panel', ['active' => 'magang'])
@section('title', $u->name.' - Magang DIKP')
@section('content')
<a class="muted" href="/panel/magang">← Anak magang</a>
<div class="card row"><x-avatar :user="$u" size="lg"/><div class="grow"><h1>{{ $u->name }}</h1>
 <div class="muted">{{ $u->email }} · {{ $u->phone ?: '-' }} · {{ $u->school ?: '-' }}</div>
 <div class="muted sm">Mentor: {{ $u->mentors->pluck('name')->implode(', ') ?: '-' }}@if($p) · Hari ke-{{ $p['day'] }} dari {{ $p['total'] }}, sisa {{ $p['left'] }} hari @endif</div></div>
 <a class="btn" href="/panel/logbook?magang={{ $u->id }}">Logbook</a>@if(auth()->user()->isAdmin())<a class="btn" href="/panel/akun/{{ $u->id }}">Ubah</a>@endif</div>
<div class="grid g2" style="align-items:start">
 <div class="card col"><h2>Absensi terakhir</h2><table><tbody>@foreach($atts as $a)<tr><td>{{ $a->date->format('d M Y') }}</td><td>{{ $a->check_in_at?->format('H:i') ?? '-' }} - {{ $a->check_out_at?->format('H:i') ?? '-' }}</td><td><span class="pill {{ $a->status }}">{{ $a->statusLabel() }}</span></td></tr>@endforeach</tbody></table></div>
 <div class="card col"><h2>Tugas terakhir</h2><table><tbody>@foreach($tasks as $t)<tr><td>{{ $t->title }}<div class="muted sm">{{ $t->task_date->format('d M') }}</div></td><td><span class="pill {{ $t->status }}">{{ $t->statusLabel() }}</span></td></tr>@endforeach</tbody></table></div>
</div>
@endsection
