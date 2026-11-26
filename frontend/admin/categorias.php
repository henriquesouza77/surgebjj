<?php
session_start();
if (!isset($_SESSION['admin_id'])) { header('Location: index.php'); exit; }
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Categorias | SURGE Admin</title>
    <link rel="stylesheet" href="/surgebjj/frontend/assets/css/admin.css">
    <style>
        /* Estilos específicos para a tabela de categorias */
        .category-form { display: flex; gap: 10px; margin-bottom: 30px; }
        .category-form input { flex: 1; padding: 12px; border: 1px solid var(--border-glass); border-radius: 8px; background: rgba(255,255,255,0.5); outline: none; }
        .category-form button { padding: 0 20px; background: var(--navy); color: #fff; border: none; border-radius: 8px; font-weight: bold; cursor: pointer; }
        .category-form button:hover { background: var(--navy-light); }
        
        .category-list { list-style: none; padding: 0; }
        .category-item { display: flex; justify-content: space-between; align-items: center; padding: 15px; border-bottom: 1px solid rgba(0,0,0,0.05); }
        .category-item:last-child { border-bottom: none; }
        .btn-delete { background: #fee2e2; color: #991b1b; border: none; padding: 8px 12px; border-radius: 6px; cursor: pointer; font-size: 12px; font-weight: bold; }
        .btn-delete:hover { background: #fecaca; }
    </style>
</head>
<body>

    <!-- SIDEBAR (Mantendo o padrão) -->
    <aside class="sidebar">
        <div class="sidebar-logo">
            <svg viewBox="0 0 171 87" xmlns="http://www.w3.org/2000/svg"><path d="M128 48 L85 7 L16 72 L8 76 H32 L84 27 L107 46 Z" fill="currentColor"/><path d="M38 76 H62 L79 61 L86 59 L109 76 H162 L150 70 L140 61 H115 L85 43 L58 58 Z" fill="currentColor"/></svg>
        </div>
        <nav class="sidebar-nav">
            <a href="dashboard.php" class="nav-item" title="Dashboard"><svg viewBox="0 0 24 24"><path d="M3 13h8V3H3v10zm0 8h8v-6H3v6zm10 0h8V11h-8v10zm0-18v6h8V3h-8z"/></svg></a>
            <a href="produtos.php" class="nav-item" title="Produtos"><svg viewBox="0 0 24 24"><path d="M20 6h-2.18c.11-.31.18-.65.18-1a2.996 2.996 0 0 0-5.5-1.65l-.5.67-.5-.68A3.007 3.007 0 0 0 6 5c0 .35.07.69.18 1H4a2 2 0 0 0-2 2v10a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V8a2 2 0 0 0-2-2zm-5-2c.55 0 1 .45 1 1s-.45 1-1 1-1-.45-1-1 .45-1 1-1zM9 4c.55 0 1 .45 1 1s-.45 1-1 1-1-.45-1-1 .45-1 1-1zm11 14H4v-2.18c.31.11.65.18 1 .18a3.007 3.007 0 0 0 3-3c0-.35-.07-.69-.18-1h2.36c-.11.31-.18.65-.18 1a3.007 3.007 0 0 0 3 3c.35 0 .69-.07 1-.18V18z"/></svg></a>
            <a href="categorias.php" class="nav-item active" title="Categorias"><svg viewBox="0 0 24 24"><path d="M3 13h2v-2H3v2zm0 4h2v-2H3v2zm0-8h2V7H3v2zm4 4h14v-2H7v2zm0 4h14v-2H7v2zM7 7v2h14V7H7z"/></svg></a>
            <a href="pedidos.php" class="nav-item" title="Pedidos"><svg viewBox="0 0 24 24"><path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-5 14H7v-2h7v2zm3-4H7v-2h10v2zm0-4H7V7h10v2z"/></svg></a>
        </nav>
    </aside>

    <main class="main-content">
        <header class="top-header">
            <div class="search-bar">
                <h2 style="margin: 0; font-size: 20px; color: var(--navy);">Gerenciar Categorias</h2>
            </div>
            <div class="user-profile">
                <span style="font-size: 14px; font-weight: 600;">Olá, <?= $_SESSION['admin_name'] ?></span>
                <a href="logout.php" style="color: #d9534f; font-size: 13px; text-decoration: none; margin-left: 10px;">Sair</a>
            </div>
        </header>

        <div class="glass-card">
            <div class="card-title">Nova Categoria</div>
            <form class="category-form" onsubmit="createCategory(event)">
                <input type="text" id="cat-name" placeholder="Ex: Kimonos, Rash Guards, Lançamentos..." required>
                <button type="submit">Adicionar</button>
            </form>
            
            <div class="card-title" style="margin-top: 20px;">Categorias Existentes</div>
            <ul class="category-list" id="category-list">
                <li style="text-align: center; color: var(--text-muted);">Carregando...</li>
            </ul>
        </div>
    </main>

    <script>
        const API_URL = '/surgebjj/Backend/public/api/admin/categories';

        async function loadCategories() {
            const res = await fetch(API_URL);
            const json = await res.json();
            const list = document.getElementById('category-list');

            if (json.data && json.data.length > 0) {
                list.innerHTML = json.data.map(cat => `
                    <li class="category-item">
                        <span><strong>${cat.name}</strong> (Slug: ${cat.slug})</span>
                        <button class="btn-delete" onclick="deleteCategory(${cat.id})">Excluir</button>
                    </li>
                `).join('');
            } else {
                list.innerHTML = '<li style="text-align: center; color: var(--text-muted);">Nenhuma categoria cadastrada.</li>';
            }
        }

        async function createCategory(e) {
            e.preventDefault();
            const name = document.getElementById('cat-name').value;
            
            const res = await fetch(API_URL, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ name })
            });
            const json = await res.json();
            
            if (res.ok) {
                document.getElementById('cat-name').value = '';
                loadCategories();
            } else {
                alert(json.error);
            }
        }

        async function deleteCategory(id) {
            if (!confirm('Tem certeza que deseja excluir esta categoria? Os produtos ligados a ela perderão essa ligação.')) return;
            
            await fetch(`${API_URL}/${id}`, { method: 'DELETE' });
            loadCategories();
        }

        document.addEventListener('DOMContentLoaded', loadCategories);
    </script>
</body>
</html>