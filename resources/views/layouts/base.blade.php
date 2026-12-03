<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1,viewport-fit=cover">
<title>@yield('title', 'Magang DIKP')</title>
<meta name="theme-color" content="#1D4ED8">
<meta name="csrf-token" content="{{ csrf_token() }}">
<link rel="manifest" href="/manifest.webmanifest">
<link rel="apple-touch-icon" href="/icons/icon-192.png">
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap">
<link rel="stylesheet" href="/css/app.css?v={{ filemtime(public_path('css/app.css')) }}">
</head>
<body>
<a class="skip" href="#isi">Lewati ke konten</a>
<div class="bg" aria-hidden="true"><i></i><i></i><i></i></div>
@yield('body')
<div class="iosg" id="iosg" hidden role="dialog" aria-label="Cara memasang aplikasi">
 <div class="iosg-card">
  <b id="iosgt">Pasang di iPhone</b>
  <ol id="iosgi" class="ios-only">
   <li><span class="n">1</span><span>Ketuk ikon <b>Bagikan</b> <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#1D4ED8" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="vertical-align:-3px"><path d="M12 3v12M8 7l4-4 4 4M5 12v7a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2v-7"/></svg> di bawah layar Safari</span></li>
   <li><span class="n">2</span><span>Geser ke bawah, pilih <b>Tambah ke Layar Utama</b></span></li>
   <li><span class="n">3</span><span>Ketuk <b>Tambah</b> di pojok kanan atas</span></li>
  </ol>
  <ol id="andi" hidden>
   <li><span class="n">1</span><span>Ketuk menu <b>&#8942;</b> (tiga titik) di pojok kanan atas Chrome</span></li>
   <li><span class="n">2</span><span>Pilih <b>Instal aplikasi</b> atau <b>Tambahkan ke layar utama</b></span></li>
   <li><span class="n">3</span><span>Ketuk <b>Instal</b> atau <b>Tambahkan</b>. Kalau pilihan itu tidak ada, aplikasi mungkin sudah terpasang: cari ikon <b>Magang DIKP</b> di layar utama atau daftar aplikasi.</span></li>
  </ol>
  <button type="button" class="btn p big" id="iosgx">Mengerti</button>
 </div>
 <div class="iosg-arrow" aria-hidden="true">&#8595;</div>
</div>
<aside class="pwa" id="pwa" hidden role="dialog" aria-label="Pasang aplikasi">
 <img src="/icons/icon-192.png" alt="" width="44" height="44">
 <div class="grow"><b>Pasang aplikasi Magang DIKP</b><div class="sm muted" id="pwatext">Buka lebih cepat dari layar utama, tampil layar penuh.</div></div>
 <button type="button" class="btn p s" id="pwago">Pasang</button>
 <button type="button" class="pwax" id="pwax" aria-label="Tutup">&times;</button>
</aside>
<script>
(()=>{const st=matchMedia('(display-mode: standalone)').matches||navigator.standalone===true;if(!st)return;
 document.documentElement.classList.add('app');
 document.querySelector('meta[name=viewport]').content='width=device-width,initial-scale=1,maximum-scale=1,user-scalable=no,viewport-fit=cover';
 ['gesturestart','gesturechange','gestureend'].forEach(t=>document.addEventListener(t,e=>e.preventDefault()));
 document.addEventListener('touchmove',e=>{if(e.touches.length>1)e.preventDefault()},{passive:false});
 let l=0;document.addEventListener('touchend',e=>{const n=Date.now();if(n-l<300)e.preventDefault();l=n},{passive:false});
})();
</script>
<script>if('serviceWorker' in navigator){navigator.serviceWorker.register('/sw.js')}</script>
<script>
document.addEventListener('submit',e=>{const b=e.target.querySelector('button:not([type=button])');if(b&&!e.defaultPrevented){setTimeout(()=>{b.disabled=true;b.classList.add('loading')},0)}});
</script>
<script>
(()=>{const rm=matchMedia('(prefers-reduced-motion:reduce)').matches;if(rm)return;
document.querySelectorAll('.stat b,.tile b').forEach(el=>{const m=el.textContent.trim().match(/^(\d+)(.*)$/);if(!m)return;const to=+m[1],rest=m[2];if(to<1)return;const t0=performance.now(),d=700;const f=t=>{const k=Math.min(1,(t-t0)/d),e=1-Math.pow(1-k,3);el.textContent=Math.round(to*e)+rest;if(k<1)requestAnimationFrame(f)};el.textContent='0'+rest;requestAnimationFrame(f)});
document.querySelectorAll('.bar i').forEach(i=>{const w=i.style.width;i.style.width='0';requestAnimationFrame(()=>requestAnimationFrame(()=>{i.style.width=w}))});
document.addEventListener('pointerdown',e=>{const b=e.target.closest('.btn');if(!b||b.disabled)return;const r=b.getBoundingClientRect(),s=document.createElement('span');s.className='rip';const z=Math.max(r.width,r.height)*2;s.style.cssText=`width:${z}px;height:${z}px;left:${e.clientX-r.left-z/2}px;top:${e.clientY-r.top-z/2}px`;b.appendChild(s);setTimeout(()=>s.remove(),600)});
})();
</script>
<script>
document.querySelectorAll('select').forEach(sel=>{
 const w=document.createElement('div');w.className='dd'+(sel.style.width==='auto'?' auto':'');sel.parentNode.insertBefore(w,sel);w.appendChild(sel);sel.classList.add('dd-native');sel.tabIndex=-1;
 const b=document.createElement('button');b.type='button';b.className='dd-btn';b.setAttribute('aria-haspopup','listbox');b.setAttribute('aria-expanded','false');
 b.innerHTML='<span class="dd-val"></span><svg class="dd-ch" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg>';
 const ul=document.createElement('ul');ul.className='dd-list';ul.setAttribute('role','listbox');
 w.append(b,ul);let hi=-1;
 const items=[...sel.options].map((o,i)=>{const li=document.createElement('li');li.setAttribute('role','option');li.textContent=o.textContent;li.dataset.i=i;if(o.disabled)li.className='off';ul.appendChild(li);return li});
 const paint=()=>{b.querySelector('.dd-val').textContent=sel.options[sel.selectedIndex]?.textContent||'';items.forEach((li,i)=>li.setAttribute('aria-selected',i===sel.selectedIndex))};
 const open=()=>{w.classList.add('open');b.setAttribute('aria-expanded','true');w.classList.toggle('up',b.getBoundingClientRect().bottom+ul.offsetHeight+16>innerHeight&&b.getBoundingClientRect().top>ul.offsetHeight);hi=sel.selectedIndex;mark()};
 const close=()=>{w.classList.remove('open');b.setAttribute('aria-expanded','false')};
 const mark=()=>items.forEach((li,i)=>{li.classList.toggle('hi',i===hi);if(i===hi)li.scrollIntoView({block:'nearest'})});
 const pick=i=>{if(sel.options[i]?.disabled)return;if(sel.selectedIndex!==i){sel.selectedIndex=i;sel.dispatchEvent(new Event('change',{bubbles:true}))}paint();close();b.focus()};
 b.onclick=()=>w.classList.contains('open')?close():open();
 ul.onclick=e=>{const li=e.target.closest('li');if(li)pick(+li.dataset.i)};
 b.onkeydown=e=>{const o=w.classList.contains('open');
  if(e.key==='ArrowDown'||e.key==='ArrowUp'){e.preventDefault();if(!o)return open();hi=Math.max(0,Math.min(items.length-1,hi+(e.key==='ArrowDown'?1:-1)));mark()}
  else if(e.key==='Enter'||e.key===' '){e.preventDefault();o?pick(hi):open()}
  else if(e.key==='Escape'&&o){e.preventDefault();close()}
  else if(e.key==='Tab'){close()}
  else if(e.key.length===1){const k=e.key.toLowerCase(),n=items.findIndex((li,i)=>i>hi&&li.textContent.toLowerCase().startsWith(k));const m=n>-1?n:items.findIndex(li=>li.textContent.toLowerCase().startsWith(k));if(m>-1){hi=m;o?mark():pick(m)}}};
 document.addEventListener('click',e=>{if(!w.contains(e.target))close()});
 sel.form?.addEventListener('reset',()=>setTimeout(paint));
 paint();
});
</script>
<script>
(()=>{
 const box=document.getElementById('pwa'),txt=document.getElementById('pwatext'),go=document.getElementById('pwago');
 const I='pwa-in';
 const flag=v=>{try{v?localStorage.setItem(I,'1'):0;return localStorage.getItem(I)==='1'}catch(e){return false}};
 const standalone=()=>{const s=matchMedia('(display-mode: standalone)').matches||navigator.standalone===true;if(s)flag(true);return s||flag(false)};
 const mine=!!document.querySelector('.nav');
 const ios=/iphone|ipad|ipod/i.test(navigator.userAgent)||(navigator.platform==='MacIntel'&&navigator.maxTouchPoints>1);
 let ev=null;const K='pwa-x';
 const snoozed=()=>{try{return Date.now()-(+localStorage.getItem(K)||0)<6048e5}catch(e){return false}};
 const hideBanner=(save)=>{box.hidden=true;if(save){try{localStorage.setItem(K,Date.now())}catch(e){}}};
 const setBtns=()=>document.querySelectorAll('[data-install]').forEach(b=>b.hidden=standalone());
 const help=ios=>{box.hidden=true;document.getElementById('iosgt').textContent=ios?'Pasang di iPhone':'Pasang di Android';document.getElementById('iosgi').hidden=!ios;document.getElementById('andi').hidden=ios;document.querySelector('.iosg-arrow').hidden=!ios;document.getElementById('iosg').hidden=false};
 const install=async()=>{
  if(ev){ev.prompt();const r=await ev.userChoice;ev=null;hideBanner(r.outcome!=='accepted');setBtns()}
  else help(ios);
 };
 addEventListener('beforeinstallprompt',e=>{e.preventDefault();ev=e;setBtns();if(mine&&!standalone()&&!snoozed())box.hidden=false});
 addEventListener('appinstalled',()=>{flag(true);ev=null;hideBanner(false);setBtns()});
 go.onclick=install;document.getElementById('iosgx').onclick=()=>{document.getElementById('iosg').hidden=true};document.getElementById('pwax').onclick=()=>hideBanner(true);
 document.addEventListener('click',e=>{if(e.target.closest('[data-install]')){install()}});
 if(mine&&ios&&!standalone()&&!snoozed()){txt.textContent='Pasang di layar utama supaya buka lebih cepat.';box.hidden=false}
 standalone();setBtns();
 if(navigator.getInstalledRelatedApps)navigator.getInstalledRelatedApps().then(a=>{if(a.length){flag(true);hideBanner(false);setBtns()}}).catch(()=>{});
})();
</script>
<script>
document.querySelectorAll('table').forEach(t=>{if(t.closest('.paper'))return;const h=[...t.querySelectorAll('thead th')].map(x=>x.textContent.trim());if(!h.length)return;t.classList.add('rt');t.querySelectorAll('tbody tr').forEach(tr=>[...tr.children].forEach((td,i)=>td.dataset.l=h[i]||''))});
</script>
<script>
(()=>{let box,img,cap,items=[],i=0,sx=0;
 const build=()=>{box=document.createElement('div');box.className='lb';box.hidden=true;box.setAttribute('role','dialog');box.setAttribute('aria-label','Pratinjau gambar');
  box.innerHTML='<button type="button" class="lb-x" aria-label="Tutup">&times;</button><button type="button" class="lb-p" aria-label="Sebelumnya">&#8249;</button><img alt=""><button type="button" class="lb-n" aria-label="Berikutnya">&#8250;</button><div class="lb-c"></div>';
  document.body.appendChild(box);img=box.querySelector('img');cap=box.querySelector('.lb-c');
  box.addEventListener('click',e=>{if(e.target.closest('.lb-p'))go(-1);else if(e.target.closest('.lb-n'))go(1);else if(e.target!==img)close()});
  img.addEventListener('click',()=>close());
  box.addEventListener('touchstart',e=>{sx=e.touches[0].clientX},{passive:true});
  box.addEventListener('touchend',e=>{const d=e.changedTouches[0].clientX-sx;if(Math.abs(d)>50)go(d<0?1:-1)},{passive:true})};
 const show=()=>{img.src=items[i].href;cap.textContent=items.length>1?(i+1)+' / '+items.length:'';box.classList.toggle('one',items.length<2)};
 const go=d=>{if(items.length<2)return;i=(i+d+items.length)%items.length;show()};
 const open=(list,k)=>{if(!box)build();items=list;i=k;show();box.hidden=false;document.body.style.overflow='hidden';history.pushState({lb:1},'')};
 const close=(pop)=>{if(!box||box.hidden)return;box.hidden=true;img.removeAttribute('src');document.body.style.overflow='';if(!pop&&history.state&&history.state.lb)history.back()};
 addEventListener('popstate',()=>close(true));
 addEventListener('keydown',e=>{if(!box||box.hidden)return;if(e.key==='Escape')close();if(e.key==='ArrowLeft')go(-1);if(e.key==='ArrowRight')go(1)});
 document.addEventListener('click',e=>{const a=e.target.closest('a[data-lb]');if(!a)return;e.preventDefault();const l=[...document.querySelectorAll('a[data-lb]')];open(l,l.indexOf(a))});
})();
</script>
@stack('scripts')
</body>
</html>
