<?= $this->extend('layouts/erp_auth') ?>

<?= $this->section('title') ?>Acceso denegado<?= $this->endSection() ?>

<?= $this->section('content') ?>
<section class="login-card permission-card" aria-labelledby="permission-title">
    <div class="permission-icon" aria-hidden="true">!</div>
    <h1 id="permission-title">No tienes permisos</h1>
    <p>Esta zona está reservada para administradores del ERP.</p>

    <?php if ($isLoggedIn): ?>
        <form action="<?= esc(url_to('erp-logout'), 'attr') ?>" method="post">
            <?= csrf_field() ?>
            <button class="login-button" type="submit">Cerrar sesión</button>
        </form>
    <?php else: ?>
        <a class="login-button permission-link" href="<?= esc(url_to('erp'), 'attr') ?>">Volver al acceso</a>
    <?php endif ?>
</section>
<?= $this->endSection() ?>
