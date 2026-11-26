<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use Config\Database;

class ProductController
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
        $stmt = $db->query("SELECT p.*, 
            (SELECT image_url FROM product_images WHERE product_id = p.id LIMIT 1) as main_image
            FROM products p ORDER BY p.id DESC");
        echo json_encode(['status' => 'success', 'data' => $stmt->fetchAll()]);
    }

    public function store(): void
    {
        $this->checkAuth();
        $db = Database::getConnection();
        
        // Recebendo dados do FormData
        $name = $_POST['name'] ?? '';
        $price = $_POST['price'] ?? 0;
        $promoPrice = $_POST['promotional_price'] ?? null;
        $description = $_POST['description'] ?? '';
        $categoryIds = json_decode($_POST['category_ids'] ?? '[]', true);
        $variants = json_decode($_POST['variants'] ?? '[]', true);

        if (empty($name) || empty($price)) {
            http_response_code(400);
            echo json_encode(['error' => 'Nome e preço são obrigatórios.']);
            return;
        }

        $db->beginTransaction();
        try {
            // 1. Upload do Vídeo (se existir)
            $videoUrl = null;
            if (isset($_FILES['video']) && $_FILES['video']['error'] === UPLOAD_ERR_OK) {
                $videoDir = __DIR__ . '/../../../frontend/assets/videos/uploads/';
                $ext = pathinfo($_FILES['video']['name'], PATHINFO_EXTENSION);
                $videoName = uniqid('vid_') . '.' . $ext;
                if (move_uploaded_file($_FILES['video']['tmp_name'], $videoDir . $videoName)) {
                    $videoUrl = 'assets/videos/uploads/' . $videoName;
                }
            }

            // 2. Inserir o Produto
            $stmt = $db->prepare("INSERT INTO products (name, price, promotional_price, description, video_url, is_active) VALUES (?, ?, ?, ?, ?, 1)");
            $stmt->execute([$name, $price, $promoPrice, $description, $videoUrl]);
            $productId = $db->lastInsertId();

            // 3. Inserir Categorias (N:N)
            if (!empty($categoryIds)) {
                $stmtCat = $db->prepare("INSERT INTO product_categories (product_id, category_id) VALUES (?, ?)");
                foreach ($categoryIds as $catId) {
                    $stmtCat->execute([$productId, $catId]);
                }
            }

            // 4. Inserir Variantes (Tamanhos e Estoque)
            if (!empty($variants)) {
                $stmtVar = $db->prepare("INSERT INTO product_variants (product_id, size, stock_quantity) VALUES (?, ?, ?)");
                foreach ($variants as $v) {
                    $stmtVar->execute([$productId, $v['size'], $v['stock']]);
                }
            }

            // 5. Inserir Imagens
            if (isset($_FILES['images']) && $_FILES['images']['error'][0] === UPLOAD_ERR_OK) {
                $imgDir = __DIR__ . '/../../../frontend/assets/images/uploads/';
                $stmtImg = $db->prepare("INSERT INTO product_images (product_id, image_url) VALUES (?, ?)");
                
                $fileCount = count($_FILES['images']['name']);
                for ($i = 0; $i < $fileCount; $i++) {
                    $ext = pathinfo($_FILES['images']['name'][$i], PATHINFO_EXTENSION);
                    $imgName = uniqid('img_') . '.' . $ext;
                    if (move_uploaded_file($_FILES['images']['tmp_name'][$i], $imgDir . $imgName)) {
                        $stmtImg->execute([$productId, 'assets/images/uploads/' . $imgName]);
                    }
                }
            }

            $db->commit();
            echo json_encode(['status' => 'success', 'message' => 'Produto criado com sucesso!']);
        } catch (\Exception $e) {
            $db->rollBack();
            http_response_code(500);
            echo json_encode(['error' => 'Erro ao criar produto: ' . $e->getMessage()]);
        }
    }

    public function toggleFeatured(): void
    {
        $this->checkAuth();
        $input = json_decode(file_get_contents('php://input'), true);
        $db = Database::getConnection();
        $stmt = $db->prepare("UPDATE products SET is_featured = NOT is_featured WHERE id = ?");
        $stmt->execute([$input['id']]);
        echo json_encode(['status' => 'success']);
    }
}