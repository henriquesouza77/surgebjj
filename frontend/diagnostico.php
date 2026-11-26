<?php
echo "<h1>Diagnóstico do Sistema SURGE</h1>";

// 1. Testar conexão com o banco
$host = '127.0.0.1';
$dbname = 'surge_db';
$user = 'root';
$pass = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $pass);
    echo "<p style='color:green'>✅ Conexão com o banco de dados 'surge_db' OK.</p>";
} catch (PDOException $e) {
    die("<p style='color:red'>❌ ERRO DE CONEXÃO: " . $e->getMessage() . "</p><p>Verifique se o banco 'surge_db' existe no phpMyAdmin e se as credenciais no arquivo .env estão corretas.</p>");
}

// 2. Verificar se existem produtos
$stmt = $pdo->query("SELECT COUNT(*) FROM products");
$count = $stmt->fetchColumn();
echo "<p>📦 Produtos cadastrados no banco: <strong>$count</strong></p>";

if ($count == 0) {
    echo "<p style='color:orange'>⚠️ Nenhum produto encontrado. Você rodou o script 'importar_imagens.php'?</p>";
} else {
    // 3. Mostrar os 5 primeiros produtos e suas imagens
    $stmt = $pdo->query("SELECT p.id, p.name, i.image_url FROM products p LEFT JOIN product_images i ON p.id = i.product_id LIMIT 5");
    $produtos = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "<h3>Primeiros produtos encontrados:</h3><ul>";
    foreach ($produtos as $p) {
        echo "<li>ID: {$p['id']} | Nome: <strong>{$p['name']}</strong> | Imagem: ";
        if ($p['image_url']) {
            $caminho_completo = __DIR__ . '/' . $p['image_url'];
            if (file_exists($caminho_completo)) {
                echo "<span style='color:green'>✅ Existe no disco ({$p['image_url']})</span>";
            } else {
                echo "<span style='color:red'>❌ ARQUIVO NÃO ENCONTRADO no caminho: {$caminho_completo}</span>";
            }
        } else {
            echo "<span style='color:red'>❌ Sem imagem vinculada no banco</span>";
        }
        echo "</li>";
    }
    echo "</ul>";
}

// 4. Verificar se a API responde
echo "<h3>Teste da API:</h3>";
$apiUrl = 'http://localhost/surgebjj/Backend/public/api/products';
$ch = curl_init($apiUrl);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

echo "<p>Status HTTP da API: <strong>$httpCode</strong></p>";
if ($httpCode === 200) {
    echo "<p style='color:green'>✅ API respondendo.</p>";
    echo "<pre>" . substr($response, 0, 500) . "...</pre>";
} else {
    echo "<p style='color:red'>❌ API não respondeu corretamente. Resposta:</p><pre>$response</pre>";
}