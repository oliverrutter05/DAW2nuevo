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

$stmt = $pdo->prepare('
    SELECT c.id, c.fecha, c.hora, c.estado, c.notas, s.nombre AS servicio_nombre
    FROM citas c
    INNER JOIN servicios s ON c.servicio_id = s.id
    WHERE c.cliente_id = :uid
    ORDER BY c.fecha DESC, c.hora DESC
');
$stmt->execute(['uid' => $uid]);
$citas = $stmt->fetchAll();

// Preparar eventos para el calendario JS
$eventosCal = [];
foreach ($citas as $c) {
    $eventosCal[] = [
        'fecha' => $c['fecha'],
        'hora' => substr($c['hora'], 0, 5),
        'servicio' => $c['servicio_nombre'],
        'estado' => $c['estado'],
    ];
}
?>
<section class="card">
    <h1>Mis citas</h1>
    <p class="text-muted">Consulta de tus citas pasadas y próximas en el club (solo lectura).</p>

    <?php if (empty($citas)): ?>
        <p class="text-muted mt-md">No tienes citas registradas actualmente.</p>
    <?php else: ?>
        <div class="table-responsive mt-md">
            <table class="table">
                <thead>
                    <tr>
                        <th>Servicio</th>
                        <th>Fecha</th>
                        <th>Hora</th>
                        <th>Estado</th>
                        <th>Notas</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($citas as $c): ?>
                        <tr>
                            <td><strong><?= e($c['servicio_nombre']) ?></strong></td>
                            <td><?= e(date('d/m/Y', strtotime($c['fecha']))) ?></td>
                            <td><?= e(substr($c['hora'], 0, 5)) ?></td>
                            <td><span class="badge"><?= e($c['estado']) ?></span></td>
                            <td><?= e($c['notas'] ?: '—') ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>

<section class="card mt-lg">
    <div class="card-header">
        <div>
            <h2>Calendario de mis citas</h2>
            <p class="text-muted">Haz clic en un día marcado para ver el servicio, la fecha y la hora.</p>
        </div>
        <div class="cal-controls">
            <button type="button" class="btn btn-secondary btn-sm" id="calPrev">← Anterior</button>
            <strong id="calTitle"></strong>
            <button type="button" class="btn btn-secondary btn-sm" id="calNext">Siguiente →</button>
        </div>
    </div>

    <div id="appointmentsCalendar" class="calendar-grid mt-md" data-calendar data-eventos='<?= e(json_encode($eventosCal, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT)) ?>'></div>
    <div id="calDetail" class="cal-detail mt-md">Selecciona un día para ver los detalles de tus citas.</div>
</section>
