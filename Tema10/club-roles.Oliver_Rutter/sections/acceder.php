<?php
if (!defined('CLUB_APP')) {
    http_response_code(403);
    exit;
}

$loginError = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'login') {
    $usuarioInput = trim(postString('usuario'));
    $passwordInput = postString('password');

    if ($usuarioInput === '' || $passwordInput === '') {
        $loginError = 'Por favor, introduce tu nombre de usuario y tu contraseña.';
    } else {
        try {
            $pdo = getDB();
            $stmt = $pdo->prepare('SELECT id, nombre, usuario, password, activo FROM clientes WHERE usuario = :usuario LIMIT 1');
            $stmt->execute(['usuario' => $usuarioInput]);
            $user = $stmt->fetch();

            if ($user && (int)$user['activo'] === 1 && password_verify($passwordInput, $user['password'])) {
                session_regenerate_id(true);
                $_SESSION['usuario_id'] = (int)$user['id'];
                $_SESSION['usuario_nombre'] = (string)$user['nombre'];
                $_SESSION['usuario_login'] = (string)$user['usuario'];
                $_SESSION['rol'] = ((int)$user['id'] === 0 && $user['usuario'] === 'admin') ? 'admin' : 'socio';
                $_SESSION['flash_success'] = 'Bienvenido/a, ' . ($_SESSION['usuario_nombre'] ?: $_SESSION['usuario_login']) . '.';
                header('Location: index.php?sec=inicio');
                exit;
            } else {
                $loginError = 'Usuario o contraseña incorrectos.';
            }
        } catch (Throwable $e) {
            error_log('Error al iniciar sesión: ' . $e->getMessage());
            $loginError = 'Error al verificar las credenciales. Comprueba la conexión a la base de datos.';
        }
    }
}
?>
<section class="auth-wrapper">
    <div class="card auth-card">
        <h1>Acceder al Club</h1>
        <p class="text-muted">Introduce tus credenciales para acceder a tu zona privada.</p>

        <?php if ($loginError): ?>
            <div class="alert alert-error"><?= e($loginError) ?></div>
        <?php endif; ?>

        <form method="post" action="index.php?sec=acceder" class="form-stack">
            <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
            <input type="hidden" name="action" value="login">
            <div class="form-group">
                <label for="usuario">Nombre de usuario</label>
                <input type="text" id="usuario" name="usuario" required autocomplete="username" value="<?= e(postString('usuario')) ?>">
            </div>
            <div class="form-group">
                <label for="password">Contraseña</label>
                <input type="password" id="password" name="password" required autocomplete="current-password">
            </div>
            <button type="submit" class="btn btn-primary btn-full">Iniciar sesión</button>
        </form>

        <div class="hint-box">
            <strong>Credenciales de prueba:</strong><br>
            Administrador: <code>admin</code> / <code>admin</code><br>
            Socio ejemplo: <code>lucia</code> / <code>1234</code> o <code>carlos</code> / <code>1234</code>
        </div>
    </div>
</section>
