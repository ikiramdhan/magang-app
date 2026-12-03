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
<link rel="stylesheet" href="/css/app.css?v=1">
</head>
<body>
<a class="skip" href="#isi">Lewati ke konten</a>
@yield('body')
<script>if('serviceWorker' in navigator){navigator.serviceWorker.register('/sw.js')}</script>
<script>
document.addEventListener('submit',e=>{const b=e.target.querySelector('button:not([type=button])');if(b&&!e.defaultPrevented){setTimeout(()=>{b.disabled=true;b.classList.add('loading')},0)}});
</script>
@stack('scripts')
</body>
</html>
