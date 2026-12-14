<?php
if (!defined('CLUB_APP')) {
    http_response_code(403);
    exit;
}

$pdo = getDB();

if (isAdmin() && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $accion = postString('accion');
    if ($accion === 'crear_producto') {
        $nombre = trim(postString('nombre'));
        $descripcion = trim(postString('descripcion'));
        $precio = is_numeric(postString('precio')) ? (float)postString('precio') : -1;
        $stock = postInt('stock', -1);
        $categoria = trim(postString('categoria', 'Merchandising'));
        if ($nombre !== '' && mb_strlen($nombre) <= 120 && mb_strlen($descripcion) <= 65535
            && is_finite($precio) && $precio >= 0 && $stock >= 0 && mb_strlen($categoria) <= 60) {
            $stmt = $pdo->prepare('INSERT INTO productos (nombre, descripcion, precio, stock, categoria) VALUES (:nom, :desc, :pre, :stk, :cat)');
            $stmt->execute(['nom' => $nombre, 'desc' => $descripcion, 'pre' => $precio, 'stk' => $stock, 'cat' => $categoria]);
            $_SESSION['flash_success'] = 'Producto añadido al catálogo.';
            header('Location: index.php?sec=productos');
            exit;
        } else {
            $_SESSION['flash_error'] = 'Revisa los datos del producto: nombre obligatorio, precio y stock no negativos y campos dentro de sus límites.';
            header('Location: index.php?sec=productos');
            exit;
        }
    } elseif ($accion === 'eliminar_producto') {
        $id = postInt('id');
        $pdo->prepare('DELETE FROM productos WHERE id = :id')->execute(['id' => $id]);
        $_SESSION['flash_success'] = 'Producto eliminado.';
        header('Location: index.php?sec=productos');
        exit;
    }
}

$productos = $pdo->query('SELECT * FROM productos ORDER BY nombre ASC')->fetchAll();
?>

<?php if (isAdmin()): ?>
<section class="card">
    <h1>Gestión de Productos (Administrador)</h1>
    <p class="text-muted">Administración de catálogo, precios y stock desde servidor.</p>

    <div class="table-responsive mt-md">
        <table class="table">
            <thead>
                <tr>
                    <th>Producto</th>
                    <th>Categoría</th>
                    <th>Descripción</th>
                    <th>Precio</th>
                    <th>Stock</th>
                    <th>Acción</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($productos as $p): ?>
                    <tr>
                        <td><strong><?= e($p['nombre']) ?></strong></td>
                        <td><span class="badge"><?= e($p['categoria']) ?></span></td>
                        <td><?= e($p['descripcion']) ?></td>
                        <td><?= number_format((float)$p['precio'], 2, ',', '.') ?> €</td>
                        <td><?= (int)$p['stock'] ?></td>
                        <td>
                            <form method="post" action="index.php?sec=productos" onsubmit="return confirm('¿Eliminar este producto?');">
                                <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                                <input type="hidden" name="accion" value="eliminar_producto">
                                <input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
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
    <h2>Nuevo producto</h2>
    <form method="post" action="index.php?sec=productos" class="grid-form">
        <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
        <input type="hidden" name="accion" value="crear_producto">
        <div class="form-group"><label>Nombre</label><input type="text" name="nombre" maxlength="120" required></div>
        <div class="form-group"><label>Categoría</label><input type="text" name="categoria" value="Merchandising" maxlength="60"></div>
        <div class="form-group"><label>Precio (€)</label><input type="number" step="0.01" name="precio" value="15.00" required></div>
        <div class="form-group"><label>Stock</label><input type="number" name="stock" value="10" min="0" required></div>
        <div class="form-group full-col"><label>Descripción</label><textarea name="descripcion" rows="2"></textarea></div>
        <div class="form-group full-col"><button type="submit" class="btn btn-primary">Guardar producto</button></div>
    </form>
</section>

<?php elseif (isSocio()): ?>
<section class="card">
    <div class="card-header">
        <div>
            <h1>Tienda del Club</h1>
            <p class="text-muted">Filtra productos en tiempo real y añade artículos a tu carrito.</p>
        </div>
        <div class="form-group" style="min-width: 220px;">
            <input type="search" id="filtroProducto" placeholder="Buscar producto...">
        </div>
    </div>

    <div class="cards-grid mt-md" id="catalogoProductos">
        <?php foreach ($productos as $p): ?>
            <article class="subcard prod-card" data-nombre="<?= e(strtolower($p['nombre'] . ' ' . $p['categoria'])) ?>">
                <span class="badge"><?= e($p['categoria']) ?></span>
                <h3><?= e($p['nombre']) ?></h3>
                <p class="text-muted"><?= e($p['descripcion']) ?></p>
                <div class="prod-footer">
                    <strong><?= number_format((float)$p['precio'], 2, ',', '.') ?> €</strong>
                    <button type="button"
                            class="btn btn-primary btn-sm btn-add-cart"
                            data-id="<?= (int)$p['id'] ?>"
                            data-nombre="<?= e($p['nombre']) ?>"
                            data-precio="<?= e((string)$p['precio']) ?>">
                        Añadir al carrito
                    </button>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
</section>

<section class="card mt-lg" id="carritoBox">
    <h2>Carrito de compras</h2>
    <div id="carritoItems" class="mt-sm text-muted">Tu carrito está vacío.</div>
    <div class="cart-total mt-md">
        <span>Total: <strong id="carritoTotal">0,00 €</strong></span>
        <button type="button" class="btn btn-secondary btn-sm" id="vaciarCarrito">Vaciar carrito</button>
    </div>
</section>
<?php endif; ?>
