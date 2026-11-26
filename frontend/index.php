<?php
spl_autoload_register(function ($class) {
    $prefixes = ['App\\' => __DIR__ . '/../Backend/app/', 'Config\\' => __DIR__ . '/../Backend/config/'];
    foreach ($prefixes as $prefix => $base_dir) {
        $len = strlen($prefix);
        if (strncmp($prefix, $class, $len) === 0) {
            $relative_class = substr($class, $len);
            $file = $base_dir . str_replace('\\', '/', $relative_class) . '.php';
            if (file_exists($file)) require $file;
            break;
        }
    }
});

use App\Helpers\Env;
use App\Models\Product;

Env::load(__DIR__ . '/../Backend/.env');

$productModel = new Product();
$kimonos = $productModel->getByCategory('kimonos');
$rashguards = $productModel->getByCategory('rash-guards');
$nogi = $productModel->getByCategory('no-gi');

// Função para montar os cards com TODOS os detalhes do template
function renderCard($p) {
    $cleanImage = $p['image'] ? str_replace('\\', '/', $p['image']) : '';
    $image = $cleanImage ? $cleanImage : 'https://via.placeholder.com/300x300?text=Sem+Foto';
    $price = $p['promotional_price'] > 0 
        ? '<del>R$ ' . number_format((float)$p['price'], 2, ',', '.') . '</del> R$ ' . number_format((float)$p['promotional_price'], 2, ',', '.') 
        : 'R$ ' . number_format((float)$p['price'], 2, ',', '.');
    
    // Simulando as tags de coleção
    $tag = 'CORE COLLECTION'; 
    if (stripos($p['name'], 'Flow') !== false) $tag = 'FLOW COLLECTION';
    if (stripos($p['name'], 'Tech') !== false) $tag = 'TRAINING';
    if (stripos($p['name'], 'Heritage') !== false) $tag = 'HERITAGE';

    return '
    <article class="product-card">
        <div class="product-media">
            <a href="produto.php?id=' . $p['id'] . '">
                <img src="' . $image . '" alt="' . htmlspecialchars($p['name']) . '" loading="lazy">
            </a>
            <span class="product-tag">' . $tag . '</span>
            <button class="favorite" aria-label="Favoritar">
                <svg class="ico" viewBox="0 0 24 24"><path d="M12 21s-6.7-4.3-9.3-8.1C.5 9.5 2.1 5.1 6.1 5.1c2.3 0 3.8 1.3 4.9 2.9 1.1-1.6 2.6-2.9 4.9-2.9 4 0 5.6 4.4 3.4 7.8C18.7 16.7 12 21 12 21z"/></svg>
            </button>
        </div>
        <div class="product-info">
            <span class="product-subtitle">' . htmlspecialchars($p['category']) . '</span>
            <a href="produto.php?id=' . $p['id'] . '"><h3 class="product-name">' . htmlspecialchars($p['name']) . '</h3></a>
            <div class="product-price">' . $price . '</div>
            <div class="swatches">
                <span class="swatch" style="background:#fff;"></span>
                <span class="swatch" style="background:#142844;"></span>
                <span class="swatch selected" style="background:#15191d;"></span>
            </div>
        </div>
    </article>';
}

// Carrossel
$carrosselDir = __DIR__ . '/assets/images/carrossel/';
$carrosselImages = [];
if (is_dir($carrosselDir)) {
    $files = glob($carrosselDir . '*.{jpg,jpeg,png,webp,JPG,JPEG,PNG,WEBP}', GLOB_BRACE);
    if ($files) {
        foreach ($files as $file) {
            $carrosselImages[] = ['url' => 'assets/images/carrossel/' . basename($file), 'name' => 'Tecnologia SURGE'];
        }
    }
}
if (count($carrosselImages) === 0) {
    $carrosselImages[] = [
        'url' => 'assets/images/products/01_KIMONOS/GI-FLOW-BLACK/01_frente.png',
        'name' => 'Kimono SURGE'
    ];
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#faf9f7">
  <meta name="description" content="SURGE - uma nova proposta de equipamentos de Jiu-Jitsu. Explore kimonos, rash guards e No-Gi na coleção da marca.">
  <title>SURGE | Kimonos & No-Gi</title>
  <link rel="icon" type="image/svg+xml" href="data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHZpZXdCb3g9IjAgMCAxNzEgODciPjxwYXRoIGQ9Ik0xMjggNDggTDg1IDcgTDE2IDcyIEw4IDc2IEgzMiBMODQgMjcgTDEwNyA0NiBaIiBmaWxsPSJjdXJyZW50Q29sb3IiLz48cGF0aCBkPSJNMzggNzYgSDYyIEw3OSA2MSBMODYgNTkgTDEwOSA3NiBIMTYyIEwxNTAgNzAgTDE0MCA2MSBIMTE1IEw4NSA0MyBMNTggNTggWiIgZmlsbD0iY3VycmVudENvbG9yIi8+PC9zdmc+">
  <link rel="manifest" href="manifest.json">
  <link rel="stylesheet" href="assets/css/index.css">
  <!-- GSAP e ScrollTrigger -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js"></script>
  <!-- GSAP e ScrollTrigger -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js"></script>
<!-- Lenis para Scroll Suave -->
<script src="https://cdn.jsdelivr.net/gh/studio-freight/lenis@1.0.29/bundled/lenis.min.js"></script>


</head>
<body>
  <!-- LOADING SCREEN -->
    <div class="loading-screen" id="loading-screen">
        <svg class="loading-logo" viewBox="0 0 171 87" xmlns="http://www.w3.org/2000/svg">
            <path d="M128 48 L85 7 L16 72 L8 76 H32 L84 27 L107 46 Z" fill="currentColor"/>
            <path d="M38 76 H62 L79 61 L86 59 L109 76 H162 L150 70 L140 61 H115 L85 43 L58 58 Z" fill="currentColor"/>
        </svg>
        <span class="loading-text">SURGE</span>
        <div class="loading-bar"></div>
    </div>



  <div class="announcement">SURGE - COLEÇÃO CONCEITUAL <span class="announcement-divider">/</span> SITE DE DEMONSTRAÇÃO</div>

  <header class="site-header" id="site-header">
    <div class="shell header-content">
      <button class="icon-button mobile-only" type="button" aria-label="Abrir menu" aria-expanded="false" onclick="var n=document.getElementById('mobile-nav'); n.hidden=!n.hidden; this.setAttribute('aria-expanded', String(!n.hidden));">
        <svg class="ico" viewBox="0 0 24 24"><path d="M3 7h18M3 12h18M3 17h18"/></svg>
      </button>
      <a href="index.php" class="logo">
        <svg class="logo-symbol" viewBox="0 0 171 87" fill="none" xmlns="http://www.w3.org/2000/svg" style="fill: var(--navy)">
          <path d="M128 48 L85 7 L16 72 L8 76 H32 L84 27 L107 46 Z" fill="currentColor"/>
          <path d="M38 76 H62 L79 61 L86 59 L109 76 H162 L150 70 L140 61 H115 L85 43 L58 58 Z" fill="currentColor"/>
        </svg>
        <span class="logo-text" style="color: var(--navy)">SURGE</span>
      </a>
      <nav class="desktop-nav">
        <a href="catalogo.php?cat=kimonos">KIMONOS</a>
        <a href="catalogo.php?cat=rash-guards">RASH GUARDS</a>
        <a href="catalogo.php?cat=no-gi">NO-GI</a>
        <a href="catalogo.php">COLEÇÃO</a>
      </nav>
      <div class="header-actions">
        <button class="icon-button desktop-action" type="button" aria-label="Buscar produtos" onclick="window.location.href='catalogo.php'">
          <svg class="ico" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="m16.5 16.5 5 5"/></svg>
        </button>
        <a href="login.php" class="icon-button" aria-label="Minha Conta">
          <svg class="ico" viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
        </a>
        <button class="icon-button" aria-label="Carrinho" onclick="window.openCart && window.openCart()">
          <svg class="ico" viewBox="0 0 24 24"><path d="M6 7h12l1 12H5L6 7z"/><path d="M9 7V5a3 3 0 0 1 6 0v2"/></svg>
          <span class="count hidden" id="cart-count">0</span>
        </button>
      </div>
    </div>
    <nav class="mobile-nav" id="mobile-nav" aria-label="Menu para dispositivos móveis" hidden>
      <a href="index.php">Início</a>
      <a href="catalogo.php?cat=kimonos">Kimonos</a>
      <a href="catalogo.php?cat=rash-guards">Rash guards</a>
      <a href="catalogo.php?cat=no-gi">No-Gi</a>
      <a href="catalogo.php">Ver coleção</a>
    </nav>
  </header>

  <main>
    <section class="hero">
      <div class="shell hero-grid">
        <div class="hero-copy">
          <span class="eyebrow">FLOW COLLECTION / SURGE 01</span>
          <h1 class="reveal">Seu jogo.<br>Seu ritmo.</h1>
          <p>Design limpo, identidade forte e uma coleção feita para acompanhar cada treino. Kimonos e No-Gi para treinar com identidade, conforto e sem excessos.</p>
          <a href="catalogo.php" class="btn btn-primary">VER KIMONOS <svg class="ico" viewBox="0 0 24 24"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a>
          <div class="hero-sidenote">FLOW COLLECTION / SURGE 01</div>
        </div>
        
     <!-- NOVO ACORDEÃO DE IMAGENS (COM BOTÕES PARA IPHONE) -->
          <div class="hero-accordion" id="premium-accordion">
              <?php foreach ($carrosselImages as $index => $img): ?>
              <button class="accordion-item <?= $index === 0 ? 'active' : '' ?>" data-index="<?= $index ?>" type="button">
                  <img src="<?= $img['url'] ?>" alt="<?= htmlspecialchars($img['name']) ?>" loading="<?= $index === 0 ? 'eager' : 'lazy' ?>">
                  <div class="accordion-overlay"></div>
                  <span class="accordion-title"><?= htmlspecialchars($img['name']) ?></span>
              </button>
              <?php endforeach; ?>
          </div>
    </section>

    <section class="shell category-section">
      <div class="categories">
        <a href="catalogo.php?cat=kimonos" class="category-tile">
          <img src="assets/images/products/01_KIMONOS/GI-FLOW-BLACK/01_frente.png" alt="Kimonos">
          <div class="category-label">Kimonos <span>FLOW / CORE / PRO</span></div>
        </a>
        <a href="catalogo.php?cat=rash-guards" class="category-tile">
          <img src="assets/images/products/02_RASH_GUARDS/RASH-FLOW-NAVY/01_frente.png" alt="Rash Guards">
          <div class="category-label">Rash guards <span>SHORT SLEEVE / LONG SLEEVE</span></div>
        </a>
        <a href="catalogo.php?cat=no-gi" class="category-tile">
          <img src="assets/images/products/02_RASH_GUARDS/RASH-CONTRAST/01_frente.png" alt="No-Gi">
          <div class="category-label">No-Gi <span>COMPLETE SEU KIT</span></div>
        </a>
      </div>
    </section>

    <?php if (count($kimonos) > 0): ?>
    <section class="shell products-section">
      <div class="section-header">
        <div><span class="eyebrow">COLEÇÃO</span><h2 class="section-title">Kimonos</h2></div>
        <a href="catalogo.php?cat=kimonos" class="btn btn-outline" style="padding:10px 15px; min-height:auto;">Ver Todos</a>
      </div>
      <div class="product-grid">
        <?php foreach (array_slice($kimonos, 0, 4) as $p) echo renderCard($p); ?>
      </div>
      <div class="collection-actions"><a href="catalogo.php?cat=kimonos" class="btn btn-outline">Todos os kimonos</a></div>
    </section>
    <?php endif; ?>

    <section class="editorial-promo">
      <div class="shell editorial-promo-grid">
        <div class="editorial-promo-image" role="img" aria-label="Kimono branco SURGE apresentado em manequim"></div>
        <div class="editorial-promo-text">
          <span class="eyebrow eyebrow-accent">Os detalhes contam</span>
          <h2>De perto<br>é ainda melhor.</h2>
          <p>Veja o tecido, o bordado, a gola, as costas. Cada modelo tem uma galeria para você explorar.</p>
          <a class="btn btn-outline" href="catalogo.php?cat=kimonos">Explorar a coleção</a>
        </div>
      </div>
    </section>

    <?php if (count($rashguards) > 0): ?>
    <section class="shell products-section" style="background:#f9f9f9; padding: 60px 40px; max-width: var(--max); margin: 0 auto;">
      <div class="section-header">
        <div><span class="eyebrow">ALTA PERFORMANCE</span><h2 class="section-title">Rash Guards</h2></div>
        <a href="catalogo.php?cat=rash-guards" class="btn btn-outline" style="padding:10px 15px; min-height:auto;">Ver Todos</a>
      </div>
      <div class="product-grid">
        <?php foreach (array_slice($rashguards, 0, 4) as $p) echo renderCard($p); ?>
      </div>
    </section>
    <?php endif; ?>

    <?php if (count($nogi) > 0): ?>
    <section class="shell products-section">
      <div class="section-header">
        <div><span class="eyebrow">TREINO LIVRE</span><h2 class="section-title">No-Gi</h2></div>
        <a href="catalogo.php?cat=no-gi" class="btn btn-outline" style="padding:10px 15px; min-height:auto;">Ver Todos</a>
      </div>
      <div class="product-grid">
        <?php foreach (array_slice($nogi, 0, 4) as $p) echo renderCard($p); ?>
      </div>
      <div class="collection-actions"><a href="catalogo.php?cat=no-gi" class="btn btn-outline">Ver No-Gi</a></div>
    </section>
    <?php endif; ?>

    <section class="story-band">
      <div class="shell story-layout">
        <div class="story-art" role="img" aria-label="Apresentação conceitual do kimono SURGE em manequim"></div>
        <div class="story-copy">
          <span class="eyebrow eyebrow-accent">O que move a SURGE</span>
          <h2>Sem barulho.<br>Só Jiu-Jitsu.</h2>
          <p>Peças com assinatura própria, cores que funcionam no tatame e detalhes bem resolvidos. Sem precisar inventar moda.</p>
          <a href="catalogo.php" class="link-arrow">Explorar coleção</a>
        </div>
      </div>
    </section>

  </main>

  <footer class="footer">
    <div class="shell footer-top">
      <div class="footer-brand">
        <div class="footer-logo">
          <svg viewBox="0 0 171 87" aria-hidden="true">
            <path d="M128 48 L85 7 L16 72 L8 76 H32 L84 27 L107 46 Z" fill="currentColor"/>
            <path d="M38 76 H62 L79 61 L86 59 L109 76 H162 L150 70 L140 61 H115 L85 43 L58 58 Z" fill="currentColor"/>
          </svg>
          <span>SURGE</span>
        </div>
        <p>Jiu-Jitsu equipment.<br>Essencial no design. Intencional em cada detalhe.</p>
      </div>
      <div class="footer-links">
        <h3>Explorar</h3>
        <a href="catalogo.php?cat=kimonos">Kimonos</a>
        <a href="catalogo.php?cat=rash-guards">Rash guards</a>
        <a href="catalogo.php?cat=no-gi">No-Gi</a>
      </div>
      <div class="footer-links">
        <h3>Informações</h3>
        <a href="index.php">Sobre a SURGE</a>
        <a href="catalogo.php">Guia de tamanhos</a>
        <a href="checkout.php">Entrega e devoluções</a>
      </div>
      <div class="footer-news">
        <h3>Fique por dentro</h3>
        <p>Conheça a direção da próxima coleção SURGE.</p>
        <form class="newsletter" onsubmit="event.preventDefault(); alert('Cadastro ilustrativo');">
          <input name="email" type="email" placeholder="Seu melhor e-mail" aria-label="E-mail" required>
          <button type="submit" aria-label="Cadastrar interesse">
            <svg class="ico" viewBox="0 0 24 24"><path d="M4 12h16m-7-7 7 7-7 7"/></svg>
          </button>
        </form>
      </div>
    </div>
    <div class="footer-bottom shell"><span>© 2026 SURGE - Projeto conceitual</span><span>Design for the mat. Built with intention.</span></div>
  </footer>

  <!-- CARRINHO -->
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

  <script type="module" src="assets/js/carrossel.js"></script>
  <script type="module" src="assets/js/cart.js"></script>
  <script type="module" src="assets/js/animacoes.js"></script>
</body>
</html>

