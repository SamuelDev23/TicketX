<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#7000ed">
    <meta name="description" content="Encuentra tu próximo gran plan en Eventik. Explora conciertos, festivales, teatro, deportes y comedia en tus ciudades favoritas.">
    <title><?= esc($this->renderSection('title')) ?> | Eventik</title>
    <link rel="icon" type="image/svg+xml" href="<?= esc(asset_url('assets/eventik.svg'), 'attr') ?>">
    <link rel="preload" href="<?= esc(asset_url('assets/images/hero-concert.jpg'), 'attr') ?>" as="image">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@20..48,400,0,0">
    <link rel="stylesheet" href="<?= esc(asset_url('assets/css/home.css'), 'attr') ?>">
    <?= $this->renderSection('styles') ?>
    <script src="<?= esc(base_url('assets/js/home.js'), 'attr') ?>" defer></script>


</head>

<body class="<?= session()->get('user_logged_in') ? 'is-authenticated' : 'is-guest' ?>">
    <a class="skip-link" href="#contenido">Saltar al contenido</a>
    <?= $this->include('components/site_header') ?>
    <main id="contenido"><?= $this->renderSection('content') ?></main>
    <footer class="site-footer">
        <div class="container footer-inner">
            <a class="brand footer-brand" href="<?= esc(url_to('home'), 'attr') ?>"><span class="material-symbols-rounded brand-icon" aria-hidden="true">confirmation_number</span><span>Eventik</span></a>
            <p class="footer-tagline">Tus eventos favoritos,<br>siempre a un ticket de distancia.</p>
            <nav class="footer-nav" aria-label="Navegación del pie de página"><a href="<?= esc(url_to('home'), 'attr') ?>">Inicio</a><a href="<?= esc(url_to('events.index'), 'attr') ?>">Eventos</a><a href="<?= esc(url_to('home'), 'attr') ?>#categorias">Categorías</a><button type="button" data-info="tickets">Mis entradas</button><a href="<?= esc(url_to('contact'), 'attr') ?>">Contacto</a></nav>
            <div class="social-links" aria-label="Redes sociales">
                <?php foreach (['instagram' => 'Instagram', 'facebook' => 'Facebook', 'youtube' => 'YouTube', 'tiktok' => 'TikTok'] as $icon => $label): ?>
                    <button class="icon-button" type="button" data-info="social" aria-label="<?= esc($label, 'attr') ?>">
                        <?php if ($icon === 'facebook'): ?>
                            <span class="material-symbols-rounded" aria-hidden="true">thumb_up</span>
                        <?php else: ?>
                            <img class="social-icon" src="<?= esc(asset_url('assets/images/social/' . $icon . '.svg'), 'attr') ?>" alt="">
                        <?php endif ?>
                    </button>
                <?php endforeach ?>
            </div>
        </div>
    </footer>
    <dialog class="event-dialog" id="event-dialog" aria-labelledby="event-dialog-title">
        <button class="dialog-close icon-button" type="button" data-close aria-label="Cerrar ficha del evento"><span class="material-symbols-rounded" aria-hidden="true">close</span></button>
        <img class="dialog-image" id="event-dialog-image" src="<?= esc(asset_url('assets/images/festival.jpg'), 'attr') ?>" alt="">
        <div class="dialog-content"><span class="eyebrow" id="event-dialog-category"></span>
            <h2 id="event-dialog-title"></h2>
            <div class="dialog-meta"><span><span class="material-symbols-rounded" aria-hidden="true">calendar_month</span><span id="event-dialog-date"></span></span><span><span class="material-symbols-rounded" aria-hidden="true">location_on</span><span id="event-dialog-city"></span></span></div>
            <p id="event-dialog-description"></p>
            <div class="dialog-price"><span>Desde <strong id="event-dialog-price"></strong></span><span class="demo-badge">Evento de muestra</span></div>
            <p class="demo-note">Estás explorando el catálogo de demostración. La disponibilidad, los horarios y la venta de entradas se habilitarán al conectar la plataforma.</p>
        </div>
    </dialog>
    <dialog class="info-dialog" id="info-dialog" aria-labelledby="info-dialog-title">
        <button class="dialog-close icon-button" type="button" data-close aria-label="Cerrar ventana"><span class="material-symbols-rounded" aria-hidden="true">close</span></button>
        <span class="info-dialog-icon"><span class="material-symbols-rounded" aria-hidden="true">confirmation_number</span></span><span class="eyebrow">Estamos preparando algo especial</span>
        <h2 id="info-dialog-title"></h2>
        <p id="info-dialog-description"></p><button class="button button-primary" type="button" data-close>Seguir explorando <span class="material-symbols-rounded" aria-hidden="true">arrow_forward</span></button>
    </dialog>
    <?= $this->renderSection('scripts') ?>
</body>

</html>
