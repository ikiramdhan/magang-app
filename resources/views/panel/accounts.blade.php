@extends('layouts.panel', ['active' => 'akun'])
@section('title','Akun - Magang DIKP')
@section('content')
<div class="row between"><div><h1>Akun</h1></div><a class="btn p" href="/panel/akun/baru"><x-icon name="plus" :size="18"/>Tambah akun</a></div>
<div class="card"><div class="scroll"><table><thead><tr><th>Nama</th><th>Email</th><th>Peran</th><th>Status</th><th></th></tr></thead><tbody>
@foreach($users as $u)<tr><td><div class="row"><x-avatar :user="$u"/>{{ $u->name }}</div></td><td>{{ $u->email }}</td><td>{{ ucfirst($u->role) }}</td><td><span class="pill {{ $u->is_active ? 'hadir' : '' }}">{{ $u->is_active ? 'Aktif' : 'Nonaktif' }}</span></td><td><a class="btn s" href="/panel/akun/{{ $u->id }}">Ubah</a></td></tr>@endforeach
</tbody></table></div></div>
@endsection
