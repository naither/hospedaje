<?php /** @var array $booking @var string $docTitle @var string $docNumber */ ?>
<header class="d-flex justify-content-between align-items-start border-bottom pb-2 mb-3">
    <div>
        <div class="fw-semibold"><?= e(app_name()) ?> · <?= e($booking['propiedad_nombre']) ?></div>
        <h1 class="h4 mb-0"><?= e($docTitle) ?></h1>
        <div class="small text-body-secondary"><?= e(t('bookings.booking')) ?> <span class="font-monospace"><?= e($booking['codigo']) ?></span></div>
    </div>
    <div class="text-end small">
        <?= e(t('guests.printed_on', ['date' => fecha(gmdate('Y-m-d H:i:s'))])) ?><br>
        <?= e(t('guests.printed_by', ['name' => auth_user()['nombre'] ?? ''])) ?>
    </div>
</header>
<table class="table table-sm table-bordered print-table mb-3">
    <tr><th><?= e(t('bookings.titular')) ?></th><td><?= e($booking['titular_nombre']) ?></td></tr>
    <tr><th><?= e(t('bookings.room')) ?></th><td><?= e($booking['propiedad_nombre'] . ' · ' . $booking['ambiente_numero']) ?></td></tr>
    <tr><th><?= e(t('bookings.stay')) ?></th><td><?= e(fecha_dia($booking['fecha_ingreso']) . ' ' . substr($booking['hora_ingreso'], 0, 5)) ?> → <?= e(fecha_dia($booking['fecha_salida']) . ' ' . substr($booking['hora_salida'], 0, 5)) ?> (<?= e(t('bookings.nights', ['n' => $booking['noches']])) ?>)</td></tr>
</table>
