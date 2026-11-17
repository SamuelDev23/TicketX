<?= $this->extend('layouts/eventik') ?>
<?= $this->section('title') ?>Descubre los mejores eventos<?= $this->endSection() ?>

<?= $this->section('content') ?>
<section class="hero" aria-labelledby="hero-title">
    <div class="container hero-inner">
        <span class="hero-eyebrow"><span></span> La próxima gran historia empieza aquí</span>
        <h1 id="hero-title">Descubre los mejores eventos</h1>
        <p>Compra entradas de forma fácil y segura</p>
        <form class="hero-search" id="event-search" role="search" action="<?= esc(url_to('home'), 'attr') ?>#eventos" method="get">
            <label class="search-field"><span class="material-symbols-rounded" aria-hidden="true">search</span><span class="sr-only">Buscar eventos, artistas o ciudades</span><input name="q" id="search-input" type="search" placeholder="Buscar eventos, artistas o ciudades" autocomplete="off" maxlength="100"></label>
            <button class="button button-primary" type="submit">Explorar eventos <span class="material-symbols-rounded" aria-hidden="true">arrow_forward</span></button>
        </form>
    </div>
</section>

<section class="category-strip" id="categorias" aria-labelledby="categories-title">
    <div class="container categories-inner"><h2 id="categories-title">Explora por<br>categorías</h2><div class="category-list">
        <?php foreach ($categories as $key => $category): ?>
            <button class="category-button" type="button" data-category="<?= esc($key, 'attr') ?>" aria-pressed="false"><span class="material-symbols-rounded category-icon" aria-hidden="true"><?= esc($category['icon']) ?></span><span><?= esc($category['label']) ?></span></button>
        <?php endforeach ?>
    </div></div>
</section>

<div class="container events-container" id="eventos">
    <div class="filter-status" id="filter-status" hidden><p role="status" aria-live="polite" id="results-message"></p><button class="clear-filter" id="clear-filter" type="button">Limpiar filtros <span class="material-symbols-rounded" aria-hidden="true">close</span></button></div>
    <section class="events-section" id="featured-section" aria-labelledby="featured-title">
        <div class="section-heading"><h2 id="featured-title">Eventos destacados</h2><a class="text-link" href="#proximos" data-show-all>Ver todos <span class="material-symbols-rounded" aria-hidden="true">arrow_forward</span></a></div>
        <div class="featured-grid">
            <?php foreach ($events as $event): ?><?php if ($event['featured']): ?><?= view('components/event_card', ['event' => $event, 'compact' => false]) ?><?php endif ?><?php endforeach ?>
        </div>
    </section>
    <section class="events-section upcoming-section" id="proximos" aria-labelledby="upcoming-title">
        <div class="section-heading"><h2 id="upcoming-title">Próximos eventos</h2><button class="text-link" type="button" id="show-all-upcoming" data-show-all>Ver todos <span class="material-symbols-rounded" aria-hidden="true">arrow_forward</span></button></div>
        <div class="upcoming-grid">
            <?php $upcomingIndex = 0; foreach ($events as $event): ?><?php if (! $event['featured']): ?><?= view('components/event_card', ['event' => $event, 'compact' => true, 'extra' => $upcomingIndex++ >= 5]) ?><?php endif ?><?php endforeach ?>
        </div>
    </section>
    <div class="empty-state" id="empty-state" hidden><span class="empty-icon"><span class="material-symbols-rounded" aria-hidden="true">search</span></span><h2>Tu próximo plan está por descubrir</h2><p>Prueba con otro artista, ciudad o categoría.</p><button class="button button-primary" type="button" data-reset>Ver todos los eventos</button></div>
</div>

<section class="how-it-works container" aria-labelledby="how-title">
    <h2 id="how-title">¿Cómo funciona Eventik?</h2>
    <ol class="steps"><li><span class="step-icon"><span class="material-symbols-rounded" aria-hidden="true">search</span></span><div><h3>1. Busca tu evento</h3><p>Encuentra conciertos, festivales,<br class="desktop-break"> obras de teatro y mucho más.</p></div></li><li><span class="step-icon"><span class="material-symbols-rounded" aria-hidden="true">confirmation_number</span></span><div><h3>2. Compra tus entradas</h3><p>Elige tus entradas y paga de forma<br class="desktop-break"> rápida, fácil y segura.</p></div></li><li><span class="step-icon"><span class="material-symbols-rounded" aria-hidden="true">celebration</span></span><div><h3>3. Disfruta la experiencia</h3><p>Recibe tus entradas al instante y<br class="desktop-break"> vive eventos inolvidables.</p></div></li></ol>
</section>

<section class="join-banner container" aria-labelledby="join-title"><div class="join-art" aria-hidden="true"><span class="material-symbols-rounded">confirmation_number</span><span>✦</span></div><div class="join-copy"><h2 id="join-title">¡Únete a Eventik!</h2><p>Crea tu cuenta, guarda tus eventos favoritos y compra entradas en segundos.</p></div><div class="join-actions"><a class="button button-white" href="<?= esc(url_to('auth.register'), 'attr') ?>">Registrarse gratis</a><a class="button button-light-outline" href="#eventos" data-explore>Explorar eventos</a></div><span class="banner-spark" aria-hidden="true">✦</span></section>
<noscript><p class="noscript-note container">Activa JavaScript para buscar, filtrar y consultar las fichas de los eventos. El catálogo es de demostración; la compra de entradas todavía no está disponible.</p></noscript>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script id="events-data" type="application/json"><?= json_encode(['events' => $events, 'imageBase' => asset_url('assets/images/')], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR) ?></script>
<?= $this->endSection() ?>
