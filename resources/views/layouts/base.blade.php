<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1,viewport-fit=cover">
<title>@yield('title', 'Magang DIKP')</title>
<meta name="theme-color" content="#1D4ED8">
<link rel="manifest" href="/manifest.webmanifest">
<link rel="apple-touch-icon" href="/icons/icon-192.png">
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap">
<link rel="stylesheet" href="/css/app.css?v={{ filemtime(public_path('css/app.css')) }}">
</head>
<body>
<a class="skip" href="#isi">Lewati ke konten</a>
<div class="bg" aria-hidden="true"><i></i><i></i><i></i></div>
@yield('body')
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
@stack('scripts')
</body>
</html>
