<?= $this->extend('layouts/eventik') ?>

<?= $this->section('title') ?>Mi perfil<?= $this->endSection() ?>

<?= $this->section('styles') ?>
<link rel="stylesheet" href="<?= esc(asset_url('assets/css/profile.css'), 'attr') ?>">
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="profile-page">
    <div class="profile-shell container">
        <aside class="profile-sidebar" aria-label="Menú de cuenta">
            <nav>
                <a class="profile-side-link is-active" href="<?= esc(url_to('profile'), 'attr') ?>" aria-current="page"><span class="material-symbols-rounded" aria-hidden="true">person</span>Mi perfil</a>
                <button class="profile-side-link" type="button" data-profile-notice="Tus entradas estarán disponibles aquí cuando conectemos tu cuenta."><span class="material-symbols-rounded" aria-hidden="true">confirmation_number</span>Mis entradas</button>
                <button class="profile-side-link" type="button" data-profile-notice="La configuración de la cuenta se habilitará próximamente."><span class="material-symbols-rounded" aria-hidden="true">settings</span>Configuración</button>
                <form action="<?= esc(url_to('auth.logout'), 'attr') ?>" method="post">
                    <?= csrf_field() ?>
                    <button class="profile-side-link" type="submit"><span class="material-symbols-rounded" aria-hidden="true">logout</span>Cerrar sesión</button>
                </form>
            </nav>
        </aside>

        <main class="profile-main" aria-labelledby="profile-title">
            <header class="profile-heading">
                <h1 id="profile-title">Mi perfil</h1>
                <p>Gestiona tu información personal y tu cuenta.</p>
            </header>

            <section class="profile-card" aria-labelledby="personal-info-title">
                <div class="profile-summary">
                    <div class="profile-avatar-wrap">
                        <?php $initials = mb_strtoupper(mb_substr($user['nombre'], 0, 1) . mb_substr($user['apellidos'], 0, 1)); ?>
                        <div class="profile-avatar" aria-label="Avatar de <?= esc(trim($user['nombre'] . ' ' . $user['apellidos']), 'attr') ?>"><span class="profile-avatar-initials" aria-hidden="true"><?= esc($initials) ?></span></div>
                    </div>
                    <div><h2><?= esc(trim($user['nombre'] . ' ' . $user['apellidos'])) ?></h2><p><?= esc($user['correo']) ?></p></div>
                </div>

                <div class="profile-divider"></div>
                <h2 class="profile-section-title" id="personal-info-title">Información personal</h2>
                <form id="profile-form" class="profile-form" action="<?= esc(url_to('profile.update'), 'attr') ?>" method="post">
                    <?= csrf_field() ?>
                    <label class="profile-field"><span>Nombre <b>*</b></span><input name="first_name" type="text" value="<?= esc(old('first_name', $user['nombre']), 'attr') ?>" autocomplete="given-name" required maxlength="100"></label>
                    <label class="profile-field"><span>Apellidos <b>*</b></span><input name="last_name" type="text" value="<?= esc(old('last_name', $user['apellidos']), 'attr') ?>" autocomplete="family-name" required maxlength="150"></label>
                    <label class="profile-field"><span>Correo electrónico</span><span class="profile-input-icon"><span class="material-symbols-rounded" aria-hidden="true">mail</span><input name="email" type="email" value="<?= esc($user['correo'], 'attr') ?>" readonly></span></label>
                    <label class="profile-field"><span>Teléfono</span><span class="profile-input-icon"><span class="material-symbols-rounded" aria-hidden="true">call</span><input name="phone" type="tel" value="<?= esc(old('phone', $user['telefono'] ?? ''), 'attr') ?>" autocomplete="tel" maxlength="30" placeholder="Añade tu teléfono"></span></label>
                    <?php if ($profileSuccess): ?><p class="profile-status is-success" id="profile-status" role="status"><?= esc($profileSuccess) ?></p><?php endif ?>
                    <?php if ($profileErrors): ?><p class="profile-status is-error" id="profile-status" role="alert"><?= esc(reset($profileErrors)) ?></p><?php endif ?>
                    <?php if (! $profileSuccess && ! $profileErrors): ?><p class="profile-status" id="profile-status" role="status" aria-live="polite"></p><?php endif ?>
                    <button class="button button-primary profile-submit" type="submit">Guardar cambios</button>
                </form>
            </section>
        </main>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="<?= esc(asset_url('assets/js/profile.js'), 'attr') ?>" defer></script>
<?= $this->endSection() ?>
