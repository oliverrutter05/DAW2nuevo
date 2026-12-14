<?php
declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.use_strict_mode', '1');
    ini_set('session.cookie_httponly', '1');
    ini_set('session.cookie_samesite', 'Lax');
    if (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') {
        ini_set('session.cookie_secure', '1');
    }
    session_start();
}

function isLoggedIn(): bool {
    return isset($_SESSION['usuario_id']) && isset($_SESSION['rol']);
}

function isAdmin(): bool {
    return isLoggedIn() && $_SESSION['rol'] === 'admin';
}

function isSocio(): bool {
    return isLoggedIn() && $_SESSION['rol'] === 'socio';
}

function currentUserId(): ?int {
    return isset($_SESSION['usuario_id']) ? (int)$_SESSION['usuario_id'] : null;
}

function currentUsername(): string {
    return (string)($_SESSION['usuario_login'] ?? '');
}

function currentDisplayName(): string {
    return (string)($_SESSION['usuario_nombre'] ?? '');
}

function e(string $str): string {
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}

function postString(string $key, string $default = ''): string {
    $value = $_POST[$key] ?? $default;
    return is_string($value) ? $value : $default;
}

function postInt(string $key, int $default = 0): int {
    $value = filter_var(postString($key), FILTER_VALIDATE_INT);
    return $value === false ? $default : $value;
}

function csrfToken(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verifyCsrfToken($token): bool {
    return is_string($token)
        && isset($_SESSION['csrf_token'])
        && hash_equals($_SESSION['csrf_token'], $token);
}

function getAllowedSections(): array {
    if (isAdmin()) {
        return ['inicio', 'servicios', 'testimonios', 'noticias', 'socios', 'citas', 'productos'];
    }
    if (isSocio()) {
        return ['inicio', 'servicios', 'testimonios', 'noticias', 'mis_datos', 'mis_citas', 'productos'];
    }
    // Anónimo / no autenticado
    return ['inicio', 'servicios', 'testimonios', 'acceder'];
}

function sectionLabel(string $sec): string {
    $map = [
        'inicio' => 'Inicio',
        'servicios' => 'Servicios',
        'testimonios' => 'Testimonios',
        'noticias' => 'Noticias',
        'socios' => 'Socios',
        'citas' => 'Citas',
        'productos' => 'Productos',
        'mis_datos' => 'Mis datos personales',
        'mis_citas' => 'Mis citas',
        'acceder' => 'Acceder',
    ];
    return $map[$sec] ?? ucfirst($sec);
}
