@extends('layouts.panel', ['active' => 'akun'])
@section('title','Akun - Magang DIKP')
@section('content')
<div><h1>{{ $u->exists ? 'Ubah akun' : 'Tambah akun' }}</h1><div class="muted">Isi data akun, peran dan periode magang.</div></div>
<form class="card col aform" method="post" action="/panel/akun{{ $u->exists ? '/'.$u->id : '' }}">@csrf
 <div class="sec">Data akun</div>
 <div class="fg">
  <label class="f">Nama<input name="name" value="{{ old('name',$u->name) }}" required></label>
  <label class="f">Email<input type="email" name="email" value="{{ old('email',$u->email) }}" required></label>
  <label class="f">Peran<select name="role">@foreach(['magang'=>'Anak magang','mentor'=>'Mentor','admin'=>'Admin'] as $k=>$l)<option value="{{ $k }}" @selected(old('role',$u->role)===$k)>{{ $l }}</option>@endforeach</select></label>
 </div>
 @if($u->exists)<label class="f">Ganti password <span class="muted sm" style="font-weight:500">(kosongkan jika tidak diubah)</span><input type="password" name="password" minlength="8" autocomplete="new-password"></label>
 @else<div class="callout">Password dibuat sendiri oleh pemilik akun. Setelah disimpan, email berisi link buat password dikirim otomatis ke alamat di atas.</div>@endif
 <div class="sec">Profil dan periode</div>
 <div class="fg">
  <label class="f">Nomor HP<input name="phone" value="{{ old('phone',$u->phone) }}"></label>
  <label class="f">Asal sekolah/kampus<input name="school" value="{{ old('school',$u->school) }}"></label>
  <label class="f">Mulai magang<input type="date" name="start_date" value="{{ old('start_date',$u->start_date?->toDateString()) }}"></label>
  <label class="f">Selesai magang<input type="date" name="end_date" value="{{ old('end_date',$u->end_date?->toDateString()) }}"></label>
 </div>
 <div class="sec">Mentor <span class="muted sm" style="font-weight:500">maks. 2, untuk anak magang</span></div>
 <div class="chips">@foreach($mentors as $m)<label class="pick"><input type="checkbox" name="mentor_ids[]" value="{{ $m->id }}" @checked(in_array($m->id, old('mentor_ids',$picked)))><span>{{ $m->name }}</span></label>@endforeach</div>
 <label class="switch"><input type="hidden" name="is_active" value="0"><input type="checkbox" name="is_active" value="1" @checked(old('is_active',$u->is_active))><i></i><span>Akun aktif</span></label>
 <div class="row" style="justify-content:flex-end"><a class="btn" href="/panel/akun">Batal</a><button class="btn p">Simpan</button></div>
</form>
@endsection
