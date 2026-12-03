// Service worker: agar bisa dipasang (PWA) dan menampilkan notifikasi push.
// Push dikirim tanpa isi; isinya diambil dari server saat push diterima.
self.addEventListener('install', () => self.skipWaiting());
self.addEventListener('activate', (e) => e.waitUntil(self.clients.claim()));
self.addEventListener('fetch', () => {});

self.addEventListener('push', (e) => {
  e.waitUntil((async () => {
    let n = { title: 'Magang DIKP', body: 'Ada pembaruan untuk kamu.', url: '/magang' };
    try {
      const r = await fetch('/magang/notif', { credentials: 'include', headers: { Accept: 'application/json' } });
      if (r.ok) { const j = await r.json(); if (j && j.title) n = j; }
    } catch (_) {}
    await self.registration.showNotification(n.title, {
      body: n.body || '', icon: '/icons/icon-192.png', badge: '/icons/icon-192.png',
      tag: 'magang-' + (n.id || 'baru'), data: { url: n.url || '/magang' },
    });
  })());
});

self.addEventListener('notificationclick', (e) => {
  e.notification.close();
  const url = (e.notification.data && e.notification.data.url) || '/magang';
  e.waitUntil(self.clients.matchAll({ type: 'window', includeUncontrolled: true }).then((list) => {
    for (const c of list) { if ('focus' in c) { c.navigate(url); return c.focus(); } }
    return self.clients.openWindow(url);
  }));
});
