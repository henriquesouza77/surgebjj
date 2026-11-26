<?php
session_start();
if (!isset($_SESSION['admin_id'])) { header('Location: index.php'); exit; }
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Pedidos | SURGE Admin</title>
    <link rel="stylesheet" href="/surgebjj/frontend/assets/css/admin.css">
    <style>
        .tabs-container { display: flex; gap: 10px; margin-bottom: 20px; flex-wrap: wrap; }
        .tab-btn { padding: 10px 20px; border-radius: 20px; border: 1px solid var(--border-glass); background: rgba(255,255,255,0.5); cursor: pointer; font-weight: bold; color: var(--text-muted); transition: 0.3s; }
        .tab-btn.active { background: var(--navy); color: #fff; border-color: var(--navy); }
        
        .order-table { width: 100%; border-collapse: collapse; }
        .order-table th { text-align: left; padding: 15px; border-bottom: 1px solid rgba(0,0,0,0.05); color: var(--text-muted); font-size: 12px; text-transform: uppercase; }
        .order-table td { padding: 15px; border-bottom: 1px solid rgba(0,0,0,0.05); font-size: 14px; }
        
        .status-select { padding: 8px; border-radius: 6px; border: 1px solid #ccc; background: #fff; font-weight: bold; cursor: pointer; }
        
        /* Cores dos status */
        .status-pending { background: #fef3c7; color: #92400e; border-color: #fde68a; }
        .status-paid { background: #dcfce7; color: #166534; border-color: #bbf7d0; }
        .status-separating { background: #e0e7ff; color: #3730a3; border-color: #c7d2fe; }
        .status-on_route { background: #dbeafe; color: #1e40af; border-color: #bfdbfe; }
        .status-delivered { background: #dcfce7; color: #166534; border-color: #bbf7d0; }
        .status-cancelled { background: #fee2e2; color: #991b1b; border-color: #fecaca; }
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
            <a href="produtos.php" class="nav-item" title="Produtos"><svg viewBox="0 0 24 24"><path d="M20 6h-2.18c.11-.31.18-.65.18-1a2.996 2.996 0 0 0-5.5-1.65l-.5.67-.5-.68A3.007 3.007 0 0 0 6 5c0 .35.07.69.18 1H4a2 2 0 0 0-2 2v10a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V8a2 2 0 0 0-2-2zm-5-2c.55 0 1 .45 1 1s-.45 1-1 1-1-.45-1-1 .45-1 1-1zM9 4c.55 0 1 .45 1 1s-.45 1-1 1-1-.45-1-1 .45-1 1-1zm11 14H4v-2.18c.31.11.65.18 1 .18a3.007 3.007 0 0 0 3-3c0-.35-.07-.69-.18-1h2.36c-.11.31-.18.65-.18 1a3.007 3.007 0 0 0 3 3c.35 0 .69-.07 1-.18V18z"/></svg></a>
            <a href="categorias.php" class="nav-item" title="Categorias"><svg viewBox="0 0 24 24"><path d="M3 13h2v-2H3v2zm0 4h2v-2H3v2zm0-8h2V7H3v2zm4 4h14v-2H7v2zm0 4h14v-2H7v2zM7 7v2h14V7H7z"/></svg></a>
            <a href="pedidos.php" class="nav-item active" title="Pedidos"><svg viewBox="0 0 24 24"><path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-5 14H7v-2h7v2zm3-4H7v-2h10v2zm0-4H7V7h10v2z"/></svg></a>
        </nav>
    </aside>

    <main class="main-content">
        <header class="top-header">
            <div class="search-bar">
                <h2 style="margin: 0; font-size: 20px; color: var(--navy);">Gerenciar Pedidos</h2>
            </div>
            <div class="user-profile">
                <span style="font-size: 14px; font-weight: 600;">Olá, <?= $_SESSION['admin_name'] ?></span>
                <a href="logout.php" style="color: #d9534f; font-size: 13px; text-decoration: none; margin-left: 10px;">Sair</a>
            </div>
        </header>

        <!-- ABAS DE FILTRO -->
        <div class="tabs-container">
            <button class="tab-btn active" onclick="filterOrders('all', this)">Todos os Pedidos</button>
            <button class="tab-btn" onclick="filterOrders('pending', this)">Aguardando Pagamento</button>
            <button class="tab-btn" onclick="filterOrders('paid', this)">Pagos</button>
            <button class="tab-btn" onclick="filterOrders('on_route', this)">Na Rota</button>
            <button class="tab-btn" onclick="filterOrders('delivered', this)">Entregues</button>
            <button class="tab-btn" onclick="filterOrders('cancelled', this)">Cancelados</button>
        </div>

        <!-- TABELA -->
        <div class="glass-card">
            <table class="order-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Cliente</th>
                        <th>Data</th>
                        <th>Total</th>
                        <th>Status Atual</th>
                        <th>Ação (Alterar Status)</th>
                    </tr>
                </thead>
                <tbody id="order-list">
                    <tr><td colspan="6" style="text-align:center;">Carregando...</td></tr>
                </tbody>
            </table>
        </div>
    </main>

    <script>
        let allOrders = [];
        const API_URL = '/surgebjj/Backend/public/api/admin/orders';

        async function loadOrders() {
            const res = await fetch(API_URL);
            const json = await res.json();
            allOrders = json.data || [];
            renderOrders(allOrders);
        }

        function renderOrders(orders) {
            const tbody = document.getElementById('order-list');
            if (orders.length === 0) {
                tbody.innerHTML = '<tr><td colspan="6" style="text-align:center;">Nenhum pedido encontrado.</td></tr>';
                return;
            }

            tbody.innerHTML = orders.map(o => {
                const date = new Date(o.created_at).toLocaleDateString('pt-BR');
                const total = parseFloat(o.total).toLocaleString('pt-BR', { style: 'currency', currency: 'BRL' });
                
                // Mapeamento de status para exibição bonita
                const statusMap = {
                    'pending': { label: 'Aguardando Pagto', class: 'status-pending' },
                    'paid': { label: 'Pago', class: 'status-paid' },
                    'separating': { label: 'Em Separação', class: 'status-separating' },
                    'on_route': { label: 'Na Rota', class: 'status-on_route' },
                    'delivered': { label: 'Entregue', class: 'status-delivered' },
                    'cancelled': { label: 'Cancelado', class: 'status-cancelled' }
                };
                const st = statusMap[o.status] || { label: o.status, class: '' };

                return `
                    <tr>
                        <td><strong>#${o.id}</strong></td>
                        <td>${o.customer_name}</td>
                        <td>${date}</td>
                        <td>${total}</td>
                        <td><span class="status-select ${st.class}">${st.label}</span></td>
                        <td>
                            <select onchange="changeStatus(${o.id}, this.value)" class="status-select">
                                <option value="pending" ${o.status == 'pending' ? 'selected' : ''}>Aguardando Pagto</option>
                                <option value="paid" ${o.status == 'paid' ? 'selected' : ''}>Pago</option>
                                <option value="separating" ${o.status == 'separating' ? 'selected' : ''}>Em Separação</option>
                                <option value="on_route" ${o.status == 'on_route' ? 'selected' : ''}>Na Rota</option>
                                <option value="delivered" ${o.status == 'delivered' ? 'selected' : ''}>Entregue</option>
                                <option value="cancelled" ${o.status == 'cancelled' ? 'selected' : ''}>Cancelado</option>
                            </select>
                        </td>
                    </tr>
                `;
            }).join('');
        }

        function filterOrders(status, btn) {
            document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');

            if (status === 'all') {
                renderOrders(allOrders);
            } else {
                renderOrders(allOrders.filter(o => o.status === status));
            }
        }

        async function changeStatus(id, newStatus) {
            if (!confirm(`Alterar o status do pedido #${id}?`)) return;
            
            const res = await fetch(`${API_URL}/status`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ id, status: newStatus })
            });
            
            if (res.ok) {
                alert('Status atualizado e e-mail enviado ao cliente!');
                loadOrders(); // Recarrega a lista
            } else {
                alert('Erro ao atualizar status.');
            }
        }

        document.addEventListener('DOMContentLoaded', loadOrders);
    </script>
</body>
</html>