<article class="event-card <?= $compact ? 'event-card-compact' : 'event-card-featured' ?>" data-event-card="<?= esc($event['id'], 'attr') ?>" <?= ! empty($extra) ? 'data-extra hidden' : '' ?>>
    <a class="event-card-button" href="<?= esc(url_to('events.show', $event['id']), 'attr') ?>" aria-label="<?= esc('Ver ' . $event['title'] . ', ' . $event['city'] . ', desde ' . $event['price'] . ' euros', 'attr') ?>">
        <div class="event-visual">
            <img src="<?= esc(asset_url('assets/images/' . $event['image']), 'attr') ?>" alt="" width="640" height="360" <?= $compact ? 'loading="lazy"' : '' ?>>
            <?php if (! $compact): ?><span class="event-tag"><?= esc($event['label']) ?></span><?php endif ?>
            <?php if (! $compact): ?><div class="event-overlay"><h3><?= esc($event['title']) ?></h3><div class="event-meta"><span><span class="material-symbols-rounded" aria-hidden="true">calendar_month</span><?= esc($event['date']) ?></span><span><span class="material-symbols-rounded" aria-hidden="true">location_on</span><?= esc($event['city']) ?></span></div></div><?php endif ?>
        </div>
        <?php if ($compact): ?><div class="compact-content"><h3><?= esc($event['title']) ?></h3><div class="event-meta"><span><span class="material-symbols-rounded" aria-hidden="true">calendar_month</span><?= esc($event['date']) ?> · <?= esc($event['city']) ?></span></div><div class="compact-price">Desde <?= esc((string) $event['price']) ?> €</div></div><?php else: ?><div class="event-price">Desde <strong><?= esc((string) $event['price']) ?> €</strong></div><?php endif ?>
        <span class="card-arrow material-symbols-rounded" aria-hidden="true">arrow_forward</span>
    </a>
</article>
