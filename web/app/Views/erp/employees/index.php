<?= $this->extend('layouts/ticketx') ?>

<?= $this->section('title') ?>Empleados<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php
$roleLabels = [
    'coordinador' => 'Coordinador',
    'empleado'    => 'Empleado',
    'acceso'      => 'Personal de acceso',
];
?>
<section class="page-heading page-heading-actions">
    <div><h1>Empleados</h1><p>Gestiona el personal con acceso operativo al sistema</p></div>
    <button class="primary-button" type="button" data-employee-create><span>＋</span> Nuevo empleado</button>
</section>

<?php if ($success): ?><div class="alert alert-success" data-auto-dismiss><?= esc($success) ?></div><?php endif ?>
<?php if ($error): ?>
    <div class="alert alert-error">
        <strong><?= esc($error) ?></strong>
        <?php if ($errors !== []): ?><ul><?php foreach ($errors as $message): ?><li><?= esc($message) ?></li><?php endforeach ?></ul><?php endif ?>
    </div>
<?php endif ?>

<section class="event-toolbar" aria-label="Herramientas de empleados">
    <label class="search-box"><span>⌕</span><input type="search" placeholder="Buscar por nombre, correo o DNI..." data-employee-search></label>
    <label class="filter-box"><span>▽</span><select data-employee-filter><option value="">Todos los roles</option><option value="coordinador">Coordinadores</option><option value="empleado">Empleados</option><option value="acceso">Personal de acceso</option></select></label>
</section>

<section class="table-card">
    <div class="responsive-table">
        <table class="erp-table">
            <thead><tr><th>Empleado</th><th>Contacto</th><th>DNI</th><th>Rol</th><th>Acciones</th></tr></thead>
            <tbody>
            <?php foreach ($employees as $employee): ?>
                <?php $searchText = mb_strtolower(implode(' ', [$employee['nombre'], $employee['apellidos'], $employee['correo'], $employee['dni'] ?? ''])); ?>
                <tr data-employee-row data-search="<?= esc($searchText, 'attr') ?>" data-role="<?= esc($employee['rol'], 'attr') ?>">
                    <td><div class="employee-cell"><span class="employee-avatar"><?= esc(mb_strtoupper(mb_substr($employee['nombre'], 0, 1))) ?></span><div><strong><?= esc($employee['nombre'] . ' ' . $employee['apellidos']) ?></strong><small><?= esc($employee['correo']) ?></small></div></div></td>
                    <td><span class="cell-icon">☎</span><?= esc($employee['telefono'] ?: 'Sin teléfono') ?></td>
                    <td><?= esc($employee['dni'] ?: '—') ?></td>
                    <td><span class="role-badge role-<?= esc($employee['rol'], 'attr') ?>"><?= esc($roleLabels[$employee['rol']] ?? ucfirst($employee['rol'])) ?></span></td>
                    <td>
                        <div class="row-actions">
                            <button type="button" data-employee-edit="<?= (int) $employee['id'] ?>" aria-label="Editar <?= esc($employee['nombre'], 'attr') ?>">✎</button>
                            <form action="<?= esc(url_to('erp-employees-delete', $employee['id']), 'attr') ?>" method="post" data-employee-delete-form>
                                <?= csrf_field() ?><button class="danger" type="submit" aria-label="Eliminar <?= esc($employee['nombre'], 'attr') ?>">♲</button>
                            </form>
                        </div>
                    </td>
                </tr>
            <?php endforeach ?>
            </tbody>
        </table>
        <?php if ($employees === []): ?><p class="empty-state table-empty">Todavía no hay empleados. Crea el primero.</p><?php endif ?>
        <p class="empty-state table-empty" data-employee-empty hidden>No hay empleados que coincidan con la búsqueda.</p>
    </div>
    <footer class="table-footer"><span>Mostrando <strong data-employee-visible-count><?= count($employees) ?></strong> de <?= count($employees) ?> empleados</span></footer>
</section>

<script type="application/json" id="employees-data"><?= json_encode($employees, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE) ?></script>
<?php if ($old !== []): ?><span data-reopen-employee-form data-old-employee="<?= esc(json_encode($old), 'attr') ?>" hidden></span><?php endif ?>
<?= $this->endSection() ?>

<?= $this->section('modals') ?>
<dialog class="erp-modal form-modal" id="employee-form-modal">
    <form method="post" action="<?= esc(url_to('erp-employees-create'), 'attr') ?>" data-employee-form>
        <?= csrf_field() ?>
        <div class="modal-header"><h2 data-employee-form-title>Nuevo empleado</h2><button type="button" data-modal-close aria-label="Cerrar">×</button></div>
        <div class="event-form-grid">
            <label>Nombre <b>*</b><input name="nombre" maxlength="100" autocomplete="given-name" required></label>
            <label>Apellidos <b>*</b><input name="apellidos" maxlength="150" autocomplete="family-name" required></label>
            <label>Correo electrónico <b>*</b><input name="correo" type="email" maxlength="150" autocomplete="email" required></label>
            <label>Teléfono<input name="telefono" type="tel" maxlength="30" autocomplete="tel"></label>
            <label>DNI<input name="dni" maxlength="15"></label>
            <label>Rol <b>*</b><select name="rol" required><option value="empleado">Empleado</option><option value="acceso">Personal de acceso</option><option value="coordinador">Coordinador</option></select></label>
            <label>Contraseña <b data-password-required>*</b><input name="password" type="password" minlength="8" maxlength="255" autocomplete="new-password" aria-describedby="employee-password-help"><small id="employee-password-help" class="field-help" data-password-help>Mínimo 8 caracteres.</small></label>
            <label>Confirmar contraseña <b data-password-required>*</b><input name="password_confirmation" type="password" minlength="8" maxlength="255" autocomplete="new-password"></label>
        </div>
        <div class="modal-actions"><button class="secondary-button" type="button" data-modal-close>Cancelar</button><button class="primary-button" type="submit">Guardar empleado</button></div>
    </form>
</dialog>
<?= $this->endSection() ?>
