<?= $this->extend('layouts/eventik') ?>
<?= $this->section('title') ?><?= $success ? 'Compra confirmada' : 'Pago no completado' ?><?= $this->endSection() ?>
<?= $this->section('styles') ?><link rel="stylesheet" href="<?= esc(asset_url('assets/css/checkout-result.css'), 'attr') ?>"><?= $this->endSection() ?>
<?= $this->section('content') ?>
<div class="checkout-result-page"><div class="checkout-result-shell container">
    <ol class="checkout-result-steps" aria-label="Progreso de compra">
        <li class="is-complete"><span class="material-symbols-rounded" aria-hidden="true">check</span>Entradas</li>
        <li class="is-complete"><span class="material-symbols-rounded" aria-hidden="true">check</span>Pago</li>
        <li class="is-current"><span>3</span>Confirmación</li>
    </ol>
    <?php if ($success && $event): ?>
        <section class="confirmation-banner" aria-labelledby="confirmation-title">
            <div class="confirmation-art" aria-hidden="true"><span class="confirmation-spark spark-one">auto_awesome</span><span class="confirmation-spark spark-two">auto_awesome</span><span class="confirmation-spark spark-three">flare</span><span class="material-symbols-rounded confirmation-ticket">confirmation_number</span><span class="material-symbols-rounded confirmation-check">check</span></div>
            <div class="confirmation-copy"><h1 id="confirmation-title">¡Compra confirmada!</h1><p>Hemos enviado tus entradas a<br class="confirmation-desktop-break"> tu correo electrónico.</p><div class="confirmation-notice"><span class="material-symbols-rounded" aria-hidden="true">mail</span><div><strong>Revisa tu bandeja de entrada</strong><span>Te hemos enviado un correo con tus entradas y el detalle de la compra.</span></div></div></div>
        </section>
        <section class="purchase-detail" aria-labelledby="purchase-detail-title"><h2 id="purchase-detail-title">Detalle de la compra</h2>
            <div class="purchase-detail-grid"><div class="purchase-event"><img src="<?= esc(asset_url('assets/images/' . $event['image']), 'attr') ?>" alt=""><div><span class="purchase-label"><?= esc($event['label']) ?></span><h3><?= esc($event['title']) ?></h3><p><span class="material-symbols-rounded" aria-hidden="true">calendar_month</span><?= esc($event['date']) ?> 2027</p><p><span class="material-symbols-rounded" aria-hidden="true">location_on</span><?= esc($event['city']) ?>, España</p></div></div>
                <div class="purchase-totals"><?php foreach ($selection['items'] as $item): ?><div class="purchase-line"><strong><?= esc($item['label']) ?> <small>× <?= esc((string) $item['quantity']) ?></small></strong><strong><?= esc((string) $item['subtotal']) ?> €</strong></div><?php endforeach ?><div class="purchase-line"><span>Subtotal</span><strong><?= esc((string) $selection['total']) ?> €</strong></div><div class="purchase-line"><span>Comisión de servicio <span class="material-symbols-rounded info-icon" title="Sin comisión en esta compra" aria-label="Sin comisión en esta compra">info</span></span><strong>0 €</strong></div><div class="purchase-total"><strong>Total</strong><strong><?= esc((string) $selection['total']) ?> €</strong></div></div>
            </div><div class="purchase-actions"><a class="button button-primary" href="<?= esc(url_to('home'), 'attr') ?>"><span class="material-symbols-rounded" aria-hidden="true">confirmation_number</span>Ver mis entradas</a><a class="button button-outline" href="<?= esc(url_to('events.index'), 'attr') ?>">Ir a eventos</a></div>
        </section>
    <?php else: ?><section class="payment-failed" aria-labelledby="payment-failed-title"><span class="material-symbols-rounded" aria-hidden="true">error</span><h1 id="payment-failed-title">Pago no completado</h1><p>No hemos recibido una confirmación válida de Redsys. Puedes volver a intentarlo desde el evento.</p><a class="button button-primary" href="<?= esc(url_to('events.index'), 'attr') ?>">Ir a eventos</a></section><?php endif ?>
</div></div>
<?= $this->endSection() ?>
