<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Models\Product;

class ProductController
{
    public function featured(): void
    {
        $product = new Product();
        echo json_encode(['status' => 'success', 'data' => $product->getFeatured()]);
    }

    public function index(): void
    {
        $product = new Product();
        // Pega os parâmetros da URL (ex: ?cat=kimonos&q=pret)
        $category = $_GET['cat'] ?? null;
        $search = $_GET['q'] ?? null;
        
        echo json_encode(['status' => 'success', 'data' => $product->getFiltered($category, $search)]);
    }

    public function show(int $id): void
    {
        $product = new Product();
        $data = $product->findById($id);
        
        if (!$data) {
            http_response_code(404);
            echo json_encode(['error' => 'Produto não encontrado']);
            return;
        }
        echo json_encode(['status' => 'success', 'data' => $data]);
    }
}