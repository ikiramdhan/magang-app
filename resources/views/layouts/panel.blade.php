@extends('layouts.base')
@section('body')
@php
 $u = auth()->user();
 $reviewCount = \App\Models\Task::whereIn('assigned_to', $u->visibleInterns()->pluck('users.id'))->where('status','review')->count();
 $menu = [['/panel','Dashboard','dashboard'],['/panel/tugas','Tugas','tugas'],['/panel/absensi','Absensi','absensi'],['/panel/magang','Anak magang','magang'],['/panel/review','Review','review'],['/panel/logbook','Logbook dan rekap','logbook']];
 if ($u->isAdmin()) { $menu[] = ['/panel/pengaturan','Pengaturan','pengaturan']; $menu[] = ['/panel/akun','Akun','akun']; }
@endphp
@php $tabKeys=['dashboard','tugas','absensi','review']; $inTab=in_array($active ?? '', $tabKeys); @endphp
<div class="shell">
 <header class="topbar noprint"><span class="brand">Magang DIKP</span><span class="who"><x-avatar :user="$u"/></span></header>
 <nav class="side noprint">
  <div class="brand">Magang DIKP</div>
  @foreach($menu as [$href,$label,$key])
   <a href="{{ $href }}" class="{{ ($active ?? '') === $key ? 'on' : '' }}"><x-icon :name="$key"/>{{ $label }}@if($key==='review' && $reviewCount)<span class="badge">{{ $reviewCount }}</span>@endif</a>
  @endforeach
  <div class="me"><x-avatar :user="$u"/><div><b>{{ $u->name }}</b><span>{{ ucfirst($u->role) }}</span></div></div>
  <form method="post" action="/keluar" class="outform">@csrf<button class="btn" style="width:100%"><x-icon name="keluar" :size="18"/>Keluar</button></form>
 </nav>
 <nav class="tabbar noprint" aria-label="Menu utama">
  @foreach($menu as [$href,$label,$key])@if(in_array($key,$tabKeys))
   <a href="{{ $href }}" class="{{ ($active ?? '') === $key ? 'on' : '' }}"><x-icon :name="$key" :size="22"/>{{ explode(' ',$label)[0] }}@if($key==='review' && $reviewCount)<span class="badge">{{ $reviewCount }}</span>@endif</a>
  @endif @endforeach
  <button type="button" class="{{ $inTab ? '' : 'on' }}" id="moreb" aria-haspopup="dialog"><x-icon name="lainnya" :size="22"/>Lainnya</button>
 </nav>
 <div class="sheet noprint" id="more" hidden>
  <div class="sheet-bg" data-close></div>
  <div class="sheet-card" role="dialog" aria-label="Menu lainnya">
   <div class="me"><x-avatar :user="$u"/><div><b>{{ $u->name }}</b><span>{{ ucfirst($u->role) }}</span></div></div>
   @foreach($menu as [$href,$label,$key])@if(!in_array($key,$tabKeys))
    <a href="{{ $href }}" class="{{ ($active ?? '') === $key ? 'on' : '' }}"><x-icon :name="$key"/>{{ $label }}</a>
   @endif @endforeach
   <form method="post" action="/keluar">@csrf<button class="btn r big"><x-icon name="keluar" :size="18"/>Keluar</button></form>
  </div>
 </div>
 <main class="main" id="isi">
  <x-flash/>
  @yield('content')
 </main>
</div>
@push('scripts')
<script>
(()=>{const m=document.getElementById('more'),b=document.getElementById('moreb');if(!m||!b)return;
 const o=v=>{m.hidden=!v;document.body.style.overflow=v?'hidden':''};
 b.onclick=()=>o(true);m.addEventListener('click',e=>{if(e.target.closest('[data-close]')||e.target.closest('a'))o(false)});
 addEventListener('keydown',e=>{if(e.key==='Escape')o(false)});})();
</script>
@endpush
@endsection
