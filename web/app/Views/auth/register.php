<?= $this->extend('layouts/auth') ?>
<?= $this->section('title') ?>Crear una cuenta<?= $this->endSection() ?>
<?= $this->section('bodyClass') ?>register-page<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="register-shell">
    <section class="register-story" aria-labelledby="register-story-title">
        <p class="auth-kicker">Empieza tu próxima experiencia</p>
        <h1 id="register-story-title">Crea tu <span>cuenta</span></h1>
        <p class="register-lead">Regístrate para guardar tus eventos favoritos, comprar entradas más rápido y recibir alertas exclusivas.</p>
        <div class="register-art" aria-hidden="true">
            <img src="<?= esc(asset_url('assets/images/festival.jpg'), 'attr') ?>" alt="">
            <span class="material-symbols-rounded ticket-one">confirmation_number</span>
            <span class="material-symbols-rounded ticket-two">confirmation_number</span>
        </div>
        <ul class="benefit-list">
            <li><span class="material-symbols-rounded">bolt</span><div><strong>Compra más rápido</strong><small>Adquiere tus entradas en pocos clics.</small></div></li>
            <li><span class="material-symbols-rounded">favorite</span><div><strong>Guarda favoritos</strong><small>Marca tus eventos preferidos y encuéntralos fácilmente.</small></div></li>
            <li><span class="material-symbols-rounded">notifications</span><div><strong>Recibe alertas</strong><small>Entérate primero de nuevos eventos y promociones.</small></div></li>
            <li><span class="material-symbols-rounded">confirmation_number</span><div><strong>Accede a tus entradas</strong><small>Consulta y gestiona todas tus entradas desde tu cuenta.</small></div></li>
        </ul>
    </section>

    <section class="auth-card register-card" aria-labelledby="register-title">
        <h2 id="register-title"><span class="material-symbols-rounded" aria-hidden="true">confirmation_number</span>Regístrate gratis</h2>
        <form class="auth-form" data-auth-form="register">
            <label class="auth-field"><span class="material-symbols-rounded">person</span><span class="sr-only">Nombre completo</span><input name="name" type="text" autocomplete="name" placeholder="Nombre completo" required></label>
            <label class="auth-field"><span class="material-symbols-rounded">mail</span><span class="sr-only">Correo electrónico</span><input name="email" type="email" autocomplete="email" placeholder="Correo electrónico" required></label>
            <label class="auth-field"><span class="material-symbols-rounded">lock</span><span class="sr-only">Contraseña</span><input name="password" type="password" autocomplete="new-password" placeholder="Contraseña" minlength="8" required><button type="button" class="password-toggle" aria-label="Mostrar contraseña"><span class="material-symbols-rounded">visibility_off</span></button></label>
            <label class="auth-field"><span class="material-symbols-rounded">lock</span><span class="sr-only">Confirmar contraseña</span><input name="password_confirmation" type="password" autocomplete="new-password" placeholder="Confirmar contraseña" minlength="8" required><button type="button" class="password-toggle" aria-label="Mostrar contraseña"><span class="material-symbols-rounded">visibility_off</span></button></label>
            <label class="check-row"><input name="terms" type="checkbox" required><span>Acepto los <a href="#">términos y condiciones</a>.</span></label>
            <label class="check-row"><input name="news" type="checkbox" checked><span>Quiero recibir novedades y promociones.</span></label>
            <p class="form-message" role="status" aria-live="polite"></p>
            <button class="submit-button" type="submit">Crear cuenta</button>
        </form>
        <div class="auth-divider"><span>o</span></div>
        <button class="google-button" type="button"><?= view('components/google_logo') ?>Continuar con Google</button>
        <p class="auth-switch">¿Ya tienes cuenta? <a href="<?= esc(url_to('auth.login'), 'attr') ?>">Inicia sesión</a></p>
    </section>
</div>
<?= $this->endSection() ?>
