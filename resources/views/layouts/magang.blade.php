@extends('layouts.base')
@section('body')
<div class="m" id="isi">
 <x-flash/>
 @yield('content')
</div>
<nav class="nav">
 <a href="/magang" class="{{ ($active ?? '') === 'home' ? 'on' : '' }}"><x-icon name="beranda" :size="22"/>Beranda</a>
 <a href="/magang/riwayat" class="{{ ($active ?? '') === 'riwayat' ? 'on' : '' }}"><x-icon name="riwayat" :size="22"/>Riwayat</a>
 <a href="/magang/profil" class="{{ ($active ?? '') === 'profil' ? 'on' : '' }}"><x-icon name="profil" :size="22"/>Profil</a>
</nav>
@endsection
