<?php
declare(strict_types=1);

namespace App\Models;

use Config\Database;
use PDO;

class Product
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function getByCategory(string $slug): array
    {
        $stmt = $this->db->prepare("SELECT p.id, p.name, p.price, p.promotional_price, c.name as category, c.slug as category_slug,
                (SELECT image_url FROM product_images WHERE product_id = p.id ORDER BY id ASC LIMIT 1) as image
                FROM products p
                JOIN categories c ON p.category_id = c.id
                WHERE p.is_active = 1 AND c.slug = ?");
        $stmt->execute([$slug]);
        return $stmt->fetchAll();
    }

    public function getAll(): array
    {
        $sql = "SELECT p.id, p.name, p.price, p.promotional_price, c.name as category, c.slug as category_slug,
                (SELECT image_url FROM product_images WHERE product_id = p.id ORDER BY id ASC LIMIT 1) as image
                FROM products p
                JOIN categories c ON p.category_id = c.id
                WHERE p.is_active = 1 ORDER BY p.id DESC";
        return $this->db->query($sql)->fetchAll();
    }

    public function getFiltered(?string $category, ?string $search): array
    {
        $sql = "SELECT p.id, p.name, p.price, p.promotional_price, c.name as category, c.slug as category_slug,
                    (SELECT image_url FROM product_images WHERE product_id = p.id ORDER BY id ASC LIMIT 1) as image
                FROM products p
                JOIN categories c ON p.category_id = c.id
                WHERE p.is_active = 1";
        $params = [];

        if ($category !== null && $category !== '') {
            $sql .= " AND c.slug = ?";
            $params[] = $category;
        }

        if ($search !== null && trim($search) !== '') {
            $sql .= " AND (p.name LIKE ? OR p.description LIKE ?)";
            $term = '%' . trim($search) . '%';
            $params[] = $term;
            $params[] = $term;
        }

        $sql .= " ORDER BY p.id DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function getFeatured(): array
    {
        $sql = "SELECT p.id, p.name, p.price, p.promotional_price, c.name as category, c.slug as category_slug,
                    (SELECT image_url FROM product_images WHERE product_id = p.id ORDER BY id ASC LIMIT 1) as image
                FROM products p
                JOIN categories c ON p.category_id = c.id
                WHERE p.is_active = 1 AND p.is_featured = 1
                ORDER BY p.id DESC
                LIMIT 8";
        return $this->db->query($sql)->fetchAll();
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare("SELECT p.*, c.name as category FROM products p JOIN categories c ON p.category_id = c.id WHERE p.id = ? AND p.is_active = 1");
        $stmt->execute([$id]);
        $product = $stmt->fetch();
        if (!$product) return null;

        $stmtImg = $this->db->prepare("SELECT image_url FROM product_images WHERE product_id = ? ORDER BY id ASC");
        $stmtImg->execute([$id]);
        $product['images'] = $stmtImg->fetchAll(PDO::FETCH_COLUMN);

        $stmtVar = $this->db->prepare("SELECT * FROM product_variants WHERE product_id = ?");
        $stmtVar->execute([$id]);
        $product['variants'] = $stmtVar->fetchAll();

        return $product;
    }
}