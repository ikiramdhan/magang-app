@extends('layouts.magang', ['active' => 'home'])
@section('title', $task->title)
@section('content')
<a class="muted" href="/magang">← Beranda</a>
<div class="card col"><div class="row between"><h2>{{ $task->title }}</h2><span class="pill {{ $task->status }}">{{ $task->statusLabel() }}</span></div>
 <div class="muted sm">{{ $task->source === 'self' ? 'Tugas mandiri' : 'Dari '.$task->creator->name }}@if($task->due_date) · tenggat {{ $task->due_date->format('d M Y') }}@endif</div>
 @if($task->description)<div>{{ $task->description }}</div>@endif
 @foreach($task->files->where('kind','lampiran') as $f)<a class="btn s" @if($f->isImage()) data-lb @else target="_blank" @endif href="{{ $f->url() }}">{{ $f->name }}</a>@endforeach
 @if($task->review_comment)<div class="callout warn"><div><b>Komentar mentor</b><br>{{ $task->review_comment }}</div></div>@endif</div>
@if(in_array($task->status, ['belum']))
 <form method="post" action="/magang/tugas/{{ $task->id }}">@csrf<input type="hidden" name="action" value="mulai"><button class="btn p" style="width:100%">Mulai kerjakan</button></form>
@endif
@if(in_array($task->status, ['belum','dikerjakan','revisi']))
 <form class="card col" method="post" action="/magang/tugas/{{ $task->id }}" enctype="multipart/form-data">@csrf<input type="hidden" name="action" value="kirim">
  <h2>Kirim untuk di-review</h2><label class="f">Bukti (foto atau berkas)<input type="file" name="bukti[]" multiple></label>
  <label class="f">Catatan<textarea name="intern_note" rows="3">{{ $task->intern_note }}</textarea></label><button class="btn p">Kirim</button></form>
@endif
@endsection
