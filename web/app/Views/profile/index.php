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
                <button class="profile-side-link" type="button" data-profile-notice="La sesión se cerrará cuando conectemos la autenticación."><span class="material-symbols-rounded" aria-hidden="true">logout</span>Cerrar sesión</button>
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
                        <div class="profile-avatar" aria-label="Avatar de Carlos Méndez"><span class="material-symbols-rounded" aria-hidden="true">person</span></div>
                        <label class="profile-avatar-edit" for="profile-avatar-input" title="Cambiar foto"><span class="material-symbols-rounded" aria-hidden="true">photo_camera</span><span class="sr-only">Cambiar foto de perfil</span></label>
                        <input id="profile-avatar-input" type="file" accept="image/*" hidden>
                    </div>
                    <div><h2>Carlos Méndez</h2><p>carlos.mendez@ejemplo.com</p></div>
                </div>

                <div class="profile-divider"></div>
                <h2 class="profile-section-title" id="personal-info-title">Información personal</h2>
                <form id="profile-form" class="profile-form">
                    <label class="profile-field"><span>Nombre <b>*</b></span><input name="first_name" type="text" value="Carlos" required></label>
                    <label class="profile-field"><span>Apellidos <b>*</b></span><input name="last_name" type="text" value="Méndez" required></label>
                    <label class="profile-field"><span>Correo electrónico <b>*</b></span><span class="profile-input-icon"><span class="material-symbols-rounded" aria-hidden="true">mail</span><input name="email" type="email" value="carlos.mendez@ejemplo.com" required readonly></span></label>
                    <label class="profile-field"><span>Teléfono</span><span class="profile-input-icon"><span class="material-symbols-rounded" aria-hidden="true">call</span><input name="phone" type="tel" value="+34 612 345 678"></span></label>
                    <p class="profile-status" id="profile-status" role="status" aria-live="polite"></p>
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
