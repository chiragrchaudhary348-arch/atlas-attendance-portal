// ATLAS service worker: makes the site installable and shows a clear page when there is no internet.
// Attendance data (backend.php) is never stored here, so the app always shows live data.
const CACHE = 'atlas-v1';
const ICONS = ['icons/icon-192.png', 'icons/icon-512.png'];
const LIBS = ['cdn.tailwindcss.com', 'cdn.jsdelivr.net', 'fonts.googleapis.com', 'fonts.gstatic.com'];
const OFFLINE = `<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>ATLAS</title></head>
<body style="margin:0;min-height:100vh;display:grid;place-content:center;justify-items:center;gap:14px;padding:24px;text-align:center;background:#ECE4D6;color:#1F241C;font:16px/1.5 system-ui,sans-serif">
<img src="icons/icon-192.png" alt="" width="84" height="84" style="border-radius:20px"><h1 style="margin:0;font-size:22px">No connection</h1><p style="margin:0;max-width:300px">ATLAS needs the internet to show attendance. Check your connection and try again.</p>
<button onclick="location.reload()" style="min-height:48px;padding:0 24px;border:0;border-radius:12px;background:#3F463A;color:#F5EEE3;font:700 16px system-ui,sans-serif">Try again</button></body></html>`;

self.addEventListener('install', (e) => { e.waitUntil(caches.open(CACHE).then(c => c.addAll(ICONS)).then(() => self.skipWaiting())); });
self.addEventListener('activate', (e) => { e.waitUntil(caches.keys().then(keys => Promise.all(keys.filter(k => k !== CACHE).map(k => caches.delete(k)))).then(() => self.clients.claim())); });
self.addEventListener('fetch', (e) => {
    const req = e.request; if (req.method !== 'GET') return;
    const url = new URL(req.url);
    if (url.origin === location.origin) {
        if (url.pathname.endsWith('/backend.php')) return; // live data: straight to the server
        if (req.mode === 'navigate') { e.respondWith(fetch(req).catch(() => new Response(OFFLINE, { status: 503, headers: { 'Content-Type': 'text/html; charset=utf-8' } }))); return; }
        if (url.pathname.includes('/icons/')) e.respondWith(caches.match(req).then(hit => hit || fetch(req)));
        return;
    }
    // Fonts and libraries: open from the phone at once, refresh in the background.
    if (LIBS.includes(url.hostname)) {
        e.respondWith(caches.open(CACHE).then(async (c) => {
            const hit = await c.match(req);
            const fresh = fetch(req).then(res => { if (res.ok || res.type === 'opaque') c.put(req, res.clone()); return res; });
            if (hit) { e.waitUntil(fresh.catch(() => {})); return hit; }
            return fresh;
        }));
    }
});
