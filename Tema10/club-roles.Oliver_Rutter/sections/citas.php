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
    if ($accion === 'crear_cita') {
        $clienteId = postInt('cliente_id');
        $servicioId = postInt('servicio_id');
        $fecha = postString('fecha');
        $hora = postString('hora');
        $notas = trim(postString('notas'));

        $fechaValida = DateTime::createFromFormat('!Y-m-d', $fecha);
        $horaValida = DateTime::createFromFormat('!H:i', $hora);
        if ($clienteId > 0 && $servicioId > 0 && $fechaValida && $fechaValida->format('Y-m-d') === $fecha
            && $horaValida && $horaValida->format('H:i') === $hora && mb_strlen($notas) <= 255) {
            $stmt = $pdo->prepare('INSERT INTO citas (cliente_id, servicio_id, fecha, hora, notas) VALUES (:cid, :sid, :fec, :hor, :not)');
            $stmt->execute(['cid' => $clienteId, 'sid' => $servicioId, 'fec' => $fecha, 'hor' => $hora, 'not' => $notas]);
            $_SESSION['flash_success'] = 'Cita creada correctamente.';
            header('Location: index.php?sec=citas');
            exit;
        } else {
            $_SESSION['flash_error'] = 'Selecciona un socio, un servicio y una fecha y hora válidas; las notas admiten hasta 255 caracteres.';
            header('Location: index.php?sec=citas');
            exit;
        }
    } elseif ($accion === 'borrar_cita') {
        $id = postInt('id');
        $pdo->prepare('DELETE FROM citas WHERE id = :id')->execute(['id' => $id]);
        $_SESSION['flash_success'] = 'Cita eliminada.';
        header('Location: index.php?sec=citas');
        exit;
    }
}

$clientesList = $pdo->query('SELECT id, nombre, apellidos, usuario FROM clientes WHERE id > 0 ORDER BY nombre ASC')->fetchAll();
$serviciosList = $pdo->query('SELECT id, nombre FROM servicios ORDER BY nombre ASC')->fetchAll();
$citasList = $pdo->query('
    SELECT c.id, c.fecha, c.hora, c.estado, c.notas,
           cl.nombre, cl.apellidos, cl.usuario,
           s.nombre AS servicio_nombre
    FROM citas c
    INNER JOIN clientes cl ON c.cliente_id = cl.id
    INNER JOIN servicios s ON c.servicio_id = s.id
    ORDER BY c.fecha DESC, c.hora DESC
')->fetchAll();
$eventosCal = [];
foreach ($citasList as $cita) {
    $eventosCal[] = [
        'fecha' => $cita['fecha'],
        'hora' => substr($cita['hora'], 0, 5),
        'servicio' => $cita['servicio_nombre'],
        'estado' => $cita['estado'],
        'socio' => trim($cita['nombre'] . ' ' . $cita['apellidos']),
        'usuario' => $cita['usuario'],
    ];
}
?>
<section class="card">
    <h1>Gestión de Citas (Administrador)</h1>
    <div class="table-responsive mt-md">
        <table class="table">
            <thead>
                <tr>
                    <th>Socio</th>
                    <th>Servicio</th>
                    <th>Fecha</th>
                    <th>Hora</th>
                    <th>Estado</th>
                    <th>Notas</th>
                    <th>Acción</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($citasList as $c): ?>
                    <tr>
                        <td><?= e($c['nombre'] . ' ' . $c['apellidos']) ?> (@<?= e($c['usuario']) ?>)</td>
                        <td><strong><?= e($c['servicio_nombre']) ?></strong></td>
                        <td><?= e(date('d/m/Y', strtotime($c['fecha']))) ?></td>
                        <td><?= e(substr($c['hora'], 0, 5)) ?></td>
                        <td><span class="badge"><?= e($c['estado']) ?></span></td>
                        <td><?= e($c['notas'] ?: '—') ?></td>
                        <td>
                            <form method="post" action="index.php?sec=citas" onsubmit="return confirm('¿Eliminar esta cita?');">
                                <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                                <input type="hidden" name="accion" value="borrar_cita">
                                <input type="hidden" name="id" value="<?= (int)$c['id'] ?>">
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
    <h2>Programar nueva cita</h2>
    <form method="post" action="index.php?sec=citas" class="grid-form">
        <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
        <input type="hidden" name="accion" value="crear_cita">
        <div class="form-group">
            <label>Socio</label>
            <select name="cliente_id" required>
                <option value="">Selecciona un socio...</option>
                <?php foreach ($clientesList as $cl): ?>
                    <option value="<?= (int)$cl['id'] ?>"><?= e($cl['nombre'] . ' ' . $cl['apellidos'] . ' (@' . $cl['usuario'] . ')') ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label>Servicio</label>
            <select name="servicio_id" required>
                <option value="">Selecciona un servicio...</option>
                <?php foreach ($serviciosList as $sv): ?>
                    <option value="<?= (int)$sv['id'] ?>"><?= e($sv['nombre']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group"><label>Fecha</label><input type="date" name="fecha" required></div>
        <div class="form-group"><label>Hora</label><input type="time" name="hora" required></div>
        <div class="form-group full-col"><label>Notas</label><input type="text" name="notas"></div>
        <div class="form-group full-col"><button type="submit" class="btn btn-primary">Crear cita</button></div>
    </form>
</section>

<section class="card mt-lg">
    <div class="card-header">
        <div>
            <h2>Calendario de citas</h2>
            <p class="text-muted">Consulta las citas de todos los socios. Selecciona un día para ver sus detalles.</p>
        </div>
        <div class="cal-controls">
            <button type="button" class="btn btn-secondary btn-sm" id="calPrev">← Anterior</button>
            <strong id="calTitle"></strong>
            <button type="button" class="btn btn-secondary btn-sm" id="calNext">Siguiente →</button>
        </div>
    </div>
    <div id="appointmentsCalendar" class="calendar-grid mt-md" data-calendar data-eventos='<?= e(json_encode($eventosCal, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT)) ?>'></div>
    <div id="calDetail" class="cal-detail mt-md">Selecciona un día para ver los detalles de las citas.</div>
</section>
