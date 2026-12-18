<?php /** @var string $day @var int $userId @var string $currency @var bool $supervisor @var array $cashiers @var array $currencies
 *  @var array $summary @var ?array $closing @var array $history @var string $cashierName */
$qs = http_build_query(['fecha' => $day, 'usuario' => $userId, 'moneda' => $currency]);
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h1 class="h4 mb-1"><?= e(t('finance.cash')) ?></h1>
        <p class="text-body-secondary small mb-0"><?= e(t($supervisor ? 'finance.cash_intro_supervisor' : 'finance.cash_intro')) ?></p>
    </div>
    <div class="d-flex gap-2">
        <?php if (can('finanzas.ver')): ?><a class="btn btn-outline-secondary" href="<?= e(url('/finanzas')) ?>"><i class="bi bi-arrow-left me-1"></i><?= e(t('nav.finance')) ?></a><?php endif; ?>
        <a class="btn btn-outline-primary" href="<?= e(url('/finanzas/caja?' . $qs . '&imprimir=1')) ?>" target="_blank" rel="noopener"><i class="bi bi-printer me-1"></i><?= e(t('finance.print')) ?></a>
    </div>
</div>

<form class="card card-body mb-3" method="get" action="<?= e(url('/finanzas/caja')) ?>">
    <div class="row g-2 align-items-end">
        <div class="col-6 col-md-3"><label class="form-label small" for="fecha"><?= e(t('finance.date')) ?></label><input class="form-control" type="date" id="fecha" name="fecha" value="<?= e($day) ?>" max="<?= e(hoy()) ?>"></div>
        <?php if ($supervisor): ?>
        <div class="col-6 col-md-4"><label class="form-label small" for="usuario"><?= e(t('finance.cashier')) ?></label>
            <select class="form-select" id="usuario" name="usuario"><?php foreach ($cashiers as $c): ?><option value="<?= (int) $c['id'] ?>" <?= (int) $c['id'] === $userId ? 'selected' : '' ?>><?= e($c['nombre']) ?></option><?php endforeach; ?></select></div>
        <?php endif; ?>
        <div class="col-6 col-md-2"><label class="form-label small" for="moneda"><?= e(t('finance.currency')) ?></label>
            <select class="form-select" id="moneda" name="moneda"><?php foreach ($currencies as $c): ?><option <?= $c === $currency ? 'selected' : '' ?>><?= e($c) ?></option><?php endforeach; ?></select></div>
        <div class="col d-flex justify-content-end"><button class="btn btn-secondary" type="submit"><?= e(t('finance.show')) ?></button></div>
    </div>
</form>

<div class="row g-3">
    <div class="col-xl-8">
        <div class="card mb-3">
            <div class="card-header"><?= e(t('finance.cash_of', ['name' => $cashierName, 'date' => fecha_dia($day)])) ?></div>
            <div class="card-body">
                <?php require __DIR__ . '/_cash_summary.php'; ?>
                <div class="d-flex flex-wrap gap-4">
                    <div><div class="small text-body-secondary"><?= e(t('finance.expected_cash')) ?></div><div class="fs-4 fw-semibold"><?= e(money($summary['efectivo'], $currency)) ?></div></div>
                    <div><div class="small text-body-secondary"><?= e(t('finance.other_methods')) ?></div><div class="fs-4 fw-semibold"><?= e(money($summary['otros'], $currency)) ?></div></div>
                </div>
            </div>
        </div>
        <div class="card">
            <div class="card-header"><?= e(t('finance.cash_movements')) ?></div>
            <div class="table-responsive"><table class="table table-sm align-middle mb-0">
                <thead class="table-light small"><tr><th><?= e(t('finance.time')) ?></th><th><?= e(t('bookings.code')) ?></th><th><?= e(t('finance.type')) ?></th><th><?= e(t('finance.method')) ?></th><th class="text-end"><?= e(t('finance.amount')) ?></th></tr></thead>
                <tbody>
                <?php foreach (array_reverse($summary['movimientos']) as $p): ?>
                    <tr class="<?= $p['anulado_en'] ? 'text-decoration-line-through text-body-secondary' : '' ?>">
                        <td class="small"><?= e(substr(fecha($p['fecha']), -5)) ?></td>
                        <td><a class="font-monospace" href="<?= e(url('/reservas/' . $p['reserva_id'])) ?>"><?= e($p['reserva_codigo']) ?></a></td>
                        <td class="small"><?= e(t('payment.type.' . $p['tipo'])) ?></td>
                        <td class="small"><?= e(t('payment.method.' . $p['metodo'])) ?></td>
                        <td class="text-end"><?= e(money($p['monto'], $p['moneda'])) ?></td>
                    </tr>
                <?php endforeach; ?>
                <?php if (!$summary['movimientos']): ?><tr><td colspan="5" class="text-center text-body-secondary py-3"><?= e(t('finance.no_movements')) ?></td></tr><?php endif; ?>
                </tbody>
            </table></div>
        </div>
    </div>
    <div class="col-xl-4">
        <div class="card mb-3">
            <div class="card-header"><?= e(t('finance.closing')) ?></div>
            <div class="card-body">
            <?php if ($closing): ?>
                <dl class="row small mb-0">
                    <dt class="col-6"><?= e(t('finance.expected_cash')) ?></dt><dd class="col-6 text-end"><?= e(money($closing['esperado_efectivo'], $currency)) ?></dd>
                    <dt class="col-6"><?= e(t('finance.counted_cash')) ?></dt><dd class="col-6 text-end"><?= e(money($closing['contado_efectivo'], $currency)) ?></dd>
                    <dt class="col-6"><?= e(t('finance.difference')) ?></dt><dd class="col-6 text-end fw-semibold <?= (float) $closing['diferencia'] == 0.0 ? 'text-success' : 'text-danger' ?>"><?= e(money($closing['diferencia'], $currency)) ?></dd>
                    <?php if ($closing['nota']): ?><dt class="col-12"><?= e(t('finance.note')) ?></dt><dd class="col-12"><?= e($closing['nota']) ?></dd><?php endif; ?>
                    <dd class="col-12 text-body-secondary mb-0"><?= e(t('finance.closed_by', ['name' => $closing['cerrado_nombre'] ?? '—', 'date' => fecha($closing['creado_en'])])) ?></dd>
                </dl>
                <?php if ((float) $summary['efectivo'] !== (float) $closing['esperado_efectivo']): ?>
                    <div class="alert alert-warning small mt-3 mb-0"><?= e(t('finance.changed_after_close', ['now' => money($summary['efectivo'], $currency)])) ?></div>
                <?php endif; ?>
            <?php elseif (!Controllers\FinanceController::canClose()): ?>
                <p class="small text-body-secondary mb-0"><?= e(t('finance.not_closed')) ?></p>
            <?php elseif ($day > hoy()): ?>
                <p class="small text-body-secondary mb-0"><?= e(t('finance.err_future')) ?></p>
            <?php else: ?>
                <form method="post" action="<?= e(url('/finanzas/caja/cerrar')) ?>" data-confirm="<?= e(t('finance.close_confirm')) ?>">
                    <?= csrf_field() ?>
                    <input type="hidden" name="fecha" value="<?= e($day) ?>"><input type="hidden" name="usuario" value="<?= (int) $userId ?>"><input type="hidden" name="moneda" value="<?= e($currency) ?>">
                    <p class="small text-body-secondary"><?= e(t('finance.close_help')) ?></p>
                    <?= form_input('contado', t('finance.counted_cash') . ' (' . $currency . ')', old('contado'), 'type="number" step="0.01" min="0" required inputmode="decimal"') ?>
                    <?= form_textarea('nota', t('finance.note'), old('nota'), 2) ?>
                    <button class="btn btn-primary w-100" type="submit"><i class="bi bi-lock me-1"></i><?= e(t('finance.close_cash')) ?></button>
                </form>
            <?php endif; ?>
            </div>
        </div>
        <div class="card">
            <div class="card-header"><?= e(t('finance.recent_closings')) ?></div>
            <ul class="list-group list-group-flush small">
                <?php foreach ($history as $h): ?>
                    <li class="list-group-item d-flex justify-content-between">
                        <a href="<?= e(url('/finanzas/caja?' . http_build_query(['fecha' => $h['fecha'], 'usuario' => $h['usuario_id'], 'moneda' => $h['moneda']]))) ?>"><?= e(fecha_dia($h['fecha']) . ' · ' . $h['cajero']) ?></a>
                        <span class="<?= (float) $h['diferencia'] == 0.0 ? 'text-success' : 'text-danger' ?>"><?= e(money($h['diferencia'], $h['moneda'])) ?></span>
                    </li>
                <?php endforeach; ?>
                <?php if (!$history): ?><li class="list-group-item text-body-secondary"><?= e(t('finance.no_closings')) ?></li><?php endif; ?>
            </ul>
        </div>
    </div>
</div>
