@extends('layouts.base')
@section('body')
<div class="m" id="isi">
 <x-flash/>
 @yield('content')
</div>
<nav class="nav">
 <a href="/magang" class="{{ ($active ?? '') === 'home' ? 'on' : '' }}">Beranda</a>
 <a href="/magang/riwayat" class="{{ ($active ?? '') === 'riwayat' ? 'on' : '' }}">Riwayat</a>
 <a href="/magang/profil" class="{{ ($active ?? '') === 'profil' ? 'on' : '' }}">Profil</a>
</nav>
@endsection
