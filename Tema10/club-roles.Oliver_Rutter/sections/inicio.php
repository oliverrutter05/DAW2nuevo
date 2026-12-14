<?php
if (!defined('CLUB_APP')) {
    http_response_code(403);
    exit;
}

$pdo = getDB();
$ultimasNoticias = $pdo->query('SELECT id, titulo, resumen, contenido, fecha_publicacion FROM noticias ORDER BY fecha_publicacion DESC, id DESC LIMIT 3')->fetchAll();
$testimonioRandom = $pdo->query('SELECT nombre_cliente, usuario, mensaje, valoracion, fecha FROM testimonios ORDER BY RAND() LIMIT 1')->fetch();
?>
<section class="hero">
    <div>
        <span class="pill">Bienvenido al Club</span>
        <h1>Deporte, bienestar y comunidad en un solo lugar</h1>
        <p class="lead">
            <?php if (isAdmin()): ?>
                Has iniciado sesión como <strong>Administrador</strong>. Gestiona socios, servicios, noticias, citas y productos.
            <?php elseif (isSocio()): ?>
                Hola <strong><?= e(currentDisplayName()) ?></strong>, consulta tus citas, actualiza tus datos personales o explora el catálogo.
            <?php else: ?>
                Descubre nuestros servicios, lee las últimas noticias y conoce la experiencia de nuestros socios.
            <?php endif; ?>
        </p>
    </div>
</section>

<div class="grid-2">
    <section class="card">
        <div class="card-header">
            <h2>Últimas 3 noticias</h2>
            <?php if (isAdmin() || isSocio()): ?>
                <a href="index.php?sec=noticias" class="link-sm">Ver todas →</a>
            <?php endif; ?>
        </div>
        <?php if (empty($ultimasNoticias)): ?>
            <p class="text-muted">No hay noticias publicadas todavía.</p>
        <?php else: ?>
            <ul class="news-list">
                <?php foreach ($ultimasNoticias as $n): ?>
                    <li class="news-item">
                        <h3><?= e($n['titulo']) ?></h3>
                        <span class="meta"><?= e(date('d/m/Y', strtotime($n['fecha_publicacion']))) ?></span>
                        <p><?= e($n['resumen'] ?: mb_strimwidth(strip_tags($n['contenido']), 0, 130, '...')) ?></p>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </section>

    <section class="card">
        <div class="card-header">
            <h2>Testimonio destacado</h2>
            <a href="index.php?sec=testimonios" class="link-sm">Ver todos →</a>
        </div>
        <?php if (!$testimonioRandom): ?>
            <p class="text-muted">Aún no hay testimonios registrados.</p>
        <?php else: ?>
            <blockquote class="testimonial-quote">
                <p>“<?= e($testimonioRandom['mensaje']) ?>”</p>
                <footer>
                    <strong><?= e($testimonioRandom['nombre_cliente']) ?></strong>
                    <span>(@<?= e($testimonioRandom['usuario']) ?>) · <?= str_repeat('★', (int)$testimonioRandom['valoracion']) ?></span>
                </footer>
            </blockquote>
        <?php endif; ?>
    </section>
</div>
