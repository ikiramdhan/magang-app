@extends('layouts.panel', ['active' => 'absensi'])
@section('title','Rekap kehadiran - Magang DIKP')
@section('content')
@php $b = $ref->format('Y-m'); @endphp
<div class="row between"><div><h1>Rekap kehadiran</h1><div class="muted">Berapa kali masuk, izin, dan libur selama {{ $ref->translatedFormat('F Y') }}</div></div>
 <form class="row" method="get"><input type="month" name="bulan" value="{{ $b }}" onchange="this.form.submit()" style="width:auto">
 <a class="btn" href="/panel/absensi/rekap.csv?bulan={{ $b }}"><x-icon name="download" :size="18"/>Ekspor Excel</a><a class="btn p" href="/panel/nilai">Nilai magang</a><a class="btn" href="/panel/absensi">← Absensi</a></form></div>
<div class="row sm muted" style="gap:14px;flex-wrap:wrap">
 <span class="row" style="gap:6px"><i class="cd h"></i>Hadir</span><span class="row" style="gap:6px"><i class="cd t"></i>Terlambat</span><span class="row" style="gap:6px"><i class="cd z"></i>Izin</span><span class="row" style="gap:6px"><i class="cd s"></i>Sakit</span><span class="row" style="gap:6px"><i class="cd a"></i>Alpa</span><span class="row" style="gap:6px"><i class="cd l"></i>Libur</span><span class="row" style="gap:6px"><i class="cd n"></i>Belum tercatat</span></div>
@forelse($rows as $x)@php $s = $x['s']; @endphp
<div class="card col rkp"><div class="row between"><div class="row"><x-avatar :user="$x['u']"/><div><b>{{ $x['u']->name }}</b><div class="muted sm">{{ $s['kerja'] }} hari kerja sampai hari ini</div></div></div>
  <div class="row">@if($s['kosong'])<form method="post" action="/panel/absensi/isi-kosong" onsubmit="return confirm('Tandai {{ $s['kosong'] }} hari belum tercatat sebagai Hadir?')">@csrf<input type="hidden" name="user_id" value="{{ $x['u']->id }}"><input type="hidden" name="bulan" value="{{ $b }}"><button class="btn s">Tandai hadir {{ $s['kosong'] }} hari kosong</button></form>@endif<div class="pill {{ ($s['persen'] ?? 100) >= 80 ? 'hadir' : (($s['persen'] ?? 100) >= 60 ? 'terlambat' : 'alpa') }}">{{ $s['persen'] === null ? '-' : $s['persen'].'%' }} hadir</div></div></div>
 <div class="grid g4 rkn">
  <div><b>{{ $s['masuk'] }}</b><span class="muted sm">Masuk</span></div><div><b>{{ $s['izin'] + $s['sakit'] }}</b><span class="muted sm">Izin{{ $s['sakit'] ? ' ('.$s['sakit'].' sakit)' : '' }}</span></div>
  <div><b>{{ $s['libur'] }}</b><span class="muted sm">Libur</span></div><div><b>{{ $s['alpa'] + $s['kosong'] }}</b><span class="muted sm">Alpa / belum tercatat</span></div></div>
 <div class="cal">@foreach($x['days'] as $d)@if($d['edit'])<button type="button" class="cd {{ $d['c'] }} ed" title="{{ $d['l'] }}" data-u="{{ $x['u']->id }}" data-n="{{ $x['u']->name }}" data-date="{{ $d['date'] }}" data-l="{{ $d['l'] }}" data-st="{{ $d['st'] }}" data-in="{{ $d['in'] }}" data-out="{{ $d['out'] }}">{{ $d['d'] }}</button>@else<i class="cd {{ $d['c'] }}" title="{{ $d['l'] }}">{{ $d['d'] }}</i>@endif @endforeach</div>
 <div class="muted sm">Sentuh tanggal untuk mengubah.</div>
 @if($s['terlambat'])<div class="muted sm">{{ $s['terlambat'] }} dari {{ $s['masuk'] }} hari masuk terlambat.</div>@endif</div>
@empty<div class="card muted">Belum ada anak magang.</div>@endforelse
<dialog id="ed" class="dlg"><form method="post" action="/panel/absensi/ubah" class="col" style="gap:14px">@csrf
 <input type="hidden" name="user_id" id="ed-u"><input type="hidden" name="date" id="ed-d">
 <div><h2 id="ed-n" style="margin:0"></h2><div class="muted sm" id="ed-l"></div></div>
 <div class="chips">@foreach(['hadir'=>'Hadir','terlambat'=>'Terlambat','izin'=>'Izin','sakit'=>'Sakit','alpa'=>'Alpa','kosong'=>'Belum tercatat'] as $k=>$l)<label class="pick"><input type="radio" name="status" value="{{ $k }}" required><span>{{ $l }}</span></label>@endforeach</div>
 <div class="row" id="ed-t"><label class="f grow">Jam masuk<input type="time" name="jam_masuk" id="ed-in"></label><label class="f grow">Jam pulang<input type="time" name="jam_pulang" id="ed-out"></label></div>
 <div class="row"><button class="btn p grow">Simpan</button><button type="button" class="btn" onclick="ed.close()">Batal</button></div></form></dialog>
@push('scripts')<script>
(function(){var D=document.getElementById('ed');if(!D)return;
function sync(){var v=(D.querySelector('input[name=status]:checked')||{}).value;document.getElementById('ed-t').hidden=!(v==='hadir'||v==='terlambat');}
D.addEventListener('change',sync);
document.querySelectorAll('button.ed').forEach(function(b){b.addEventListener('click',function(){
 document.getElementById('ed-u').value=b.dataset.u;document.getElementById('ed-d').value=b.dataset.date;
 document.getElementById('ed-n').textContent=b.dataset.n;document.getElementById('ed-l').textContent=b.dataset.l;
 document.getElementById('ed-in').value=b.dataset.in||'08:00';document.getElementById('ed-out').value=b.dataset.out||'';
 var st=b.dataset.st||'kosong';D.querySelectorAll('input[name=status]').forEach(function(r){r.checked=(r.value===st);});
 sync();D.showModal();});});
D.addEventListener('click',function(e){if(e.target===D)D.close();});})();
</script>@endpush
@endsection
