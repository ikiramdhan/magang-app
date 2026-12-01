// Service worker minimal: cukup agar bisa dipasang (PWA). Data selalu diambil dari server.
self.addEventListener('install', () => self.skipWaiting());
self.addEventListener('activate', (e) => e.waitUntil(self.clients.claim()));
self.addEventListener('fetch', () => {});
