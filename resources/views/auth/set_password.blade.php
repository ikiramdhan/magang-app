@extends('layouts.base')
@section('title','Buat password - Magang DIKP')
@section('body')
<main class="auth" id="isi" style="max-width:520px;grid-template-columns:1fr">
 <div class="auth-card card col" style="gap:16px">
  <div class="auth-head"><span class="logo sm"><x-icon name="akun" :size="22"/></span><div><h2>Buat password</h2><div class="muted sm">{{ $email }}</div></div></div>
  <x-flash/>
  <form method="post" action="/atur-password" class="col">
   @csrf
   <input type="hidden" name="token" value="{{ $token }}"><input type="hidden" name="email" value="{{ $email ?? old('email') }}">
   <label class="f">Password baru <span class="muted sm" style="font-weight:500">minimal 8 karakter</span><input type="password" name="password" minlength="8" required autofocus autocomplete="new-password"></label>
   <label class="f">Ulangi password<input type="password" name="password_confirmation" minlength="8" required autocomplete="new-password"></label>
   <button class="btn p big">Simpan password</button>
  </form>
 </div>
</main>
@endsection
