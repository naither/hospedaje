<?php
/** @var array $booking @var array $guests @var array $movements @var string $checkinBy @var string $checkoutBy @var ?array $control @var array $received @var array $charges @var array $account */
$docTitle = t('stays.record');
require __DIR__ . '/_print_header.php';
$cur = $booking['moneda'];
$back = array_filter($movements, static fn ($m) => in_array($m['accion'], ['devolucion', 'perdida'], true));
$pendingDeposit = round($account['deposito_recibido'] - $account['deposito_devuelto'], 2);
?>
<table class="table table-sm table-bordered print-table mb-3">
    <tr><th><?= e(t('stays.real_checkin')) ?></th><td><?= e(fecha((string) $booking['checkin_en'])) ?> · <?= e($checkinBy) ?></td></tr>
    <tr><th><?= e(t('stays.real_checkout')) ?></th><td><?= e(fecha((string) $booking['checkout_en'])) ?><?= (int) $booking['salida_anticipada'] ? ' · ' . e(t('stays.early_departure')) : '' ?></td></tr>
    <tr><th><?= e(t('stays.handed_by')) ?></th><td><?= e((string) $booking['checkout_entregado_por']) ?></td></tr>
    <tr><th><?= e(t('stays.received_by')) ?></th><td><?= e($checkoutBy) ?></td></tr>
    <?php if ($booking['checkout_observaciones']): ?><tr><th><?= e(t('stays.room_condition')) ?></th><td><?= nl2br(e($booking['checkout_observaciones'])) ?></td></tr><?php endif; ?>
</table>

<h2 class="h6"><?= e(t('stays.step_inventory_out')) ?></h2>
<?php if ($control && $control['lineas']): ?>
    <table class="table table-sm table-bordered mb-3 small">
        <thead><tr><th><?= e(t('inventory.item')) ?></th><th class="text-center"><?= e(t('stays.received')) ?></th><th class="text-center"><?= e(t('stays.returned')) ?></th><th><?= e(t('inventory.note')) ?></th></tr></thead>
        <tbody>
        <?php foreach ($control['lineas'] as $l):
            $r = $received[$l['item_id']] ?? null;
            $diff = $r && ((int) $l['cantidad'] < (int) $r['cantidad'] || $l['estado'] !== $r['estado']); ?>
            <tr class="<?= $diff ? 'fw-semibold' : '' ?>">
                <td><?= e($l['descripcion']) ?><?= $diff ? ' ⚠' : '' ?></td>
                <td class="text-center"><?= $r ? (int) $r['cantidad'] . ' · ' . e(t('inventory.state.' . $r['estado'])) : '—' ?></td>
                <td class="text-center"><?= (int) $l['cantidad'] ?> · <?= e(t('inventory.state.' . $l['estado'])) ?></td>
                <td><?= e((string) $l['observacion']) ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
<?php else: ?><p class="small text-body-secondary"><?= e(t('stays.no_inventory_recorded')) ?></p><?php endif; ?>

<h2 class="h6"><?= e(t('stays.step_keys_back')) ?></h2>
<?php if ($back): ?>
    <ul class="small mb-3">
        <?php foreach ($back as $m): ?><li><?= e(t('credential.type.' . $m['tipo']) . ' ' . $m['identificador']) ?>: <?= e(t($m['accion'] === 'devolucion' ? 'stays.key_returned' : 'stays.key_lost')) ?></li><?php endforeach; ?>
    </ul>
<?php else: ?><p class="small text-body-secondary"><?= e(t('stays.none_delivered')) ?></p><?php endif; ?>

<h2 class="h6"><?= e(t('bookings.account')) ?></h2>
<table class="table table-sm table-bordered print-table mb-3 small">
    <tr><th><?= e(t('charges.lodging')) ?></th><td class="text-end"><?= e(money($booking['total'], $cur)) ?></td></tr>
    <?php foreach ($charges as $c): if ($c['anulado_en']) { continue; } ?>
        <tr><th><?= e($c['concepto']) ?></th><td class="text-end"><?= e(money($c['monto'], $c['moneda'])) ?></td></tr>
    <?php endforeach; ?>
    <tr><th><?= e(t('bookings.total')) ?></th><td class="text-end fw-semibold"><?= e(money($account['total'], $cur)) ?></td></tr>
    <tr><th><?= e(t('bookings.collected')) ?></th><td class="text-end"><?= e(money($account['cobrado'], $cur)) ?></td></tr>
    <tr><th><?= e(t('bookings.balance')) ?></th><td class="text-end fw-semibold"><?= e(money($account['saldo'], $cur)) ?></td></tr>
    <?php if ($account['deposito_recibido'] > 0): ?>
        <tr><th><?= e(t('bookings.deposit')) ?></th><td class="text-end"><?= e(t($pendingDeposit > 0 ? 'stays.deposit_kept_line' : 'stays.deposit_returned_line', ['amount' => money($account['deposito_recibido'], $cur)])) ?></td></tr>
    <?php endif; ?>
</table>

<p class="small"><?= e(t('stays.record_terms')) ?></p>

<div class="row mt-5 pt-4 small text-center">
    <div class="col-6"><div class="border-top pt-1"><?= e(t('stays.signature_handed')) ?></div></div>
    <div class="col-6"><div class="border-top pt-1"><?= e(t('stays.signature_received')) ?></div></div>
</div>
