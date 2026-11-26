<?php
declare(strict_types=1);

namespace App\Controllers;

use Config\Database;

class AuthController
{
    public function register(): void
    {
        $input = json_decode(file_get_contents('php://input'), true);
        $name = trim($input['name'] ?? '');
        $email = trim($input['email'] ?? '');
        $password = $input['password'] ?? '';

        if (empty($name) || empty($email) || empty($password)) {
            http_response_code(400);
            echo json_encode(['error' => 'Preencha todos os campos.']);
            return;
        }

        $db = Database::getConnection();
        
        $stmt = $db->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            http_response_code(400);
            echo json_encode(['error' => 'E-mail já cadastrado.']);
            return;
        }

        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $db->prepare("INSERT INTO users (name, email, password_hash, role_id) VALUES (?, ?, ?, 3)");
        $stmt->execute([$name, $email, $hash]);

        $_SESSION['user_id'] = $db->lastInsertId();
        $_SESSION['user_name'] = $name;

        echo json_encode(['status' => 'success', 'message' => 'Conta criada com sucesso!']);
    }

    public function login(): void
    {
        $input = json_decode(file_get_contents('php://input'), true);
        $email = trim($input['email'] ?? '');
        $password = $input['password'] ?? '';

        $db = Database::getConnection();
        
        // CORREÇÃO: O role_id 3 é para clientes. Se o admin for logar aqui, mude para IN (1,2,3)
        $stmt = $db->prepare("SELECT id, name, password_hash FROM users WHERE email = ? LIMIT 1");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password_hash'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            echo json_encode(['status' => 'success', 'message' => 'Login realizado com sucesso!']);
        } else {
            http_response_code(401);
            echo json_encode(['error' => 'E-mail ou senha incorretos.']);
        }
    }

    public function logout(): void
    {
        session_destroy();
        echo json_encode(['status' => 'success']);
    }

    public function me(): void
    {
        if (isset($_SESSION['user_id'])) {
            echo json_encode(['status' => 'success', 'data' => ['id' => $_SESSION['user_id'], 'name' => $_SESSION['user_name']]]);
        } else {
            http_response_code(401);
            echo json_encode(['error' => 'Não autenticado']);
        }
    }
}