import { fetchAPI } from './api.js';

const currency = new Intl.NumberFormat('pt-BR', {
    style: 'currency',
    currency: 'BRL'
});

export async function updateCartCount() {
    try {
        const cart = await fetchAPI('/cart');
        const countEl = document.getElementById('cart-count');
        if (countEl) {
            countEl.textContent = cart.cart_count;
            countEl.classList.toggle('hidden', Number(cart.cart_count) === 0);
        }
        renderCartItems(cart.data, cart.total);
        return cart;
    } catch (error) {
        renderCartError(error);
        return null;
    }
}

export async function addToCart(productId, variantId = 0) {
    try {
        await fetchAPI('/cart/add', {
            method: 'POST',
            body: JSON.stringify({
                product_id: Number(productId),
                variant_id: Number(variantId),
                quantity: 1
            })
        });

        const countEl = document.getElementById('cart-count');
        if (countEl) {
            countEl.classList.add('bump');
            setTimeout(() => countEl.classList.remove('bump'), 300);
        }

        await updateCartCount();
        openCart();
    } catch (error) {
        alert(error.message || 'Não foi possível adicionar o produto ao carrinho.');
    }
}

function renderCartItems(items, total) {
    const container = document.getElementById('cart-items');
    const totalEl = document.getElementById('cart-total-price');
    if (!container) return;

    if (!items || items.length === 0) {
        container.innerHTML = '<p class="cart-empty">Seu carrinho está vazio.</p>';
        if (totalEl) totalEl.textContent = currency.format(0);
        return;
    }

    container.innerHTML = items.map((item) => {
        const product = item.product;
        const variantLabel = item.variant
            ? `<p>${escapeHtml(item.variant.color)} · Tam. ${escapeHtml(item.variant.size)}</p>`
            : '';
        const imagePath = product.image
            ? `/surgebjj/frontend/${product.image.replace(/\\/g, '/')}`
            : '/surgebjj/frontend/assets/images/placeholder.jpg';

        return `
            <article class="cart-item">
                <img src="${escapeHtml(imagePath)}" alt="${escapeHtml(product.name)}">
                <div class="cart-item-info">
                    <div class="cart-item-details">
                        <h4>${escapeHtml(product.name)}</h4>
                        ${variantLabel}
                        <p>${currency.format(Number(item.subtotal))}</p>
                        <div class="cart-quantity" aria-label="Quantidade">
                            <button type="button" data-cart-action="decrease" data-product-id="${product.id}" data-variant-id="${item.variant_id}" data-quantity="${item.quantity}" aria-label="Diminuir quantidade" ${item.quantity <= 1 ? 'disabled' : ''}>−</button>
                            <span>${item.quantity}</span>
                            <button type="button" data-cart-action="increase" data-product-id="${product.id}" data-variant-id="${item.variant_id}" data-quantity="${item.quantity}" aria-label="Aumentar quantidade">+</button>
                        </div>
                    </div>
                    <button type="button" class="cart-item-remove" data-cart-action="remove" data-product-id="${product.id}" data-variant-id="${item.variant_id}">Remover</button>
                </div>
            </article>
        `;
    }).join('');

    if (totalEl) totalEl.textContent = currency.format(parseBrazilianMoney(total));
}

function parseBrazilianMoney(value) {
    if (typeof value === 'number') return value;
    return Number(String(value).replace(/\./g, '').replace(',', '.')) || 0;
}

function escapeHtml(value) {
    return String(value ?? '').replace(/[&<>"']/g, (character) => ({
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#39;'
    })[character]);
}

function renderCartError(error) {
    const container = document.getElementById('cart-items');
    if (container) {
        container.innerHTML = '<p class="cart-error" role="alert">Não foi possível carregar o carrinho. Tente novamente.</p>';
    }
    console.error('Erro ao carregar carrinho:', error);
}

async function handleCartAction(event) {
    const button = event.target.closest('button[data-cart-action]');
    if (!button) return;

    const productId = Number(button.dataset.productId);
    const variantId = Number(button.dataset.variantId);
    const action = button.dataset.cartAction;
    const quantity = Number(button.dataset.quantity);
    button.disabled = true;

    try {
        if (action === 'remove') {
            await fetchAPI('/cart/remove', {
                method: 'POST',
                body: JSON.stringify({ product_id: productId, variant_id: variantId })
            });
        } else {
            const nextQuantity = quantity + (action === 'increase' ? 1 : -1);
            await fetchAPI('/cart/quantity', {
                method: 'POST',
                body: JSON.stringify({
                    product_id: productId,
                    variant_id: variantId,
                    quantity: nextQuantity
                })
            });
        }
        await updateCartCount();
    } catch (error) {
        alert(error.message || 'Não foi possível atualizar o carrinho.');
        button.disabled = false;
    }
}

export function closeCart() {
    const drawer = document.getElementById('cart-drawer');
    const overlay = document.getElementById('cart-overlay');
    if (drawer) drawer.hidden = true;
    if (overlay) overlay.hidden = true;
    document.body.classList.remove('locked');
}

export function openCart() {
    const drawer = document.getElementById('cart-drawer');
    const overlay = document.getElementById('cart-overlay');
    if (drawer) drawer.hidden = false;
    if (overlay) overlay.hidden = false;
    document.body.classList.add('locked');
}

window.openCart = openCart;
window.closeCart = closeCart;

document.addEventListener('DOMContentLoaded', () => {
    const container = document.getElementById('cart-items');
    if (container) container.addEventListener('click', handleCartAction);
    updateCartCount();
});

document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape') closeCart();
});
