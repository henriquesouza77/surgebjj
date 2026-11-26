<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Admin SURGE | Login</title>
    <link rel="stylesheet" href="admin.css"> <!-- Ou o caminho do seu CSS de login do admin -->
    <style>
        body { font-family: Arial, sans-serif; background: #f4f6f9; display: flex; align-items: center; justify-content: center; height: 100vh; margin: 0; }
        .login-box { background: #fff; padding: 40px; border-radius: 8px; box-shadow: 0 4px 20px rgba(0,0,0,0.1); width: 100%; max-width: 350px; text-align: center; }
        .login-box h2 { color: #142844; font-style: italic; margin-bottom: 30px; font-size: 32px; }
        .form-group { margin-bottom: 15px; }
        .form-group input { width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 4px; box-sizing: border-box; }
        .btn { width: 100%; background: #142844; color: #fff; border: none; padding: 12px; border-radius: 4px; cursor: pointer; font-weight: bold; font-size: 16px; }
        .btn:hover { background: #22385d; }
        .error-msg { color: #d9534f; margin-top: 15px; font-size: 14px; display: none; }
    </style>
</head>
<body>
    <div class="login-box">
        <h2>SURGE ADMIN</h2>
        <div class="form-group">
            <input type="email" id="email" placeholder="E-mail" value="admin@surge.com">
        </div>
        <div class="form-group">
            <input type="password" id="password" placeholder="Senha" value="admin123">
        </div>
        <button class="btn" onclick="login()">Entrar</button>
        <div id="error-msg" class="error-msg"></div>
    </div>
    
    <script>
        async function login() {
            const email = document.getElementById('email').value;
            const password = document.getElementById('password').value;
            const errorBox = document.getElementById('error-msg');
            errorBox.style.display = 'none';

            try {
                // A URL deve apontar para o arquivo public/index.php do backend
                const res = await fetch('/surgebjj/Backend/public/api/admin/login', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ email, password })
                });

                const data = await res.json();

                if (res.ok) {
                    window.location.href = 'dashboard.php';
                } else {
                    // Mostra o erro real do backend
                    errorBox.innerText = data.error || 'Erro desconhecido ao fazer login.';
                    errorBox.style.display = 'block';
                }
            } catch (e) {
                errorBox.innerText = 'Erro de conexão com o servidor.';
                errorBox.style.display = 'block';
            }
        }

        // Permite logar apertando Enter
        document.getElementById('password').addEventListener('keypress', function (e) {
            if (e.key === 'Enter') login();
        });
    </script>
</body>
</html>