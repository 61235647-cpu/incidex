<?php
$tituloPagina = 'Dashboard';
$subtituloPagina = 'RESUMEN GENERAL';
require __DIR__ . '/../../includes/header.php';
$totalInc = max(1, (int) $kpis['total']);
?>

<div class="kpi-grid">
    <div class="kpi-card kpi-red">
        <span>Incidencias abiertas</span>
        <strong><?= (int) $kpis['abiertas'] ?></strong>
        <small>Requieren atención inmediata</small>
    </div>
    <div class="kpi-card kpi-amber">
        <span>En corrección</span>
        <strong><?= (int) $kpis['en_correccion'] ?></strong>
        <small>Subsanación en curso</small>
    </div>
    <div class="kpi-card kpi-green">
        <span>Incidencias cerradas</span>
        <strong><?= (int) $kpis['cerradas'] ?></strong>
        <small>Observaciones validadas</small>
    </div>
    <div class="kpi-card kpi-blue">
        <span>Días de retraso</span>
        <strong><?= (int) $kpis['dias_retraso'] ?></strong>
        <small>Acumulado total</small>
    </div>
</div>

<div class="charts-grid">
    <div class="card">
        <div class="card-header">
            <h3>Incidencias por tipo</h3>
            <span class="muted">Distribución acumulada</span>
        </div>
        <div class="bar-list">
            <?php foreach ($porTipo as $tipo => $cant): ?>
                <?php $pct = (int) round(($cant / $totalInc) * 100); ?>
                <div>
                    <div class="bar-item-head">
                        <span><?= htmlspecialchars($tipo) ?></span>
                        <span><?= (int) $cant ?> (<?= $pct ?>%)</span>
                    </div>
                    <div class="bar-track">
                        <div class="bar-fill" style="width: <?= $pct ?>%"></div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h3>Incidencias por gravedad</h3>
            <span class="muted"><?= (int) $kpis['total'] ?> registradas</span>
        </div>
        <div class="bar-list">
            <?php foreach ($porGravedad as $grav => $cant): ?>
                <?php $pct = (int) round(($cant / $totalInc) * 100); ?>
                <div>
                    <div class="bar-item-head">
                        <span><?= htmlspecialchars($grav) ?></span>
                        <span><?= (int) $cant ?> (<?= $pct ?>%)</span>
                    </div>
                    <div class="bar-track">
                        <div class="bar-fill" style="width: <?= $pct ?>%"></div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<div class="card table-card">
    <div class="card-header" style="padding: 1.15rem 1.25rem 0;">
        <div>
            <h3>Ranking de consultores</h3>
            <span class="muted">Ordenado por número de incidencias registradas</span>
        </div>
        <a href="index.php?page=reportes" class="btn btn-sm btn-secondary">Ver reporte completo &rsaquo;</a>
    </div>
    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>CONSULTOR</th>
                    <th>INCIDENCIAS</th>
                    <th>ABIERTAS / CORRECCIÓN</th>
                    <th>DÍAS RETRASO</th>
                    <th>ESTADO</th>
                    <th>ACCIÓN</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($ranking)): ?>
                    <tr><td colspan="7" class="empty-cell">No hay consultores registrados todavía.</td></tr>
                <?php else: ?>
                    <?php foreach ($ranking as $idx => $r): ?>
                        <?php $requiere = ((int) $r['activas']) > 0; ?>
                        <tr>
                            <td><strong><?= $idx + 1 ?></strong></td>
                            <td>
                                <strong><?= htmlspecialchars($r['nombre']) ?></strong><br>
                                <small class="muted"><?= htmlspecialchars($r['especialidad']) ?></small>
                            </td>
                            <td><strong><?= (int) $r['total_incidencias'] ?></strong></td>
                            <td><?= (int) $r['activas'] ?></td>
                            <td><?= (int) $r['dias_retraso'] ?> días</td>
                            <td>
                                <span class="badge <?= $requiere ? 'badge-red' : 'badge-green' ?>">
                                    <?= $requiere ? 'Requiere seguimiento' : 'Sin pendientes' ?>
                                </span>
                            </td>
                            <td>
                                <a href="index.php?page=reportes&consultor_id=<?= (int) $r['id'] ?>" class="btn btn-sm btn-ghost">Ver reporte &rsaquo;</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require __DIR__ . '/../../includes/footer.php'; ?>