<?= $this->extend('layouts/eventik') ?>
<?= $this->section('title') ?>Configuracion<?= $this->endSection() ?>
<?= $this->section('styles') ?><link rel="stylesheet" href="<?= esc(asset_url('assets/css/profile.css'), 'attr') ?>"><?= $this->endSection() ?>
<?= $this->section('content') ?>
<div class="profile-page"><div class="profile-shell container">
    <aside class="profile-sidebar" aria-label="Menu de cuenta"><nav>
        <a class="profile-side-link" href="<?= esc(url_to('profile'), 'attr') ?>"><span class="material-symbols-rounded" aria-hidden="true">person</span>Mi perfil</a>
        <a class="profile-side-link" href="<?= esc(url_to('profile.tickets'), 'attr') ?>"><span class="material-symbols-rounded" aria-hidden="true">confirmation_number</span>Mis entradas</a>
        <a class="profile-side-link is-active" href="<?= esc(url_to('profile.settings'), 'attr') ?>" aria-current="page"><span class="material-symbols-rounded" aria-hidden="true">settings</span>Configuracion</a>
        <form action="<?= esc(url_to('auth.logout'), 'attr') ?>" method="post"><?= csrf_field() ?><button class="profile-side-link" type="submit"><span class="material-symbols-rounded" aria-hidden="true">logout</span>Cerrar sesion</button></form>
    </nav></aside>
    <main class="profile-main" aria-labelledby="settings-title">
        <header class="profile-heading"><h1 id="settings-title">Configuracion</h1><p>Gestiona la seguridad de tu cuenta.</p></header>
        <section class="profile-card" aria-labelledby="password-title">
            <div class="profile-summary"><div><h2 id="password-title">Cambiar contrasena</h2><p>Usa una contrasena de al menos 8 caracteres.</p></div></div>
            <div class="profile-divider"></div>
            <form class="profile-form" action="<?= esc(url_to('profile.password'), 'attr') ?>" method="post">
                <?= csrf_field() ?>
                <label class="profile-field"><span>Contrasena actual <b>*</b></span><input name="current_password" type="password" autocomplete="current-password" required></label>
                <label class="profile-field"><span>Nueva contrasena <b>*</b></span><input name="new_password" type="password" autocomplete="new-password" minlength="8" required></label>
                <label class="profile-field"><span>Confirmar contrasena <b>*</b></span><input name="password_confirmation" type="password" autocomplete="new-password" minlength="8" required></label>
                <?php if ($passwordSuccess): ?><p class="profile-status is-success" role="status"><?= esc($passwordSuccess) ?></p><?php endif ?>
                <?php if ($passwordErrors): ?><p class="profile-status is-error" role="alert"><?= esc(reset($passwordErrors)) ?></p><?php endif ?>
                <button class="button button-primary profile-submit" type="submit">Cambiar contrasena</button>
            </form>
        </section>
        <section class="profile-card danger-zone" aria-labelledby="delete-account-title">
            <div><h2 id="delete-account-title">Eliminar cuenta</h2><p>Esta accion eliminara permanentemente tu cuenta y tus entradas.</p></div>
            <button class="button danger-button" type="button" data-delete-account-open>Eliminar cuenta</button>
        </section>
    </main>
</div></div>
<dialog class="delete-account-modal" data-delete-account-modal aria-labelledby="delete-account-modal-title">
    <div class="delete-account-modal-inner"><div class="delete-warning-icon" aria-hidden="true"><span class="material-symbols-rounded">warning</span></div><h2 id="delete-account-modal-title">Eliminar cuenta permanentemente</h2><p>Ten mucho cuidado: esta accion eliminara tu cuenta, tus entradas y todos tus datos de forma permanente. No se puede deshacer.</p><div class="delete-account-actions"><button class="button button-outline" type="button" data-delete-account-cancel>Cancelar</button><form action="<?= esc(url_to('profile.delete'), 'attr') ?>" method="post"><?= csrf_field() ?><button class="button danger-button" type="submit">Eliminar cuenta</button></form></div></div>
</dialog>
<?= $this->endSection() ?>
<?= $this->section('scripts') ?><script src="<?= esc(asset_url('assets/js/profile-settings.js'), 'attr') ?>" defer></script><?= $this->endSection() ?>
