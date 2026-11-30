<?= $this->extend('layouts/eventik') ?>
<?= $this->section('title') ?><?= esc($event['title']) ?><?= $this->endSection() ?>

<?= $this->section('styles') ?>
<link rel="stylesheet" href="<?= esc(asset_url('assets/css/event-detail.css'), 'attr') ?>">
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="detail-page container">
    <div class="detail-grid">
        <section class="event-showcase" aria-labelledby="event-title">
            <div class="event-cover">
                <img id="event-main-image" src="<?= esc($event['image_url'], 'attr') ?>" alt="Escenario de <?= esc($event['title'], 'attr') ?>" width="1000" height="580">
                <div class="event-cover-shade"></div>
                <div class="event-cover-actions"><button type="button" data-share-event aria-label="Compartir evento"><span class="material-symbols-rounded">share</span></button></div>
                <div class="event-cover-copy">
                    <span class="event-category"><?= esc($event['label']) ?></span>
                    <h1 id="event-title"><?= esc($event['title']) ?></h1>
                    <div class="event-cover-meta"><span><span class="material-symbols-rounded">calendar_month</span><?= esc($event['date']) ?></span><span><span class="material-symbols-rounded">location_on</span><?= esc($event['city']) ?></span><span><span class="material-symbols-rounded">person</span>+<?= esc((string) $event['minimum_age']) ?> años</span></div>
                </div>
            </div>
            <div class="event-gallery" aria-label="Galería del evento">
                <?php foreach ($event['images'] as $index => $image): ?><button type="button" class="<?= $index === 0 ? 'is-active' : '' ?>" data-gallery-image="<?= esc($image, 'attr') ?>" aria-label="Ver imagen <?= $index + 1 ?>"><img src="<?= esc($image, 'attr') ?>" alt="" width="250" height="120"></button><?php endforeach ?>
            </div>
        </section>

        <aside class="ticket-panel" aria-labelledby="ticket-title">
            <?php if ($paymentError = session()->getFlashdata('payment_error')): ?><p class="purchase-message is-error" role="alert"><?= esc($paymentError) ?></p><?php endif ?>
            <div class="ticket-panel-heading"><h2 id="ticket-title">Compra tus entradas</h2><span>desde <strong><?= esc((string) $event['price']) ?> €</strong></span></div>
            <div class="ticket-types">
                <?php foreach (array_filter([
                    ['general', 'confirmation_number', 'Entrada General', 'Acceso al evento', $event['ticket_prices']['general'], 1],
                    ['vip', 'crown', 'Entrada VIP', 'Zona preferente, acceso lounge y más', $event['ticket_prices']['vip'], 0],
                    ['premium', 'star', 'Entrada Premium', 'Experiencia completa y zona VIP', $event['ticket_prices']['premium'], 0],
                ], static fn (array $ticket): bool => (float) $ticket[4] > 0) as [$key, $icon, $name, $description, $price, $quantity]): ?>
                    <div class="ticket-type" data-ticket-key="<?= esc($key, 'attr') ?>" data-ticket-price="<?= esc((string) $price, 'attr') ?>">
                        <span class="material-symbols-rounded ticket-type-icon"><?= esc($icon) ?></span><div><h3><?= esc($name) ?></h3><p><?= esc($description) ?></p></div><strong><?= esc((string) $price) ?> €</strong>
                        <div class="quantity-picker"><button type="button" data-quantity="minus" aria-label="Quitar una entrada">−</button><output><?= esc((string) $quantity) ?></output><button type="button" data-quantity="plus" aria-label="Añadir una entrada">+</button></div>
                    </div>
                <?php endforeach ?>
            </div>
            <p class="ticket-summary"><span id="ticket-count">1 entrada</span><strong id="ticket-total"><?= esc((string) $event['price']) ?> €</strong></p>
            <button class="buy-button" id="buy-tickets" type="button" data-checkout-url="<?= esc(url_to('checkout.show', $event['id']), 'attr') ?>">Comprar entradas</button>
            <p class="secure-payment"><span class="material-symbols-rounded">lock</span>Pago 100% seguro</p>
            <p class="purchase-message" id="purchase-message" role="status" aria-live="polite"></p>
        </aside>

        <section class="event-information" aria-labelledby="about-title">
            <div class="event-tabs" role="tablist"><button class="is-active" type="button" data-tab="information">Información</button><button type="button" data-tab="lineup">Lineup</button><button type="button" data-tab="location">Ubicación</button><button type="button" data-tab="questions">Preguntas frecuentes</button></div>
            <div class="tab-panel" data-panel="information"><h2 id="about-title">Sobre el evento</h2><p><?= esc($event['description']) ?></p></div>
            <div class="tab-panel" data-panel="lineup" hidden><h2>Artistas y programación</h2><p><?= nl2br(esc($event['lineup'] ?: 'El line up se publicará próximamente.')) ?></p></div>
            <div class="tab-panel" data-panel="location" hidden><h2>Cómo llegar</h2><p><?= esc($event['venue']) ?>, <?= esc($event['city']) ?>. Consulta el transporte público y llega con antelación.</p></div>
            <div class="tab-panel" data-panel="questions" hidden><h2>Preguntas frecuentes</h2><p><?= nl2br(esc($event['faq'] ?: 'Próximamente publicaremos las preguntas frecuentes.')) ?></p></div>
        </section>

        <aside class="event-facts" aria-label="Datos del evento">
            <div><span class="material-symbols-rounded">calendar_month</span><p>Fecha<strong><?= esc($event['date']) ?></strong></p></div>
            <div><span class="material-symbols-rounded">location_on</span><p>Lugar<strong><?= esc($event['venue']) ?></strong><small><?= esc($event['city']) ?></small></p></div>
            <div><span class="material-symbols-rounded">group</span><p>Edad mínima<strong>+<?= esc((string) $event['minimum_age']) ?> años</strong></p></div>
        </aside>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script id="events-data" type="application/json"><?= json_encode(['events' => $events, 'imageBase' => asset_url('assets/images/')], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR) ?></script>
<script src="<?= esc(asset_url('assets/js/event-detail.js'), 'attr') ?>" defer></script>
<?= $this->endSection() ?>
