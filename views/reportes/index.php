<?php
$tituloPagina = 'Reportes de incidencias';
$subtituloPagina = 'INDICADORES Y EXPORTACIÓN';
require __DIR__ . '/../../includes/header.php';

$queryExport = $_GET;
$queryExport['page'] = 'reportes';
$queryExport['export'] = 'csv';
$urlCsv = 'index.php?' . http_build_query($queryExport);
?>

<div class="page-actions">
    <p class="muted">Emite el reporte individual por consultor externo o el reporte consolidado con filtros.</p>
    <div style="display:flex; gap:0.5rem;">
        <button type="button" class="btn btn-ghost" onclick="window.print()">Imprimir / PDF</button>
        <a href="<?= htmlspecialchars($urlCsv) ?>" class="btn btn-primary">Exportar Excel (CSV)</a>
    </div>
</div>

<form method="GET" action="index.php" class="filter-bar">
    <input type="hidden" name="page" value="reportes">
    <input type="date" name="fecha_desde" value="<?= htmlspecialchars($filtros['fecha_desde']) ?>" title="Fecha desde">
    <input type="date" name="fecha_hasta" value="<?= htmlspecialchars($filtros['fecha_hasta']) ?>" title="Fecha hasta">
    <select name="consultor_id">
        <option value="">Reporte consolidado (Todos los consultores)</option>
        <?php foreach ($consultores as $c): ?>
            <option value="<?= (int) $c['id'] ?>" <?= (string)$filtros['consultor_id'] === (string)$c['id'] ? 'selected' : '' ?>>
                <?= htmlspecialchars($c['nombre']) ?>
            </option>
        <?php endforeach; ?>
    </select>
    <select name="diseno_id">
        <option value="">Todos los diseños</option>
        <?php foreach ($disenos as $d): ?>
            <option value="<?= (int) $d['id'] ?>" <?= (string)$filtros['diseno_id'] === (string)$d['id'] ? 'selected' : '' ?>>
                <?= htmlspecialchars($d['codigo'] . ' - ' . $d['nombre_diseno']) ?>
            </option>
        <?php endforeach; ?>
    </select>
    <select name="estado">
        <option value="">Todos los estados</option>
        <?php foreach (['Abierta', 'En corrección', 'Cerrada'] as $est): ?>
            <option value="<?= $est ?>" <?= $filtros['estado'] === $est ? 'selected' : '' ?>><?= $est ?></option>
        <?php endforeach; ?>
    </select>
    <button type="submit" class="btn btn-secondary">Generar reporte</button>
    <a href="index.php?page=reportes" class="btn btn-ghost">Limpiar</a>
</form>

<div class="kpi-grid" style="grid-template-columns: repeat(3, 1fr);">
    <div class="kpi-card kpi-blue">
        <span>Total incidencias filtradas</span>
        <strong><?= (int) $resumen['total'] ?></strong>
    </div>
    <div class="kpi-card kpi-red">
        <span>Pendientes (Abiertas / Corrección)</span>
        <strong><?= (int) $resumen['activas'] ?></strong>
    </div>
    <div class="kpi-card kpi-amber">
        <span>Días de retraso acumulados</span>
        <strong><?= (int) $resumen['dias_retraso'] ?></strong>
    </div>
</div>

<div class="card table-card">
    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th>FECHA</th>
                    <th>CONSULTOR</th>
                    <th>DISEÑO</th>
                    <th>PROGRAMA</th>
                    <th>TIPO</th>
                    <th>GRAVEDAD</th>
                    <th>ESTADO</th>
                    <th>RETRASO</th>
                    <th>OBSERVACIÓN</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($registros)): ?>
                    <tr><td colspan="9" class="empty-cell">No hay registros que coincidan con los filtros seleccionados.</td></tr>
                <?php else: ?>
                    <?php foreach ($registros as $r): ?>
                        <?php
                        $badgeGrav = match ($r['gravedad']) {
                            'Alta' => 'badge-red',
                            'Media' => 'badge-amber',
                            default => 'badge-green',
                        };
                        $badgeEst = match ($r['estado']) {
                            'Abierta' => 'badge-red',
                            'En corrección' => 'badge-amber',
                            default => 'badge-green',
                        };
                        ?>
                        <tr>
                            <td><?= htmlspecialchars($r['fecha']) ?></td>
                            <td><strong><?= htmlspecialchars($r['consultor_nombre']) ?></strong></td>
                            <td><span class="code-pill"><?= htmlspecialchars($r['diseno_codigo']) ?></span></td>
                            <td><?= htmlspecialchars($r['programa']) ?></td>
                            <td><?= htmlspecialchars($r['tipo']) ?></td>
                            <td><span class="badge <?= $badgeGrav ?>"><?= htmlspecialchars($r['gravedad']) ?></span></td>
                            <td><span class="badge <?= $badgeEst ?>"><?= htmlspecialchars($r['estado']) ?></span></td>
                            <td><?= (int) $r['dias_retraso'] ?> días</td>
                            <td><?= htmlspecialchars($r['descripcion']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require __DIR__ . '/../../includes/footer.php'; ?>