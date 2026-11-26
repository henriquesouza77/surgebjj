<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Entrar | SURGE</title>
  
  <!-- CSS DA PÁGINA DE LOGIN -->
  <link rel="stylesheet" href="assets/css/auth.css">
  
  <!-- FAVICON -->
  <link rel="icon" type="image/svg+xml" href="data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHZpZXdCb3g9IjAgMCAxNzEgODciPjxwYXRoIGQ9Ik0xMjggNDggTDg1IDcgTDE2IDcyIEw4IDc2IEgzMiBMODQgMjcgTDEwNyA0NiBaIiBmaWxsPSJjdXJyZW50Q29sb3IiLz48cGF0aCBkPSJNMzggNzYgSDYyIEw3OSA2MSBMODYgNTkgTDEwOSA3NiBIMTYyIEwxNTAgNzAgTDE0MCA2MSBIMTE1IEw4NSA0MyBMNTggNTggWiIgZmlsbD0iY3VycmVudENvbG9yIi8+PC9zdmc+">
</head>
<body>
  <div class="auth-container">
    
    <!-- COLUNA ESQUERDA: FORMULÁRIO -->
    <div class="auth-form-side">
      <div class="auth-form-wrapper">
        
        <!-- LOGO SURGE -->
        <div class="auth-logo">
          <svg viewBox="0 0 171 87" xmlns="http://www.w3.org/2000/svg">
            <path d="M128 48 L85 7 L16 72 L8 76 H32 L84 27 L107 46 Z" fill="currentColor"/>
            <path d="M38 76 H62 L79 61 L86 59 L109 76 H162 L150 70 L140 61 H115 L85 43 L58 58 Z" fill="currentColor"/>
          </svg>
          <span>SURGE</span>
        </div>

        <!-- MENSAGENS DE ERRO/SUCESSO -->
        <div id="auth-message" class="auth-message"></div>

        <!-- FORMULÁRIO DE LOGIN -->
        <form id="form-login" class="auth-form">
          <div class="auth-header">
            <h1>Bem-vindo de volta</h1>
            <p>Entre com sua conta para continuar</p>
          </div>
          
          <div class="form-group">
            <label for="login-email">E-mail</label>
            <input type="email" id="login-email" name="email" placeholder="seu@email.com" required autocomplete="email">
          </div>
          
          <div class="form-group">
            <label for="login-password">Senha</label>
            <div class="password-wrapper">
              <input type="password" id="login-password" name="password" placeholder="••••••••" required autocomplete="current-password">
              <button type="button" class="toggle-password-btn" data-target="login-password" aria-label="Mostrar senha">👁️</button>
            </div>
          </div>
          
          <button type="submit" class="btn">Entrar</button>
        </form>

        <!-- FORMULÁRIO DE CADASTRO -->
        <form id="form-register" class="auth-form hidden">
          <div class="auth-header">
            <h1>Crie sua conta</h1>
            <p>Junte-se à comunidade SURGE</p>
          </div>
          
          <div class="form-group">
            <label for="reg-name">Nome Completo</label>
            <input type="text" id="reg-name" name="name" placeholder="Seu nome" required autocomplete="name">
          </div>
          
          <div class="form-group">
            <label for="reg-email">E-mail</label>
            <input type="email" id="reg-email" name="email" placeholder="seu@email.com" required autocomplete="email">
          </div>
          
          <div class="form-group">
            <label for="reg-password">Senha</label>
            <div class="password-wrapper">
              <input type="password" id="reg-password" name="password" placeholder="Crie uma senha" required autocomplete="new-password">
              <button type="button" class="toggle-password-btn" data-target="reg-password" aria-label="Mostrar senha">👁️</button>
            </div>
          </div>
          
          <button type="submit" class="btn">Criar Conta</button>
        </form>

        <!-- ALTERNAR ENTRE LOGIN E CADASTRO -->
        <div class="auth-toggle">
          <span id="toggle-text">Não tem uma conta?</span>
          <a href="#" id="toggle-link">Cadastre-se</a>
        </div>
        
      </div>
    </div>

    <!-- COLUNA DIREITA: IMAGEM -->
    <div class="auth-image-side" id="auth-image-side">
      <div class="auth-image-overlay"></div>
      
      <!-- CITAÇÃO COM TYPEWRITER -->
      <div class="auth-quote">
        “<span id="quote-text">Bem-vindo de volta! A jornada continua.</span>”
        <cite>— SURGE</cite>
      </div>
    </div>
    
  </div>

  <!-- JAVASCRIPT DA PÁGINA DE LOGIN -->
  <script type="module" src="assets/js/auth.js"></script>
</body>
</html>