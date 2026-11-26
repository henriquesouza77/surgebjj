<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Models\Product;

class CartController
{
    private Product $products;

    public function __construct()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $_SESSION['cart'] = $_SESSION['cart'] ?? [];
        $this->products = new Product();
    }

    public function add(): void
    {
        $input = json_decode(file_get_contents('php://input'), true);
        $productId = (int)($input['product_id'] ?? 0);
        $variantId = (int)($input['variant_id'] ?? 0);
        $quantity = (int)($input['quantity'] ?? 1);

        if ($productId <= 0) {
            $this->respondError('Produto inválido.', 400);
            return;
        }

        $product = $this->products->findById($productId);
        if (!$product) {
            $this->respondError('Produto não encontrado.', 404);
            return;
        }
        if ($quantity < 1 || $quantity > 99) {
            $this->respondError('Quantidade inválida.', 400);
            return;
        }

        $variant = $this->findVariant($product, $variantId);
        if (!empty($product['variants']) && !$variant) {
            $this->respondError('Selecione uma variação disponível.', 400);
            return;
        }
        if ($variant && (int)$variant['stock_quantity'] < 1) {
            $this->respondError('Esta variação está sem estoque.', 409);
            return;
        }

        $key = $this->lineKey($productId, $variant ? (int)$variant['id'] : 0);
        $currentQuantity = (int)($_SESSION['cart'][$key] ?? 0);
        if ($variant && $currentQuantity + $quantity > (int)$variant['stock_quantity']) {
            $this->respondError('Quantidade maior que o estoque disponível.', 409);
            return;
        }

        $_SESSION['cart'][$key] = $currentQuantity + $quantity;
        echo json_encode(['status' => 'success', 'cart_count' => array_sum($_SESSION['cart'])]);
    }

    public function index(): void
    {
        $items = [];
        $total = 0.0;

        foreach ($_SESSION['cart'] as $cartKey => $quantity) {
            $line = $this->parseLineKey((string)$cartKey);
            if (!$line || (int)$quantity < 1) {
                unset($_SESSION['cart'][$cartKey]);
                continue;
            }

            [$productId, $variantId] = $line;
            $product = $this->products->findById($productId);
            if (!$product) {
                unset($_SESSION['cart'][$cartKey]);
                continue;
            }

            if ($variantId === 0 && !empty($product['variants'])) {
                unset($_SESSION['cart'][$cartKey]);
                continue;
            }

            $variant = $this->findVariant($product, $variantId);
            if ($variantId > 0 && !$variant) {
                unset($_SESSION['cart'][$cartKey]);
                continue;
            }

            $price = (float)($product['promotional_price'] ?: $product['price']);
            $subtotal = $price * (int)$quantity;
            $total += $subtotal;
            $items[] = [
                'product' => $product,
                'variant_id' => $variantId,
                'variant' => $variant ? [
                    'size' => $variant['size'],
                    'color' => $variant['color']
                ] : null,
                'quantity' => (int)$quantity,
                'subtotal' => $subtotal
            ];
        }

        echo json_encode([
            'status' => 'success',
            'data' => $items,
            'total' => number_format($total, 2, ',', '.'),
            'cart_count' => array_sum($_SESSION['cart'])
        ]);
    }

    public function updateQuantity(): void
    {
        $input = json_decode(file_get_contents('php://input'), true);
        $productId = (int)($input['product_id'] ?? 0);
        $variantId = (int)($input['variant_id'] ?? 0);
        $quantity = (int)($input['quantity'] ?? 0);
        $product = $productId > 0 ? $this->products->findById($productId) : null;

        if (!$product || $quantity < 1 || $quantity > 99) {
            $this->respondError('Produto ou quantidade inválida.', 400);
            return;
        }

        $variant = $this->findVariant($product, $variantId);
        if ((!empty($product['variants']) && !$variant) || ($variant && $quantity > (int)$variant['stock_quantity'])) {
            $this->respondError('Quantidade indisponível para esta variação.', 409);
            return;
        }

        $key = $this->lineKey($productId, $variant ? (int)$variant['id'] : 0);
        if (!isset($_SESSION['cart'][$key])) {
            $legacyKey = (string)$productId;
            if ($variantId === 0 && isset($_SESSION['cart'][$legacyKey])) {
                $key = $legacyKey;
            } else {
                $this->respondError('O produto não está no carrinho.', 404);
                return;
            }
        }

        $_SESSION['cart'][$key] = $quantity;
        echo json_encode(['status' => 'success', 'cart_count' => array_sum($_SESSION['cart'])]);
    }

    public function remove(): void
    {
        $input = json_decode(file_get_contents('php://input'), true);
        $productId = (int)($input['product_id'] ?? 0);
        $variantId = (int)($input['variant_id'] ?? 0);
        $key = $this->lineKey($productId, $variantId);
        unset($_SESSION['cart'][$key]);

        if ($variantId === 0) {
            unset($_SESSION['cart'][(string)$productId]);
        }

        echo json_encode(['status' => 'success', 'cart_count' => array_sum($_SESSION['cart'])]);
    }

    private function findVariant(array $product, int $variantId): ?array
    {
        if ($variantId === 0) {
            return null;
        }
        foreach ($product['variants'] ?? [] as $variant) {
            if ((int)$variant['id'] === $variantId) {
                return $variant;
            }
        }
        return null;
    }

    private function lineKey(int $productId, int $variantId): string
    {
        return $productId . ':' . $variantId;
    }

    private function parseLineKey(string $key): ?array
    {
        if (preg_match('/^(\d+):(\d+)$/', $key, $matches)) {
            return [(int)$matches[1], (int)$matches[2]];
        }
        if (ctype_digit($key)) {
            return [(int)$key, 0];
        }
        return null;
    }

    private function respondError(string $message, int $status): void
    {
        http_response_code($status);
        echo json_encode(['error' => $message]);
    }
}
