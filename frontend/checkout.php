<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#faf9f7">
  <title>Finalizar pedido | SURGE</title>
  <link rel="stylesheet" href="assets/css/style.css">
  <style>
    .checkout-page { padding-top: 50px; padding-bottom: 80px; }
    .checkout-layout { display: grid; grid-template-columns: minmax(0, 1fr) minmax(280px, .7fr); gap: 48px; align-items: start; }
    .checkout-form, .checkout-summary { border: 1px solid var(--line); background: #fff; padding: 28px; }
    .checkout-form h1, .checkout-summary h2 { margin-bottom: 24px; }
    .checkout-fields { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
    .checkout-field { display: grid; gap: 7px; }
    .checkout-field.full { grid-column: 1 / -1; }
    .checkout-field label { font-size: 11px; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; color: var(--muted); }
    .checkout-field input, .checkout-field select { width: 100%; min-height: 44px; padding: 10px 12px; border: 1px solid var(--line); border-radius: 2px; background: #fff; }
    .checkout-submit { width: 100%; margin-top: 24px; }
    .checkout-item { display: grid; grid-template-columns: 64px 1fr auto; gap: 12px; padding: 14px 0; border-bottom: 1px solid var(--line); align-items: center; }
    .checkout-item img { width: 64px; height: 70px; object-fit: contain; background: var(--wash); }
    .checkout-item h3 { margin: 0 0 5px; font-size: 13px; }
    .checkout-item p { margin: 0; color: var(--muted); font-size: 11px; }
    .checkout-totals { display: grid; gap: 12px; padding-top: 20px; }
    .checkout-total-row { display: flex; justify-content: space-between; gap: 15px; font-size: 13px; }
    .checkout-total-row.final { padding-top: 13px; border-top: 1px solid var(--line); font-size: 16px; font-weight: 700; }
    .checkout-message { margin: 0 0 18px; padding: 12px; background: #f6f5f3; color: var(--muted); font-size: 13px; }
    .checkout-message.error { background: #fff1f0; color: #b42318; }
    .checkout-success { padding: 60px 20px; text-align: center; }
    @media (max-width: 760px) { .checkout-layout { grid-template-columns: 1fr; gap: 22px; } .checkout-form, .checkout-summary { padding: 20px; } }
    @media (max-width: 480px) { .checkout-fields { grid-template-columns: 1fr; } .checkout-field.full { grid-column: auto; } }
  </style>
</head>
<body>
  <div class="announcement">SURGE — COLEÇÃO CONCEITUAL <span class="announcement-divider">/</span> SITE DE DEMONSTRAÇÃO</div>
  <header class="site-header">
    <div class="shell header-content">
      <a href="index.php" class="logo"><span class="logo-text" style="color:var(--navy)">SURGE</span></a>
      <nav class="desktop-nav"><a href="catalogo.php">CONTINUAR COMPRANDO</a></nav>
      <div class="header-actions">
        <a href="catalogo.php" class="icon-button" aria-label="Voltar ao catálogo">
          <svg class="ico" viewBox="0 0 24 24"><path d="M19 12H5m7 7-7-7 7-7"/></svg>
        </a>
      </div>
    </div>
  </header>

  <main class="shell checkout-page">
    <div id="checkout-content">
      <div class="checkout-layout">
        <form class="checkout-form" id="checkout-form">
          <span class="eyebrow">ENTREGA</span>
          <h1 class="section-title">Finalizar pedido</h1>
          <div id="checkout-message" class="checkout-message" role="status">Carregando seu carrinho...</div>
          <div class="checkout-fields">
            <div class="checkout-field full"><label for="email">E-mail para contato</label><input id="email" name="email" type="email" value="<?= htmlspecialchars($_SESSION['user_email'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required></div>
            <div class="checkout-field"><label for="zipcode">CEP</label><input id="zipcode" name="zipcode" inputmode="numeric" autocomplete="postal-code" maxlength="9" required></div>
            <div class="checkout-field"><label for="state">Estado (UF)</label><input id="state" name="state" maxlength="2" autocomplete="address-level1" required></div>
            <div class="checkout-field full"><label for="street">Rua / Avenida</label><input id="street" name="street" autocomplete="street-address" required></div>
            <div class="checkout-field"><label for="number">Número</label><input id="number" name="number" required></div>
            <div class="checkout-field"><label for="complement">Complemento</label><input id="complement" name="complement"></div>
            <div class="checkout-field"><label for="neighborhood">Bairro</label><input id="neighborhood" name="neighborhood" required></div>
            <div class="checkout-field"><label for="city">Cidade</label><input id="city" name="city" autocomplete="address-level2" required></div>
          </div>
          <button class="btn btn-primary checkout-submit" id="checkout-submit" type="submit">CONFIRMAR PEDIDO</button>
        </form>

        <aside class="checkout-summary">
          <span class="eyebrow">RESUMO</span>
          <h2 class="section-title">Seu pedido</h2>
          <div id="checkout-items"></div>
          <div class="checkout-totals">
            <div class="checkout-total-row"><span>Subtotal</span><strong id="checkout-subtotal">R$ 0,00</strong></div>
            <div class="checkout-total-row"><span>Frete</span><strong id="checkout-shipping">R$ 0,00</strong></div>
            <div class="checkout-total-row final"><span>Total</span><strong id="checkout-total">R$ 0,00</strong></div>
          </div>
        </aside>
      </div>
    </div>
  </main>

  <script type="module">
    import { fetchAPI } from './assets/js/api.js';

    const formatCurrency = value => new Intl.NumberFormat('pt-BR', { style: 'currency', currency: 'BRL' }).format(value);
    const parseMoney = value => Number(String(value).replace(/\./g, '').replace(',', '.')) || 0;
    const escapeHtml = value => String(value ?? '').replace(/[&<>"']/g, char => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' })[char]);
    const message = document.getElementById('checkout-message');
    const submit = document.getElementById('checkout-submit');
    let cartIsEmpty = false;

    async function loadCheckout() {
      try {
        const cart = await fetchAPI('/cart');
        const items = cart.data || [];
        cartIsEmpty = items.length === 0;
        if (cartIsEmpty) {
          message.textContent = 'Seu carrinho está vazio. Volte ao catálogo para escolher seus produtos.';
          submit.disabled = true;
        } else {
          message.textContent = 'Confira os itens e informe o endereço de entrega.';
          document.getElementById('checkout-items').innerHTML = items.map(item => {
            const image = item.product.image ? `/surgebjj/frontend/${item.product.image.replace(/\\/g, '/')}` : '';
            const variation = item.variant ? `${escapeHtml(item.variant.color)} · Tam. ${escapeHtml(item.variant.size)}` : '';
            return `<div class="checkout-item"><img src="${escapeHtml(image)}" alt=""><div><h3>${escapeHtml(item.product.name)}</h3><p>${variation} ${variation ? '· ' : ''}Qtd. ${item.quantity}</p></div><strong>${formatCurrency(Number(item.subtotal))}</strong></div>`;
          }).join('');
          const subtotal = parseMoney(cart.total);
          const shipping = subtotal >= 500 ? 0 : 29.90;
          document.getElementById('checkout-subtotal').textContent = formatCurrency(subtotal);
          document.getElementById('checkout-shipping').textContent = shipping === 0 ? 'Grátis' : formatCurrency(shipping);
          document.getElementById('checkout-total').textContent = formatCurrency(subtotal + shipping);
        }
      } catch (error) {
        message.textContent = error.message || 'Não foi possível carregar o carrinho.';
        message.classList.add('error');
        submit.disabled = true;
      }
    }

    document.getElementById('checkout-form').addEventListener('submit', async event => {
      event.preventDefault();
      if (cartIsEmpty) return;
      submit.disabled = true;
      message.classList.remove('error');
      message.textContent = 'Processando seu pedido...';

      try {
        const payload = Object.fromEntries(new FormData(event.currentTarget).entries());
        const result = await fetchAPI('/checkout', {
          method: 'POST',
          body: JSON.stringify(payload)
        });
        document.getElementById('checkout-content').innerHTML = `
          <div class="checkout-success">
            <span class="eyebrow">PEDIDO RECEBIDO</span>
            <h1 class="section-title">Obrigado pela sua compra.</h1>
            <p>Pedido #${result.order_id} registrado. O status atual é pendente.</p>
            <p>Total: <strong>${formatCurrency(parseMoney(result.total))}</strong></p>
            <a href="catalogo.php" class="btn btn-primary">VOLTAR À LOJA</a>
          </div>`;
      } catch (error) {
        message.textContent = error.message || 'Não foi possível finalizar seu pedido.';
        message.classList.add('error');
        submit.disabled = false;
      }
    });

    loadCheckout();
  </script>
</body>
</html>
