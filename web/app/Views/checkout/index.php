<?= $this->extend('layouts/eventik') ?>
<?= $this->section('title') ?>Pago seguro<?= $this->endSection() ?>
<?= $this->section('styles') ?><link rel="stylesheet" href="<?= esc(asset_url('assets/css/checkout.css'), 'attr') ?>"><?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="checkout-page container">
    <ol class="checkout-steps" aria-label="Progreso de compra"><li class="is-complete"><span class="material-symbols-rounded">check</span>Entradas</li><li class="is-current"><span>2</span>Pago</li><li><span>3</span>Confirmación</li></ol>
    <div class="checkout-layout">
        <section class="payment-card" aria-labelledby="payment-title">
            <h1 id="payment-title">Método de pago</h1><p>Completa tu compra en la plataforma segura de Redsys</p>
            <div class="payment-methods" role="radiogroup" aria-label="Método de pago">
                <label class="is-selected"><input type="radio" name="method" checked><span class="material-symbols-rounded">credit_card</span><strong>Tarjeta con Redsys</strong><i></i></label>
                <label aria-disabled="true"><input type="radio" name="method" disabled><?= view('components/paypal_logo') ?><span>PayPal</span><small>Próximamente</small></label>
                <label aria-disabled="true"><input type="radio" name="method" disabled><?= view('components/google_logo') ?><span>Google Pay</span><small>Próximamente</small></label>
            </div>
            <div class="redsys-explanation"><span class="material-symbols-rounded">open_in_new</span><div><h2>Pago alojado por Redsys</h2><p>Al pulsar “Pagar”, te enviaremos a la pasarela oficial de Redsys. Allí introducirás los datos de tu tarjeta y completarás la autenticación bancaria.</p></div></div>
            <ul class="payment-benefits"><li><span class="material-symbols-rounded">shield_lock</span>Eventik no almacena los datos de tu tarjeta</li><li><span class="material-symbols-rounded">verified_user</span>Conexión segura y autenticación bancaria</li><li><span class="material-symbols-rounded">keyboard_return</span>Volverás automáticamente al finalizar</li></ul>
            <a class="back-to-event" href="<?= esc(url_to('events.show', $event['id']), 'attr') ?>"><span class="material-symbols-rounded">arrow_back</span>Volver a entradas</a>
        </section>

        <aside class="checkout-sidebar">
            <section class="checkout-event"><img src="<?= esc(asset_url('assets/images/' . $event['image']), 'attr') ?>" alt="" width="180" height="180"><div><span><?= esc($event['label']) ?></span><h2><?= esc($event['title']) ?></h2><p><span class="material-symbols-rounded">calendar_month</span><?= esc($event['date']) ?> 2027</p><p><span class="material-symbols-rounded">location_on</span><?= esc($event['city']) ?>, España</p></div></section>
            <section class="order-summary" aria-labelledby="summary-title"><h2 id="summary-title">Resumen de compra</h2>
                <?php foreach ($selection['items'] as $item): ?><div class="summary-item"><div><strong><?= esc($item['label']) ?></strong><small><?= esc((string) $item['price']) ?> € por entrada</small></div><span>× <?= esc((string) $item['quantity']) ?></span><strong><?= esc((string) $item['subtotal']) ?> €</strong></div><?php endforeach ?>
                <div class="summary-totals"><p><span>Subtotal</span><strong><?= esc((string) $selection['total']) ?> €</strong></p><p><span>Comisión de servicio <span class="material-symbols-rounded">info</span></span><strong>0 €</strong></p><p class="summary-total"><span>Total</span><strong><?= esc((string) $selection['total']) ?> €</strong></p></div>
                <form action="<?= esc(url_to('checkout.start', $event['id']), 'attr') ?>" method="post" class="checkout-pay-form">
                    <?= csrf_field() ?>
                    <?php foreach ($selection['quantities'] as $key => $quantity): ?><input type="hidden" name="<?= esc($key, 'attr') ?>" value="<?= esc((string) $quantity, 'attr') ?>"><?php endforeach ?>
                    <button class="checkout-pay-button" type="submit">Pagar <?= esc((string) $selection['total']) ?> € <span class="material-symbols-rounded">arrow_forward</span></button>
                </form>
                <?php if ($paymentError): ?><p class="payment-alert" role="alert"><?= esc($paymentError) ?></p><?php elseif (! $redsysReady): ?><p class="payment-alert is-info">Modo preparación: añade las credenciales para activar la redirección.</p><?php endif ?>
                <hr class="checkout-security-divider">
            </section>
            <section class="secure-purchase"><span class="material-symbols-rounded">verified_user</span><div><h2>Compra segura</h2><p>Tus datos se procesarán de forma segura en Redsys.</p></div></section>
        </aside>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?><script id="events-data" type="application/json"><?= json_encode(['events' => $events, 'imageBase' => asset_url('assets/images/')], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR) ?></script><?= $this->endSection() ?>
