<?= $this->extend('layouts/ticketx') ?>
<?= $this->section('title') ?>Tickets<?= $this->endSection() ?>
<?= $this->section('content') ?>
<section class="page-heading"><div><h1>Tickets</h1><p>Consulta las entradas emitidas por la plataforma</p></div></section>
<section class="table-card">
    <div class="responsive-table"><table class="erp-table"><thead><tr><th>Código</th><th>Evento</th><th>Tipo</th><th>Comprador</th><th>Estado</th><th>Fecha</th></tr></thead><tbody>
    <?php foreach ($tickets as $ticket): ?><tr><td><strong><?= esc($ticket['codigo_qr']) ?></strong></td><td><?= esc($ticket['evento']) ?></td><td><?= esc($ticket['tipo']) ?></td><td><?= esc($ticket['correo']) ?></td><td><span class="status-pill <?= $ticket['utilizada_at'] ? 'status-borrador' : 'status-publicado' ?>"><?= $ticket['utilizada_at'] ? 'Utilizado' : 'Válido' ?></span></td><td><?= esc(date('d/m/Y', strtotime($ticket['created_at']))) ?></td></tr><?php endforeach ?>
    </tbody></table><?php if ($tickets === []): ?><p class="empty-state table-empty">Todavía no hay tickets.</p><?php endif ?></div>
    <footer class="table-footer">Mostrando <?= count($tickets) ?> tickets</footer>
</section>
<?= $this->endSection() ?>
