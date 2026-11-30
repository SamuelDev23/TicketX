<?= $this->extend('layouts/eventik') ?>

<?= $this->section('title') ?>Contacto<?= $this->endSection() ?>

<?= $this->section('styles') ?>
<link rel="stylesheet" href="<?= esc(asset_url('assets/css/contact.css'), 'attr') ?>">
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="contact-page">
    <section class="contact-hero container" aria-labelledby="contact-title">
        <div class="contact-hero-copy">
            <p class="contact-eyebrow">Estamos aquí para ayudarte</p>
            <h1 id="contact-title">Contáctanos</h1>
            <p>¿Tienes alguna duda, sugerencia o necesitas<br class="contact-desktop-break"> ayuda con tu compra? Estamos aquí para ayudarte.</p>
        </div>
        <div class="contact-hero-art" aria-hidden="true">
            <img class="contact-hero-image" src="<?= esc(asset_url('assets/images/contact-hero-ticket.png'), 'attr') ?>" alt="">
        </div>
    </section>

    <div class="contact-layout container">
        <section class="contact-card contact-form-card" aria-labelledby="contact-form-title">
            <?php if ($contactSuccess ?? false): ?>
                <div class="contact-success" role="status">
                    <span class="contact-success-icon"><span class="material-symbols-rounded" aria-hidden="true">check</span></span>
                    <h2 id="contact-form-title">Gracias por contactarte con nosotros</h2>
                    <p>En un momento nos comunicaremos contigo a través de tu correo. Si no has recibido el mensaje, verifica en la bandeja de entrada.</p>
                </div>
            <?php else: ?>
            <h2 id="contact-form-title">Envíanos un mensaje</h2>
            <?php if ($contactError ?? false): ?><p class="contact-form-status is-error" role="alert"><?= esc($contactError) ?></p><?php endif ?>
            <form id="contact-form" action="<?= esc(url_to('contact.submit'), 'attr') ?>" method="post" novalidate>
                <?= csrf_field() ?>
                <div class="contact-field-grid">
                    <label class="contact-field">
                        <span>Nombre completo</span>
                        <span class="contact-input-wrap"><span class="material-symbols-rounded" aria-hidden="true">person</span><input type="text" name="name" placeholder="Tu nombre" autocomplete="name" required></span>
                    </label>
                    <label class="contact-field">
                        <span>Correo electrónico</span>
                        <span class="contact-input-wrap"><span class="material-symbols-rounded" aria-hidden="true">mail</span><input type="email" name="email" placeholder="tucorreo@ejemplo.com" autocomplete="email" required></span>
                    </label>
                </div>
                <label class="contact-field">
                    <span>Asunto</span>
                    <span class="contact-input-wrap"><span class="material-symbols-rounded" aria-hidden="true">help</span><select name="subject" required><option value="" selected disabled>Selecciona un tema</option><option>Consulta sobre entradas</option><option>Problema con una compra</option><option>Organizar un evento</option><option>Otra consulta</option></select><span class="material-symbols-rounded select-chevron" aria-hidden="true">expand_more</span></span>
                </label>
                <label class="contact-field contact-message-field">
                    <span>Mensaje</span>
                    <span class="contact-textarea-wrap"><span class="material-symbols-rounded" aria-hidden="true">edit</span><textarea id="contact-message" name="message" maxlength="500" placeholder="Escribe tu mensaje aquí..." required></textarea><span class="contact-counter" id="contact-counter">0 / 500</span></span>
                </label>
                <p class="contact-form-status" id="contact-form-status" role="status" aria-live="polite"></p>
                <button class="button button-primary contact-submit" type="submit"><span class="material-symbols-rounded" aria-hidden="true">send</span>Enviar mensaje</button>
            </form>
            <?php endif ?>
        </section>

        <aside class="contact-sidebar">
            <section class="contact-card contact-methods" aria-labelledby="contact-methods-title">
                <h2 id="contact-methods-title">Otras formas de contacto</h2>
                <a class="contact-method" href="mailto:soporte@eventik.com">
                    <span class="contact-method-icon"><span class="material-symbols-rounded" aria-hidden="true">mail</span></span>
                    <span><strong>Correo de soporte</strong><span>soporte@eventik.com</span></span>
                </a>
                <a class="contact-method" href="tel:+34900123456">
                    <span class="contact-method-icon"><span class="material-symbols-rounded" aria-hidden="true">call</span></span>
                    <span><strong>Teléfono</strong><span>+34 900 123 456</span><small>Lun – Vie, 9:00 – 18:00</small></span>
                </a>
            </section>
        </aside>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="<?= esc(asset_url('assets/js/contact.js'), 'attr') ?>" defer></script>
<?= $this->endSection() ?>
