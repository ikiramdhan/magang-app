@extends('layouts.base')
@section('body')
<div class="m">
 <x-flash/>
 @yield('content')
</div>
<nav class="nav">
 <a href="/magang" class="{{ ($active ?? '') === 'home' ? 'on' : '' }}">Beranda</a>
 <a href="/magang/profil" class="{{ ($active ?? '') === 'profil' ? 'on' : '' }}">Profil</a>
</nav>
@endsection
