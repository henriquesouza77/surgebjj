import { fetchAPI } from './api.js';

function getSkeletonHTML() {
    return Array(4).fill(0).map(() => `
        <div class="skeleton-card skeleton"></div>
    `).join('');
}

function createProductCard(product) {
    const cleanImage = product.image ? product.image.replace(/\\/g, '/') : '';
    const imgUrl = cleanImage ? `/surgebjj/frontend/${cleanImage}` : '/surgebjj/frontend/assets/images/placeholder.jpg';
    
    const priceHtml = product.promotional_price 
        ? `<span style="text-decoration:line-through;color:#888;font-size:12px;margin-right:5px;">R$ ${parseFloat(product.price).toFixed(2).replace('.', ',')}</span> R$ ${parseFloat(product.promotional_price).toFixed(2).replace('.', ',')}`
        : `R$ ${parseFloat(product.price).toFixed(2).replace('.', ',')}`;

    return `
    <article class="product-card reveal">
        <div class="product-media" onclick="window.location.href='produto.php?id=${product.id}'">
            <img src="${imgUrl}" alt="${product.name}" loading="lazy" onerror="this.src='https://via.placeholder.com/300x300?text=Sem+Foto'">
            <button class="product-quick" onclick="event.stopPropagation(); window.addToCartClick(${product.id})">
                Adicionar Rápido
            </button>
        </div>
        <div class="product-info">
            <span class="product-subtitle">${product.category}</span>
            <a href="produto.php?id=${product.id}"><h3 class="product-name">${product.name}</h3></a>
            <div class="product-price">${priceHtml}</div>
        </div>
    </article>
    `;
}

export async function loadHomeSections() {
    const container = document.getElementById('home-sections');
    if (!container) return;

    // 1. Mostra o Skeleton Loading imediatamente
    container.innerHTML = `
        <section class="shell products-section">
            <div class="section-header">
                <div><span class="eyebrow">CARREGANDO</span><h2 class="section-title">Produtos</h2></div>
            </div>
            <div class="product-grid">${getSkeletonHTML()}</div>
        </section>
    `;

    try {
        const res = await fetchAPI('/products');
        const products = res.data || [];

        if (products.length === 0) {
            container.innerHTML = '<p style="text-align:center; padding: 50px;">Nenhum produto cadastrado.</p>';
            return;
        }

        const kimonos = products.filter(p => p.category === 'Kimonos');
        const rashguards = products.filter(p => p.category === 'Rash Guards');
        const nogi = products.filter(p => p.category === 'No-Gi');

        let html = '';

        if (kimonos.length > 0) {
            html += `
            <section class="shell products-section">
                <div class="section-header">
                    <div><span class="eyebrow">COLEÇÃO</span><h2 class="section-title">Kimonos</h2></div>
                    <a href="catalogo.php?cat=kimonos" class="btn btn-outline" style="padding:10px 15px; min-height:auto;">Ver Todos</a>
                </div>
                <div class="product-grid">${kimonos.slice(0, 4).map(createProductCard).join('')}</div>
            </section>`;
        }

        if (rashguards.length > 0) {
            html += `
            <section class="shell products-section" style="background:#f9f9f9; padding: 60px 40px; max-width: var(--max); margin: 0 auto;">
                <div class="section-header">
                    <div><span class="eyebrow">ALTA PERFORMANCE</span><h2 class="section-title">Rash Guards</h2></div>
                    <a href="catalogo.php?cat=rash-guards" class="btn btn-outline" style="padding:10px 15px; min-height:auto;">Ver Todos</a>
                </div>
                <div class="product-grid">${rashguards.slice(0, 4).map(createProductCard).join('')}</div>
            </section>`;
        }

        if (nogi.length > 0) {
            html += `
            <section class="shell products-section">
                <div class="section-header">
                    <div><span class="eyebrow">TREINO LIVRE</span><h2 class="section-title">No-Gi</h2></div>
                    <a href="catalogo.php?cat=no-gi" class="btn btn-outline" style="padding:10px 15px; min-height:auto;">Ver Todos</a>
                </div>
                <div class="product-grid">${nogi.slice(0, 4).map(createProductCard).join('')}</div>
            </section>`;
        }

        container.innerHTML = html;
        initScrollReveal();

        import('./cart.js').then(cartModule => {
            window.addToCartClick = cartModule.addToCart;
        });

    } catch (error) {
        console.error("Falha ao carregar produtos", error);
        container.innerHTML = `<p style="text-align:center; color:red;">Erro ao carregar a vitrine.</p>`;
    }
}

function initScrollReveal() {
    const reveals = document.querySelectorAll('.reveal');
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('active');
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.1 });
    reveals.forEach(reveal => observer.observe(reveal));
}

document.addEventListener('DOMContentLoaded', () => {
    loadHomeSections();
});