<?php
session_start();
if (!isset($_SESSION['admin_id'])) { header('Location: index.php'); exit; }
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Produtos | SURGE Admin</title>
    <link rel="stylesheet" href="/surgebjj/frontend/assets/css/admin.css">
    <style>
        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px; }
        .form-group { display: flex; flex-direction: column; gap: 8px; }
        .form-group label { font-size: 12px; font-weight: 700; text-transform: uppercase; color: var(--text-muted); }
        .form-control { padding: 12px; border: 1px solid var(--border-glass); border-radius: 8px; background: rgba(255,255,255,0.5); outline: none; width: 100%; }
        .form-control:focus { border-color: var(--navy); background: #fff; }
        
        .checkbox-group { display: flex; flex-wrap: wrap; gap: 10px; background: rgba(255,255,255,0.3); padding: 15px; border-radius: 8px; border: 1px solid var(--border-glass); }
        .checkbox-item { display: flex; align-items: center; gap: 5px; font-size: 14px; cursor: pointer; }
        
        .variants-container { background: rgba(255,255,255,0.3); padding: 15px; border-radius: 8px; border: 1px solid var(--border-glass); }
        .variant-row { display: flex; gap: 10px; margin-bottom: 10px; }
        .variant-row input { width: 100px; }
        .btn-add { background: transparent; border: 1px dashed var(--navy); color: var(--navy); padding: 10px; border-radius: 8px; cursor: pointer; width: 100%; font-weight: bold; }
        .btn-add:hover { background: rgba(20,40,68,0.05); }

        .product-table img { width: 50px; height: 50px; object-fit: cover; border-radius: 4px; }
        .file-input { margin-top: 5px; }
    </style>
</head>
<body>

    <!-- SIDEBAR -->
    <aside class="sidebar">
        <div class="sidebar-logo">
            <svg viewBox="0 0 171 87" xmlns="http://www.w3.org/2000/svg"><path d="M128 48 L85 7 L16 72 L8 76 H32 L84 27 L107 46 Z" fill="currentColor"/><path d="M38 76 H62 L79 61 L86 59 L109 76 H162 L150 70 L140 61 H115 L85 43 L58 58 Z" fill="currentColor"/></svg>
        </div>
        <nav class="sidebar-nav">
            <a href="dashboard.php" class="nav-item" title="Dashboard"><svg viewBox="0 0 24 24"><path d="M3 13h8V3H3v10zm0 8h8v-6H3v6zm10 0h8V11h-8v10zm0-18v6h8V3h-8z"/></svg></a>
            <a href="produtos.php" class="nav-item active" title="Produtos"><svg viewBox="0 0 24 24"><path d="M20 6h-2.18c.11-.31.18-.65.18-1a2.996 2.996 0 0 0-5.5-1.65l-.5.67-.5-.68A3.007 3.007 0 0 0 6 5c0 .35.07.69.18 1H4a2 2 0 0 0-2 2v10a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V8a2 2 0 0 0-2-2zm-5-2c.55 0 1 .45 1 1s-.45 1-1 1-1-.45-1-1 .45-1 1-1zM9 4c.55 0 1 .45 1 1s-.45 1-1 1-1-.45-1-1 .45-1 1-1zm11 14H4v-2.18c.31.11.65.18 1 .18a3.007 3.007 0 0 0 3-3c0-.35-.07-.69-.18-1h2.36c-.11.31-.18.65-.18 1a3.007 3.007 0 0 0 3 3c.35 0 .69-.07 1-.18V18z"/></svg></a>
            <a href="categorias.php" class="nav-item" title="Categorias"><svg viewBox="0 0 24 24"><path d="M3 13h2v-2H3v2zm0 4h2v-2H3v2zm0-8h2V7H3v2zm4 4h14v-2H7v2zm0 4h14v-2H7v2zM7 7v2h14V7H7z"/></svg></a>
            <a href="pedidos.php" class="nav-item" title="Pedidos"><svg viewBox="0 0 24 24"><path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-5 14H7v-2h7v2zm3-4H7v-2h10v2zm0-4H7V7h10v2z"/></svg></a>
        </nav>
    </aside>

    <main class="main-content">
        <header class="top-header">
            <div class="search-bar">
                <h2 style="margin: 0; font-size: 20px; color: var(--navy);">Gerenciar Produtos</h2>
            </div>
            <div class="user-profile">
                <span style="font-size: 14px; font-weight: 600;">Olá, <?= $_SESSION['admin_name'] ?></span>
                <a href="logout.php" style="color: #d9534f; font-size: 13px; text-decoration: none; margin-left: 10px;">Sair</a>
            </div>
        </header>

        <div class="glass-card">
            <div class="card-title">Adicionar Novo Produto</div>
            <form id="product-form" onsubmit="saveProduct(event)">
                
                <div class="form-grid">
                    <div class="form-group">
                        <label>Nome do Produto</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Preço Base (R$)</label>
                        <input type="number" step="0.01" name="price" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Preço Promocional (Opcional)</label>
                        <input type="number" step="0.01" name="promotional_price" class="form-control">
                    </div>
                    <div class="form-group">
                        <label>Descrição</label>
                        <input type="text" name="description" class="form-control">
                    </div>
                </div>

                <div class="form-group" style="margin-bottom: 20px;">
                    <label>Categorias (Selecione uma ou mais)</label>
                    <div class="checkbox-group" id="categories-container">
                        <!-- Preenchido via JS -->
                    </div>
                </div>

                <div class="form-group" style="margin-bottom: 20px;">
                    <label>Tamanhos e Estoque</label>
                    <div class="variants-container" id="variants-container">
                        <div class="variant-row">
                            <input type="text" placeholder="Ex: A1, M, G" class="form-control variant-size" required>
                            <input type="number" placeholder="Qtd" class="form-control variant-stock" required>
                        </div>
                    </div>
                    <button type="button" class="btn-add" onclick="addVariant()">+ Adicionar Outro Tamanho</button>
                </div>

                <div class="form-grid" style="margin-bottom: 20px;">
                    <div class="form-group">
                        <label>Imagens do Produto (Múltiplas)</label>
                        <input type="file" name="images[]" class="form-control file-input" multiple accept="image/*">
                    </div>
                    <div class="form-group">
                        <label>Vídeo do Produto (1 arquivo)</label>
                        <input type="file" name="video" class="form-control file-input" accept="video/*">
                    </div>
                </div>

                <button type="submit" class="btn" style="width: 200px;">Salvar Produto</button>
            </form>
        </div>

        <div class="glass-card" style="margin-top: 20px;">
            <div class="card-title">Produtos Cadastrados</div>
            <table class="product-table">
                <thead>
                    <tr>
                        <th>Imagem</th>
                        <th>Nome</th>
                        <th>Preço</th>
                        <th>Destaque</th>
                    </tr>
                </thead>
                <tbody id="product-list">
                    <tr><td colspan="4">Carregando...</td></tr>
                </tbody>
            </table>
        </div>
    </main>

    <script>
        const API_URL = '/surgebjj/Backend/public/api/admin';

        // Carrega as categorias para o formulário
        async function loadCategories() {
            const res = await fetch(`${API_URL}/categories`);
            const json = await res.json();
            const container = document.getElementById('categories-container');
            
            if (json.data && json.data.length > 0) {
                container.innerHTML = json.data.map(cat => `
                    <label class="checkbox-item">
                        <input type="checkbox" value="${cat.id}" class="cat-checkbox"> ${cat.name}
                    </label>
                `).join('');
            } else {
                container.innerHTML = '<span style="color:#d9534f;">Nenhuma categoria criada.</span>';
            }
        }

        // Adiciona linha de tamanho/estoque
        function addVariant() {
            const container = document.getElementById('variants-container');
            const div = document.createElement('div');
            div.className = 'variant-row';
            div.innerHTML = `
                <input type="text" placeholder="Tamanho" class="form-control variant-size" required>
                <input type="number" placeholder="Qtd" class="form-control variant-stock" required>
                <button type="button" onclick="this.parentElement.remove()" style="background:#fee2e2; border:none; border-radius:8px; padding:0 15px; color:#991b1b; cursor:pointer;">X</button>
            `;
            container.appendChild(div);
        }

        // Salvar Produto
        async function saveProduct(e) {
            e.preventDefault();
            const form = e.target;
            const formData = new FormData();

            // Dados Básicos
            formData.append('name', form.name.value);
            formData.append('price', form.price.value);
            formData.append('promotional_price', form.promotional_price.value);
            formData.append('description', form.description.value);

            // Categorias (Array)
            const selectedCats = Array.from(document.querySelectorAll('.cat-checkbox:checked')).map(cb => cb.value);
            formData.append('category_ids', JSON.stringify(selectedCats));

            // Variantes (Array de Objetos)
            const variants = [];
            document.querySelectorAll('.variant-row').forEach(row => {
                const size = row.querySelector('.variant-size').value;
                const stock = row.querySelector('.variant-stock').value;
                if (size && stock) variants.push({ size, stock });
            });
            formData.append('variants', JSON.stringify(variants));

            // Imagens e Vídeo
            const imageFiles = form.querySelector('input[type="file"][name="images[]"]').files;
            for (let i = 0; i < imageFiles.length; i++) {
                formData.append('images[]', imageFiles[i]);
            }
            
            const videoFile = form.querySelector('input[type="file"][name="video"]').files[0];
            if (videoFile) formData.append('video', videoFile);

            // Envio
            try {
                const res = await fetch(`${API_URL}/products`, {
                    method: 'POST',
                    body: formData
                });
                const json = await res.json();
                
                if (res.ok) {
                    alert('Produto salvo com sucesso!');
                    form.reset();
                    document.getElementById('variants-container').innerHTML = `
                        <div class="variant-row">
                            <input type="text" placeholder="Tamanho" class="form-control variant-size" required>
                            <input type="number" placeholder="Qtd" class="form-control variant-stock" required>
                        </div>`;
                    loadProducts();
                } else {
                    alert(json.error || 'Erro ao salvar');
                }
            } catch (err) {
                alert('Erro de conexão.');
            }
        }

        // Listar Produtos
        async function loadProducts() {
            const res = await fetch(`${API_URL}/products`);
            const json = await res.json();
            const list = document.getElementById('product-list');

            if (json.data) {
                list.innerHTML = json.data.map(p => `
                    <tr>
                        <td><img src="/surgebjj/frontend/${p.main_image || 'assets/images/placeholder.jpg'}" alt=""></td>
                        <td><strong>${p.name}</strong></td>
                        <td>R$ ${parseFloat(p.price).toFixed(2)}</td>
                        <td>
                            <button class="btn" style="padding:5px 10px; font-size:12px; background:${p.is_featured == 1 ? '#142844' : '#ccc'}" onclick="toggleFeatured(${p.id})">
                                ${p.is_featured == 1 ? '★ Destaque' : '☆ Destacar'}
                            </button>
                        </td>
                    </tr>
                `).join('');
            }
        }

        async function toggleFeatured(id) {
            await fetch(`${API_URL}/products/featured`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ id })
            });
            loadProducts();
        }

        document.addEventListener('DOMContentLoaded', () => {
            loadCategories();
            loadProducts();
        });
    </script>
</body>
</html>