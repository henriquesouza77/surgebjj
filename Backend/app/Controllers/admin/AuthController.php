<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use Config\Database;

class AuthController
{
    public function login(): void
    {
        $input = json_decode(file_get_contents('php://input'), true);
        $email = trim($input['email'] ?? '');
        $password = $input['password'] ?? '';

        if (empty($email) || empty($password)) {
            http_response_code(400);
            echo json_encode(['error' => 'E-mail e senha são obrigatórios.']);
            return;
        }

        try {
            $db = Database::getConnection();
            
            // Busca o usuário Admin
            $stmt = $db->prepare("SELECT id, name, password_hash FROM users WHERE email = ? AND role_id IN (1, 2) LIMIT 1");
            $stmt->execute([$email]);
            $user = $stmt->fetch();

            // Verifica a senha
            if ($user && password_verify($password, $user['password_hash'])) {
                if (session_status() === PHP_SESSION_NONE) session_start();
                $_SESSION['admin_id'] = $user['id'];
                $_SESSION['admin_name'] = $user['name'];
                
                echo json_encode(['status' => 'success', 'message' => 'Login autorizado']);
            } else {
                http_response_code(401);
                echo json_encode(['error' => 'E-mail ou senha incorretos.']);
            }
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode(['error' => 'Erro interno: ' . $e->getMessage()]);
        }
    }
}