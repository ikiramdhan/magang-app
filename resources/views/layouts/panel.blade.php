@extends('layouts.base')
@section('body')
@php
 $u = auth()->user();
 $reviewCount = \App\Models\Task::whereIn('assigned_to', $u->visibleInterns()->pluck('users.id'))->where('status','review')->count();
 $menu = [['/panel','Dashboard','dashboard'],['/panel/tugas','Tugas','tugas'],['/panel/absensi','Absensi','absensi'],['/panel/magang','Anak magang','magang'],['/panel/review','Review','review'],['/panel/logbook','Logbook dan rekap','logbook']];
 if ($u->isAdmin()) { $menu[] = ['/panel/pengaturan','Pengaturan','pengaturan']; $menu[] = ['/panel/akun','Akun','akun']; }
@endphp
<div class="shell">
 <nav class="side noprint">
  <div class="brand">Magang DIKP</div>
  @foreach($menu as [$href,$label,$key])
   <a href="{{ $href }}" class="{{ ($active ?? '') === $key ? 'on' : '' }}"><x-icon :name="$key"/>{{ $label }}@if($key==='review' && $reviewCount)<span class="badge">{{ $reviewCount }}</span>@endif</a>
  @endforeach
  <div class="me"><x-avatar :user="$u"/><div><b>{{ $u->name }}</b><span>{{ ucfirst($u->role) }}</span></div></div>
  <form method="post" action="/keluar" class="outform">@csrf<button class="btn" style="width:100%"><x-icon name="keluar" :size="18"/>Keluar</button></form>
 </nav>
 <main class="main" id="isi">
  <x-flash/>
  @yield('content')
 </main>
</div>
@endsection
