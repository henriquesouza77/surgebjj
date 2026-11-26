<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Produto | SURGE</title>
  <link rel="stylesheet" href="assets/css/style.css">
  <style>
    .product-page { padding: 60px 0; display: grid; grid-template-columns: 1fr 1fr; gap: 60px; }
    .gallery { display: flex; flex-direction: column; gap: 15px; }
    .gallery-main { width: 100%; aspect-ratio: 1/1.06; background: #f8f8f8; border-radius: 4px; overflow: hidden; display: flex; align-items: center; justify-content: center; padding: 30px; position: relative; }
    .gallery-main img { width: 100%; height: 100%; object-fit: contain; transition: transform 0.3s; }
    .gallery-main:hover img { transform: scale(1.1); } /* Efeito Zoom */
    .gallery-thumbs { display: flex; gap: 10px; flex-wrap: wrap; }
    .gallery-thumbs img { width: 80px; height: 80px; object-fit: cover; border: 2px solid transparent; border-radius: 4px; cursor: pointer; background: #f8f8f8; padding: 5px; transition: border-color 0.2s; }
    .gallery-thumbs img.active { border-color: var(--navy); }
    .product-details { padding-top: 20px; }
    .product-details h1 { font-size: 36px; margin-bottom: 10px; letter-spacing: -0.05em; font-weight: 800; }
    .product-details .price { font-size: 24px; color: var(--navy); font-weight: bold; margin-bottom: 25px; }
    .desc { color: var(--muted); line-height: 1.8; margin-bottom: 30px; font-size: 15px; }
    .variants { margin-bottom: 30px; }
    .variants label { display: block; font-size: 12px; text-transform: uppercase; margin-bottom: 10px; font-weight: bold; letter-spacing: 1px; }
    .size-options { display: flex; gap: 10px; flex-wrap: wrap; }
    .size-btn { padding: 10px 20px; border: 1px solid var(--line); background: #fff; border-radius: 3px; font-size: 14px; cursor: pointer; transition: all 0.2s; }
    .size-btn:hover { border-color: var(--navy); }
    .size-btn.active { background: var(--navy); color: #fff; border-color: var(--navy); }
    .size-btn.disabled { opacity: 0.4; cursor: not-allowed; text-decoration: line-through; }
    .add-to-cart-btn { width: 100%; min-height: 55px; font-size: 14px; margin-top: 20px; }
    @media (max-width: 768px) { .product-page { grid-template-columns: 1fr; gap: 30px; } }
  </style>
</head>
<body>
  <div class="announcement">FRETE GRÁTIS ACIMA DE R$ 500 <span class="announcement-divider">|</span> TROCA FÁCIL EM 30 DIAS</div>

  <header class="site-header">
    <div class="shell header-content">
      <a href="index.php" class="logo"><span class="logo-text" style="color: var(--navy)">SURGE</span></a>
      <nav class="desktop-nav"><a href="catalogo.php">VOLTAR PARA A LOJA</a></nav>
      <div class="header-actions">
        <button class="icon-button" aria-label="Carrinho" onclick="window.openCart && window.openCart()">
          <svg class="ico" viewBox="0 0 24 24"><path d="M6 7h12l1 12H5L6 7z"/><path d="M9 7V5a3 3 0 0 1 6 0v2"/></svg>
          <span class="count hidden" id="cart-count">0</span>
        </button>
      </div>
    </div>
  </header>

  <main class="shell">
    <div class="product-page" id="product-container">
      <div style="text-align:center; grid-column:1/-1; padding: 100px 0;">Carregando produto...</div>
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
    import { addToCart } from './assets/js/cart.js';

    const urlParams = new URLSearchParams(window.location.search);
    const productId = urlParams.get('id');
    let selectedSize = null;
    let selectedVariantId = 0;
    let hasVariants = false;

    async function loadProduct() {
        if (!productId) {
            document.getElementById('product-container').innerHTML = '<p style="grid-column:1/-1;text-align:center;">Produto não encontrado.</p>';
            return;
        }

        try {
            const res = await fetchAPI(`/products/${productId}`);
            const p = res.data;

            const preco = p.promotional_price ? p.promotional_price : p.price;
            const precoAntigo = p.promotional_price ? `<span style="text-decoration:line-through;color:#888;font-size:16px;margin-right:10px;">R$ ${parseFloat(p.price).toFixed(2).replace('.', ',')}</span>` : '';
            
            // Gera as opções de tamanho como botões (estilo premium)
            let sizeButtons = '';
            if (p.variants && p.variants.length > 0) {
                hasVariants = true;
                p.variants.forEach(v => {
                    const isOutOfStock = v.stock_quantity <= 0;
                    sizeButtons += `
                        <button class="size-btn ${isOutOfStock ? 'disabled' : ''}" 
                                onclick="selectSize(this, '${v.size}', ${v.id})" 
                                ${isOutOfStock ? 'disabled' : ''}>
                            ${v.size}
                        </button>
                    `;
                });
            } else {
                sizeButtons = '<p>Tamanho único</p>';
            }

            // Galeria
            let mainImg = p.images && p.images.length > 0 ? `/surgebjj/frontend/${p.images[0].replace(/\\/g, '/')}` : 'https://via.placeholder.com/600x600?text=Sem+Foto';
            let thumbs = p.images.map((img, index) => {
                const cleanImg = img.replace(/\\/g, '/');
                return `<img src="/surgebjj/frontend/${cleanImg}" class="${index === 0 ? 'active' : ''}" onclick="changeImage(this, '/surgebjj/frontend/${cleanImg}')">`;
            }).join('');

            document.getElementById('product-container').innerHTML = `
                <div class="gallery">
                    <div class="gallery-main">
                        <img src="${mainImg}" id="main-image" alt="${p.name}">
                    </div>
                    <div class="gallery-thumbs">${thumbs}</div>
                </div>
                <div class="product-details">
                    <span class="eyebrow">${p.category}</span>
                    <h1>${p.name}</h1>
                    <div class="price">${precoAntigo} R$ ${parseFloat(preco).toFixed(2).replace('.', ',')}</div>
                    <p class="desc">${p.description || 'Kimono de alta performance desenvolvido para treinos intensos. Tecido resistente, corte anatômico e acabamento premium.'}</p>
                    
                    <div class="variants">
                        <label>Selecione o Tamanho</label>
                        <div class="size-options">${sizeButtons}</div>
                    </div>

                    <button class="btn btn-primary add-to-cart-btn" onclick="addProductToCart(${p.id})">
                        ADICIONAR AO CARRINHO
                    </button>
                </div>
            `;
        } catch (e) {
            document.getElementById('product-container').innerHTML = '<p style="grid-column:1/-1;text-align:center;color:red;">Erro ao carregar o produto.</p>';
        }
    }

    window.changeImage = function(el, url) {
        document.getElementById('main-image').src = url;
        document.querySelectorAll('.gallery-thumbs img').forEach(img => img.classList.remove('active'));
        el.classList.add('active');
    }

    window.selectSize = function(btn, size, variantId) {
        if (btn.classList.contains('disabled')) return;
        document.querySelectorAll('.size-btn').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        selectedSize = size;
        selectedVariantId = Number(variantId);
    }

    window.addProductToCart = function(id) {
        if (hasVariants && !selectedSize) return alert('Por favor, selecione um tamanho antes de adicionar.');
        addToCart(id, selectedVariantId);
    }

    document.addEventListener('DOMContentLoaded', () => {
        loadProduct();
    });
  </script>
</body>
</html>