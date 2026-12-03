@extends('layouts.panel', ['active' => 'akun'])
@section('title','Akun - Magang DIKP')
@section('content')
<div class="row between"><div><h1>Akun</h1></div><a class="btn p" href="/panel/akun/baru"><x-icon name="plus" :size="18"/>Tambah akun</a></div>
<div class="card"><div class="scroll"><table><thead><tr><th>Nama</th><th>Email</th><th>Peran</th><th>Status</th><th></th></tr></thead><tbody>
@foreach($users as $u)<tr><td><div class="row"><x-avatar :user="$u"/>{{ $u->name }}</div></td><td>{{ $u->email }}</td><td>{{ ucfirst($u->role) }}</td><td><span class="pill {{ $u->is_active ? 'hadir' : '' }}">{{ $u->is_active ? 'Aktif' : 'Nonaktif' }}</span></td><td><div class="row" style="justify-content:flex-end;flex-wrap:nowrap"><form method="post" action="/panel/akun/{{ $u->id }}/undang" style="margin:0">@csrf<button class="btn s" title="Kirim email link buat password">Kirim undangan</button></form><a class="btn s" href="/panel/akun/{{ $u->id }}">Ubah</a></div></td></tr>@endforeach
</tbody></table></div></div>
@endsection
