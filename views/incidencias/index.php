<?php
$tituloPagina = 'Incidencias registradas';
$subtituloPagina = 'SEGUIMIENTO DE CALIDAD MINEDU';
require __DIR__ . '/../../includes/header.php';
$puedeEditar = puedeRegistrarOEditarIncidencias();
?>

<div class="page-actions">
    <p class="muted">Consulta, filtra y administra las incidencias detectadas en los diseños instruccionales.</p>
    <?php if ($puedeEditar): ?>
        <button type="button" class="btn btn-primary" data-modal-open="modalIncidenciaNueva">+ Registrar incidencia</button>
    <?php endif; ?>
</div>

<form method="GET" action="index.php" class="filter-bar filter-bar-wrap">
    <input type="hidden" name="page" value="incidencias">
    <input type="date" name="fecha_desde" value="<?= htmlspecialchars($filtros['fecha_desde']) ?>" title="Fecha desde">
    <input type="date" name="fecha_hasta" value="<?= htmlspecialchars($filtros['fecha_hasta']) ?>" title="Fecha hasta">
    <select name="consultor_id">
        <option value="">Todos los consultores</option>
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
    <select name="gravedad">
        <option value="">Todas las gravedades</option>
        <?php foreach (['Alta', 'Media', 'Baja'] as $grav): ?>
            <option value="<?= $grav ?>" <?= $filtros['gravedad'] === $grav ? 'selected' : '' ?>><?= $grav ?></option>
        <?php endforeach; ?>
    </select>
    <input type="text" name="q" placeholder="Buscar descripción..." value="<?= htmlspecialchars($filtros['q']) ?>">
    <button type="submit" class="btn btn-secondary">Buscar</button>
    <a href="index.php?page=incidencias" class="btn btn-ghost">Limpiar</a>
</form>

<div class="card table-card">
    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th>FECHA</th>
                    <th>CONSULTOR</th>
                    <th>DISEÑO</th>
                    <th>TIPO</th>
                    <th>GRAVEDAD</th>
                    <th>ESTADO</th>
                    <th>RETRASO</th>
                    <th>DESCRIPCIÓN</th>
                    <?php if ($puedeEditar): ?><th>ACCIONES</th><?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($incidencias)): ?>
                    <tr><td colspan="9" class="empty-cell">No se encontraron incidencias con los filtros aplicados.</td></tr>
                <?php else: ?>
                    <?php foreach ($incidencias as $inc): ?>
                        <?php
                        $badgeGrav = match ($inc['gravedad']) {
                            'Alta' => 'badge-red',
                            'Media' => 'badge-amber',
                            default => 'badge-green',
                        };
                        $badgeEst = match ($inc['estado']) {
                            'Abierta' => 'badge-red',
                            'En corrección' => 'badge-amber',
                            default => 'badge-green',
                        };
                        ?>
                        <tr>
                            <td><?= htmlspecialchars($inc['fecha']) ?></td>
                            <td><strong><?= htmlspecialchars($inc['consultor_nombre']) ?></strong></td>
                            <td><span class="code-pill"><?= htmlspecialchars($inc['diseno_codigo']) ?></span></td>
                            <td><?= htmlspecialchars($inc['tipo']) ?></td>
                            <td><span class="badge <?= $badgeGrav ?>"><?= htmlspecialchars($inc['gravedad']) ?></span></td>
                            <td><span class="badge <?= $badgeEst ?>"><?= htmlspecialchars($inc['estado']) ?></span></td>
                            <td><?= (int) $inc['dias_retraso'] ?> días</td>
                            <td class="desc-cell"><?= htmlspecialchars($inc['descripcion']) ?></td>
                            <?php if ($puedeEditar): ?>
                                <td>
                                    <button type="button" class="btn btn-sm btn-secondary btn-edit-incidencia"
                                        data-id="<?= (int) $inc['id'] ?>"
                                        data-consultor="<?= (int) $inc['consultor_id'] ?>"
                                        data-diseno="<?= (int) $inc['diseno_id'] ?>"
                                        data-fecha="<?= htmlspecialchars($inc['fecha']) ?>"
                                        data-tipo="<?= htmlspecialchars($inc['tipo']) ?>"
                                        data-gravedad="<?= htmlspecialchars($inc['gravedad']) ?>"
                                        data-estado="<?= htmlspecialchars($inc['estado']) ?>"
                                        data-retraso="<?= (int) $inc['dias_retraso'] ?>"
                                        data-descripcion="<?= htmlspecialchars($inc['descripcion']) ?>">
                                        Editar
                                    </button>
                                </td>
                            <?php endif; ?>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php if ($puedeEditar): ?>
<!-- Modal Nueva Incidencia -->
<div class="modal" id="modalIncidenciaNueva">
    <div class="modal-dialog">
        <div class="modal-header">
            <h3>Registrar nueva incidencia</h3>
            <button type="button" class="modal-close" data-modal-close>&times;</button>
        </div>
        <form method="POST" action="index.php?page=incidencias" class="form-stack">
            <input type="hidden" name="accion" value="crear">
            <div class="form-group">
                <label>Consultor externo *</label>
                <select name="consultor_id" required>
                    <option value="">Selecciona consultor...</option>
                    <?php foreach ($consultores as $c): ?>
                        <option value="<?= (int) $c['id'] ?>"><?= htmlspecialchars($c['nombre']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Diseño instruccional *</label>
                <select name="diseno_id" required>
                    <option value="">Selecciona diseño...</option>
                    <?php foreach ($disenos as $d): ?>
                        <option value="<?= (int) $d['id'] ?>">
                            <?= htmlspecialchars($d['codigo'] . ' - ' . $d['nombre_diseno'] . ' (' . $d['consultor_nombre'] . ')') ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Fecha de detección *</label>
                    <input type="date" name="fecha" value="<?= date('Y-m-d') ?>" required>
                </div>
                <div class="form-group">
                    <label>Días de retraso</label>
                    <input type="number" name="dias_retraso" min="0" value="0" required>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Tipo de incidencia *</label>
                    <select name="tipo" required>
                        <option value="Formato">Formato</option>
                        <option value="Contenido">Contenido</option>
                        <option value="Plazo">Plazo</option>
                        <option value="Objetivos">Objetivos</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Gravedad *</label>
                    <select name="gravedad" required>
                        <option value="Alta">Alta</option>
                        <option value="Media">Media</option>
                        <option value="Baja">Baja</option>
                    </select>
                </div>
            </div>
            <div class="form-group">
                <label>Estado *</label>
                <select name="estado" required>
                    <option value="Abierta">Abierta</option>
                    <option value="En corrección">En corrección</option>
                    <option value="Cerrada">Cerrada</option>
                </select>
            </div>
            <div class="form-group">
                <label>Descripción de la incidencia *</label>
                <textarea name="descripcion" rows="3" placeholder="Detalla la observación en el formato Minedu..." required></textarea>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-ghost" data-modal-close>Cancelar</button>
                <button type="submit" class="btn btn-primary">Guardar incidencia</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Editar Incidencia -->
<div class="modal" id="modalIncidenciaEditar">
    <div class="modal-dialog">
        <div class="modal-header">
            <h3>Editar / Actualizar estado de incidencia</h3>
            <button type="button" class="modal-close" data-modal-close>&times;</button>
        </div>
        <form method="POST" action="index.php?page=incidencias" class="form-stack">
            <input type="hidden" name="accion" value="editar">
            <input type="hidden" name="id" id="editIncId">
            <div class="form-group">
                <label>Consultor externo *</label>
                <select name="consultor_id" id="editIncConsultor" required>
                    <?php foreach ($consultores as $c): ?>
                        <option value="<?= (int) $c['id'] ?>"><?= htmlspecialchars($c['nombre']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Diseño instruccional *</label>
                <select name="diseno_id" id="editIncDiseno" required>
                    <?php foreach ($disenos as $d): ?>
                        <option value="<?= (int) $d['id'] ?>">
                            <?= htmlspecialchars($d['codigo'] . ' - ' . $d['nombre_diseno']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Fecha de detección *</label>
                    <input type="date" name="fecha" id="editIncFecha" required>
                </div>
                <div class="form-group">
                    <label>Días de retraso</label>
                    <input type="number" name="dias_retraso" id="editIncRetraso" min="0" required>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Tipo de incidencia *</label>
                    <select name="tipo" id="editIncTipo" required>
                        <option value="Formato">Formato</option>
                        <option value="Contenido">Contenido</option>
                        <option value="Plazo">Plazo</option>
                        <option value="Objetivos">Objetivos</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Gravedad *</label>
                    <select name="gravedad" id="editIncGravedad" required>
                        <option value="Alta">Alta</option>
                        <option value="Media">Media</option>
                        <option value="Baja">Baja</option>
                    </select>
                </div>
            </div>
            <div class="form-group">
                <label>Estado *</label>
                <select name="estado" id="editIncEstado" required>
                    <option value="Abierta">Abierta</option>
                    <option value="En corrección">En corrección</option>
                    <option value="Cerrada">Cerrada</option>
                </select>
            </div>
            <div class="form-group">
                <label>Descripción de la incidencia *</label>
                <textarea name="descripcion" id="editIncDescripcion" rows="3" required></textarea>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-ghost" data-modal-close>Cancelar</button>
                <button type="submit" class="btn btn-primary">Guardar cambios</button>
            </div>
        </form>
    </div>
</div>
<?php endif; ?>

<?php require __DIR__ . '/../../includes/footer.php'; ?>