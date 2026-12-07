<?= $this->extend('layouts/eventik') ?>

<?= $this->section('title') ?>Explora todos los eventos<?= $this->endSection() ?>

<?= $this->section('styles') ?>
<link rel="stylesheet" href="<?= esc(asset_url('assets/css/events.css'), 'attr') ?>">
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<section class="archive-hero" aria-labelledby="archive-title">
    <div class="container archive-hero-inner">
        <div class="archive-hero-copy"><h1 id="archive-title">Explora eventos</h1><p>Encuentra conciertos, festivales, teatro, deportes y mucho más</p></div>
        <div class="archive-hero-tools">
            <form class="archive-search" id="archive-search" role="search"><span class="material-symbols-rounded" aria-hidden="true">search</span><label for="archive-search-input" class="sr-only">Buscar eventos, artistas o ciudades</label><input type="search" id="archive-search-input" name="q" placeholder="Buscar eventos, artistas o ciudades" maxlength="100" autocomplete="off"><button class="sr-only" type="submit">Buscar eventos</button></form>
        </div>
    </div>
</section>

<section class="container archive-layout" id="catalogo" aria-label="Catálogo de eventos">
    <aside class="archive-filters" aria-labelledby="filters-title">
        <div class="filters-heading"><span class="material-symbols-rounded" aria-hidden="true">filter_alt</span><h2 id="filters-title">Filtros</h2></div>
        <form id="archive-filters-form">
            <fieldset class="filter-group filter-group-category"><legend><span class="material-symbols-rounded" aria-hidden="true">sell</span>Categoría</legend>
                <?php foreach ($categories as $key => $category): ?><label><input type="checkbox" name="category[]" value="<?= esc($key, 'attr') ?>"><span class="material-symbols-rounded filter-option-icon" aria-hidden="true"><?= esc($category['icon']) ?></span><span><?= esc($category['label']) ?></span></label><?php endforeach ?>
            </fieldset>
            <fieldset class="filter-group filter-group-city"><legend><span class="material-symbols-rounded" aria-hidden="true">travel_explore</span>Ciudad</legend>
                <?php $cities = array_values(array_unique(array_column($events, 'city'))); sort($cities, SORT_NATURAL | SORT_FLAG_CASE); ?>
                <?php foreach ($cities as $city): ?><label><input type="checkbox" name="city[]" value="<?= esc($city, 'attr') ?>"><span class="material-symbols-rounded option-symbol" aria-hidden="true">location_on</span><span><?= esc($city) ?></span></label><?php endforeach ?>
            </fieldset>
            <fieldset class="filter-group filter-group-date"><legend><span class="material-symbols-rounded" aria-hidden="true">calendar_month</span>Fecha</legend><label><input type="radio" name="datePreset" value="today"><span>Hoy</span></label><label><input type="radio" name="datePreset" value="weekend"><span>Este fin de semana</span></label><label><input type="radio" name="datePreset" value="month"><span>Este mes</span></label></fieldset>
            <fieldset class="price-filter"><legend><span class="material-symbols-rounded" aria-hidden="true">sell</span>Rango de precio</legend><div class="price-range-label"><span>Desde 0 €</span><span>Hasta <strong id="archive-price-value">200</strong> €</span></div><input type="range" id="archive-price" name="price" min="0" max="200" step="5" value="200" aria-label="Precio máximo"></fieldset>
            <button type="submit" class="button button-primary">Aplicar filtros</button><button type="reset" class="button button-clear" id="archive-clear-filters">Limpiar</button>
        </form>
    </aside>

    <div class="archive-results">
        <div class="archive-results-header"><h2><span id="archive-results-count-number"><?= count($events) ?></span> eventos disponibles</h2><div class="archive-sort"><label for="archive-sort">Ordenar por:</label><select id="archive-sort"><option value="relevance">Relevancia</option><option value="date-asc">Fecha: próximos primero</option><option value="date-desc">Fecha: más lejanos primero</option><option value="price-asc">Precio: menor a mayor</option><option value="price-desc">Precio: mayor a menor</option><option value="title-asc">Nombre: A-Z</option></select></div></div>
        <div class="active-filters" id="archive-active-filters" hidden><strong>Filtros activos:</strong><div id="archive-active-chips"></div><button type="button" id="archive-clear-active">Limpiar todos</button></div>
        <p class="sr-only" id="archive-results-count" role="status" aria-live="polite"><?= count($events) ?> eventos disponibles</p>

        <div class="archive-grid" id="archive-grid">
            <?php foreach ($events as $event): ?>
                <article class="archive-event-card" data-event-card="<?= esc($event['id'], 'attr') ?>"><a href="<?= esc(url_to('events.show', $event['id']), 'attr') ?>" aria-label="<?= esc('Ver ' . $event['title'] . ', desde ' . $event['price'] . ' euros', 'attr') ?>"><div class="archive-event-image"><img src="<?= esc(asset_url('assets/images/' . $event['image']), 'attr') ?>" alt="" width="640" height="260" loading="lazy"><span class="archive-event-tag"><?= esc($event['label']) ?></span><div class="archive-event-overlay"><h3><?= esc($event['title']) ?></h3><div><span><span class="material-symbols-rounded" aria-hidden="true">calendar_month</span><?= esc($event['date']) ?></span><span><span class="material-symbols-rounded" aria-hidden="true">location_on</span><?= esc($event['city']) ?></span></div></div></div><div class="archive-event-footer"><span>Desde <strong><?= esc((string) $event['price']) ?> €</strong></span><span class="archive-event-arrow material-symbols-rounded" aria-hidden="true">arrow_forward</span></div></a></article>
            <?php endforeach ?>
        </div>

        <div class="archive-empty" id="archive-empty" hidden><span class="material-symbols-rounded" aria-hidden="true">event_busy</span><h3>No encontramos eventos</h3><p>Prueba con otra búsqueda o cambia los filtros.</p></div>
        <nav class="archive-pagination" id="archive-pagination" aria-label="Páginas de eventos"></nav>
        <section class="archive-join" aria-labelledby="archive-join-title"><div class="archive-join-icon" aria-hidden="true"><span class="material-symbols-rounded">confirmation_number</span><span>✦</span></div><div><h2 id="archive-join-title">Guarda tus eventos favoritos y recibe alertas</h2><p>Crea tu cuenta, sigue a tus artistas preferidos y no te pierdas ningún evento.</p></div><div class="archive-join-actions"><a class="button button-white" href="<?= esc(url_to('auth.register'), 'attr') ?>">Regístrate gratis</a><button class="button button-light-outline" type="button" data-info="tickets">Ver mis entradas</button></div></section>
    </div>
</section>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script id="events-data" type="application/json"><?= json_encode(['events' => $events, 'imageBase' => asset_url('assets/images/')], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR) ?></script>
<script src="<?= esc(asset_url('assets/js/events.js'), 'attr') ?>" defer></script>
<?= $this->endSection() ?>
