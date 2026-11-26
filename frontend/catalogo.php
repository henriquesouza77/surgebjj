<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Catálogo | SURGE</title>
  <link rel="stylesheet" href="assets/css/style.css">
  <style>
    .catalog-header { padding: 60px 0 30px; border-bottom: 1px solid var(--line); margin-bottom: 30px; }
    .catalog-layout { display: grid; grid-template-columns: 250px 1fr; gap: 40px; padding-bottom: 80px; }
    .filter-group { margin-bottom: 30px; }
    .filter-group h3 { font-size: 14px; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 15px; border-bottom: 1px solid var(--line); padding-bottom: 10px; }
    .filter-group ul { list-style: none; padding: 0; margin: 0; }
    .filter-group li { margin-bottom: 10px; }
    .filter-group a { font-size: 14px; color: var(--muted); transition: color 0.2s; }
    .filter-group a:hover, .filter-group a.active { color: var(--navy); font-weight: bold; }
    .search-box { position: relative; margin-bottom: 30px; }
    .search-box input { width: 100%; padding: 12px 15px 12px 40px; border: 1px solid var(--line); border-radius: 3px; font-size: 14px; }
    .search-box svg { position: absolute; left: 12px; top: 50%; transform: translateY(-50%); width: 18px; height: 18px; color: var(--muted); }
    @media (max-width: 768px) { .catalog-layout { grid-template-columns: 1fr; } }
  </style>
</head>
<body>
  <div class="announcement">FRETE GRÁTIS ACIMA DE R$ 500 <span class="announcement-divider">|</span> TROCA FÁCIL EM 30 DIAS</div>

  <header class="site-header">
    <div class="shell header-content">
      <a href="index.php" class="logo">
        <span class="logo-text" style="color: var(--navy)">SURGE</span>
      </a>
      <nav class="desktop-nav">
        <a href="catalogo.php?cat=kimonos" class="<?= ($_GET['cat'] ?? '') == 'kimonos' ? 'active' : '' ?>">KIMONOS</a>
        <a href="catalogo.php?cat=rash-guards" class="<?= ($_GET['cat'] ?? '') == 'rash-guards' ? 'active' : '' ?>">RASH GUARDS</a>
        <a href="catalogo.php?cat=no-gi" class="<?= ($_GET['cat'] ?? '') == 'no-gi' ? 'active' : '' ?>">NO-GI</a>
        <a href="catalogo.php" class="<?= !isset($_GET['cat']) ? 'active' : '' ?>">COLEÇÃO</a>
      </nav>
      <div class="header-actions">
        <button class="icon-button" aria-label="Carrinho" onclick="window.openCart && window.openCart()">
          <svg class="ico" viewBox="0 0 24 24"><path d="M6 7h12l1 12H5L6 7z"/><path d="M9 7V5a3 3 0 0 1 6 0v2"/></svg>
          <span class="count hidden" id="cart-count">0</span>
        </button>
      </div>
    </div>
  </header>

  <main class="shell">
    <div class="catalog-header">
      <span class="eyebrow">CATÁLOGO</span>
      <h1 class="section-title" id="catalog-title">Todos os Produtos</h1>
    </div>

    <div class="catalog-layout">
      <!-- Sidebar de Filtros -->
      <aside>
        <div class="search-box">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
          <input type="text" id="search-input" placeholder="Buscar produto..." value="<?= htmlspecialchars($_GET['q'] ?? '') ?>">
        </div>
        
        <div class="filter-group">
          <h3>Categorias</h3>
          <ul>
            <li><a href="catalogo.php" class="<?= !isset($_GET['cat']) ? 'active' : '' ?>">Todos</a></li>
            <li><a href="catalogo.php?cat=kimonos" class="<?= ($_GET['cat'] ?? '') == 'kimonos' ? 'active' : '' ?>">Kimonos</a></li>
            <li><a href="catalogo.php?cat=rash-guards" class="<?= ($_GET['cat'] ?? '') == 'rash-guards' ? 'active' : '' ?>">Rash Guards</a></li>
            <li><a href="catalogo.php?cat=no-gi" class="<?= ($_GET['cat'] ?? '') == 'no-gi' ? 'active' : '' ?>">No-Gi</a></li>
          </ul>
        </div>
      </aside>

      <!-- Grid de Produtos -->
      <div>
        <div class="product-grid" id="catalog-grid">
          <!-- Skeleton Loading -->
          <div class="skeleton-card skeleton" style="height:300px;"></div>
          <div class="skeleton-card skeleton" style="height:300px;"></div>
          <div class="skeleton-card skeleton" style="height:300px;"></div>
        </div>
      </div>
    </div>
  </main>

  <!-- OVERLAY E GAVETA DO CARRINHO -->
  <div class="overlay cart-overlay" id="cart-overlay" onclick="window.closeCart()" hidden></div>
  <aside class="drawer cart-drawer" id="cart-drawer" role="dialog" aria-modal="true" aria-labelledby="cart-title" hidden>
    <div class="drawer-head cart-header">
      <h3 id="cart-title">Seu Carrinho</h3>
      <button class="cart-close" onclick="window.closeCart()">
        <svg class="ico" viewBox="0 0 24 24"><path d="M18 6 6 18M6 6l12 12"/></svg>
      </button>
    </div>
    <div class="drawer-body cart-items" id="cart-items"></div>
    <div class="drawer-foot cart-footer">
      <div class="cart-total"><span>Total</span><span id="cart-total-price">R$ 0,00</span></div>
      <a href="checkout.php" class="btn btn-primary" style="width:100%;">FINALIZAR COMPRA</a>
    </div>
  </aside>

  <script type="module">
    import { fetchAPI } from './assets/js/api.js';
    import './assets/js/cart.js';

    const urlParams = new URLSearchParams(window.location.search);
    const category = urlParams.get('cat') || '';
    const search = urlParams.get('q') || '';

    async function loadCatalog() {
        const grid = document.getElementById('catalog-grid');
        try {
            // Monta a URL da API com os filtros
            let endpoint = '/products?';
            if (category) endpoint += `cat=${category}&`;
            if (search) endpoint += `q=${search}&`;

            const res = await fetchAPI(endpoint);
            const products = res.data || [];

            // Atualiza o título da página
            if (category) {
                document.getElementById('catalog-title').innerText = category.replace('-', ' ').toUpperCase();
            } else if (search) {
                document.getElementById('catalog-title').innerText = `Resultados para: "${search}"`;
            }

            if (products.length === 0) {
                grid.innerHTML = '<p style="grid-column:1/-1; text-align:center; padding: 50px;">Nenhum produto encontrado.</p>';
                return;
            }

            grid.innerHTML = products.map(product => {
                const cleanImage = product.image ? product.image.replace(/\\/g, '/') : '';
                const imgUrl = cleanImage ? `/surgebjj/frontend/${cleanImage}` : 'https://via.placeholder.com/300x300?text=Sem+Foto';
                
                const priceHtml = product.promotional_price 
                    ? `<span style="text-decoration:line-through;color:#888;font-size:12px;margin-right:5px;">R$ ${parseFloat(product.price).toFixed(2).replace('.', ',')}</span> R$ ${parseFloat(product.promotional_price).toFixed(2).replace('.', ',')}`
                    : `R$ ${parseFloat(product.price).toFixed(2).replace('.', ',')}`;

                return `
                <article class="product-card reveal active">
                    <div class="product-media" onclick="window.location.href='produto.php?id=${product.id}'">
                        <img src="${imgUrl}" alt="${product.name}" loading="lazy" onerror="this.src='https://via.placeholder.com/300x300?text=Sem+Foto'">
                        <button type="button" class="product-quick" onclick="event.stopPropagation(); window.location.href='produto.php?id=${product.id}'">
                            Escolher tamanho
                        </button>
                    </div>
                    <div class="product-info">
                        <span class="product-subtitle">${product.category}</span>
                        <a href="produto.php?id=${product.id}"><h3 class="product-name">${product.name}</h3></a>
                        <div class="product-price">${priceHtml}</div>
                    </div>
                </article>
                `;
            }).join('');

        } catch (e) {
            grid.innerHTML = `<p style="grid-column:1/-1; color:red; text-align:center;">Erro ao carregar catálogo.</p>`;
        }
    }

    // Busca em tempo real (enquanto digita)
    let searchTimeout;
    document.getElementById('search-input').addEventListener('input', (e) => {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(() => {
            const query = e.target.value;
            const newUrl = new URL(window.location);
            if (query) newUrl.searchParams.set('q', query);
            else newUrl.searchParams.delete('q');
            window.history.pushState({}, '', newUrl);
            loadCatalog();
        }, 500); // Espera 500ms após parar de digitar
    });

    document.addEventListener('DOMContentLoaded', () => {
        loadCatalog();
    });
  </script>
</body>
</html>