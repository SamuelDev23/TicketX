<?= $this->extend('layouts/ticketx') ?>

<?= $this->section('title') ?>Dashboard<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php
    $maxSale = max(1, ...$sales);
    $points = [];
    foreach ($sales as $index => $value) {
        $points[] = (50 + $index * 82) . ',' . (205 - ($value / $maxSale) * 145);
    }
    $dayNames = ['Lun', 'Mar', 'Mié', 'Jue', 'Vie', 'Sáb', 'Dom'];
?>
<section class="page-heading">
    <div><h1>Dashboard</h1><p>Resumen general del sistema</p></div>
    <span class="welcome-chip">Hola, <?= esc(explode(' ', $userName)[0]) ?></span>
</section>

<section class="metric-grid" aria-label="Métricas principales">
    <article class="metric-card"><span class="metric-icon material-symbols-rounded" aria-hidden="true">event</span><div><small>Eventos</small><strong><?= number_format($metrics['events'], 0, ',', '.') ?></strong></div></article>
    <article class="metric-card"><span class="metric-icon material-symbols-rounded" aria-hidden="true">confirmation_number</span><div><small>Tickets</small><strong><?= number_format($metrics['tickets'], 0, ',', '.') ?></strong></div></article>
    <article class="metric-card"><span class="metric-icon material-symbols-rounded" aria-hidden="true">person</span><div><small>Usuarios registrados</small><strong><?= number_format($metrics['users'], 0, ',', '.') ?></strong></div></article>
    <article class="metric-card"><span class="metric-icon material-symbols-rounded" aria-hidden="true">work</span><div><small>Empleados</small><strong><?= number_format($metrics['employees'], 0, ',', '.') ?></strong></div></article>
</section>

<section class="dashboard-grid">
    <article class="content-card chart-card">
        <div class="card-heading"><h2>Ventas de tickets</h2><span>Últimos 7 días</span></div>
        <div class="chart-wrap">
            <svg class="sales-chart" viewBox="0 0 570 250" role="img" aria-label="Ventas de tickets durante los últimos siete días">
                <defs><linearGradient id="chartFill" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#6725ff" stop-opacity=".28"/><stop offset="1" stop-color="#6725ff" stop-opacity="0"/></linearGradient></defs>
                <path class="grid-line" d="M45 60H550M45 108H550M45 156H550M45 205H550"/>
                <polygon points="<?= esc(implode(' ', $points)) ?> 542,205 50,205" fill="url(#chartFill)"/>
                <polyline points="<?= esc(implode(' ', $points)) ?>" fill="none" stroke="#5d18f4" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/>
                <?php foreach ($points as $index => $point): [$x, $y] = explode(',', $point); ?>
                    <circle cx="<?= esc($x) ?>" cy="<?= esc($y) ?>" r="5" fill="#5d18f4"><title><?= $sales[$index] ?> tickets</title></circle>
                    <text x="<?= esc($x) ?>" y="235" text-anchor="middle"><?= esc($dayNames[(int) date('N', strtotime('-6 days +' . $index . ' days')) - 1]) ?></text>
                <?php endforeach ?>
            </svg>
        </div>
    </article>

    <article class="content-card upcoming-card">
        <div class="card-heading"><h2>Próximos eventos</h2><a href="<?= esc(url_to('erp-events'), 'attr') ?>">Ver todos →</a></div>
        <div class="upcoming-list">
            <?php if ($upcoming === []): ?><p class="empty-state">No hay próximos eventos.</p><?php endif ?>
            <?php foreach ($upcoming as $event): ?>
                <a class="upcoming-event" href="<?= esc(url_to('erp-events'), 'attr') ?>">
                    <span class="event-thumb theme-<?= ((int) $event['id'] % 5) + 1 ?>"><i></i></span>
                    <span><strong><?= esc($event['nombre']) ?></strong><small>▣ <?= esc(date('d/m/Y', strtotime($event['fecha_inicio']))) ?></small></span>
                </a>
            <?php endforeach ?>
        </div>
    </article>
</section>
<?= $this->endSection() ?>
