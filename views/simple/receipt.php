<?php /** @var array $payment @var array $booking @var ?array $property @var float $balance @var string $number */
$neg = in_array($payment['tipo'], ['reembolso', 'devolucion_deposito'], true);
?>
<div class="receipt">
<header class="d-flex justify-content-between align-items-start border-bottom pb-2 mb-3">
    <div>
        <div class="fs-5 fw-semibold"><?= e($booking['propiedad_nombre']) ?></div>
        <?php if ($property): ?><div class="small"><?= e($property['direccion'] . ', ' . $property['ciudad']) ?><?= $property['telefono'] ? ' · ' . e(t('desk.phone_short')) . ' ' . e($property['telefono']) : '' ?></div><?php endif; ?>
    </div>
    <div class="text-end">
        <div class="h4 mb-0"><?= e(t($neg ? 'receipt.title_refund' : 'receipt.title')) ?></div>
        <div class="font-monospace"><?= e($number) ?></div>
        <div class="small"><?= e(fecha($payment['fecha'])) ?></div>
    </div>
</header>
<?php if ($payment['anulado_en']): ?><div class="alert alert-danger fw-semibold"><?= e(t('receipt.voided')) ?></div><?php endif; ?>
<table class="table table-sm table-bordered print-table">
    <tr><th class="w-25"><?= e(t($neg ? 'receipt.paid_to' : 'receipt.received_from')) ?></th><td><?= e($booking['titular_nombre']) ?></td></tr>
    <tr><th><?= e(t('receipt.amount')) ?></th><td class="fs-5 fw-semibold"><?= e(money($payment['monto'], $payment['moneda'])) ?></td></tr>
    <tr><th><?= e(t('receipt.concept')) ?></th><td><?= e(t('payment.type.' . $payment['tipo'])) ?> · <?= e(t('receipt.stay', ['room' => $booking['ambiente_numero'], 'from' => fecha_dia($booking['fecha_ingreso']), 'to' => fecha_dia($booking['fecha_salida'])])) ?> · <?= e(t('bookings.booking')) ?> <?= e($booking['codigo']) ?></td></tr>
    <tr><th><?= e(t('finance.method')) ?></th><td><?= e(t('payment.method.' . $payment['metodo'])) ?><?= $payment['referencia'] ? ' · ' . e($payment['referencia']) : '' ?></td></tr>
    <tr><th><?= e(t('receipt.balance')) ?></th><td><?= e($balance > 0 ? money($balance, $booking['moneda']) : t('desk.paid_up')) ?></td></tr>
    <tr><th><?= e(t('receipt.attended_by')) ?></th><td><?= e($payment['usuario'] ?? '—') ?></td></tr>
</table>
<p class="small text-body-secondary"><?= e(t('receipt.not_invoice')) ?></p>
<div class="row mt-5 pt-4 small text-center">
    <div class="col-6"><div class="border-top pt-1"><?= e(t('receipt.sign_desk')) ?></div></div>
    <div class="col-6"><div class="border-top pt-1"><?= e(t('receipt.sign_guest')) ?></div></div>
</div>
</div>
