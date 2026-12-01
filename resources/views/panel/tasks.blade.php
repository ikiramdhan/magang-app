@extends('layouts.panel', ['active' => 'tugas'])
@section('title','Tugas - Magang DIKP')
@section('content')
<div><h1>Tugas</h1><div class="muted">Tugas dari mentor dan tugas mandiri anak magang</div></div>
<div class="chips">
 <a class="chip {{ !$filter ? 'on' : '' }}" href="/panel/tugas">Semua {{ $total }}</a>
 @foreach(\App\Models\Task::STATUS as $k => $l)<a class="chip {{ $filter === $k ? 'on' : '' }}" href="/panel/tugas?status={{ $k }}">{{ $l }} {{ $counts[$k] ?? 0 }}</a>@endforeach
</div>
<div class="grid g2" style="align-items:start">
 <div class="card col"><div class="scroll"><table><thead><tr><th>Tugas</th><th>Untuk</th><th>Sumber</th><th>Prioritas</th><th>Status</th><th></th></tr></thead><tbody>
 @forelse($tasks as $t)
  <tr><td><b>{{ $t->title }}</b><div class="muted sm">{{ $t->task_date->format('d M Y') }}@if($t->due_date) · tenggat {{ $t->due_date->format('d M') }}@endif</div></td>
   <td><div class="row"><x-avatar :user="$t->assignee"/>{{ $t->assignee->name }}</div></td>
   <td>{{ $t->source === 'self' ? 'Mandiri' : 'Mentor' }}</td>
   <td><span class="pill {{ $t->priority }}">{{ ucfirst($t->priority) }}</span></td>
   <td><span class="pill {{ $t->status }}">{{ $t->statusLabel() }}</span></td>
   <td><form method="post" action="/panel/tugas/{{ $t->id }}" onsubmit="return confirm('Hapus tugas ini?')">@csrf @method('DELETE')<button class="btn s r">Hapus</button></form></td></tr>
 @empty<tr><td colspan="6" class="muted">Belum ada tugas.</td></tr>@endforelse
 </tbody></table></div>{{ $tasks->links() }}</div>
 <form class="card col" method="post" action="/panel/tugas" enctype="multipart/form-data">@csrf
  <h2>Buat tugas baru</h2>
  <label class="f">Judul<input name="title" required maxlength="150" value="{{ old('title') }}"></label>
  <label class="f">Deskripsi<textarea name="description" rows="3">{{ old('description') }}</textarea></label>
  <div class="f" style="font-size:13px;font-weight:600;color:#3D4366">Untuk
   <div class="chips" style="margin-top:6px">@foreach($interns as $i)<label class="chip row" style="gap:6px"><input type="checkbox" name="assigned[]" value="{{ $i->id }}"> {{ $i->name }}</label>@endforeach</div></div>
  <div class="row"><label class="f grow">Tanggal<input type="date" name="task_date" value="{{ today()->toDateString() }}" required></label><label class="f grow">Tenggat<input type="date" name="due_date"></label></div>
  <label class="f">Prioritas<select name="priority"><option value="rendah">Rendah</option><option value="sedang" selected>Sedang</option><option value="tinggi">Tinggi</option></select></label>
  <label class="f">Lampiran<input type="file" name="files[]" multiple></label>
  <button class="btn p">Simpan dan bagikan</button>
 </form>
</div>
@endsection
