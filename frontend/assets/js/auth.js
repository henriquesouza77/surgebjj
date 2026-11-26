// ==========================================
// CONFIGURAÇÕES (DETECÇÃO AUTOMÁTICA DA PASTA)
// ==========================================
function getProjectBase() {
  const path = window.location.pathname;
  if (path.includes('/frontend/')) {
    return path.split('/frontend/')[0];
  }
  const parts = path.split('/').filter(Boolean);
  return parts.length > 1 ? `/${parts[0]}` : '';
}

const API_URL = `${getProjectBase()}/Backend/public/api/auth`;

// CAMINHOS DAS IMAGENS
const IMAGEM_LOGIN = 'assets/images/login_access.png';
const IMAGEM_CADASTRO = 'assets/images/cadastro_access.png';

// ==========================================
// 1. FUNÇÕES UTILITÁRIAS
// ==========================================
let messageTimeout = null;

function showMessage(msg, type = 'error') {
  const el = document.getElementById('auth-message');
  if (!el) return;

  if (messageTimeout) clearTimeout(messageTimeout);

  el.innerText = msg;
  el.className = `auth-message ${type}`;
  el.style.display = 'block';

  messageTimeout = setTimeout(() => {
    el.style.display = 'none';
  }, 5000);
}

function togglePasswordVisibility(btn) {
  const targetId = btn.getAttribute('data-target');
  const input = document.getElementById(targetId);
  if (!input) return;

  if (input.type === 'password') {
    input.type = 'text';
    btn.innerText = '🙈';
  } else {
    input.type = 'password';
    btn.innerText = '👁️';
  }
}

// ==========================================
// 2. TYPEWRITER
// ==========================================
function startTypewriter(element, text, speed = 50) {
  let i = 0;
  element.innerHTML = '';
  function type() {
    if (i < text.length) {
      element.innerHTML += text.charAt(i);
      i++;
      setTimeout(type, speed);
    }
  }
  type();
}

// ==========================================
// 3. EFEITO MAGNÉTICO NOS BOTÕES
// ==========================================
function initMagneticButtons() {
  if (window.matchMedia('(hover: none)').matches) return;

  const buttons = document.querySelectorAll('.btn');

  buttons.forEach(btn => {
    if (btn.dataset.magneticInit) return;
    btn.dataset.magneticInit = 'true';

    btn.addEventListener('mousemove', (e) => {
      const rect = btn.getBoundingClientRect();
      const x = e.clientX - rect.left - rect.width / 2;
      const y = e.clientY - rect.top - rect.height / 2;
      btn.style.transform = `translate(${x * 0.3}px, ${y * 0.3}px)`;
    });

    btn.addEventListener('mouseleave', () => {
      btn.style.transform = 'translate(0, 0)';
    });
  });
}

// ==========================================
// 4. ALTERNAR FORMULÁRIOS (COM FADE)
// ==========================================
let isLoginMode = true;

function toggleForms(e) {
  if (e) e.preventDefault();
  if (document.querySelector('.auth-form.fade-out')) return;

  const loginForm = document.getElementById('form-login');
  const registerForm = document.getElementById('form-register');
  const toggleText = document.getElementById('toggle-text');
  const toggleLink = document.getElementById('toggle-link');
  const quoteText = document.getElementById('quote-text');
  const imageSide = document.getElementById('auth-image-side');

  const currentForm = isLoginMode ? loginForm : registerForm;
  const nextForm = isLoginMode ? registerForm : loginForm;

  currentForm.classList.add('fade-out');
  isLoginMode = !isLoginMode;

  if (isLoginMode) {
    toggleText.innerText = 'Não tem uma conta?';
    toggleLink.innerText = 'Cadastre-se';
    quoteText.innerText = 'Bem-vindo de volta! A jornada continua.';
    imageSide.style.backgroundImage = `url('${IMAGEM_LOGIN}')`;
  } else {
    toggleText.innerText = 'Já tem uma conta?';
    toggleLink.innerText = 'Entrar';
    quoteText.innerText = 'Crie sua conta. Um novo capítulo começa.';
    imageSide.style.backgroundImage = `url('${IMAGEM_CADASTRO}')`;
  }

  setTimeout(() => {
    currentForm.classList.add('hidden');
    currentForm.classList.remove('fade-out');

    nextForm.classList.remove('hidden');
    nextForm.classList.add('fade-in');

    setTimeout(() => {
      nextForm.classList.remove('fade-in');
    }, 500);

    startTypewriter(quoteText, quoteText.innerText, 40);
    initMagneticButtons();
  }, 300);
}

// ==========================================
// 5. LÓGICA DE LOGIN E CADASTRO
// ==========================================
async function parseServerResponse(res) {
  const text = await res.text();
  try {
    return JSON.parse(text);
  } catch (err) {
    console.error(`Resposta inválida do servidor (HTTP ${res.status}):`, text);
    throw new Error(`Servidor retornou erro HTTP ${res.status}. Verifique o Console.`);
  }
}

async function handleLogin(e) {
  e.preventDefault();
  const email = document.getElementById('login-email').value.trim();
  const password = document.getElementById('login-password').value;

  const endpoint = `${API_URL}/login`;
  console.log('Enviando login para:', endpoint);

  try {
    const res = await fetch(endpoint, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      credentials: 'same-origin',
      body: JSON.stringify({ email, password })
    });

    const data = await parseServerResponse(res);

    if (res.ok) {
      showMessage('Login realizado com sucesso! Redirecionando...', 'success');
      setTimeout(() => { window.location.href = 'admin/dashboard.php'; }, 1500);
    } else {
      console.error('Falha no login:', res.status, data);
      showMessage(data.error || 'E-mail ou senha incorretos.');
    }
  } catch (err) {
    console.error('Erro na requisição de login:', err);
    showMessage(err.message || 'Erro de conexão com o servidor.');
  }
}

async function handleRegister(e) {
  e.preventDefault();
  const name = document.getElementById('reg-name').value.trim();
  const email = document.getElementById('reg-email').value.trim();
  const password = document.getElementById('reg-password').value;

  const endpoint = `${API_URL}/register`;
  console.log('Enviando cadastro para:', endpoint);

  try {
    const res = await fetch(endpoint, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      credentials: 'same-origin',
      body: JSON.stringify({ name, email, password })
    });

    const data = await parseServerResponse(res);

    if (res.ok) {
      showMessage('Conta criada com sucesso! Redirecionando...', 'success');
      setTimeout(() => { window.location.href = 'index.php'; }, 1500);
    } else {
      console.error('Falha no cadastro:', res.status, data);
      showMessage(data.error || 'Erro ao criar conta.');
    }
  } catch (err) {
    console.error('Erro na requisição de cadastro:', err);
    showMessage(err.message || 'Erro de conexão com o servidor.');
  }
}

// ==========================================
// 6. INICIALIZAÇÃO
// ==========================================
function initAuth() {
  const imageSide = document.getElementById('auth-image-side');
  if (imageSide) {
    imageSide.style.backgroundImage = `url('${IMAGEM_LOGIN}')`;
  }

  const quoteText = document.getElementById('quote-text');
  if (quoteText) {
    startTypewriter(quoteText, quoteText.innerText, 50);
  }

  const loginForm = document.getElementById('form-login');
  const registerForm = document.getElementById('form-register');
  const toggleLink = document.getElementById('toggle-link');

  if (loginForm) loginForm.addEventListener('submit', handleLogin);
  if (registerForm) registerForm.addEventListener('submit', handleRegister);
  if (toggleLink) toggleLink.addEventListener('click', toggleForms);

  document.querySelectorAll('.toggle-password-btn').forEach(btn => {
    btn.addEventListener('click', function () {
      togglePasswordVisibility(this);
    });
  });

  initMagneticButtons();
}

if (document.readyState === 'loading') {
  document.addEventListener('DOMContentLoaded', initAuth);
} else {
  initAuth();
}