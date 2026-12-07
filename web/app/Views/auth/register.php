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
            <img src="<?= esc(asset_url('assets/images/register-art.png'), 'attr') ?>" alt="">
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
        <?php if ($googleRedirect ?? false): ?><p class="form-message is-visible is-success" role="status">No existe una cuenta con ese correo de Google. Regístrate para continuar.</p><?php endif; ?>
        <form class="auth-form" action="<?= esc(url_to('auth.register'), 'attr') ?>" method="post" data-auth-form="register">
            <?= csrf_field() ?>
            <label class="auth-field"><span class="material-symbols-rounded">person</span><span class="sr-only">Nombre</span><input name="first_name" type="text" value="<?= esc(old('first_name'), 'attr') ?>" autocomplete="given-name" placeholder="Nombre" required></label>
            <label class="auth-field"><span class="material-symbols-rounded">person</span><span class="sr-only">Apellidos</span><input name="last_name" type="text" value="<?= esc(old('last_name'), 'attr') ?>" autocomplete="family-name" placeholder="Apellidos" required></label>
            <label class="auth-field"><span class="material-symbols-rounded">mail</span><span class="sr-only">Correo electrónico</span><input name="email" type="email" value="<?= esc(old('email'), 'attr') ?>" autocomplete="email" placeholder="Correo electrónico" required></label>
            <label class="auth-field"><span class="material-symbols-rounded">lock</span><span class="sr-only">Contraseña</span><input name="password" type="password" autocomplete="new-password" placeholder="Contraseña" minlength="8" required><button type="button" class="password-toggle" aria-label="Mostrar contraseña"><span class="material-symbols-rounded">visibility_off</span></button></label>
            <label class="auth-field"><span class="material-symbols-rounded">lock</span><span class="sr-only">Confirmar contraseña</span><input name="password_confirmation" type="password" autocomplete="new-password" placeholder="Confirmar contraseña" minlength="8" required><button type="button" class="password-toggle" aria-label="Mostrar contraseña"><span class="material-symbols-rounded">visibility_off</span></button></label>
            <label class="check-row"><input name="terms" type="checkbox" required><span>Acepto los <a href="#">términos y condiciones</a>.</span></label>
            <label class="check-row"><input name="news" type="checkbox" checked><span>Quiero recibir novedades y promociones.</span></label>
            <?php $message = $registerError ?? ($validation?->getError('first_name') ?: $validation?->getError('last_name') ?: $validation?->getError('email') ?: $validation?->getError('password_confirmation') ?: $validation?->getError('password') ?: $validation?->getError('terms')); ?>
            <p class="form-message <?= $message ? 'is-visible' : '' ?>" role="alert" aria-live="polite"><?= esc($message ?? '') ?></p>
            <button class="submit-button" type="submit">Crear cuenta</button>
        </form>
        <div class="auth-divider"><span>o</span></div>
        <button class="google-custom-button" type="button" data-google-mode="register" data-google-endpoint="<?= esc(url_to('auth.google'), 'attr') ?>" data-google-client-id="<?= esc((string) env('google.clientId', ''), 'attr') ?>"><?= view('components/google_logo') ?><span>Registrarse con Google</span></button>
        <p class="form-message google-message" role="alert" aria-live="polite"></p>
        <p class="auth-switch">¿Ya tienes cuenta? <a href="<?= esc(url_to('auth.login'), 'attr') ?>">Inicia sesión</a></p>
    </section>
</div>
<?= $this->endSection() ?>
