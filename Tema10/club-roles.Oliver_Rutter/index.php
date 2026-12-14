<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/auth.php';

define('CLUB_APP', true);
$allowed = getAllowedSections();
$sec = $_GET['sec'] ?? 'inicio';

if (!is_string($sec) || !in_array($sec, $allowed, true)) {
    $_SESSION['flash_error'] = 'No tienes permiso para acceder a esa sección o debes iniciar sesión.';
    $sec = 'inicio';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !verifyCsrfToken($_POST['csrf_token'] ?? null)) {
    http_response_code(403);
    $_SESSION['flash_error'] = 'La solicitud ha caducado o no es válida. Inténtalo de nuevo.';
    header('Location: index.php?sec=' . rawurlencode($sec));
    exit;
}

require_once __DIR__ . '/includes/header.php';
try {
    require_once __DIR__ . '/sections/' . $sec . '.php';
} catch (PDOException $e) {
    error_log('Error de base de datos en la sección ' . $sec . ': ' . $e->getMessage());
    http_response_code(500);
    echo '<div class="alert alert-error">No se ha podido cargar esta sección. Comprueba que MySQL está iniciado y que la base de datos está importada y configurada.</div>';
}
require_once __DIR__ . '/includes/footer.php';
