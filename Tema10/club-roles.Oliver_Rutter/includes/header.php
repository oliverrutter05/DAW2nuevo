<?php
$allowed = getAllowedSections();
$activeSection = $_GET['sec'] ?? 'inicio';
if (!in_array($activeSection, $allowed, true)) {
    $activeSection = 'inicio';
}
$flashSuccess = $_SESSION['flash_success'] ?? null;
$flashError = $_SESSION['flash_error'] ?? null;
unset($_SESSION['flash_success'], $_SESSION['flash_error']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Club Deportivo &amp; Social — <?= e(sectionLabel($activeSection)) ?></title>
    <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>
<header class="site-header">
    <div class="container header-inner">
        <a href="index.php?sec=inicio" class="brand">
            <span class="brand-badge">CLUB</span>
            <span>Club Deportivo &amp; Social</span>
        </a>

        <button class="nav-toggle" id="navToggle" aria-label="Abrir menú" aria-expanded="false">☰</button>

        <nav class="main-nav" id="mainNav">
            <?php foreach ($allowed as $sec): ?>
                <?php if ($sec === 'acceder' && isLoggedIn()) continue; ?>
                <a href="index.php?sec=<?= e($sec) ?>" class="nav-link <?= $activeSection === $sec ? 'active' : '' ?>">
                    <?= e(sectionLabel($sec)) ?>
                </a>
            <?php endforeach; ?>

            <?php if (isAdmin()): ?>
                <form method="post" action="logout.php" class="logout-form">
                    <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                    <button type="submit" class="btn btn-logout">Cerrar sesión de Administrador</button>
                </form>
            <?php elseif (isSocio()): ?>
                <form method="post" action="logout.php" class="logout-form">
                    <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                    <button type="submit" class="btn btn-logout">Cerrar sesión de <?= e(currentDisplayName() ?: currentUsername()) ?></button>
                </form>
            <?php endif; ?>
        </nav>
    </div>
</header>

<main class="container main-content">
    <?php if ($flashSuccess): ?>
        <div class="alert alert-success"><?= e($flashSuccess) ?></div>
    <?php endif; ?>
    <?php if ($flashError): ?>
        <div class="alert alert-error"><?= e($flashError) ?></div>
    <?php endif; ?>
