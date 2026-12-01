@extends('layouts.panel', ['active' => 'review'])
@section('title','Review - Magang DIKP')
@section('content')
<div><h1>Review</h1><div class="muted">{{ $queue->count() }} tugas menunggu review. Cukup salah satu mentor yang me-review.</div></div>
<div class="grid g2" style="grid-template-columns:minmax(260px,1fr) 2fr;align-items:start">
 <div class="card col"><h2>Antrean</h2>
  @forelse($queue as $q)<a class="task" style="{{ $task?->id === $q->id ? 'background:#EAF2FF;border-color:#9DB9EC' : '' }}" href="/panel/review?task={{ $q->id }}"><x-avatar :user="$q->assignee"/><div class="grow"><b>{{ $q->title }}</b><div class="muted sm">{{ $q->assignee->name }} · {{ $q->source === 'self' ? 'mandiri' : 'dari mentor' }} · {{ $q->submitted_at?->diffForHumans() }}</div></div></a>
  @empty<div class="muted">Antrean kosong.</div>@endforelse</div>
 @if($task)
 <form class="card col" method="post" action="/panel/review/{{ $task->id }}">@csrf
  <div class="row between"><div class="row"><x-avatar :user="$task->assignee"/><div><h2>{{ $task->title }}</h2><div class="muted sm">{{ $task->assignee->name }} · {{ $task->source === 'self' ? 'Tugas mandiri' : 'Dari '.$task->creator->name }}</div></div></div><span class="pill review">Menunggu review</span></div>
  @if($task->description)<div><b class="sm">Deskripsi</b><div>{{ $task->description }}</div></div>@endif
  <div><b class="sm">Bukti dari anak magang</b><div class="chips" style="margin-top:6px">
   @forelse($task->files->where('kind','bukti') as $f)@if($f->isImage())<a target="_blank" href="{{ $f->url() }}"><img src="{{ $f->url() }}" alt="{{ $f->name }}" style="height:96px;border-radius:14px"></a>@else<a class="btn s" target="_blank" href="{{ $f->url() }}">{{ $f->name }}</a>@endif
   @empty<span class="muted">Tidak ada berkas.</span>@endforelse</div></div>
  @if($task->intern_note)<div><b class="sm">Catatan anak magang</b><div class="task" style="background:#EAF2FF">{{ $task->intern_note }}</div></div>@endif
  <label class="f">Komentar untuk anak magang<textarea name="review_comment" rows="3" placeholder="Tulis komentar atau alasan revisi"></textarea></label>
  <div class="row" style="justify-content:flex-end"><button class="btn" name="decision" value="revisi">Minta revisi</button><button class="btn p" name="decision" value="terima">Terima</button></div>
 </form>@endif
</div>
@endsection
