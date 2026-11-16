<?= $this->extend('layouts/ticketx') ?>

<?= $this->section('title') ?>Inicio<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="panel">
    <h1>TicketX</h1>
    <p>Plataforma de gestión de tickets para web, Android y operaciones internas.</p>
    <a class="action" href="<?= esc(url_to('erp'), 'attr') ?>">Abrir panel ERP</a>
</div>
<?= $this->endSection() ?>
