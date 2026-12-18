<?php /** @var string $from @var string $to @var string $currency @var string $method @var int $propertyId @var array $currencies @var array $properties @var array $rows */
$in = $out = 0.0;
foreach ($rows as $p) {
    if ($p['anulado_en']) { continue; }
    in_array($p['tipo'], ['reembolso', 'devolucion_deposito'], true) ? $out += (float) $p['monto'] : $in += (float) $p['monto'];
}
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h1 class="h4 mb-1"><?= e(t('finance.movements')) ?></h1>
        <p class="text-body-secondary small mb-0"><?= e(t('finance.movements_intro')) ?></p>
    </div>
    <a class="btn btn-outline-secondary" href="<?= e(url('/finanzas?' . http_build_query(['desde' => $from, 'hasta' => $to, 'propiedad' => $propertyId, 'moneda' => $currency]))) ?>"><i class="bi bi-arrow-left me-1"></i><?= e(t('nav.finance')) ?></a>
</div>
<?php $action = '/finanzas/movimientos'; require __DIR__ . '/_filters.php'; ?>
<div class="card">
    <div class="card-header d-flex flex-wrap gap-3 small">
        <span><?= e(t('finance.total_in')) ?>: <strong><?= e(money($in, $currency)) ?></strong></span>
        <span><?= e(t('finance.total_out')) ?>: <strong><?= e(money($out, $currency)) ?></strong></span>
        <span class="text-body-secondary"><?= e(t('finance.rows', ['n' => count($rows)])) ?></span>
    </div>
    <div class="table-responsive"><table class="table table-sm table-hover align-middle mb-0">
        <thead class="table-light small"><tr><th><?= e(t('finance.date')) ?></th><th><?= e(t('bookings.code')) ?></th><th><?= e(t('bookings.titular')) ?></th><th><?= e(t('finance.type')) ?></th><th><?= e(t('finance.method')) ?></th><th><?= e(t('finance.reference')) ?></th><th><?= e(t('finance.cashier')) ?></th><th class="text-end"><?= e(t('finance.amount')) ?></th></tr></thead>
        <tbody>
        <?php foreach ($rows as $p): $neg = in_array($p['tipo'], ['reembolso', 'devolucion_deposito'], true); ?>
            <tr class="<?= $p['anulado_en'] ? 'text-decoration-line-through text-body-secondary' : '' ?>">
                <td class="small"><?= e(fecha($p['fecha'])) ?></td>
                <td><a class="font-monospace" href="<?= e(url('/reservas/' . $p['reserva_id'])) ?>"><?= e($p['reserva_codigo']) ?></a><div class="small text-body-secondary"><?= e($p['propiedad_codigo']) ?></div></td>
                <td class="small"><?= e($p['titular_nombre']) ?></td>
                <td class="small"><?= e(t('payment.type.' . $p['tipo'])) ?><?= $p['anulado_en'] ? ' <span class="badge text-bg-secondary">' . e(t('finance.voided')) . '</span>' : '' ?></td>
                <td class="small"><?= e(t('payment.method.' . $p['metodo'])) ?></td>
                <td class="small"><?= e($p['referencia'] ?? '') ?></td>
                <td class="small"><?= e($p['usuario'] ?? '—') ?></td>
                <td class="text-end <?= $neg ? 'text-danger' : '' ?>"><?= e(($neg ? '− ' : '') . money($p['monto'], $p['moneda'])) ?></td>
            </tr>
        <?php endforeach; ?>
        <?php if (!$rows): ?><tr><td colspan="8" class="text-center text-body-secondary py-4"><?= e(t('finance.no_movements')) ?></td></tr><?php endif; ?>
        </tbody>
    </table></div>
</div>
