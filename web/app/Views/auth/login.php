<?= $this->extend('layouts/auth') ?>
<?= $this->section('title') ?>Iniciar sesión<?= $this->endSection() ?>
<?= $this->section('bodyClass') ?>login-page<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="login-shell">
    <section class="login-visual" aria-label="Descubre Eventik">
        <div class="login-visual-copy">
            <span class="material-symbols-rounded login-ticket">confirmation_number</span>
            <h1>Eventik</h1>
            <p>Descubre, compra y vive<br>los mejores eventos</p>
            <ul>
                <li><span class="material-symbols-rounded">verified</span><div><strong>Compra segura</strong><small>Tus entradas 100% garantizadas</small></div></li>
                <li><span class="material-symbols-rounded">calendar_month</span><div><strong>Gran variedad</strong><small>Conciertos, teatro, festivales y más</small></div></li>
                <li><span class="material-symbols-rounded">bolt</span><div><strong>Acceso rápido</strong><small>Recibe tus entradas al instante</small></div></li>
            </ul>
        </div>
    </section>
    <section class="login-panel" aria-labelledby="login-title">
        <div class="login-form-wrap">
            <span class="material-symbols-rounded login-form-ticket" aria-hidden="true">confirmation_number</span>
            <h2 id="login-title">Iniciar sesión</h2>
            <p>Accede a tu cuenta y gestiona tus entradas</p>
            <form class="auth-form" action="<?= esc(url_to('auth.login'), 'attr') ?>" method="post" data-auth-form="login">
                <?= csrf_field() ?>
                <label class="auth-field"><span class="material-symbols-rounded">mail</span><span class="sr-only">Correo electrónico</span><input name="email" type="email" value="<?= esc(old('email'), 'attr') ?>" autocomplete="email" placeholder="Correo electrónico" required></label>
                <label class="auth-field"><span class="material-symbols-rounded">lock</span><span class="sr-only">Contraseña</span><input name="password" type="password" autocomplete="current-password" placeholder="Contraseña" required><button type="button" class="password-toggle" aria-label="Mostrar contraseña"><span class="material-symbols-rounded">visibility_off</span></button></label>
                <div class="login-options"><label class="check-row"><input name="remember" type="checkbox"><span>Recordarme</span></label><a href="#">¿Olvidaste tu contraseña?</a></div>
                <?php $message = $loginError ?: ($validation?->getError('email') ?: $validation?->getError('password')); ?>
                <p class="form-message <?= $message ? 'is-visible' : '' ?>" role="alert" aria-live="polite"><?= esc($message ?? '') ?></p>
                <button class="submit-button" type="submit">Entrar</button>
            </form>
            <div class="auth-divider"><span>o</span></div>
            <button class="google-custom-button" type="button" data-google-mode="login" data-google-endpoint="<?= esc(url_to('auth.google'), 'attr') ?>" data-google-client-id="<?= esc((string) env('google.clientId', ''), 'attr') ?>"><?= view('components/google_logo') ?><span>Continuar con Google</span></button>
            <p class="form-message google-message" role="alert" aria-live="polite"></p>
            <p class="auth-switch">¿No tienes cuenta? <a href="<?= esc(url_to('auth.register'), 'attr') ?>">Regístrate</a></p>
        </div>
    </section>
</div>
<?= $this->endSection() ?>
