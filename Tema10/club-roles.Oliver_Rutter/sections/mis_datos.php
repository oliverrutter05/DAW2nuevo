<?php
if (!defined('CLUB_APP')) {
    http_response_code(403);
    exit;
}

if (!isSocio()) {
    echo '<div class="alert alert-error">Acceso restringido a socios.</div>';
    return;
}

$pdo = getDB();
$uid = currentUserId();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['accion'] ?? '') === 'actualizar_perfil') {
    $telefono = trim(is_string($_POST['telefono'] ?? null) ? $_POST['telefono'] : '');
    $nuevaPassword = is_string($_POST['nueva_password'] ?? null) ? $_POST['nueva_password'] : '';
    $fotoNombre = null;
    $error = null;

    if (mb_strlen($telefono) > 30 || ($telefono !== '' && !preg_match('/^[0-9+().\s-]+$/', $telefono))) {
        $error = 'Introduce un teléfono válido de hasta 30 caracteres.';
    } elseif ($nuevaPassword !== '' && mb_strlen($nuevaPassword) < 8) {
        $error = 'La nueva contraseña debe tener al menos 8 caracteres.';
    }

    $foto = $_FILES['foto'] ?? null;
    if ($error === null && is_array($foto) && isset($foto['error']) && $foto['error'] !== UPLOAD_ERR_NO_FILE) {
        if ($foto['error'] !== UPLOAD_ERR_OK) {
            $error = $foto['error'] === UPLOAD_ERR_INI_SIZE || $foto['error'] === UPLOAD_ERR_FORM_SIZE
                ? 'La imagen supera el tamaño máximo de 2 MB.'
                : 'No se pudo recibir la imagen. Inténtalo de nuevo.';
        } elseif ($foto['size'] < 1 || $foto['size'] > 2 * 1024 * 1024 || !is_uploaded_file($foto['tmp_name'])) {
            $error = 'La imagen debe ocupar entre 1 byte y 2 MB.';
        } else {
            $ext = strtolower(pathinfo($foto['name'], PATHINFO_EXTENSION));
            $permitidas = [
                'jpg' => 'image/jpeg',
                'jpeg' => 'image/jpeg',
                'png' => 'image/png',
                'webp' => 'image/webp',
                'gif' => 'image/gif',
            ];
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file($foto['tmp_name']);
            $imageInfo = getimagesize($foto['tmp_name']);
            if (!isset($permitidas[$ext]) || $mime !== $permitidas[$ext]
                || $imageInfo === false || $imageInfo['mime'] !== $mime) {
                $error = 'La imagen debe ser un JPG, PNG, WEBP o GIF válido con extensión coincidente.';
            } else {
                $fotoNombre = 'socio_' . $uid . '_' . bin2hex(random_bytes(8)) . '.' . $ext;
                $destino = __DIR__ . '/../assets/uploads/' . $fotoNombre;
                if (!move_uploaded_file($foto['tmp_name'], $destino)) {
                    $fotoNombre = null;
                    $error = 'No se pudo guardar la imagen.';
                }
            }
        }
    }

    if ($error !== null) {
        $_SESSION['flash_error'] = $error;
        header('Location: index.php?sec=mis_datos');
        exit;
    }

    $sets = ['telefono = :telefono'];
    $params = ['telefono' => $telefono, 'id' => $uid];

    if ($fotoNombre !== null) {
        $sets[] = 'foto = :foto';
        $params['foto'] = $fotoNombre;
    }

    if ($nuevaPassword !== '') {
        $sets[] = 'password = :pass';
        $params['pass'] = password_hash($nuevaPassword, PASSWORD_DEFAULT);
    }

    $sql = 'UPDATE clientes SET ' . implode(', ', $sets) . ' WHERE id = :id';
    $pdo->prepare($sql)->execute($params);

    $_SESSION['flash_success'] = 'Tus datos permitidos se han actualizado correctamente.';
    header('Location: index.php?sec=mis_datos');
    exit;
}

$stmt = $pdo->prepare('SELECT id, dni, nombre, apellidos, usuario, telefono, email, fecha_nacimiento, direccion, foto FROM clientes WHERE id = :id LIMIT 1');
$stmt->execute(['id' => $uid]);
$socio = $stmt->fetch();
if (!$socio) {
    echo '<div class="alert alert-error">No se ha podido cargar tu ficha de socio.</div>';
    return;
}
$fotoUrl = 'assets/uploads/' . (!empty($socio['foto']) ? basename((string)$socio['foto']) : 'default-avatar.svg');
?>
<section class="card">
    <h1>Mis datos personales</h1>
    <p class="text-muted">Puedes consultar tu ficha y modificar únicamente tu <strong>teléfono</strong>, <strong>foto</strong> o <strong>contraseña</strong>. El DNI, nombre y nombre de usuario no son modificables.</p>

    <?php if ($socio): ?>
    <div class="profile-grid mt-md">
        <div class="profile-avatar-box">
            <img src="<?= e($fotoUrl) ?>" alt="Foto de <?= e($socio['nombre']) ?>" class="avatar-img">
            <p class="mt-sm"><strong><?= e($socio['nombre'] . ' ' . $socio['apellidos']) ?></strong></p>
            <span class="badge">@<?= e($socio['usuario']) ?></span>
        </div>
        <div class="profile-info">
            <dl class="info-list">
                <div><dt>DNI (no editable)</dt><dd><?= e($socio['dni']) ?></dd></div>
                <div><dt>Nombre (no editable)</dt><dd><?= e($socio['nombre'] . ' ' . $socio['apellidos']) ?></dd></div>
                <div><dt>Usuario (no editable)</dt><dd><?= e($socio['usuario']) ?></dd></div>
                <div><dt>Email</dt><dd><?= e($socio['email'] ?: '—') ?></dd></div>
                <div><dt>Teléfono</dt><dd><?= e($socio['telefono'] ?: '—') ?></dd></div>
                <div><dt>Dirección</dt><dd><?= e($socio['direccion'] ?: '—') ?></dd></div>
            </dl>
        </div>
    </div>
    <?php endif; ?>
</section>

<section class="card mt-lg">
    <h2>Modificar datos permitidos</h2>
    <form method="post" action="index.php?sec=mis_datos" enctype="multipart/form-data" class="grid-form">
        <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
        <input type="hidden" name="accion" value="actualizar_perfil">

        <div class="form-group">
            <label for="telefono">Teléfono</label>
            <input type="text" id="telefono" name="telefono" maxlength="30" value="<?= e($socio['telefono'] ?? '') ?>">
        </div>

        <div class="form-group">
            <label for="nueva_password">Nueva contraseña (dejar en blanco para mantener)</label>
            <input type="password" id="nueva_password" name="nueva_password" autocomplete="new-password">
        </div>

        <div class="form-group full-col">
            <label for="foto">Foto de perfil (JPG, PNG, WEBP, GIF · máx. 2 MB)</label>
            <input type="file" id="foto" name="foto" accept=".jpg,.jpeg,.png,.webp,.gif">
        </div>

        <div class="form-group full-col">
            <button type="submit" class="btn btn-primary">Guardar cambios</button>
        </div>
    </form>
</section>
