const CACHE_NAME = 'surge-cache-v1';
const urlsToCache = [
    '/surgebjj/frontend/index.php',
    '/surgebjj/frontend/assets/css/style.css',
    '/surgebjj/frontend/assets/js/carrossel.js',
    '/surgebjj/frontend/assets/js/cart.js',
    '/surgebjj/frontend/assets/js/api.js',
    '/surgebjj/frontend/manifest.json'
];
 
// Instala o Service Worker e salva os arquivos no cache
self.addEventListener('install', event => {
    event.waitUntil(
        caches.open(CACHE_NAME)
            .then(cache => {
                console.log('Cache aberto com sucesso');
                return cache.addAll(urlsToCache);
            })
            .then(() => self.skipWaiting())
    );
});

// Ativa e limpa caches antigos
self.addEventListener('activate', event => {
    event.waitUntil(
        caches.keys().then(cacheNames => {
            return Promise.all(
                cacheNames.map(cacheName => {
                    if (cacheName !== CACHE_NAME) {
                        console.log('Limpando cache antigo:', cacheName);
                        return caches.delete(cacheName);
                    }
                })
            );
        })
    );
});

// Intercepta as requisições (Network First, Fallback to Cache)
self.addEventListener('fetch', event => {
    // Ignora requisições da API (para não cachear dados dinâmicos como carrinho)
    if (event.request.url.includes('/api/')) {
        return;
    }

    event.respondWith(
        fetch(event.request)
            .then(response => {
                // Se a rede funcionar, atualiza o cache
                const responseClone = response.clone();
                caches.open(CACHE_NAME).then(cache => {
                    cache.put(event.request, responseClone);
                });
                return response;
            })
            .catch(() => {
                // Se falhar (offline), busca do cache
                return caches.match(event.request);
            })
    );
});