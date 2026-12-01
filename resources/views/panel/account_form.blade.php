@extends('layouts.panel', ['active' => 'akun'])
@section('title','Akun - Magang DIKP')
@section('content')
<h1>{{ $u->exists ? 'Ubah akun' : 'Tambah akun' }}</h1>
<form class="card col" style="max-width:640px" method="post" action="/panel/akun{{ $u->exists ? '/'.$u->id : '' }}">@csrf
 <label class="f">Nama<input name="name" value="{{ old('name',$u->name) }}" required></label>
 <label class="f">Email<input type="email" name="email" value="{{ old('email',$u->email) }}" required></label>
 <label class="f">Password {{ $u->exists ? '(kosongkan jika tidak diubah)' : '' }}<input type="password" name="password" minlength="8" {{ $u->exists ? '' : 'required' }}></label>
 <label class="f">Peran<select name="role">@foreach(['magang'=>'Anak magang','mentor'=>'Mentor','admin'=>'Admin'] as $k=>$l)<option value="{{ $k }}" @selected(old('role',$u->role)===$k)>{{ $l }}</option>@endforeach</select></label>
 <div class="row"><label class="f grow">Nomor HP<input name="phone" value="{{ old('phone',$u->phone) }}"></label><label class="f grow">Asal sekolah/kampus<input name="school" value="{{ old('school',$u->school) }}"></label></div>
 <div class="row"><label class="f grow">Mulai magang<input type="date" name="start_date" value="{{ old('start_date',$u->start_date?->toDateString()) }}"></label><label class="f grow">Selesai magang<input type="date" name="end_date" value="{{ old('end_date',$u->end_date?->toDateString()) }}"></label></div>
 <div class="f" style="font-size:13px;font-weight:600;color:#3D4366">Mentor (maks. 2, untuk anak magang)<div class="chips" style="margin-top:6px">@foreach($mentors as $m)<label class="chip row" style="gap:6px"><input type="checkbox" name="mentor_ids[]" value="{{ $m->id }}" @checked(in_array($m->id, old('mentor_ids',$picked)))> {{ $m->name }}</label>@endforeach</div></div>
 <label class="row"><input type="hidden" name="is_active" value="0"><input type="checkbox" name="is_active" value="1" @checked(old('is_active',$u->is_active))> Akun aktif</label>
 <button class="btn p">Simpan</button>
</form>
@endsection
