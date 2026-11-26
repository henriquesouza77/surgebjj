<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use Config\Database;
use App\Helpers\Mailer;

class OrderController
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
        // Pega todos os pedidos
        $stmt = $db->query("SELECT * FROM orders ORDER BY id DESC");
        echo json_encode(['status' => 'success', 'data' => $stmt->fetchAll()]);
    }

    public function updateStatus(): void
    {
        $this->checkAuth();
        $input = json_decode(file_get_contents('php://input'), true);
        
        $orderId = $input['id'] ?? 0;
        $newStatus = $input['status'] ?? '';

        if (!$orderId || !$newStatus) {
            http_response_code(400);
            echo json_encode(['error' => 'Dados inválidos']);
            return;
        }

        $db = Database::getConnection();
        
        // 1. Atualiza o status
        $stmt = $db->prepare("UPDATE orders SET status = ? WHERE id = ?");
        $stmt->execute([$newStatus, $orderId]);

        // 2. Busca e-mail do cliente para notificar
        $stmtUser = $db->prepare("SELECT customer_email, customer_name FROM orders WHERE id = ?");
        $stmtUser->execute([$orderId]);
        $order = $stmtUser->fetch();

        if ($order) {
            $statusLabels = [
                'pending' => 'Aguardando Pagamento',
                'paid' => 'Pagamento Aprovado',
                'separating' => 'Em Separação',
                'on_route' => 'Saiu para Entrega / Na Rota',
                'delivered' => 'Entregue',
                'cancelled' => 'Cancelado'
            ];
            $label = $statusLabels[$newStatus] ?? $newStatus;

            // 3. Envia e-mail para o CLIENTE
            $emailBody = "<h2>Atualização do seu Pedido #$orderId</h2>";
            $emailBody .= "<p>Olá, {$order['customer_name']}!</p>";
            $emailBody .= "<p>O status do seu pedido foi atualizado para: <strong>$label</strong>.</p>";
            
            Mailer::send($order['customer_email'], "Atualização do Pedido #$orderId", $emailBody);
        }
        
        echo json_encode(['status' => 'success', 'message' => 'Status atualizado']);
    }
}