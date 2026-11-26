<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | SURGE Admin</title>
    <!-- CAMINHO CORRIGIDO: Usa o caminho absoluto do seu projeto -->
    <link rel="stylesheet" href="/surgebjj/frontend/assets/css/admin.css">
</head>
<body>

    <!-- SIDEBAR -->
    <aside class="sidebar">
        <div class="sidebar-logo">
            <svg viewBox="0 0 171 87" xmlns="http://www.w3.org/2000/svg">
                <path d="M128 48 L85 7 L16 72 L8 76 H32 L84 27 L107 46 Z" fill="currentColor"/>
                <path d="M38 76 H62 L79 61 L86 59 L109 76 H162 L150 70 L140 61 H115 L85 43 L58 58 Z" fill="currentColor"/>
            </svg>
        </div>
        <nav class="sidebar-nav">
            <a href="dashboard.php" class="nav-item active" title="Dashboard">
                <svg viewBox="0 0 24 24"><path d="M3 13h8V3H3v10zm0 8h8v-6H3v6zm10 0h8V11h-8v10zm0-18v6h8V3h-8z"/></svg>
            </a>
            <a href="produtos.php" class="nav-item" title="Produtos">
                <svg viewBox="0 0 24 24"><path d="M20 6h-2.18c.11-.31.18-.65.18-1a2.996 2.996 0 0 0-5.5-1.65l-.5.67-.5-.68A3.007 3.007 0 0 0 6 5c0 .35.07.69.18 1H4a2 2 0 0 0-2 2v10a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V8a2 2 0 0 0-2-2zm-5-2c.55 0 1 .45 1 1s-.45 1-1 1-1-.45-1-1 .45-1 1-1zM9 4c.55 0 1 .45 1 1s-.45 1-1 1-1-.45-1-1 .45-1 1-1zm11 14H4v-2.18c.31.11.65.18 1 .18a3.007 3.007 0 0 0 3-3c0-.35-.07-.69-.18-1h2.36c-.11.31-.18.65-.18 1a3.007 3.007 0 0 0 3 3c.35 0 .69-.07 1-.18V18z"/></svg>
            </a>
            <a href="pedidos.php" class="nav-item" title="Pedidos">
                <svg viewBox="0 0 24 24"><path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-5 14H7v-2h7v2zm3-4H7v-2h10v2zm0-4H7V7h10v2z"/></svg>
            </a>
            <a href="clientes.php" class="nav-item" title="Clientes">
                <svg viewBox="0 0 24 24"><path d="M16 11c1.66 0 2.99-1.34 2.99-3S17.66 5 16 5c-1.66 0-3 1.34-3 3s1.34 3 3 3zm-8 0c1.66 0 2.99-1.34 2.99-3S9.66 5 8 5C6.34 5 5 6.34 5 8s1.34 3 3 3zm0 2c-2.33 0-7 1.17-7 3.5V19h14v-2.5c0-2.33-4.67-3.5-7-3.5zm8 0c-.29 0-.62.02-.97.05 1.16.84 1.97 1.97 1.97 3.45V19h6v-2.5c0-2.33-4.67-3.5-7-3.5z"/></svg>
            </a>
        </nav>
    </aside>

    <!-- CONTEÚDO PRINCIPAL -->
    <main class="main-content">
        
        <!-- HEADER -->
        <header class="top-header">
            <div class="search-bar">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                <input type="text" placeholder="Buscar pedidos, produtos...">
            </div>
            <div class="user-profile">
                <span style="font-size: 14px; font-weight: 600;">Olá, <?= $_SESSION['admin_name'] ?? 'Admin' ?></span>
                <div class="user-avatar">
                    <?= strtoupper(substr($_SESSION['admin_name'] ?? 'A', 0, 1)) ?>
                </div>
                <a href="logout.php" style="color: #d9534f; font-size: 13px; text-decoration: none; margin-left: 10px;">Sair</a>
            </div>
        </header>

        <!-- GRID DO DASHBOARD -->
        <div class="dashboard-grid">
            
            <!-- MÉTRICAS (Glass Cards) -->
            <div class="glass-card metric-card">
                <div class="card-title">Faturamento Hoje</div>
                <div class="metric-value">R$ 2.450,00</div>
                <div class="metric-label">Vendas confirmadas</div>
                <span class="metric-tag tag-green">+12% vs ontem</span>
            </div>

            <div class="glass-card metric-card">
                <div class="card-title">Pedidos Pendentes</div>
                <div class="metric-value">14</div>
                <div class="metric-label">Aguardando pagamento/envio</div>
                <span class="metric-tag tag-red">Atenção necessária</span>
            </div>

            <div class="glass-card metric-card">
                <div class="card-title">Novos Clientes</div>
                <div class="metric-value">32</div>
                <div class="metric-label">Este mês</div>
                <span class="metric-tag tag-green">+5 novos hoje</span>
            </div>

            <!-- GRÁFICO (Fake - Apenas visual) -->
            <div class="glass-card chart-card">
                <div class="card-title">Vendas dos Últimos 7 Dias</div>
                <div style="height: 200px; display: flex; align-items: flex-end; gap: 10px; padding-top: 20px;">
                    <div style="flex: 1; background: rgba(20, 40, 68, 0.2); height: 40%; border-radius: 8px 8px 0 0;"></div>
                    <div style="flex: 1; background: rgba(20, 40, 68, 0.3); height: 60%; border-radius: 8px 8px 0 0;"></div>
                    <div style="flex: 1; background: rgba(20, 40, 68, 0.5); height: 80%; border-radius: 8px 8px 0 0;"></div>
                    <div style="flex: 1; background: var(--navy); height: 100%; border-radius: 8px 8px 0 0;"></div>
                    <div style="flex: 1; background: rgba(20, 40, 68, 0.6); height: 70%; border-radius: 8px 8px 0 0;"></div>
                    <div style="flex: 1; background: rgba(20, 40, 68, 0.4); height: 50%; border-radius: 8px 8px 0 0;"></div>
                    <div style="flex: 1; background: rgba(20, 40, 68, 0.3); height: 30%; border-radius: 8px 8px 0 0;"></div>
                </div>
            </div>

            <!-- PEDIDOS RECENTES -->
            <div class="glass-card recent-orders-card">
                <div class="card-title">Últimos Pedidos</div>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Cliente</th>
                            <th>Valor</th>
                            <th>Status</th>
                            <th>Ação</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>#1042</td>
                            <td>João Silva</td>
                            <td>R$ 899,90</td>
                            <td><span class="status-badge status-paid">Pago</span></td>
                            <td><a href="#" style="color: var(--navy); font-weight: bold; text-decoration: none;">Ver</a></td>
                        </tr>
                        <tr>
                            <td>#1041</td>
                            <td>Maria Souza</td>
                            <td>R$ 249,90</td>
                            <td><span class="status-badge status-pending">Pendente</span></td>
                            <td><a href="#" style="color: var(--navy); font-weight: bold; text-decoration: none;">Ver</a></td>
                        </tr>
                    </tbody>
                </table>
            </div>

        </div>
    </main>

</body>
</html>