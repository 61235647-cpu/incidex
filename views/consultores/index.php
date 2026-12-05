<?php
$tituloPagina = 'Consultores externos';
$subtituloPagina = 'GESTIÓN DE EQUIPO';
require __DIR__ . '/../../includes/header.php';
$esJefe = puedeGestionarCatalogos();
?>

<div class="page-actions">
    <p class="muted">Administra los consultores externos y revisa su carga de diseños e incidencias.</p>
    <?php if ($esJefe): ?>
        <button type="button" class="btn btn-primary" data-modal-open="modalConsultorNuevo">+ Nuevo consultor</button>
    <?php endif; ?>
</div>

<form method="GET" action="index.php" class="filter-bar">
    <input type="hidden" name="page" value="consultores">
    <input type="text" name="q" placeholder="Buscar por nombre, correo o especialidad..." value="<?= htmlspecialchars($filtros['q']) ?>">
    <select name="estado">
        <option value="">Todos los estados</option>
        <option value="Activo" <?= $filtros['estado'] === 'Activo' ? 'selected' : '' ?>>Activo</option>
        <option value="Inactivo" <?= $filtros['estado'] === 'Inactivo' ? 'selected' : '' ?>>Inactivo</option>
    </select>
    <button type="submit" class="btn btn-secondary">Filtrar</button>
    <a href="index.php?page=consultores" class="btn btn-ghost">Limpiar</a>
</form>

<div class="card table-card">
    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th>CONSULTOR</th>
                    <th>ESPECIALIDAD</th>
                    <th>DISEÑOS ASIGNADOS</th>
                    <th>INCIDENCIAS ACTIVAS</th>
                    <th>ESTADO</th>
                    <?php if ($esJefe): ?><th>ACCIONES</th><?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($consultores)): ?>
                    <tr><td colspan="6" class="empty-cell">No se encontraron consultores con los filtros seleccionados.</td></tr>
                <?php else: ?>
                    <?php foreach ($consultores as $c): ?>
                        <tr>
                            <td>
                                <strong><?= htmlspecialchars($c['nombre']) ?></strong><br>
                                <small class="muted"><?= htmlspecialchars($c['correo']) ?></small>
                            </td>
                            <td><?= htmlspecialchars($c['especialidad']) ?></td>
                            <td><?= (int) $c['total_disenos'] ?> diseños</td>
                            <td><strong><?= (int) $c['incidencias_activas'] ?></strong></td>
                            <td>
                                <span class="badge <?= $c['estado'] === 'Activo' ? 'badge-green' : 'badge-gray' ?>">
                                    <?= htmlspecialchars($c['estado']) ?>
                                </span>
                            </td>
                            <?php if ($esJefe): ?>
                                <td class="actions-cell">
                                    <button type="button" class="btn btn-sm btn-secondary btn-edit-consultor"
                                        data-id="<?= (int) $c['id'] ?>"
                                        data-nombre="<?= htmlspecialchars($c['nombre']) ?>"
                                        data-correo="<?= htmlspecialchars($c['correo']) ?>"
                                        data-especialidad="<?= htmlspecialchars($c['especialidad']) ?>"
                                        data-estado="<?= htmlspecialchars($c['estado']) ?>">
                                        Editar
                                    </button>
                                    <form method="POST" action="index.php?page=consultores" class="inline-form">
                                        <input type="hidden" name="accion" value="estado">
                                        <input type="hidden" name="id" value="<?= (int) $c['id'] ?>">
                                        <input type="hidden" name="estado" value="<?= htmlspecialchars($c['estado']) ?>">
                                        <button type="submit" class="btn btn-sm btn-ghost">
                                            <?= $c['estado'] === 'Activo' ? 'Desactivar' : 'Activar' ?>
                                        </button>
                                    </form>
                                </td>
                            <?php endif; ?>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php if ($esJefe): ?>
<!-- Modal Nuevo Consultor -->
<div class="modal" id="modalConsultorNuevo">
    <div class="modal-dialog">
        <div class="modal-header">
            <h3>Registrar nuevo consultor</h3>
            <button type="button" class="modal-close" data-modal-close>&times;</button>
        </div>
        <form method="POST" action="index.php?page=consultores" class="form-stack">
            <input type="hidden" name="accion" value="crear">
            <div class="form-group">
                <label>Nombre completo</label>
                <input type="text" name="nombre" required>
            </div>
            <div class="form-group">
                <label>Correo electrónico</label>
                <input type="email" name="correo" required>
            </div>
            <div class="form-group">
                <label>Especialidad</label>
                <input type="text" name="especialidad" placeholder="Ej. Diseño instruccional, Sílabos, Evaluaciones" required>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Estado</label>
                    <select name="estado">
                        <option value="Activo">Activo</option>
                        <option value="Inactivo">Inactivo</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Fecha de registro</label>
                    <input type="date" name="fecha_registro" value="<?= date('Y-m-d') ?>" required>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-ghost" data-modal-close>Cancelar</button>
                <button type="submit" class="btn btn-primary">Guardar consultor</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Editar Consultor -->
<div class="modal" id="modalConsultorEditar">
    <div class="modal-dialog">
        <div class="modal-header">
            <h3>Editar consultor</h3>
            <button type="button" class="modal-close" data-modal-close>&times;</button>
        </div>
        <form method="POST" action="index.php?page=consultores" class="form-stack">
            <input type="hidden" name="accion" value="editar">
            <input type="hidden" name="id" id="editConsultorId">
            <div class="form-group">
                <label>Nombre completo</label>
                <input type="text" name="nombre" id="editConsultorNombre" required>
            </div>
            <div class="form-group">
                <label>Correo electrónico</label>
                <input type="email" name="correo" id="editConsultorCorreo" required>
            </div>
            <div class="form-group">
                <label>Especialidad</label>
                <input type="text" name="especialidad" id="editConsultorEspecialidad" required>
            </div>
            <div class="form-group">
                <label>Estado</label>
                <select name="estado" id="editConsultorEstado">
                    <option value="Activo">Activo</option>
                    <option value="Inactivo">Inactivo</option>
                </select>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-ghost" data-modal-close>Cancelar</button>
                <button type="submit" class="btn btn-primary">Actualizar</button>
            </div>
        </form>
    </div>
</div>
<?php endif; ?>

<?php require __DIR__ . '/../../includes/footer.php'; ?>