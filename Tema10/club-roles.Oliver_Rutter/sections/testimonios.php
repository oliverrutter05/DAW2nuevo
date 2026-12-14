<?php
if (!defined('CLUB_APP')) {
    http_response_code(403);
    exit;
}

$pdo = getDB();

if (isSocio() && $_SERVER['REQUEST_METHOD'] === 'POST' && postString('accion') === 'enviar_testimonio') {
    $mensaje = trim(postString('mensaje'));
    $valoracion = max(1, min(5, postInt('valoracion', 5)));
    if ($mensaje !== '' && mb_strlen($mensaje) <= 2000) {
        $stmt = $pdo->prepare('
            INSERT INTO testimonios (cliente_id, usuario, nombre_cliente, mensaje, valoracion)
            SELECT id, usuario, TRIM(CONCAT(nombre, " ", apellidos)), :mensaje, :valoracion
            FROM clientes
            WHERE id = :cliente_id AND activo = 1
        ');
        $stmt->execute([
            'cliente_id' => currentUserId(),
            'mensaje' => $mensaje,
            'valoracion' => $valoracion,
        ]);
        if ($stmt->rowCount() === 1) {
            $_SESSION['flash_success'] = '¡Gracias! Tu testimonio se ha registrado con tu usuario.';
            header('Location: index.php?sec=testimonios');
            exit;
        }
        $_SESSION['flash_error'] = 'No se ha podido asociar el testimonio a una cuenta activa.';
    } else {
        $_SESSION['flash_error'] = 'El testimonio es obligatorio y no puede superar 2.000 caracteres.';
    }
    if (isset($_SESSION['flash_error'])) {
        header('Location: index.php?sec=testimonios');
        exit;
    }
}

$testimonios = $pdo->query('SELECT * FROM testimonios ORDER BY fecha DESC, id DESC')->fetchAll();
?>
<section class="card">
    <h1>Testimonios de socios</h1>
    <p class="text-muted">Experiencias compartidas por miembros de nuestro club.</p>

    <div class="cards-grid mt-md">
        <?php foreach ($testimonios as $t): ?>
            <article class="subcard">
                <div class="subcard-top">
                    <strong><?= e($t['nombre_cliente']) ?></strong>
                    <span class="stars"><?= str_repeat('★', (int)$t['valoracion']) ?></span>
                </div>
                <p class="quote-text">“<?= e($t['mensaje']) ?>”</p>
                <div class="meta">Usuario: @<?= e($t['usuario']) ?> · <?= e(date('d/m/Y', strtotime($t['fecha']))) ?></div>
            </article>
        <?php endforeach; ?>
    </div>
</section>

<?php if (isSocio()): ?>
<section class="card mt-lg">
    <h2>Publicar nuevo testimonio</h2>
    <p class="text-muted">Se registrará automáticamente con tu usuario (<strong><?= e(currentUsername()) ?></strong>).</p>
    <form method="post" action="index.php?sec=testimonios" class="form-stack">
        <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
        <input type="hidden" name="accion" value="enviar_testimonio">
        <div class="form-group">
            <label for="valoracion">Valoración</label>
            <select id="valoracion" name="valoracion">
                <option value="5">★★★★★ (5/5)</option>
                <option value="4">★★★★☆ (4/5)</option>
                <option value="3">★★★☆☆ (3/5)</option>
                <option value="2">★★☆☆☆ (2/5)</option>
                <option value="1">★☆☆☆☆ (1/5)</option>
            </select>
        </div>
        <div class="form-group">
            <label for="mensaje">Tu testimonio</label>
            <textarea id="mensaje" name="mensaje" rows="3" maxlength="2000" required placeholder="Cuéntanos tu experiencia en el club..."></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Enviar testimonio</button>
    </form>
</section>
<?php endif; ?>
