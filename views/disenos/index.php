<?php
$tituloPagina = 'Diseños instruccionales';
$subtituloPagina = 'CATÁLOGO ACADÉMICO';
require __DIR__ . '/../../includes/header.php';
$esJefe = puedeGestionarCatalogos();
?>

<div class="page-actions">
    <p class="muted">Administra los diseños instruccionales (sílabos, guías, fichas y evaluaciones) y sus consultores.</p>
    <?php if ($esJefe): ?>
        <button type="button" class="btn btn-primary" data-modal-open="modalDisenoNuevo">+ Nuevo diseño</button>
    <?php endif; ?>
</div>

<form method="GET" action="index.php" class="filter-bar">
    <input type="hidden" name="page" value="disenos">
    <input type="text" name="q" placeholder="Buscar por código, nombre o consultor..." value="<?= htmlspecialchars($filtros['q']) ?>">
    <select name="programa">
        <option value="">Todos los programas</option>
        <?php foreach ($programas as $prog): ?>
            <option value="<?= htmlspecialchars($prog) ?>" <?= $filtros['programa'] === $prog ? 'selected' : '' ?>>
                <?= htmlspecialchars($prog) ?>
            </option>
        <?php endforeach; ?>
    </select>
    <select name="estado">
        <option value="">Todos los estados</option>
        <?php foreach (['Pendiente', 'En revisión', 'Observado', 'Aprobado'] as $est): ?>
            <option value="<?= $est ?>" <?= $filtros['estado'] === $est ? 'selected' : '' ?>><?= $est ?></option>
        <?php endforeach; ?>
    </select>
    <button type="submit" class="btn btn-secondary">Filtrar</button>
    <a href="index.php?page=disenos" class="btn btn-ghost">Limpiar</a>
</form>

<div class="card table-card">
    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th>CÓDIGO</th>
                    <th>DISEÑO INSTRUCCIONAL</th>
                    <th>PROGRAMA</th>
                    <th>CONSULTOR</th>
                    <th>ENTREGA</th>
                    <th>ESTADO</th>
                    <?php if ($esJefe): ?><th>ACCIONES</th><?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($disenos)): ?>
                    <tr><td colspan="7" class="empty-cell">No hay diseños instruccionales registrados.</td></tr>
                <?php else: ?>
                    <?php foreach ($disenos as $d): ?>
                        <tr>
                            <td><span class="code-pill"><?= htmlspecialchars($d['codigo']) ?></span></td>
                            <td><strong><?= htmlspecialchars($d['nombre_diseno']) ?></strong></td>
                            <td><?= htmlspecialchars($d['programa']) ?></td>
                            <td><?= htmlspecialchars($d['consultor_nombre']) ?></td>
                            <td><?= htmlspecialchars($d['fecha_entrega']) ?></td>
                            <td>
                                <?php
                                $claseEstado = match ($d['estado']) {
                                    'Aprobado' => 'badge-green',
                                    'Observado' => 'badge-red',
                                    'En revisión' => 'badge-amber',
                                    default => 'badge-gray',
                                };
                                ?>
                                <span class="badge <?= $claseEstado ?>"><?= htmlspecialchars($d['estado']) ?></span>
                            </td>
                            <?php if ($esJefe): ?>
                                <td>
                                    <button type="button" class="btn btn-sm btn-secondary btn-edit-diseno"
                                        data-id="<?= (int) $d['id'] ?>"
                                        data-consultor="<?= (int) $d['consultor_id'] ?>"
                                        data-codigo="<?= htmlspecialchars($d['codigo']) ?>"
                                        data-nombre="<?= htmlspecialchars($d['nombre_diseno']) ?>"
                                        data-programa="<?= htmlspecialchars($d['programa']) ?>"
                                        data-fecha="<?= htmlspecialchars($d['fecha_entrega']) ?>"
                                        data-estado="<?= htmlspecialchars($d['estado']) ?>">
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

<?php if ($esJefe): ?>
<div class="modal" id="modalDisenoNuevo">
    <div class="modal-dialog">
        <div class="modal-header">
            <h3>Registrar diseño instruccional</h3>
            <button type="button" class="modal-close" data-modal-close>&times;</button>
        </div>
        <form method="POST" action="index.php?page=disenos" class="form-stack">
            <input type="hidden" name="accion" value="crear">
            <div class="form-row">
                <div class="form-group">
                    <label>Código</label>
                    <input type="text" name="codigo" placeholder="DIS-005" required>
                </div>
                <div class="form-group">
                    <label>Fecha de entrega</label>
                    <input type="date" name="fecha_entrega" value="<?= date('Y-m-d') ?>" required>
                </div>
            </div>
            <div class="form-group">
                <label>Nombre del diseño</label>
                <input type="text" name="nombre_diseno" placeholder="Sílabo / Guía / Ficha..." required>
            </div>
            <div class="form-group">
                <label>Programa académico</label>
                <input type="text" name="programa" placeholder="Ej. Diseño y Desarrollo de Software" required>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Consultor asignado</label>
                    <select name="consultor_id" required>
                        <option value="">Selecciona consultor...</option>
                        <?php foreach ($consultores as $c): ?>
                            <option value="<?= (int) $c['id'] ?>"><?= htmlspecialchars($c['nombre']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Estado</label>
                    <select name="estado">
                        <option value="En revisión">En revisión</option>
                        <option value="Pendiente">Pendiente</option>
                        <option value="Observado">Observado</option>
                        <option value="Aprobado">Aprobado</option>
                    </select>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-ghost" data-modal-close>Cancelar</button>
                <button type="submit" class="btn btn-primary">Guardar diseño</button>
            </div>
        </form>
    </div>
</div>

<div class="modal" id="modalDisenoEditar">
    <div class="modal-dialog">
        <div class="modal-header">
            <h3>Editar diseño instruccional</h3>
            <button type="button" class="modal-close" data-modal-close>&times;</button>
        </div>
        <form method="POST" action="index.php?page=disenos" class="form-stack">
            <input type="hidden" name="accion" value="editar">
            <input type="hidden" name="id" id="editDisenoId">
            <div class="form-row">
                <div class="form-group">
                    <label>Código</label>
                    <input type="text" name="codigo" id="editDisenoCodigo" required>
                </div>
                <div class="form-group">
                    <label>Fecha de entrega</label>
                    <input type="date" name="fecha_entrega" id="editDisenoFecha" required>
                </div>
            </div>
            <div class="form-group">
                <label>Nombre del diseño</label>
                <input type="text" name="nombre_diseno" id="editDisenoNombre" required>
            </div>
            <div class="form-group">
                <label>Programa académico</label>
                <input type="text" name="programa" id="editDisenoPrograma" required>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Consultor asignado</label>
                    <select name="consultor_id" id="editDisenoConsultor" required>
                        <?php foreach ($consultores as $c): ?>
                            <option value="<?= (int) $c['id'] ?>"><?= htmlspecialchars($c['nombre']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Estado</label>
                    <select name="estado" id="editDisenoEstado">
                        <option value="En revisión">En revisión</option>
                        <option value="Pendiente">Pendiente</option>
                        <option value="Observado">Observado</option>
                        <option value="Aprobado">Aprobado</option>
                    </select>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-ghost" data-modal-close>Cancelar</button>
                <button type="submit" class="btn btn-primary">Actualizar diseño</button>
            </div>
        </form>
    </div>
</div>
<?php endif; ?>

<?php require __DIR__ . '/../../includes/footer.php'; ?>