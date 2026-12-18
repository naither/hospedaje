<?php
/** @var array $booking @var array $guests @var array $movements @var string $checkinBy @var ?array $control @var array $notice */
$docTitle = t('stays.certificate');
require __DIR__ . '/_print_header.php';
$delivered = array_filter($movements, static fn ($m) => $m['accion'] === 'entrega');
?>
<table class="table table-sm table-bordered print-table mb-3">
    <tr><th><?= e(t('stays.real_checkin')) ?></th><td><?= e(fecha((string) $booking['checkin_en'])) ?></td></tr>
    <tr><th><?= e(t('stays.received_by')) ?></th><td><?= e($checkinBy) ?></td></tr>
</table>

<h2 class="h6"><?= e(t('bookings.guests')) ?></h2>
<table class="table table-sm table-bordered mb-3 small">
    <thead><tr><th><?= e(t('guests.full_name')) ?></th><th><?= e(t('guests.document')) ?></th><th><?= e(t('stays.verified')) ?></th></tr></thead>
    <tbody>
    <?php foreach ($guests as $g): ?>
        <tr>
            <td><?= e($g['apellidos'] . ', ' . $g['nombres']) ?><?= $g['rol'] === 'titular' ? ' (' . e(t('bookings.titular')) . ')' : '' ?></td>
            <td><?= e(Models\DocumentType::label($g) . ' ' . Models\Guest::masked($g['numero_documento_fin']) . ' (' . $g['pais_emisor'] . ')') ?></td>
            <td><?= $g['verificado_en'] ? e(fecha($g['verificado_en'])) : '—' ?></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>

<h2 class="h6"><?= e(t('stays.step_keys')) ?></h2>
<?php if ($delivered): ?>
    <ul class="small mb-3">
        <?php foreach ($delivered as $m): ?><li><?= e(t('credential.type.' . $m['tipo']) . ' ' . $m['identificador']) ?></li><?php endforeach; ?>
    </ul>
<?php else: ?><p class="small text-body-secondary"><?= e(t('stays.none_delivered')) ?></p><?php endif; ?>

<h2 class="h6"><?= e(t('stays.step_inventory_in')) ?></h2>
<?php if ($control && $control['lineas']): ?>
    <table class="table table-sm table-bordered mb-3 small">
        <thead><tr><th><?= e(t('inventory.item')) ?></th><th class="text-center"><?= e(t('inventory.quantity')) ?></th><th><?= e(t('inventory.state_label')) ?></th><th><?= e(t('inventory.note')) ?></th></tr></thead>
        <tbody>
        <?php foreach ($control['lineas'] as $l): ?>
            <tr><td><?= e($l['descripcion']) ?></td><td class="text-center"><?= (int) $l['cantidad'] ?></td><td><?= e(t('inventory.state.' . $l['estado'])) ?></td><td><?= e((string) $l['observacion']) ?></td></tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    <?php if ($control['observaciones']): ?><p class="small"><strong><?= e(t('stays.notes')) ?>:</strong> <?= nl2br(e($control['observaciones'])) ?></p><?php endif; ?>
<?php else: ?><p class="small text-body-secondary"><?= e(t('stays.no_inventory_recorded')) ?></p><?php endif; ?>

<p class="small"><?= e(t('stays.certificate_terms', ['time' => substr($booking['hora_salida'], 0, 5), 'date' => fecha_dia($booking['fecha_salida']), 'v' => $notice['version']])) ?></p>

<div class="row mt-5 pt-4 small text-center">
    <div class="col-6"><div class="border-top pt-1"><?= e(t('guests.signature_guest')) ?></div></div>
    <div class="col-6"><div class="border-top pt-1"><?= e(t('guests.signature_staff')) ?></div></div>
</div>
