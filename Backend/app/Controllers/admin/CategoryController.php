<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use Config\Database;

class CategoryController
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
        $stmt = $db->query("SELECT * FROM categories ORDER BY name ASC");
        echo json_encode(['status' => 'success', 'data' => $stmt->fetchAll()]);
    }

    public function store(): void
    {
        $this->checkAuth();
        $input = json_decode(file_get_contents('php://input'), true);
        
        $name = trim($input['name'] ?? '');
        $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $name)));

        if (empty($name)) {
            http_response_code(400);
            echo json_encode(['error' => 'O nome da categoria é obrigatório.']);
            return;
        }

        $db = Database::getConnection();
        
        // Verifica se já existe
        $stmt = $db->prepare("SELECT id FROM categories WHERE slug = ?");
        $stmt->execute([$slug]);
        if ($stmt->fetch()) {
            http_response_code(400);
            echo json_encode(['error' => 'Esta categoria já existe.']);
            return;
        }

        $stmt = $db->prepare("INSERT INTO categories (name, slug) VALUES (?, ?)");
        $stmt->execute([$name, $slug]);

        echo json_encode(['status' => 'success', 'message' => 'Categoria criada com sucesso!']);
    }

    public function delete(int $id): void
    {
        $this->checkAuth();
        $db = Database::getConnection();
        $stmt = $db->prepare("DELETE FROM categories WHERE id = ?");
        $stmt->execute([$id]);
        echo json_encode(['status' => 'success', 'message' => 'Categoria removida.']);
    }
}