<?= $this->extend('layouts/erp_auth') ?>

<?= $this->section('title') ?>Iniciar sesión<?= $this->endSection() ?>

<?= $this->section('content') ?>
<section class="login-card" aria-labelledby="login-title">
    <div class="brand-lockup">
        <svg class="brand-mark" viewBox="0 0 64 64" role="img" aria-label="TicketX">
            <path d="M18 18.5 42.8 8l4 9.5a7 7 0 0 0 5.4 12.8l4 9.5L31.4 50.3l-4-9.5A7 7 0 0 0 22 28l-4-9.5Z"/>
            <path d="m25.5 21.5 14.8-6.3 2.3 5.4-14.8 6.3-2.3-5.4Zm5.2 12.2 14.8-6.3 2.3 5.4L38 39.1l-7.3-5.4Z"/>
        </svg>
        <h1 id="login-title"><span>TicketX</span> <strong>ERP</strong></h1>
    </div>

    <p class="login-intro">Accede al panel de gestión</p>

    <?php if ($loginError !== null): ?>
        <div class="form-notice" role="alert"><?= esc($loginError) ?></div>
    <?php endif ?>

    <form class="login-form" action="<?= esc(url_to('erp-login'), 'attr') ?>" method="post" novalidate>
        <?= csrf_field() ?>

        <div class="field-group">
            <label for="email">Correo electrónico</label>
            <div class="input-shell <?= $validation?->hasError('email') ? 'has-error' : '' ?>">
                <svg aria-hidden="true" viewBox="0 0 24 24"><path d="M3.75 6.75h16.5v10.5H3.75V6.75Zm.75.75 7.5 5.25 7.5-5.25"/></svg>
                <input
                    id="email"
                    name="email"
                    type="email"
                    value="<?= esc(old('email'), 'attr') ?>"
                    placeholder="Ingresa tu correo"
                    autocomplete="email"
                    aria-describedby="email-error"
                    <?= $validation?->hasError('email') ? 'aria-invalid="true"' : '' ?>
                    required
                >
            </div>
            <p class="field-error" id="email-error"><?= esc($validation?->getError('email') ?? '') ?></p>
        </div>

        <div class="field-group">
            <label for="password">Contraseña</label>
            <div class="input-shell <?= $validation?->hasError('password') ? 'has-error' : '' ?>">
                <svg aria-hidden="true" viewBox="0 0 24 24"><path d="M7.25 10.25h9.5v8h-9.5v-8Zm2-1V7a2.75 2.75 0 0 1 5.5 0v2.25"/></svg>
                <input
                    id="password"
                    name="password"
                    type="password"
                    placeholder="Ingresa tu contraseña"
                    autocomplete="current-password"
                    aria-describedby="password-error"
                    <?= $validation?->hasError('password') ? 'aria-invalid="true"' : '' ?>
                    required
                >
                <button class="password-toggle" type="button" aria-label="Mostrar contraseña" aria-pressed="false">
                    <svg class="eye-open" aria-hidden="true" viewBox="0 0 24 24"><path d="M2.75 12s3.25-5 9.25-5 9.25 5 9.25 5-3.25 5-9.25 5-9.25-5-9.25-5Z"/><circle cx="12" cy="12" r="2.4"/></svg>
                    <svg class="eye-closed" aria-hidden="true" viewBox="0 0 24 24"><path d="m4 4 16 16M9.9 7.25A10.3 10.3 0 0 1 12 7c6 0 9.25 5 9.25 5a13.4 13.4 0 0 1-2.2 2.6M14.1 16.75A10.3 10.3 0 0 1 12 17c-6 0-9.25-5-9.25-5a13.4 13.4 0 0 1 2.2-2.6"/></svg>
                </button>
            </div>
            <p class="field-error" id="password-error"><?= esc($validation?->getError('password') ?? '') ?></p>
        </div>

        <button class="login-button" type="submit">Iniciar sesión</button>
    </form>
</section>
<?= $this->endSection() ?>
