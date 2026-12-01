@extends('layouts.base')
@section('title','Masuk - Magang DIKP')
@section('body')
<div class="login">
 <div class="card col" style="gap:16px">
  <div><h1>Magang DIKP</h1><div class="muted">Masuk untuk melanjutkan</div></div>
  <x-flash/>
  <form method="post" action="/masuk" class="col">
   @csrf
   <label class="f">Email<input type="email" name="email" value="{{ old('email') }}" required autofocus></label>
   <label class="f">Password<input type="password" name="password" required></label>
   <label class="row sm"><input type="checkbox" name="remember" value="1"> Ingat saya</label>
   <button class="btn p">Masuk</button>
  </form>
 </div>
</div>
@endsection
