<?php
if (!defined('CLUB_APP')) {
    http_response_code(403);
    exit;
}

$pdo = getDB();

if (isAdmin() && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $accion = postString('accion');
    if ($accion === 'crear_servicio') {
        $nombre = trim(postString('nombre'));
        $descripcion = trim(postString('descripcion'));
        $duracion = postInt('duracion_min', 60);
        $precio = is_numeric(postString('precio')) ? (float)postString('precio') : -1;
        $categoria = trim(postString('categoria', 'General'));
        if ($nombre !== '' && mb_strlen($nombre) <= 120 && mb_strlen($descripcion) <= 65535
            && $duracion >= 10 && $duracion <= 1440 && $precio >= 0 && is_finite($precio)
            && mb_strlen($categoria) <= 60) {
            $stmt = $pdo->prepare('INSERT INTO servicios (nombre, descripcion, duracion_min, precio, categoria) VALUES (:nombre, :desc, :dur, :precio, :cat)');
            $stmt->execute(['nombre' => $nombre, 'desc' => $descripcion, 'dur' => $duracion, 'precio' => $precio, 'cat' => $categoria]);
            $_SESSION['flash_success'] = 'Servicio añadido correctamente.';
            header('Location: index.php?sec=servicios');
            exit;
        } else {
            $_SESSION['flash_error'] = 'Revisa los datos del servicio: nombre obligatorio, duración entre 10 y 1.440 minutos y campos dentro de sus límites.';
            header('Location: index.php?sec=servicios');
            exit;
        }
    } elseif ($accion === 'borrar_servicio') {
        $id = postInt('id');
        $pdo->prepare('DELETE FROM servicios WHERE id = :id')->execute(['id' => $id]);
        $_SESSION['flash_success'] = 'Servicio eliminado.';
        header('Location: index.php?sec=servicios');
        exit;
    }
}

$servicios = $pdo->query('SELECT * FROM servicios ORDER BY nombre ASC')->fetchAll();
?>
<section class="card">
    <div class="card-header">
        <div>
            <h1>Servicios del Club</h1>
            <p class="text-muted">Listado de actividades y servicios disponibles.</p>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Servicio</th>
                    <th>Categoría</th>
                    <th>Descripción</th>
                    <th>Duración</th>
                    <th>Precio</th>
                    <?php if (isAdmin()): ?><th>Acciones</th><?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($servicios as $s): ?>
                    <tr>
                        <td><strong><?= e($s['nombre']) ?></strong></td>
                        <td><span class="badge"><?= e($s['categoria']) ?></span></td>
                        <td><?= e($s['descripcion']) ?></td>
                        <td><?= (int)$s['duracion_min'] ?> min</td>
                        <td><?= number_format((float)$s['precio'], 2, ',', '.') ?> €</td>
                        <?php if (isAdmin()): ?>
                            <td>
                                <form method="post" action="index.php?sec=servicios" onsubmit="return confirm('¿Eliminar este servicio?');">
                                                    <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                                    <input type="hidden" name="accion" value="borrar_servicio">
                                    <input type="hidden" name="id" value="<?= (int)$s['id'] ?>">
                                    <button type="submit" class="btn btn-danger btn-sm">Eliminar</button>
                                </form>
                            </td>
                        <?php endif; ?>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>

<?php if (isAdmin()): ?>
<section class="card mt-lg">
    <h2>Nuevo servicio (Administrador)</h2>
    <form method="post" action="index.php?sec=servicios" class="grid-form">
        <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
        <input type="hidden" name="accion" value="crear_servicio">
        <div class="form-group">
            <label>Nombre</label>
            <input type="text" name="nombre" maxlength="120" required>
        </div>
        <div class="form-group">
            <label>Categoría</label>
            <input type="text" name="categoria" value="General" maxlength="60">
        </div>
        <div class="form-group">
            <label>Duración (min)</label>
            <input type="number" name="duracion_min" value="60" min="10">
        </div>
        <div class="form-group">
            <label>Precio (€)</label>
            <input type="number" step="0.01" name="precio" value="20.00" min="0">
        </div>
        <div class="form-group full-col">
            <label>Descripción</label>
            <textarea name="descripcion" rows="2"></textarea>
        </div>
        <div class="form-group full-col">
            <button type="submit" class="btn btn-primary">Guardar servicio</button>
        </div>
    </form>
</section>
<?php endif; ?>
