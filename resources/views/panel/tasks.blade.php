@extends('layouts.panel', ['active' => 'tugas'])
@section('title','Tugas - Magang DIKP')
@section('content')
<div><h1>Tugas</h1><div class="muted">Tugas dari mentor dan tugas mandiri anak magang</div></div>
<div class="chips scrollx">
 <a class="chip {{ !$filter ? 'on' : '' }}" href="/panel/tugas">Semua {{ $total }}</a>
 @foreach(\App\Models\Task::STATUS as $k => $l)<a class="chip {{ $filter === $k ? 'on' : '' }}" href="/panel/tugas?status={{ $k }}">{{ $l }} {{ $counts[$k] ?? 0 }}</a>@endforeach
</div>
@php $groups = $tasks->getCollection()->groupBy(fn ($t) => $t->title.'|'.$t->task_date->toDateString().'|'.$t->source); @endphp
<div class="grid tgrid">
 <div class="card col tlist">
 @forelse($groups as $g)@php $t = $g->first(); @endphp
  <div class="tk">
   <div class="tk-top"><div class="grow" style="min-width:0"><b class="tk-t">{{ $t->title }}</b>
    <div class="muted sm">{{ $t->task_date->translatedFormat('d M Y') }}@if($t->due_date) · tenggat {{ $t->due_date->translatedFormat('d M') }}@endif · {{ $t->source === 'self' ? 'Mandiri' : 'Dari mentor' }}</div></div>
    <span class="pill {{ $t->priority }}">{{ ucfirst($t->priority) }}</span></div>
   <div class="tk-who">@foreach($g as $x)
    <div class="who"><x-avatar :user="$x->assignee"/><span class="who-n">{{ $x->assignee->name }}</span><span class="pill {{ $x->status }}">{{ $x->statusLabel() }}</span>
     <form method="post" action="/panel/tugas/{{ $x->id }}" onsubmit="return confirm('Hapus tugas ini untuk {{ $x->assignee->name }}?')">@csrf @method('DELETE')<button class="xdel" title="Hapus untuk {{ $x->assignee->name }}" aria-label="Hapus">×</button></form></div>
   @endforeach</div>
  </div>
 @empty<div class="muted">Belum ada tugas.</div>@endforelse
 @if($tasks->hasPages())<nav class="pager"><a class="btn s {{ $tasks->onFirstPage() ? 'off' : '' }}" href="{{ $tasks->previousPageUrl() ?? '#' }}">← Sebelumnya</a>
  <span class="muted sm">Halaman {{ $tasks->currentPage() }} dari {{ $tasks->lastPage() }}</span>
  <a class="btn s {{ $tasks->hasMorePages() ? '' : 'off' }}" href="{{ $tasks->nextPageUrl() ?? '#' }}">Berikutnya →</a></nav>@endif
 </div>
 <form class="card col" method="post" action="/panel/tugas" enctype="multipart/form-data">@csrf
  <h2>Buat tugas baru</h2>
  <label class="f">Judul<input name="title" required maxlength="150" value="{{ old('title') }}"></label>
  <label class="f">Deskripsi<textarea name="description" rows="3">{{ old('description') }}</textarea></label>
  <div class="lbl">Untuk
   <div class="chips" style="margin-top:8px">@foreach($interns as $i)<label class="pick"><input type="checkbox" name="assigned[]" value="{{ $i->id }}"><span>{{ $i->name }}</span></label>@endforeach</div></div>
  <div class="row"><label class="f grow">Tanggal<input type="date" name="task_date" value="{{ today()->toDateString() }}" required></label><label class="f grow">Tenggat<input type="date" name="due_date"></label></div>
  <label class="f">Prioritas<select name="priority"><option value="rendah">Rendah</option><option value="sedang" selected>Sedang</option><option value="tinggi">Tinggi</option></select></label>
  <label class="f">Lampiran<input type="file" name="files[]" multiple></label>
  <button class="btn p">Simpan dan bagikan</button>
 </form>
</div>
@endsection
