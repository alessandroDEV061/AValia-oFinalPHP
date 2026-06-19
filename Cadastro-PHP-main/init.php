<?php
// init.php — inicialização segura de sessão, cabeçalhos e CSRF

// Configure parâmetros de cookie de sessão seguros
$secure = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
$cookieParams = [
    'lifetime' => 0,
    'path' => '/',
    'domain' => $_SERVER['HTTP_HOST'] ?? '',
    'secure' => $secure,
    'httponly' => true,
    'samesite' => 'Lax',
];
session_set_cookie_params($cookieParams);

// Evita que o navegador faça caching das páginas autenticadas
header('X-Frame-Options: SAMEORIGIN');
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: no-referrer-when-downgrade');

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

// Gera (ou retorna) um token CSRF único por sessão
function generate_csrf_token(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

// Verifica um token CSRF enviado pelo formulário
function verify_csrf_token(string $token): bool {
    if (empty($_SESSION['csrf_token']) || empty($token)) {
        return false;
    }
    return hash_equals($_SESSION['csrf_token'], $token);
}

// Força renovação do token após uso (opcional)
function unset_csrf_token(): void {
    unset($_SESSION['csrf_token']);
}
