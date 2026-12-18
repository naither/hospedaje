<?php
/** @var string $from @var string $to @var array $properties @var int $propertyId @var array $currencies @var string $currency
 *  @var array $collected @var float $charges @var float $maintenance @var float $roomRevenue @var ?float $occupancy @var ?float $adr @var ?float $revpar
 *  @var int $rooms @var int $occupiedNights @var array $receivables @var float $receivableTotal @var array $deposits @var float $depositTotal
 *  @var array $charts @var bool $hasMethods @var bool $hasChannels */
$qs = http_build_query(['desde' => $from, 'hasta' => $to, 'propiedad' => $propertyId, 'moneda' => $currency]);
$kpis = [
    ['finance.kpi_collected', money($collected['neto'], $currency), t('finance.kpi_collected_help', ['in' => money($collected['ingresos'], $currency), 'out' => money($collected['reembolsos'], $currency)]), 'cash-stack'],
    ['finance.kpi_room_revenue', money($roomRevenue, $currency), t('finance.kpi_room_revenue_help'), 'house-check'],
    ['finance.kpi_charges', money($charges, $currency), t('finance.kpi_charges_help'), 'receipt'],
    ['finance.kpi_receivable', money($receivableTotal, $currency), t('finance.kpi_receivable_help', ['n' => count($receivables)]), 'hourglass-split'],
    ['finance.kpi_occupancy', $occupancy === null ? '—' : number_format($occupancy, 1, ',', '.') . ' %', t('finance.kpi_occupancy_help', ['n' => $occupiedNights, 'rooms' => $rooms]), 'pie-chart'],
    ['finance.kpi_adr', $adr === null ? '—' : money($adr, $currency), t('finance.kpi_adr_help'), 'moon-stars'],
    ['finance.kpi_revpar', $revpar === null ? '—' : money($revpar, $currency), t('finance.kpi_revpar_help'), 'graph-up'],
    ['finance.kpi_maintenance', money($maintenance, $currency), t('finance.kpi_maintenance_help'), 'tools'],
];
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h1 class="h4 mb-1"><?= e(t('nav.finance')) ?></h1>
        <p class="text-body-secondary small mb-0"><?= e(t('finance.intro', ['from' => fecha_dia($from), 'to' => fecha_dia($to)])) ?></p>
    </div>
    <div class="d-flex gap-2">
        <a class="btn btn-outline-secondary" href="<?= e(url('/finanzas/movimientos?' . $qs)) ?>"><i class="bi bi-list-ul me-1"></i><?= e(t('finance.movements')) ?></a>
        <a class="btn btn-primary" href="<?= e(url('/finanzas/caja')) ?>"><i class="bi bi-safe me-1"></i><?= e(t('finance.cash')) ?></a>
    </div>
</div>

<?php $action = '/finanzas'; require __DIR__ . '/_filters.php'; ?>

<div class="row g-3 mb-3">
    <?php foreach ($kpis as [$label, $value, $help, $icon]): ?>
        <div class="col-6 col-xl-3">
            <div class="card h-100"><div class="card-body">
                <div class="small text-body-secondary"><i class="bi bi-<?= e($icon) ?> me-1"></i><?= e(t($label)) ?></div>
                <div class="fs-4 fw-semibold kpi-value"><?= e($value) ?></div>
                <div class="small text-body-secondary"><?= e($help) ?></div>
            </div></div>
        </div>
    <?php endforeach; ?>
</div>

<div class="row g-3 mb-3">
    <div class="col-lg-8"><div class="card h-100"><div class="card-header"><?= e(t('finance.chart_collected')) ?></div>
        <div class="card-body"><div class="chart-box"><canvas data-chart="<?= e(json_encode($charts['collected'], JSON_UNESCAPED_UNICODE)) ?>" aria-label="<?= e(t('finance.chart_collected')) ?>" role="img"></canvas></div></div></div></div>
    <div class="col-lg-4"><div class="card h-100"><div class="card-header"><?= e(t('finance.by_method')) ?></div>
        <div class="card-body">
            <?php if ($hasMethods): ?><div class="chart-box"><canvas data-chart="<?= e(json_encode($charts['methods'], JSON_UNESCAPED_UNICODE)) ?>" aria-label="<?= e(t('finance.by_method')) ?>" role="img"></canvas></div>
            <?php else: ?><p class="text-body-secondary small mb-0"><?= e(t('finance.no_data')) ?></p><?php endif; ?>
        </div></div></div>
    <div class="col-lg-8"><div class="card h-100"><div class="card-header"><?= e(t('finance.chart_occupancy')) ?></div>
        <div class="card-body"><div class="chart-box"><canvas data-chart="<?= e(json_encode($charts['occupancy'], JSON_UNESCAPED_UNICODE)) ?>" aria-label="<?= e(t('finance.chart_occupancy')) ?>" role="img"></canvas></div></div></div></div>
    <div class="col-lg-4"><div class="card h-100"><div class="card-header"><?= e(t('finance.by_channel')) ?></div>
        <div class="card-body">
            <?php if ($hasChannels): ?><div class="chart-box"><canvas data-chart="<?= e(json_encode($charts['channels'], JSON_UNESCAPED_UNICODE)) ?>" aria-label="<?= e(t('finance.by_channel')) ?>" role="img"></canvas></div>
            <?php else: ?><p class="text-body-secondary small mb-0"><?= e(t('finance.no_data')) ?></p><?php endif; ?>
        </div></div></div>
</div>

<div class="row g-3">
    <div class="col-xl-8"><div class="card h-100">
        <div class="card-header d-flex justify-content-between"><span><?= e(t('finance.receivables')) ?></span><span class="fw-semibold"><?= e(money($receivableTotal, $currency)) ?></span></div>
        <div class="table-responsive"><table class="table table-sm table-hover align-middle mb-0">
            <thead class="table-light small"><tr><th><?= e(t('bookings.code')) ?></th><th><?= e(t('bookings.titular')) ?></th><th><?= e(t('bookings.room')) ?></th><th><?= e(t('finance.checkout_date')) ?></th><th class="text-end"><?= e(t('finance.account_total')) ?></th><th class="text-end"><?= e(t('finance.paid')) ?></th><th class="text-end"><?= e(t('finance.balance')) ?></th></tr></thead>
            <tbody>
            <?php foreach ($receivables as $r): ?>
                <tr>
                    <td><a class="font-monospace" href="<?= e(url('/reservas/' . $r['id'])) ?>"><?= e($r['codigo']) ?></a><div><?= booking_state_badge($r['estado']) ?></div></td>
                    <td><?= e($r['titular_nombre']) ?><?= $r['telefono'] ? '<div class="small text-body-secondary">' . e($r['telefono']) . '</div>' : '' ?></td>
                    <td class="small"><?= e($r['propiedad_codigo'] . ' · ' . $r['ambiente_numero']) ?></td>
                    <td class="small"><?= e(fecha_dia($r['fecha_salida'])) ?></td>
                    <td class="text-end small"><?= e(money($r['total_cuenta'], $r['moneda'])) ?></td>
                    <td class="text-end small"><?= e(money($r['cobrado'], $r['moneda'])) ?></td>
                    <td class="text-end fw-semibold text-danger"><?= e(money($r['total_cuenta'] - $r['cobrado'], $r['moneda'])) ?></td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$receivables): ?><tr><td colspan="7" class="text-center text-body-secondary py-3"><?= e(t('finance.no_receivables')) ?></td></tr><?php endif; ?>
            </tbody>
        </table></div>
    </div></div>
    <div class="col-xl-4"><div class="card h-100">
        <div class="card-header d-flex justify-content-between"><span><?= e(t('finance.deposits_held')) ?></span><span class="fw-semibold"><?= e(money($depositTotal, $currency)) ?></span></div>
        <ul class="list-group list-group-flush">
            <?php foreach ($deposits as $d): ?>
                <li class="list-group-item d-flex justify-content-between align-items-center small">
                    <span><a class="font-monospace" href="<?= e(url('/reservas/' . $d['id'])) ?>"><?= e($d['codigo']) ?></a> · <?= e($d['titular_nombre']) ?><br><?= booking_state_badge($d['estado']) ?></span>
                    <span class="fw-semibold"><?= e(money($d['retenido'], $currency)) ?></span>
                </li>
            <?php endforeach; ?>
            <?php if (!$deposits): ?><li class="list-group-item text-body-secondary small"><?= e(t('finance.no_deposits')) ?></li><?php endif; ?>
        </ul>
        <div class="card-footer small text-body-secondary"><?= e(t('finance.deposits_help')) ?></div>
    </div></div>
</div>
