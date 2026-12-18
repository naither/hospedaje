<?php
/** @var array $booking @var array $room @var array $guests @var array $held @var array $items @var array $received @var array $account @var array $charges */
$bid = (int) $booking['id'];
$cur = $booking['moneda'];
$states = label_options(Models\Inventory::STATES, 'inventory.state.');
$methods = label_options(Models\Payment::METHODS, 'payment.method.');
$pendingDeposit = round($account['deposito_recibido'] - $account['deposito_devuelto'], 2);
$early = $booking['fecha_salida'] > hoy();
// Lo escrito antes de un error se conserva para no repetirlo.
$oldInv = (array) old('inventario', []);
$oldCred = (array) old('credenciales', []);
$ov = static fn (array $a, int $id, string $k, mixed $def) => isset($a[$id][$k]) && is_scalar($a[$id][$k]) ? (string) $a[$id][$k] : (string) $def;
?>
<nav aria-label="breadcrumb"><ol class="breadcrumb small">
    <li class="breadcrumb-item"><a href="<?= e(url('/checkout')) ?>"><?= e(t('nav.checkout')) ?></a></li>
    <li class="breadcrumb-item"><a href="<?= e(url('/reservas/' . $bid)) ?>"><?= e($booking['codigo']) ?></a></li>
    <li class="breadcrumb-item active" aria-current="page"><?= e(t('stays.do_checkout')) ?></li>
</ol></nav>

<h1 class="h4 mb-1"><?= e(t('stays.checkout_of', ['code' => $booking['codigo']])) ?></h1>
<div class="text-body-secondary small mb-3">
    <?= e($booking['titular_nombre']) ?> · <?= e($booking['propiedad_nombre'] . ' · ' . $booking['ambiente_numero']) ?> ·
    <?= e(t('stays.real_checkin')) ?> <?= e(fecha((string) $booking['checkin_en'])) ?> · <?= e(t('bookings.check_out_date')) ?> <?= e(fecha_dia($booking['fecha_salida'])) ?>
</div>
<?php if ($early): ?>
    <div class="alert alert-info small"><i class="bi bi-info-circle me-1"></i><?= e(t('stays.early_help', ['date' => fecha_dia($booking['fecha_salida'])])) ?></div>
<?php endif; ?>

<form method="post" action="<?= e(url('/checkout/' . $bid)) ?>" novalidate data-confirm="<?= e(t('stays.checkout_confirm')) ?>">
    <?= csrf_field() ?>
    <div class="row g-3">
        <div class="col-xl-8">
            <!-- 1. Recepción del ambiente -->
            <div class="card mb-3">
                <div class="card-header bg-body fw-semibold">1. <?= e(t('stays.step_receive')) ?></div>
                <div class="card-body row g-3">
                    <div class="col-md-6"><?= form_input('entregado_por', t('stays.handed_by'), $booking['titular_nombre'], 'maxlength="120" required') ?></div>
                    <div class="col-md-6 small text-body-secondary d-flex align-items-end"><?= e(t('stays.handed_by_help')) ?></div>
                    <div class="col-12"><?= form_textarea('observaciones', t('stays.room_condition'), '', 2) ?></div>
                </div>
            </div>

            <!-- 2. Inventario -->
            <div class="card mb-3">
                <div class="card-header bg-body fw-semibold">2. <?= e(t('stays.step_inventory_out')) ?></div>
                <?php if ($items): ?>
                    <div class="table-responsive">
                        <table class="table table-sm align-middle mb-0 small">
                            <thead class="table-light"><tr>
                                <th><?= e(t('inventory.item')) ?></th><th class="text-center"><?= e(t('stays.received')) ?></th>
                                <th class="col-qty"><?= e(t('inventory.quantity')) ?></th><th class="col-state"><?= e(t('inventory.state_label')) ?></th>
                                <th><?= e(t('inventory.note')) ?></th>
                                <?php if (can('finanzas.cobrar')): ?><th class="col-charge"><?= e(t('stays.charge')) ?> <?= e($cur) ?></th><?php endif; ?>
                            </tr></thead>
                            <tbody>
                            <?php foreach ($items as $i):
                                $iid = (int) $i['id'];
                                $r = $received[$iid] ?? null; ?>
                                <tr data-inventory-row data-qty="<?= (int) ($r['cantidad'] ?? $i['cantidad']) ?>" data-state="<?= e($r['estado'] ?? $i['estado']) ?>">
                                    <td><?= e($i['descripcion']) ?>
                                        <?php if ($i['valor_referencial'] !== null): ?><div class="text-body-secondary"><?= e(t('inventory.ref_value')) ?>: <?= e(money($i['valor_referencial'], $i['moneda'] ?: $cur)) ?></div><?php endif; ?>
                                    </td>
                                    <td class="text-center text-nowrap"><?= $r ? (int) $r['cantidad'] . ' · ' . e(t('inventory.state.' . $r['estado'])) : '<span class="text-body-tertiary">—</span>' ?></td>
                                    <td><input class="form-control form-control-sm" type="number" min="0" max="9999" name="inventario[<?= $iid ?>][cantidad]" value="<?= e($ov($oldInv, $iid, 'cantidad', $i['cantidad'])) ?>" aria-label="<?= e(t('inventory.quantity')) ?>" data-inventory-qty></td>
                                    <td><select class="form-select form-select-sm" name="inventario[<?= $iid ?>][estado]" aria-label="<?= e(t('inventory.state_label')) ?>" data-inventory-state>
                                        <?php foreach ($states as $k => $l): ?><option value="<?= e($k) ?>" <?= $k === $ov($oldInv, $iid, 'estado', $i['estado']) ? 'selected' : '' ?>><?= e($l) ?></option><?php endforeach; ?>
                                    </select></td>
                                    <td><input class="form-control form-control-sm" name="inventario[<?= $iid ?>][observacion]" maxlength="255" value="<?= e($ov($oldInv, $iid, 'observacion', '')) ?>" aria-label="<?= e(t('inventory.note')) ?>"></td>
                                    <?php if (can('finanzas.cobrar')): ?><td><input class="form-control form-control-sm" name="inventario[<?= $iid ?>][cargo]" inputmode="decimal" value="<?= e($ov($oldInv, $iid, 'cargo', '')) ?>" aria-label="<?= e(t('stays.charge')) ?>"></td><?php endif; ?>
                                </tr>
                            <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <div class="card-footer bg-body small text-body-secondary"><?= e(t('stays.inventory_out_help')) ?></div>
                <?php else: ?>
                    <div class="card-body small text-body-secondary"><?= e(t('stays.no_inventory')) ?></div>
                <?php endif; ?>
            </div>

            <!-- 3. Llaves -->
            <div class="card mb-3">
                <div class="card-header bg-body fw-semibold">3. <?= e(t('stays.step_keys_back')) ?></div>
                <?php if ($held): ?>
                    <ul class="list-group list-group-flush">
                        <?php foreach ($held as $c): $cid = (int) $c['id']; ?>
                            <li class="list-group-item d-flex flex-wrap align-items-center gap-3">
                                <div class="flex-grow-1"><i class="bi bi-<?= e(credential_icon($c['tipo'])) ?> me-1"></i><?= e(t('credential.type.' . $c['tipo'])) ?> <span class="fw-semibold"><?= e($c['identificador']) ?></span></div>
                                <div class="form-check form-check-inline mb-0">
                                    <input class="form-check-input" type="radio" name="credenciales[<?= $cid ?>][accion]" value="devuelta" id="cr<?= $cid ?>d" <?= $ov($oldCred, $cid, 'accion', 'devuelta') !== 'perdida' ? 'checked' : '' ?>>
                                    <label class="form-check-label" for="cr<?= $cid ?>d"><?= e(t('stays.key_returned')) ?></label>
                                </div>
                                <div class="form-check form-check-inline mb-0">
                                    <input class="form-check-input" type="radio" name="credenciales[<?= $cid ?>][accion]" value="perdida" id="cr<?= $cid ?>p" <?= $ov($oldCred, $cid, 'accion', '') === 'perdida' ? 'checked' : '' ?>>
                                    <label class="form-check-label" for="cr<?= $cid ?>p"><?= e(t('stays.key_lost')) ?></label>
                                </div>
                                <?php if (can('finanzas.cobrar')): ?>
                                    <input class="form-control form-control-sm w-auto" name="credenciales[<?= $cid ?>][cargo]" inputmode="decimal" size="8" value="<?= e($ov($oldCred, $cid, 'cargo', '')) ?>" placeholder="<?= e(t('stays.charge') . ' ' . $cur) ?>" aria-label="<?= e(t('stays.charge')) ?>">
                                <?php endif; ?>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                    <div class="card-footer bg-body small text-body-secondary"><?= e(t('stays.keys_back_help')) ?></div>
                <?php else: ?>
                    <div class="card-body small text-body-secondary"><?= e(t('stays.no_keys_held')) ?></div>
                <?php endif; ?>
            </div>
        </div>

        <div class="col-xl-4">
            <!-- 4. Cuenta -->
            <div class="card mb-3">
                <div class="card-header bg-body fw-semibold">4. <?= e(t('stays.step_settle')) ?></div>
                <ul class="list-group list-group-flush small">
                    <li class="list-group-item d-flex justify-content-between"><span><?= e(t('charges.lodging')) ?></span><span><?= e(money($booking['total'], $cur)) ?></span></li>
                    <?php if ($account['cargos'] > 0): ?><li class="list-group-item d-flex justify-content-between"><span><?= e(t('charges.title')) ?></span><span><?= e(money($account['cargos'], $cur)) ?></span></li><?php endif; ?>
                    <li class="list-group-item d-flex justify-content-between"><span><?= e(t('bookings.collected')) ?></span><span class="text-success"><?= e(money($account['cobrado'], $cur)) ?></span></li>
                    <li class="list-group-item d-flex justify-content-between fw-semibold"><span><?= e(t('bookings.balance')) ?></span><span><?= e(money($account['saldo'], $cur)) ?></span></li>
                </ul>
                <div class="card-body border-top">
                    <?php if (can('finanzas.cobrar')): ?>
                        <label class="form-label small" for="pago_monto"><?= e(t('stays.final_payment')) ?></label>
                        <div class="input-group input-group-sm mb-1">
                            <input class="form-control" id="pago_monto" name="pago_monto" inputmode="decimal" value="<?= e((string) old('pago_monto', $account['saldo'] > 0 ? number_format($account['saldo'], 2, '.', '') : '')) ?>">
                            <span class="input-group-text"><?= e($cur) ?></span>
                            <select class="form-select" name="pago_metodo" aria-label="<?= e(t('bookings.method')) ?>"><?php foreach ($methods as $k => $m): ?><option value="<?= e($k) ?>"><?= e($m) ?></option><?php endforeach; ?></select>
                        </div>
                        <div class="form-text mb-3"><?= e(t('stays.final_payment_help')) ?></div>
                    <?php endif; ?>
                    <label class="form-label small" for="motivo_saldo"><?= e(t('stays.balance_reason')) ?></label>
                    <input class="form-control form-control-sm" id="motivo_saldo" name="motivo_saldo" maxlength="255" value="<?= e((string) old('motivo_saldo')) ?>">
                    <div class="form-text"><?= e(t('stays.balance_reason_help')) ?></div>
                </div>
                <?php if ($pendingDeposit > 0): ?>
                    <div class="card-body border-top">
                        <div class="small fw-semibold mb-2"><?= e(t('stays.deposit_held', ['amount' => money($pendingDeposit, $cur)])) ?></div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="deposito_accion" value="devolver" id="dep-dev" <?= old('deposito_accion') !== 'retener' ? 'checked' : '' ?>>
                            <label class="form-check-label small" for="dep-dev"><?= e(t('stays.deposit_return')) ?></label>
                        </div>
                        <select class="form-select form-select-sm my-1" name="deposito_metodo" aria-label="<?= e(t('bookings.method')) ?>"><?php foreach ($methods as $k => $m): ?><option value="<?= e($k) ?>"><?= e($m) ?></option><?php endforeach; ?></select>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="deposito_accion" value="retener" id="dep-ret" <?= old('deposito_accion') === 'retener' ? 'checked' : '' ?>>
                            <label class="form-check-label small" for="dep-ret"><?= e(t('stays.deposit_keep')) ?></label>
                        </div>
                        <input class="form-control form-control-sm mt-1" name="motivo_deposito" maxlength="255" value="<?= e((string) old('motivo_deposito')) ?>" placeholder="<?= e(t('stays.deposit_reason')) ?>" aria-label="<?= e(t('stays.deposit_reason')) ?>">
                    </div>
                <?php endif; ?>
            </div>

            <div class="card mb-3">
                <div class="card-body">
                    <p class="small text-body-secondary"><?= e(t('stays.checkout_effects')) ?></p>
                    <div class="d-grid gap-2">
                        <button class="btn btn-warning" type="submit"><i class="bi bi-box-arrow-right me-1"></i><?= e(t('stays.confirm_checkout')) ?></button>
                        <a class="btn btn-outline-secondary" href="<?= e(url('/reservas/' . $bid)) ?>"><?= e(t('common.cancel')) ?></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>
