<?php /** @var string $day @var string $currency @var array $summary @var ?array $closing @var string $cashierName */ ?>
<header class="d-flex justify-content-between align-items-start border-bottom pb-2 mb-3">
    <div>
        <div class="fw-semibold"><?= e(app_name()) ?></div>
        <h1 class="h4 mb-0"><?= e(t('finance.cash_report')) ?></h1>
        <div class="small text-body-secondary"><?= e(t('finance.cash_of', ['name' => $cashierName, 'date' => fecha_dia($day)])) ?> · <?= e($currency) ?></div>
    </div>
    <div class="text-end small">
        <?= e(t('guests.printed_on', ['date' => fecha(gmdate('Y-m-d H:i:s'))])) ?><br>
        <?= e(t('guests.printed_by', ['name' => auth_user()['nombre'] ?? ''])) ?>
    </div>
</header>
<?php require __DIR__ . '/_cash_summary.php'; ?>
<table class="table table-sm table-bordered print-table mb-3">
    <tr><th><?= e(t('finance.expected_cash')) ?></th><td><?= e(money($summary['efectivo'], $currency)) ?></td></tr>
    <tr><th><?= e(t('finance.other_methods')) ?></th><td><?= e(money($summary['otros'], $currency)) ?></td></tr>
    <?php if ($closing): ?>
        <tr><th><?= e(t('finance.counted_cash')) ?></th><td><?= e(money($closing['contado_efectivo'], $currency)) ?></td></tr>
        <tr><th><?= e(t('finance.difference')) ?></th><td><?= e(money($closing['diferencia'], $currency)) ?><?= $closing['nota'] ? ' · ' . e($closing['nota']) : '' ?></td></tr>
        <tr><th><?= e(t('finance.closing')) ?></th><td><?= e(t('finance.closed_by', ['name' => $closing['cerrado_nombre'] ?? '—', 'date' => fecha($closing['creado_en'])])) ?></td></tr>
    <?php else: ?>
        <tr><th><?= e(t('finance.closing')) ?></th><td><?= e(t('finance.not_closed')) ?></td></tr>
    <?php endif; ?>
</table>
<h2 class="h6"><?= e(t('finance.cash_movements')) ?></h2>
<table class="table table-sm table-bordered small mb-4">
    <thead><tr><th><?= e(t('finance.time')) ?></th><th><?= e(t('bookings.code')) ?></th><th><?= e(t('finance.type')) ?></th><th><?= e(t('finance.method')) ?></th><th><?= e(t('finance.reference')) ?></th><th class="text-end"><?= e(t('finance.amount')) ?></th></tr></thead>
    <tbody>
    <?php foreach (array_reverse($summary['movimientos']) as $p): ?>
        <tr><td><?= e(substr(fecha($p['fecha']), -5)) ?></td><td class="font-monospace"><?= e($p['reserva_codigo']) ?></td><td><?= e(t('payment.type.' . $p['tipo'])) ?><?= $p['anulado_en'] ? ' (' . e(t('finance.voided')) . ')' : '' ?></td><td><?= e(t('payment.method.' . $p['metodo'])) ?></td><td><?= e($p['referencia'] ?? '') ?></td><td class="text-end"><?= e(money($p['monto'], $p['moneda'])) ?></td></tr>
    <?php endforeach; ?>
    </tbody>
</table>
<div class="row mt-5 pt-4 small text-center">
    <div class="col-6"><div class="border-top pt-1"><?= e(t('finance.sign_cashier')) ?></div></div>
    <div class="col-6"><div class="border-top pt-1"><?= e(t('finance.sign_supervisor')) ?></div></div>
</div>
