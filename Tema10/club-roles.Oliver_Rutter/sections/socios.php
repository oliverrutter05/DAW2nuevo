<?php
if (!defined('CLUB_APP')) {
    http_response_code(403);
    exit;
}

if (!isAdmin()) {
    echo '<div class="alert alert-error">Acceso restringido al Administrador.</div>';
    return;
}

$pdo = getDB();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $accion = postString('accion');
    if ($accion === 'crear_socio') {
        $dni = trim(postString('dni'));
        $nombre = trim(postString('nombre'));
        $apellidos = trim(postString('apellidos'));
        $usuario = trim(postString('usuario'));
        $password = postString('password');
        $telefono = trim(postString('telefono'));
        $email = trim(postString('email'));

        if ($dni !== '' && mb_strlen($dni) <= 20 && $nombre !== '' && mb_strlen($nombre) <= 100
            && mb_strlen($apellidos) <= 120 && $usuario !== '' && mb_strlen($usuario) <= 60
            && $password !== '' && mb_strlen($password) <= 255 && mb_strlen($telefono) <= 30
            && ($email === '' || filter_var($email, FILTER_VALIDATE_EMAIL)) && mb_strlen($email) <= 120) {
            $stmt = $pdo->prepare('INSERT INTO clientes (dni, nombre, apellidos, usuario, password, telefono, email) VALUES (:dni, :nom, :ape, :usr, :pass, :tel, :mail)');
            $stmt->execute([
                'dni' => $dni,
                'nom' => $nombre,
                'ape' => $apellidos,
                'usr' => $usuario,
                'pass' => password_hash($password, PASSWORD_DEFAULT),
                'tel' => $telefono,
                'mail' => $email,
            ]);
            $_SESSION['flash_success'] = 'Socio registrado con contraseña codificada.';
            header('Location: index.php?sec=socios');
            exit;
        } else {
            $_SESSION['flash_error'] = 'Revisa los datos del socio; comprueba el DNI, nombre, usuario, contraseña, teléfono y email.';
            header('Location: index.php?sec=socios');
            exit;
        }
    } elseif ($accion === 'eliminar_socio') {
        $id = postInt('id');
        if ($id > 0) {
            $pdo->prepare('DELETE FROM clientes WHERE id = :id')->execute(['id' => $id]);
            $_SESSION['flash_success'] = 'Socio eliminado.';
            header('Location: index.php?sec=socios');
            exit;
        }
    }
}

$socios = $pdo->query('SELECT id, dni, nombre, apellidos, usuario, telefono, email, activo FROM clientes WHERE id > 0 ORDER BY nombre ASC')->fetchAll();
?>
<section class="card">
    <h1>Gestión de Socios (Administrador)</h1>
    <div class="table-responsive mt-md">
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>DNI</th>
                    <th>Nombre y apellidos</th>
                    <th>Usuario</th>
                    <th>Teléfono</th>
                    <th>Email</th>
                    <th>Acción</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($socios as $s): ?>
                    <tr>
                        <td><?= (int)$s['id'] ?></td>
                        <td><?= e($s['dni']) ?></td>
                        <td><?= e($s['nombre'] . ' ' . $s['apellidos']) ?></td>
                        <td>@<?= e($s['usuario']) ?></td>
                        <td><?= e($s['telefono']) ?></td>
                        <td><?= e($s['email']) ?></td>
                        <td>
                            <form method="post" action="index.php?sec=socios" onsubmit="return confirm('¿Eliminar este socio?');">
                                <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                                <input type="hidden" name="accion" value="eliminar_socio">
                                <input type="hidden" name="id" value="<?= (int)$s['id'] ?>">
                                <button type="submit" class="btn btn-danger btn-sm">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>

<section class="card mt-lg">
    <h2>Alta de nuevo socio</h2>
    <form method="post" action="index.php?sec=socios" class="grid-form">
        <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
        <input type="hidden" name="accion" value="crear_socio">
        <div class="form-group"><label>DNI</label><input type="text" name="dni" maxlength="20" required></div>
        <div class="form-group"><label>Nombre</label><input type="text" name="nombre" maxlength="100" required></div>
        <div class="form-group"><label>Apellidos</label><input type="text" name="apellidos" maxlength="120"></div>
        <div class="form-group"><label>Usuario</label><input type="text" name="usuario" maxlength="60" required></div>
        <div class="form-group"><label>Contraseña inicial</label><input type="password" name="password" value="1234" required></div>
        <div class="form-group"><label>Teléfono</label><input type="text" name="telefono" maxlength="30"></div>
        <div class="form-group full-col"><label>Email</label><input type="email" name="email" maxlength="120"></div>
        <div class="form-group full-col"><button type="submit" class="btn btn-primary">Registrar socio</button></div>
    </form>
</section>
