<?php /** @var array $properties @var int $pid @var array $rooms @var ?array $incident @var ?array $room @var array $staff */
$manager = can('mantenimiento.gestionar');
$propOptions = [];
foreach ($properties as $p) { $propOptions[$p['id']] = $p['nombre_comercial']; }
$roomOptions = [];
foreach ($rooms as $r) { $roomOptions[$r['id']] = $r['numero'] . ' · ' . t('room.state.' . $r['estado']); }
$staffOptions = ['' => t('cleaning.unassigned')];
foreach ($staff as $s) { $staffOptions[$s['id']] = $s['nombre']; } ?>
<nav aria-label="breadcrumb"><ol class="breadcrumb small">
    <li class="breadcrumb-item"><a href="<?= e(url('/mantenimiento')) ?>"><?= e(t('nav.maintenance')) ?></a></li>
    <li class="breadcrumb-item active" aria-current="page"><?= e(t($manager ? 'maintenance.new' : 'maintenance.report')) ?></li>
</ol></nav>
<h1 class="h4 mb-3"><?= e(t($manager ? 'maintenance.new' : 'maintenance.report')) ?></h1>
<form class="card" method="post" action="<?= e(url('/mantenimiento')) ?>" novalidate>
    <?= csrf_field() ?>
    <div class="card-body row g-3">
        <?php if ($incident): ?>
            <input type="hidden" name="incidente_id" value="<?= (int) $incident['id'] ?>"><input type="hidden" name="origen" value="incidente">
            <div class="col-12"><div class="alert alert-light border small mb-0"><?= e(t('maintenance.from_incident', ['code' => $incident['codigo']])) ?></div></div>
        <?php else: ?>
            <input type="hidden" name="incidente_id" value="">
            <div class="col-md-6" data-reload-param="propiedad"><?= form_select('propiedad_sel', t('nav.properties'), $propOptions, (string) $pid) ?></div>
        <?php endif; ?>
        <div class="col-md-6"><?= form_select('ambiente_id', t('bookings.room'), $roomOptions, $room ? (string) $room['id'] : '') ?></div>
        <?php if (!$incident): ?>
            <div class="col-md-6"><?= form_select('origen', t('maintenance.kind'), ['manual' => t('maintenance.origin.manual')] + ($manager ? ['preventivo' => t('maintenance.origin.preventivo')] : []), 'manual') ?></div>
        <?php endif; ?>
        <div class="col-md-6"><?= form_select('prioridad', t('maintenance.priority'), label_options(Models\Maintenance::PRIORITIES, 'maintenance.prio.'), 'media') ?></div>
        <div class="col-12"><?= form_textarea('descripcion', t('maintenance.what'), '', 4) ?></div>
        <?php if ($manager): ?>
            <div class="col-md-6"><?= form_select('asignado_a', t('cleaning.assigned_to'), $staffOptions, '') ?></div>
            <div class="col-md-6"><?= form_input('programada', t('maintenance.scheduled'), hoy(), 'type="date"') ?></div>
            <div class="col-12"><div class="form-check"><input class="form-check-input" type="checkbox" name="bloquea_ambiente" value="1" id="bloquea"><label class="form-check-label" for="bloquea"><?= e(t('maintenance.block_room')) ?></label></div>
                <div class="form-text"><?= e(t('maintenance.block_help')) ?></div></div>
        <?php endif; ?>
    </div>
    <div class="card-footer bg-body d-flex justify-content-end gap-2">
        <a class="btn btn-outline-secondary" href="<?= e(url('/mantenimiento')) ?>"><?= e(t('common.cancel')) ?></a>
        <button class="btn btn-warning" type="submit"><?= e(t('maintenance.save')) ?></button>
    </div>
</form>
