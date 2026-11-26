<?php
declare(strict_types=1);

namespace App\Controllers;

use Config\Database;
use App\Helpers\Mailer; // Importa o Mailer

class OrderController
{
    public function checkout(): void
    {
        $input = json_decode(file_get_contents('php://input'), true);
        
        if (!isset($_SESSION['user_id'])) {
            http_response_code(401);
            echo json_encode(['error' => 'Você precisa estar logado.']);
            return;
        }

        $cart = $_SESSION['cart'] ?? [];
        if (empty($cart)) {
            http_response_code(400);
            echo json_encode(['error' => 'Carrinho vazio.']);
            return;
        }

        $db = Database::getConnection();
        
        // Calcula total
        $total = 0;
        $items = [];
        foreach ($cart as $productId => $qty) {
            $stmt = $db->prepare("SELECT price, promotional_price, name FROM products WHERE id = ?");
            $stmt->execute([$productId]);
            $prod = $stmt->fetch();
            $preco = $prod['promotional_price'] ?: $prod['price'];
            $total += $preco * $qty;
            $items[] = ['id' => $productId, 'qty' => $qty, 'price' => $preco, 'name' => $prod['name']];
        }

        $shippingCost = 29.90;
        $totalComFrete = $total + $shippingCost;

        $db->beginTransaction();
        try {
            // 1. Cria o Pedido
            $stmtOrder = $db->prepare("INSERT INTO orders (customer_name, customer_email, total, shipping_cost, status) VALUES (?, ?, ?, ?, 'pending')");
            $stmtOrder->execute([
                $_SESSION['user_name'],
                $input['email'] ?? 'cliente@email.com',
                $totalComFrete,
                $shippingCost
            ]);
            $orderId = $db->lastInsertId();

            // 2. Insere os Itens e Baixa o Estoque
            foreach ($items as $item) {
                $stmtItem = $db->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
                $stmtItem->execute([$orderId, $item['id'], $item['qty'], $item['price']]);

                $stmtStock = $db->prepare("UPDATE product_variants SET stock_quantity = stock_quantity - ? WHERE product_id = ? AND stock_quantity >= ? LIMIT 1");
                $stmtStock->execute([$item['qty'], $item['id'], $item['qty']]);
            }

            $db->commit();
            unset($_SESSION['cart']);
            
            // 3. ENVIAR E-MAIL PARA A LOJA
            $emailBody = "<h2>Novo Pedido Recebido! (#$orderId)</h2>";
            $emailBody .= "<p><strong>Cliente:</strong> {$_SESSION['user_name']}</p>";
            $emailBody .= "<p><strong>E-mail:</strong> {$_SESSION['user_email']}</p>";
            $emailBody .= "<p><strong>Total:</strong> R$ " . number_format($totalComFrete, 2, ',', '.') . "</p>";
            $emailBody .= "<p>Acesse o painel administrativo para gerenciar o pedido.</p>";
            
            Mailer::send('surgebjj@gmail.com', "Novo Pedido #$orderId - SURGE", $emailBody);

            echo json_encode([
                'status' => 'success', 
                'message' => 'Pedido realizado com sucesso!', 
                'order_id' => $orderId,
                'total' => number_format($totalComFrete, 2, ',', '.')
            ]);

        } catch (\Exception $e) {
            $db->rollBack();
            http_response_code(500);
            echo json_encode(['error' => 'Erro ao processar pedido: ' . $e->getMessage()]);
        }
    }
}