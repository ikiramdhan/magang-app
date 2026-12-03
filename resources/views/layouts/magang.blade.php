@extends('layouts.base')
@section('body')
@php $unread = \App\Models\Notif::where('user_id', auth()->id())->whereNull('read_at')->count(); @endphp
<meta name="vapid" content="{{ \App\Support\Push::publicKey() }}">
<div class="m" id="isi">
 <x-flash/>
 @yield('content')
</div>
<nav class="nav">
 <a href="/magang" class="{{ ($active ?? '') === 'home' ? 'on' : '' }}"><x-icon name="beranda" :size="22"/>Beranda @if($unread)<span class="nbadge">{{ $unread }}</span>@endif</a>
 <a href="/magang/riwayat" class="{{ ($active ?? '') === 'riwayat' ? 'on' : '' }}"><x-icon name="riwayat" :size="22"/>Riwayat</a>
 <a href="/magang/profil" class="{{ ($active ?? '') === 'profil' ? 'on' : '' }}"><x-icon name="profil" :size="22"/>Profil</a>
</nav>
@push('scripts')
<script>
(async()=>{
 if(!('serviceWorker' in navigator&&'PushManager' in window&&'Notification' in window))return;
 const pub=document.querySelector('meta[name=vapid]')?.content,csrf=document.querySelector('meta[name=csrf-token]').content;
 const ask=document.getElementById('pushask'),btn=document.getElementById('pushbtn');
 const key=s=>{const p='='.repeat((4-s.length%4)%4),b=atob((s+p).replace(/-/g,'+').replace(/_/g,'/'));return Uint8Array.from([...b].map(c=>c.charCodeAt(0)))};
 const post=(u,ep)=>fetch(u,{method:'POST',credentials:'same-origin',headers:{'Content-Type':'application/json','X-CSRF-TOKEN':csrf,Accept:'application/json'},body:JSON.stringify({endpoint:ep})});
 const reg=await navigator.serviceWorker.ready;let sub=await reg.pushManager.getSubscription();
 const paint=()=>{const on=!!sub&&Notification.permission==='granted';
  if(ask)ask.hidden=on||Notification.permission==='denied';
  if(btn){btn.hidden=false;btn.querySelector('span').textContent=Notification.permission==='denied'?'Notifikasi diblokir di browser':(on?'Matikan notifikasi':'Aktifkan notifikasi');btn.disabled=Notification.permission==='denied'}};
 const enable=async()=>{try{if(await Notification.requestPermission()!=='granted')return paint();sub=sub||await reg.pushManager.subscribe({userVisibleOnly:true,applicationServerKey:key(pub)});await post('/magang/push/daftar',sub.endpoint)}catch(e){}paint()};
 const disable=async()=>{try{if(sub){await post('/magang/push/hapus',sub.endpoint);await sub.unsubscribe();sub=null}}catch(e){}paint()};
 document.getElementById('pushgo')?.addEventListener('click',enable);
 btn?.addEventListener('click',()=>sub&&Notification.permission==='granted'?disable():enable());
 if(sub&&Notification.permission==='granted')post('/magang/push/daftar',sub.endpoint);
 paint();
})();
</script>
@endpush
@endsection
