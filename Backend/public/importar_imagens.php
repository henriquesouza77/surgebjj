<?php
spl_autoload_register(function ($class) {
    $prefixes = ['App\\' => __DIR__ . '/../app/', 'Config\\' => __DIR__ . '/../config/'];
    foreach ($prefixes as $prefix => $base_dir) {
        $len = strlen($prefix);
        if (strncmp($prefix, $class, $len) === 0) {
            $relative_class = substr($class, $len);
            $file = $base_dir . str_replace('\\', '/', $relative_class) . '.php';
            if (file_exists($file)) require $file;
            break;
        }
    }
});

use App\Helpers\Env;
use Config\Database;

Env::load(__DIR__ . '/../.env');
$db = Database::getConnection();

// LIMPEZA TOTAL
$db->exec("SET FOREIGN_KEY_CHECKS = 0;");
$db->exec("TRUNCATE TABLE product_images;");
$db->exec("TRUNCATE TABLE product_variants;");
$db->exec("TRUNCATE TABLE products;");
$db->exec("SET FOREIGN_KEY_CHECKS = 1;");

$baseDir = __DIR__ . '/../../frontend/assets/images/products/';
$folders = ['01_KIMONOS' => 1, '02_RASH_GUARDS' => 2]; 

echo "<h1>Iniciando Importação</h1>";

foreach ($folders as $folder => $categoryId) {
    $dir = $baseDir . $folder . '/';
    if (!is_dir($dir)) {
        echo "<p style='color:red'>Pasta não encontrada: $dir</p>";
        continue;
    }

    $productFolders = scandir($dir);
    foreach ($productFolders as $prodFolder) {
        if (in_array($prodFolder, ['.', '..']) || !is_dir($dir . $prodFolder)) continue;
        
        $productName = ucwords(strtolower(str_replace('-', ' ', $prodFolder)));
        $price = ($categoryId == 1) ? 899.90 : 249.90;

        // Cria Produto
        $stmt = $db->prepare("INSERT INTO products (category_id, name, price, is_featured, is_active) VALUES (?, ?, ?, 1, 1)");
        $stmt->execute([$categoryId, $productName, $price]);
        $productId = $db->lastInsertId();
        
        echo "<p>Produto criado: <strong>$productName</strong> (ID: $productId)</p>";

        // Cria Variação
        $stmtVar = $db->prepare("INSERT INTO product_variants (product_id, size, color, sku, stock_quantity) VALUES (?, 'A1', 'Padrão', ?, 10)");
        $stmtVar->execute([$productId, strtoupper($prodFolder) . '-A1']);

        // Vincula Imagens
        $imageDir = $dir . $prodFolder . '/';
        $images = scandir($imageDir);
        sort($images);
        
        foreach ($images as $img) {
            if (pathinfo($img, PATHINFO_EXTENSION) !== 'png') continue; // Só PNG

            $url = 'assets/images/products/' . $folder . '/' . $prodFolder . '/' . $img;
            
            // Verifica se o arquivo realmente existe no disco
            $fullPath = __DIR__ . '/../../frontend/' . $url;
            if (file_exists($fullPath)) {
                $stmtImg = $db->prepare("INSERT INTO product_images (product_id, image_url) VALUES (?, ?)");
                $stmtImg->execute([$productId, $url]);
                echo "<span style='color:green; margin-left:20px;'>✓ Imagem: $img</span><br>";
            } else {
                echo "<span style='color:red; margin-left:20px;'>✗ Arquivo não existe no disco: $fullPath</span><br>";
            }
        }
    }
}
echo "<hr><h2>Concluído! <a href='/surgebjj/frontend/index.php'>Ir para a Loja</a></h2>";