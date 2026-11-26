<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use Config\Database;

class DashboardController
{
    private function checkAuth() {
        if (!isset($_SESSION['admin_id'])) {
            http_response_code(403);
            echo json_encode(['error' => 'Acesso negado']);
            exit;
        }
    }

    public function index(): void
    {
        $this->checkAuth();
        $db = Database::getConnection();

        // Faturamento total (apenas pedidos pagos)
        $stmt = $db->query("SELECT SUM(total) as total FROM orders WHERE status = 'paid'");
        $faturamento = $stmt->fetch()['total'] ?? 0;

        // Vendas do dia
        $stmt = $db->query("SELECT COUNT(*) as qtd, SUM(total) as total FROM orders WHERE DATE(created_at) = CURDATE()");
        $vendasDia = $stmt->fetch();

        // Total de pedidos
        $stmt = $db->query("SELECT COUNT(*) as total FROM orders");
        $totalPedidos = $stmt->fetch()['total'];

        // Pedidos pendentes
        $stmt = $db->query("SELECT COUNT(*) as total FROM orders WHERE status = 'pending'");
        $pedidosPendentes = $stmt->fetch()['total'];

        // Produtos com estoque baixo (menos de 5 unidades)
        $stmt = $db->query("SELECT COUNT(*) as total FROM product_variants WHERE stock_quantity < 5");
        $estoqueBaixo = $stmt->fetch()['total'];

        echo json_encode([
            'status' => 'success',
            'data' => [
                'faturamento_total' => number_format((float)$faturamento, 2, ',', '.'),
                'vendas_dia_qtd' => $vendasDia['qtd'],
                'vendas_dia_total' => number_format((float)($vendasDia['total'] ?? 0), 2, ',', '.'),
                'total_pedidos' => $totalPedidos,
                'pedidos_pendentes' => $pedidosPendentes,
                'estoque_baixo' => $estoqueBaixo
            ]
        ]);
    }
}