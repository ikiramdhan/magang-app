@extends('layouts.base')
@section('title','Masuk - Magang DIKP')
@section('body')
<main class="auth" id="isi">
 <section class="auth-hero">
  <span class="logo"><x-icon name="absensi" :size="28"/></span>
  <h1>Magang DIKP</h1>
  <p>Pantau tugas harian dan absensi anak magang dalam satu tempat.</p>
  <ul>
   <li><x-icon name="absensi" :size="18"/>Absen dengan selfie dan lokasi</li>
   <li><x-icon name="tugas" :size="18"/>Tugas harian terpantau</li>
   <li><x-icon name="review" :size="18"/>Review dan rekap otomatis</li>
  </ul>
 </section>
 <div class="auth-card card col" style="gap:16px">
  <div class="auth-head"><span class="logo sm"><x-icon name="absensi" :size="22"/></span><div><h2>Selamat datang</h2><div class="muted sm">Masuk untuk melanjutkan</div></div></div>
  <x-flash/>
  <form method="post" action="/masuk" class="col">
   @csrf
   <label class="f">Email<input type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"></label>
   <label class="f">Password<input type="password" name="password" required autocomplete="current-password"></label>
   <label class="row sm"><input type="checkbox" name="remember" value="1"> Ingat saya</label>
   <button class="btn p big">Masuk</button>
  </form>
 </div>
</main>
@endsection
