<?= $this->extend('layouts/ticketx') ?>

<?= $this->section('title') ?>Eventos<?= $this->endSection() ?>

<?= $this->section('content') ?>
<section class="page-heading page-heading-actions">
    <div><h1>Eventos</h1><p>Gestiona todos los eventos de la plataforma</p></div>
    <button class="primary-button" type="button" data-event-create><span>＋</span> Nuevo evento</button>
</section>

<?php if ($success): ?><div class="alert alert-success" data-auto-dismiss><?= esc($success) ?></div><?php endif ?>
<?php if ($error): ?>
    <div class="alert alert-error">
        <strong><?= esc($error) ?></strong>
        <?php if ($errors !== []): ?><ul><?php foreach ($errors as $message): ?><li><?= esc($message) ?></li><?php endforeach ?></ul><?php endif ?>
    </div>
<?php endif ?>

<section class="event-toolbar" aria-label="Herramientas de eventos">
    <label class="search-box"><span>⌕</span><input type="search" placeholder="Buscar evento..." data-event-search></label>
    <label class="filter-box"><span>▽</span><select data-event-filter><option value="">Todos los estados</option><option value="publicado">Publicados</option><option value="borrador">Borradores</option></select></label>
</section>

<section class="table-card">
    <div class="responsive-table">
        <table class="erp-table">
            <thead><tr><th>Evento</th><th>Fecha</th><th>Ubicación</th><th>Tickets</th><th>Estado</th><th>Acciones</th></tr></thead>
            <tbody>
            <?php foreach ($events as $event): ?>
                <?php $cover = $event['imagenes'][0]['url'] ?? null; ?>
                <tr data-event-row data-name="<?= esc(mb_strtolower($event['nombre']), 'attr') ?>" data-status="<?= esc($event['estado'], 'attr') ?>">
                    <td><div class="event-cell"><span class="event-thumb theme-<?= ((int) $event['id'] % 5) + 1 ?><?= $cover ? ' has-image' : '' ?>"><?php if ($cover): ?><img src="<?= esc($cover, 'attr') ?>" alt="" loading="lazy"><?php else: ?><i></i><?php endif ?></span><strong><?= esc($event['nombre']) ?></strong></div></td>
                    <td><span class="cell-icon">▣</span> <?= esc(date('d/m/Y', strtotime($event['fecha_inicio']))) ?></td>
                    <td><span class="cell-icon">⌖</span> <?= esc($event['lugar']) ?></td>
                    <td><span class="cell-icon">◇</span> <?= number_format((int) $event['vendidos'], 0, ',', '.') ?> / <?= number_format((int) $event['capacidad'], 0, ',', '.') ?></td>
                    <td><span class="status-pill status-<?= esc($event['estado'], 'attr') ?>"><?= $event['estado'] === 'publicado' ? 'Publicado' : 'Borrador' ?></span></td>
                    <td>
                        <div class="row-actions">
                            <button type="button" data-event-view="<?= (int) $event['id'] ?>" aria-label="Ver <?= esc($event['nombre'], 'attr') ?>">◉</button>
                            <button type="button" data-event-edit="<?= (int) $event['id'] ?>" aria-label="Editar <?= esc($event['nombre'], 'attr') ?>">✎</button>
                            <form action="<?= esc(url_to('erp-events-delete', $event['id']), 'attr') ?>" method="post" data-delete-form>
                                <?= csrf_field() ?><button class="danger" type="submit" aria-label="Eliminar <?= esc($event['nombre'], 'attr') ?>">♲</button>
                            </form>
                        </div>
                    </td>
                </tr>
            <?php endforeach ?>
            </tbody>
        </table>
        <?php if ($events === []): ?><p class="empty-state table-empty">Todavía no hay eventos. Crea el primero.</p><?php endif ?>
        <p class="empty-state table-empty" data-search-empty hidden>No hay eventos que coincidan con la búsqueda.</p>
    </div>
    <footer class="table-footer"><span>Mostrando <strong data-visible-count><?= count($events) ?></strong> de <?= count($events) ?> eventos</span><span class="pagination"><button disabled>‹</button><button class="is-current">1</button><button disabled>›</button></span></footer>
</section>

<script type="application/json" id="events-data"><?= json_encode($events, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE) ?></script>
<?php if ($old !== []): ?><span data-reopen-event-form data-old-event="<?= esc(json_encode($old), 'attr') ?>" hidden></span><?php endif ?>
<?= $this->endSection() ?>

<?= $this->section('modals') ?>
<dialog class="erp-modal detail-modal" id="event-detail-modal">
    <div class="modal-header"><h2>Detalle del evento</h2><button type="button" data-modal-close aria-label="Cerrar">×</button></div>
    <div class="detail-grid">
        <div class="detail-hero"><span class="event-cover" data-detail-cover><img data-detail-image alt="" hidden><i></i></span><div class="event-detail-gallery" data-detail-gallery></div><h3 data-detail-name></h3><span class="status-pill" data-detail-status></span><p data-detail-description></p></div>
        <div class="detail-info"><h3>Información del evento</h3>
            <dl><div><dt>▣ Fecha</dt><dd data-detail-date></dd></div><div><dt>⌖ Ubicación</dt><dd data-detail-location></dd></div><div><dt>◇ Tickets vendidos</dt><dd data-detail-tickets></dd></div><div><dt>♙ Usuarios registrados</dt><dd data-detail-users></dd></div><div><dt>▤ Empleados asignados</dt><dd data-detail-employees></dd></div></dl>
        </div>
    </div>
    <div class="modal-actions"><button class="secondary-button" type="button" data-detail-edit>✎ Editar evento</button><button class="primary-button" type="button" data-modal-close>Cerrar</button></div>
</dialog>

<dialog class="erp-modal form-modal" id="event-form-modal">
    <form method="post" action="<?= esc(url_to('erp-events-create'), 'attr') ?>" enctype="multipart/form-data" data-event-form>
        <?= csrf_field() ?>
        <div class="modal-header"><h2 data-form-title>Nuevo evento</h2><button type="button" data-modal-close aria-label="Cerrar">×</button></div>
        <div class="event-form-grid">
            <label>Nombre del evento <b>*</b><input name="nombre" maxlength="150" required></label>
            <label>Ciudad <b>*</b><select name="ciudad" required>
                <?php foreach (['A Coruña', 'Albacete', 'Alicante', 'Almería', 'Ávila', 'Badajoz', 'Barcelona', 'Bilbao', 'Burgos', 'Cáceres', 'Cádiz', 'Castellón de la Plana', 'Ceuta', 'Ciudad Real', 'Córdoba', 'Cuenca', 'Girona', 'Granada', 'Guadalajara', 'Huelva', 'Huesca', 'Jaén', 'Las Palmas de Gran Canaria', 'León', 'Lleida', 'Logroño', 'Lugo', 'Madrid', 'Málaga', 'Melilla', 'Mérida', 'Murcia', 'Ourense', 'Oviedo', 'Palencia', 'Pamplona', 'Pontevedra', 'Salamanca', 'San Sebastián', 'Santa Cruz de Tenerife', 'Santander', 'Segovia', 'Sevilla', 'Soria', 'Tarragona', 'Teruel', 'Toledo', 'Valencia', 'Valladolid', 'Vitoria-Gasteiz', 'Zamora', 'Zaragoza'] as $city): ?><option value="<?= esc($city, 'attr') ?>"><?= esc($city) ?></option><?php endforeach ?>
            </select></label>
            <label>Categoría <b>*</b><select name="categoria" required><option value="conciertos">Conciertos</option><option value="festivales">Festivales</option><option value="teatro">Teatro</option><option value="deportes">Deportes</option><option value="comedia">Comedia</option></select></label>
            <label>Ubicación <b>*</b><input name="lugar" maxlength="200" required></label>
            <label class="span-row">Descripción <b>*</b><textarea name="descripcion" rows="4" maxlength="2000" required></textarea></label>
            <label>Fecha de inicio <b>*</b><input name="fecha_inicio" type="datetime-local" required></label>
            <label>Fecha de fin <b>*</b><input name="fecha_fin" type="datetime-local" required></label>
            <label>Capacidad total <b>*</b><input name="capacidad" type="number" min="1" required></label>
            <label>Estado <b>*</b><select name="estado" required><option value="publicado">Publicado</option><option value="borrador">Borrador</option></select></label>
            <label>Precio General (€) <b>*</b><input name="precio_general" type="number" min="0" step="0.01" required></label>
            <label>Precio VIP (€) <input name="precio_vip" type="number" min="0" step="0.01"></label>
            <label>Precio Premium (€) <input name="precio_premium" type="number" min="0" step="0.01"></label>
            <label>Edad mínima <b>*</b><input name="edad_minima" type="number" min="0" max="100" required></label>
            <label class="span-row">Line up <textarea name="lineup" rows="4" maxlength="5000" placeholder="Artistas, horarios y programación..."></textarea></label>
            <div class="span-row faq-manager" data-faq-manager>
                <div class="faq-manager-heading"><label>Preguntas frecuentes</label><button class="secondary-button" type="button" data-faq-add>Añadir pregunta</button></div>
                <div class="faq-list" data-faq-list></div>
                <p class="field-help">Añade cada pregunta y su respuesta en una fila independiente.</p>
            </div>
            <div class="event-image-manager span-row">
                <label>Imágenes del evento <input name="imagenes[]" type="file" accept="image/jpeg,image/png,image/webp" multiple data-event-images></label>
                <p class="field-help">Hasta 5 imágenes JPEG, PNG o WebP. Máximo 5 MB por imagen.</p>
                <div class="event-image-grid" data-existing-event-images></div>
                <div class="event-image-grid" data-new-event-images></div>
                <p class="image-counter" data-event-image-counter>0 de 5 imágenes</p>
            </div>
        </div>
        <div class="modal-actions"><button class="secondary-button" type="button" data-modal-close>Cancelar</button><button class="primary-button" type="submit">Guardar cambios</button></div>
    </form>
</dialog>
<?= $this->endSection() ?>
