<?= $this->extend('layouts/ticketx') ?>
<?= $this->section('title') ?>Empleados<?= $this->endSection() ?>
<?= $this->section('content') ?>
<section class="page-heading"><div><h1>Empleados</h1><p>Personal con acceso operativo al sistema</p></div></section>
<section class="employee-grid">
    <?php foreach ($employees as $employee): ?><article class="employee-card"><span class="employee-avatar"><?= esc(mb_strtoupper(mb_substr($employee['nombre'], 0, 1))) ?></span><div><h2><?= esc($employee['nombre'] . ' ' . $employee['apellidos']) ?></h2><p><?= esc($employee['correo']) ?></p><span class="role-badge"><?= $employee['rol'] === 'coordinador' ? 'Administrador' : 'Personal de acceso' ?></span></div></article><?php endforeach ?>
    <?php if ($employees === []): ?><p class="empty-state">Todavía no hay empleados.</p><?php endif ?>
</section>
<?= $this->endSection() ?>
