</main>

<footer class="site-footer">
    <div class="container footer-inner">
        <p>&copy; <?= date('Y') ?> Club Deportivo &amp; Social. Todos los derechos reservados.</p>
        <p class="footer-meta">
            <?php if (isAdmin()): ?>
                Sesión activa: <strong>Administrador</strong>
            <?php elseif (isSocio()): ?>
                Socio conectado: <strong><?= e(currentDisplayName()) ?></strong> (<?= e(currentUsername()) ?>)
            <?php else: ?>
                Visitante no autenticado
            <?php endif; ?>
        </p>
    </div>
</footer>

<script src="assets/js/app.js"></script>
</body>
</html>
