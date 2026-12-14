<?php
if (!defined('CLUB_APP')) {
    http_response_code(403);
    exit;
}

$pdo = getDB();

if (isAdmin() && $_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['accion'] ?? '') === 'crear_noticia') {
    $titulo = trim(postString('titulo'));
    $resumen = trim(postString('resumen'));
    $contenido = trim(postString('contenido'));
    if ($titulo !== '' && mb_strlen($titulo) <= 160 && mb_strlen($resumen) <= 255 && $contenido !== '') {
        $stmt = $pdo->prepare('INSERT INTO noticias (titulo, resumen, contenido) VALUES (:tit, :res, :con)');
        $stmt->execute(['tit' => $titulo, 'res' => $resumen, 'con' => $contenido]);
        $_SESSION['flash_success'] = 'Noticia publicada correctamente.';
        header('Location: index.php?sec=noticias');
        exit;
    } else {
        $_SESSION['flash_error'] = 'El título (máx. 160 caracteres) y el contenido son obligatorios; el resumen admite hasta 255 caracteres.';
        header('Location: index.php?sec=noticias');
        exit;
    }
}

$porPagina = 4;
$paginaSolicitada = filter_var($_GET['pag'] ?? 1, FILTER_VALIDATE_INT);
$pagina = max(1, $paginaSolicitada === false ? 1 : $paginaSolicitada);
$totalNoticias = (int)$pdo->query('SELECT COUNT(*) FROM noticias')->fetchColumn();
$totalPaginas = max(1, (int)ceil($totalNoticias / $porPagina));
$pagina = min($pagina, $totalPaginas);
$offset = ($pagina - 1) * $porPagina;

$stmt = $pdo->prepare('SELECT * FROM noticias ORDER BY fecha_publicacion DESC, id DESC LIMIT :lim OFFSET :off');
$stmt->bindValue(':lim', $porPagina, PDO::PARAM_INT);
$stmt->bindValue(':off', $offset, PDO::PARAM_INT);
$stmt->execute();
$noticias = $stmt->fetchAll();
?>
<section class="card">
    <div class="card-header">
        <div>
            <h1>Noticias del Club</h1>
            <p class="text-muted">Paginación de 4 en 4 · Página <?= $pagina ?> de <?= $totalPaginas ?></p>
        </div>
    </div>

    <div class="cards-grid mt-md">
        <?php foreach ($noticias as $n): ?>
            <article class="subcard">
                <span class="meta"><?= e(date('d/m/Y H:i', strtotime($n['fecha_publicacion']))) ?></span>
                <h3><?= e($n['titulo']) ?></h3>
                <?php if ($n['resumen']): ?>
                    <p class="text-muted"><strong><?= e($n['resumen']) ?></strong></p>
                <?php endif; ?>
                <p><?= nl2br(e($n['contenido'])) ?></p>
            </article>
        <?php endforeach; ?>
    </div>

    <?php if ($totalPaginas > 1): ?>
        <div class="pagination">
            <?php for ($p = 1; $p <= $totalPaginas; $p++): ?>
                <a href="index.php?sec=noticias&pag=<?= $p ?>" class="page-link <?= $p === $pagina ? 'active' : '' ?>"><?= $p ?></a>
            <?php endfor; ?>
        </div>
    <?php endif; ?>
</section>

<?php if (isAdmin()): ?>
<section class="card mt-lg">
    <h2>Insertar nueva noticia (Administrador)</h2>
    <form method="post" action="index.php?sec=noticias" class="form-stack">
        <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
        <input type="hidden" name="accion" value="crear_noticia">
        <div class="form-group">
            <label for="titulo">Título</label>
            <input type="text" id="titulo" name="titulo" maxlength="160" required>
        </div>
        <div class="form-group">
            <label for="resumen">Resumen breve</label>
            <input type="text" id="resumen" name="resumen" maxlength="255">
        </div>
        <div class="form-group">
            <label for="contenido">Contenido</label>
            <textarea id="contenido" name="contenido" rows="4" required></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Publicar noticia</button>
    </form>
</section>
<?php endif; ?>
