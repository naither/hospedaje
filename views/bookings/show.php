<?php
/** @var array $booking @var array $guests @var array $history @var array $payments @var array $charges @var array $account @var array $transitions */
$bid = (int) $booking['id'];
$canManage = can('reservas.gestionar');
$closed = in_array($booking['estado'], Modules\BookingService::CLOSED, true);
$cur = $booking['moneda'];
$methods = label_options(Models\Payment::METHODS, 'payment.method.');
$types = ['anticipo', 'pago', 'deposito', 'devolucion_deposito'];
if (can('finanzas.gestionar')) {
    $types[] = 'reembolso';
}
?>
<nav aria-label="breadcrumb"><ol class="breadcrumb small">
    <li class="breadcrumb-item"><a href="<?= e(url('/reservas')) ?>"><?= e(t('nav.bookings')) ?></a></li>
    <li class="breadcrumb-item active" aria-current="page"><?= e($booking['codigo']) ?></li>
</ol></nav>

<div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
    <div>
        <h1 class="h4 mb-1"><span class="font-monospace"><?= e($booking['codigo']) ?></span> <?= booking_state_badge($booking['estado']) ?></h1>
        <div class="text-body-secondary small"><?= e(t('channel.' . $booking['canal_codigo'])) ?><?= $booking['codigo_externo'] ? ' · ' . e($booking['codigo_externo']) : '' ?></div>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <?php if (can('checkin.operar') && in_array($booking['estado'], Modules\StayService::CHECKIN_FROM, true)): ?>
            <a class="btn btn-success" href="<?= e(url('/checkin/' . $bid)) ?>"><i class="bi bi-box-arrow-in-right me-1"></i><?= e(t('stays.do_checkin')) ?></a>
        <?php endif; ?>
        <?php if (can('checkout.operar') && $booking['estado'] === 'en_alojamiento'): ?>
            <a class="btn btn-warning" href="<?= e(url('/checkout/' . $bid)) ?>"><i class="bi bi-box-arrow-right me-1"></i><?= e(t('stays.do_checkout')) ?></a>
        <?php endif; ?>
        <?php if ($booking['checkin_en']): ?>
            <a class="btn btn-outline-secondary" href="<?= e(url('/checkin/' . $bid . '/constancia')) ?>"><i class="bi bi-file-earmark-text me-1"></i><?= e(t('stays.certificate')) ?></a>
        <?php endif; ?>
        <?php if ($booking['checkout_en']): ?>
            <a class="btn btn-outline-secondary" href="<?= e(url('/checkout/' . $bid . '/acta')) ?>"><i class="bi bi-file-earmark-check me-1"></i><?= e(t('stays.record')) ?></a>
        <?php endif; ?>
        <?php if ($canManage && !$closed && $booking['estado'] !== 'en_alojamiento'): ?>
            <a class="btn btn-outline-primary" href="<?= e(url('/reservas/' . $bid . '/editar')) ?>"><i class="bi bi-pencil me-1"></i><?= e(t('bookings.modify')) ?></a>
        <?php endif; ?>
    </div>
</div>

<?php if ($closed && $booking['motivo_cierre']): ?>
    <div class="alert alert-secondary small"><?= e(t('bookings.closed_reason', ['reason' => $booking['motivo_cierre']])) ?></div>
<?php endif; ?>

<div class="row g-3">
    <div class="col-xl-8">
        <div class="card mb-3">
            <div class="card-body">
                <div class="row g-3 text-center text-md-start">
                    <div class="col-md-4"><div class="small text-body-secondary"><?= e(t('bookings.check_in_date')) ?></div><div class="fw-semibold"><?= e(fecha_dia($booking['fecha_ingreso'])) ?> · <?= e(substr($booking['hora_ingreso'], 0, 5)) ?></div></div>
                    <div class="col-md-4"><div class="small text-body-secondary"><?= e(t('bookings.check_out_date')) ?></div><div class="fw-semibold"><?= e(fecha_dia($booking['fecha_salida'])) ?> · <?= e(substr($booking['hora_salida'], 0, 5)) ?></div></div>
                    <div class="col-md-4"><div class="small text-body-secondary"><?= e(t('bookings.room')) ?></div><div class="fw-semibold"><a href="<?= e(url('/ambientes/' . $booking['ambiente_id'])) ?>"><?= e($booking['propiedad_nombre'] . ' · ' . $booking['ambiente_numero']) ?></a></div></div>
                    <div class="col-md-4"><div class="small text-body-secondary"><?= e(t('bookings.nights_label')) ?></div><div class="fw-semibold"><?= (int) $booking['noches'] ?></div></div>
                    <div class="col-md-4"><div class="small text-body-secondary"><?= e(t('bookings.guests_count')) ?></div><div class="fw-semibold"><?= (int) $booking['num_huespedes'] ?> / <?= (int) $booking['capacidad_max'] ?></div></div>
                    <div class="col-md-4"><div class="small text-body-secondary"><?= e(t('bookings.total')) ?></div><div class="fw-semibold"><?= e(money($booking['total'], $cur)) ?> <span class="small text-body-secondary fw-normal">(<?= e(money($booking['tarifa_noche'], $cur)) ?>/<?= e(t('bookings.night')) ?>)</span></div></div>
                </div>
                <?php if ($booking['checkin_en'] || $booking['checkout_en']): ?>
                    <hr>
                    <div class="row g-3 small">
                        <?php if ($booking['checkin_en']): ?><div class="col-md-6"><i class="bi bi-box-arrow-in-right text-success me-1"></i><?= e(t('stays.real_checkin')) ?>: <span class="fw-semibold"><?= e(fecha($booking['checkin_en'])) ?></span></div><?php endif; ?>
                        <?php if ($booking['checkout_en']): ?><div class="col-md-6"><i class="bi bi-box-arrow-right text-warning me-1"></i><?= e(t('stays.real_checkout')) ?>: <span class="fw-semibold"><?= e(fecha($booking['checkout_en'])) ?></span><?= (int) $booking['salida_anticipada'] ? ' · ' . e(t('stays.early_departure')) : '' ?></div><?php endif; ?>
                    </div>
                <?php endif; ?>
                <?php if ($booking['observaciones']): ?><hr><div class="small notice-text"><?= nl2br(e($booking['observaciones'])) ?></div><?php endif; ?>
            </div>
        </div>

        <div class="card mb-3" id="huespedes">
            <div class="card-header bg-body fw-semibold d-flex justify-content-between">
                <span><?= e(t('bookings.guests')) ?></span><span class="small text-body-secondary fw-normal"><?= count($guests) ?> / <?= (int) $booking['num_huespedes'] ?></span>
            </div>
            <ul class="list-group list-group-flush">
                <?php foreach ($guests as $g): ?>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <div>
                            <a href="<?= e(url('/huespedes/' . $g['id'])) ?>"><?= e($g['apellidos'] . ', ' . $g['nombres']) ?></a>
                            <?php if ($g['rol'] === 'titular'): ?><span class="badge text-bg-primary-subtle text-primary-emphasis ms-1"><?= e(t('bookings.titular')) ?></span><?php endif; ?>
                            <?php if ($g['verificado_en']): ?><span class="badge text-bg-success-subtle text-success-emphasis ms-1" title="<?= e(fecha($g['verificado_en'])) ?>"><i class="bi bi-person-check"></i> <?= e(t('stays.verified')) ?></span><?php endif; ?>
                            <div class="small text-body-secondary"><?= e(Models\DocumentType::label($g) . ' ' . Models\Guest::masked($g['numero_documento_fin']) . ' (' . $g['pais_emisor'] . ')') ?></div>
                        </div>
                        <?php if ($canManage && !$closed && $g['rol'] !== 'titular'): ?>
                            <form method="post" action="<?= e(url('/reservas/' . $bid . '/huespedes/quitar')) ?>" data-confirm="<?= e(t('common.confirm')) ?>">
                                <?= csrf_field() ?><input type="hidden" name="persona_id" value="<?= (int) $g['id'] ?>">
                                <button class="btn btn-sm btn-link text-danger" type="submit"><?= e(t('bookings.remove')) ?></button>
                            </form>
                        <?php endif; ?>
                    </li>
                <?php endforeach; ?>
            </ul>
            <?php if ($canManage && !$closed && count($guests) < (int) $booking['num_huespedes']): ?>
                <div class="card-body border-top" data-guest-picker data-api-guests="<?= e(url('/api/huespedes')) ?>" data-msg-no-guests="<?= e(t('bookings.no_guests_found')) ?>">
                    <form method="post" action="<?= e(url('/reservas/' . $bid . '/huespedes')) ?>" class="d-flex gap-2">
                        <?= csrf_field() ?>
                        <input type="hidden" name="persona_id" value="" data-guest-id>
                        <div class="flex-grow-1">
                            <input class="form-control" type="search" placeholder="<?= e(t('bookings.add_companion')) ?>" aria-label="<?= e(t('bookings.add_companion')) ?>" data-guest-search autocomplete="off">
                            <div class="list-group mt-1" data-guest-results></div>
                            <div class="small mt-1 d-none" data-guest-selected><i class="bi bi-person-check me-1"></i><span data-guest-name></span></div>
                        </div>
                        <button class="btn btn-outline-primary align-self-start" type="submit"><?= e(t('bookings.add')) ?></button>
                    </form>
                    <a class="small d-inline-block mt-2" href="<?= e(url('/huespedes/nuevo')) ?>" target="_blank" rel="noopener"><i class="bi bi-person-plus me-1"></i><?= e(t('bookings.register_guest')) ?></a>
                </div>
            <?php endif; ?>
        </div>

        <div class="card mb-3">
            <div class="card-header bg-body fw-semibold"><?= e(t('bookings.history')) ?></div>
            <ul class="list-group list-group-flush small">
                <?php foreach ($history as $h): $detail = json_decode((string) $h['detalle'], true) ?: []; ?>
                    <li class="list-group-item">
                        <div class="d-flex justify-content-between"><span class="fw-semibold"><?= e(t('bhist.' . $h['accion'])) ?></span><span class="text-body-secondary"><?= e(fecha($h['fecha'])) ?> · <?= e($h['usuario'] ?? t('bookings.system')) ?></span></div>
                        <?php if ($h['accion'] === 'estado'): ?>
                            <div><?= e(t('booking.state.' . ($detail['antes'] ?? ''))) ?> → <?= e(t('booking.state.' . ($detail['despues'] ?? ''))) ?></div>
                        <?php elseif ($h['accion'] === 'modificada'): ?>
                            <?php foreach ($detail as $field => $chg): ?>
                                <div><?= e(t('bfield.' . $field)) ?>: <span class="text-body-secondary"><?= e((string) ($chg['antes'] ?? '—')) ?></span> → <?= e((string) ($chg['despues'] ?? '—')) ?></div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="text-body-secondary"><?= e(implode(' · ', array_map(static fn ($k, $v) => is_scalar($v) ? "$v" : json_encode($v, JSON_UNESCAPED_UNICODE), array_keys($detail), $detail))) ?></div>
                        <?php endif; ?>
                        <?php if ($h['motivo']): ?><div class="fst-italic"><?= e(t('bookings.reason_label')) ?>: <?= e($h['motivo']) ?></div><?php endif; ?>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>

    <div class="col-xl-4">
        <?php if ($canManage && $transitions): ?>
            <div class="card mb-3">
                <div class="card-header bg-body fw-semibold"><?= e(t('bookings.change_state')) ?></div>
                <div class="card-body">
                    <form method="post" action="<?= e(url('/reservas/' . $bid . '/estado')) ?>">
                        <?= csrf_field() ?>
                        <select class="form-select mb-2" name="estado" aria-label="<?= e(t('bookings.change_state')) ?>">
                            <?php foreach ($transitions as $st): ?><option value="<?= e($st) ?>"><?= e(t('booking.action.' . $st)) ?></option><?php endforeach; ?>
                        </select>
                        <input class="form-control mb-2" name="motivo" maxlength="255" placeholder="<?= e(t('bookings.reason_placeholder')) ?>" aria-label="<?= e(t('bookings.reason_label')) ?>">
                        <button class="btn btn-outline-primary w-100" type="submit"><?= e(t('bookings.apply')) ?></button>
                        <div class="form-text"><?= e(t('bookings.state_help')) ?></div>
                    </form>
                </div>
            </div>
        <?php endif; ?>

        <div class="card mb-3" id="cuenta">
            <div class="card-header bg-body fw-semibold d-flex justify-content-between">
                <span><?= e(t('bookings.account')) ?></span><span class="badge text-bg-<?= ['pagado' => 'success', 'parcial' => 'warning', 'pendiente' => 'secondary', 'retenido' => 'info', 'sin_cobro' => 'light border'][$account['estado_pago']] ?? 'secondary' ?>"><?= e(t('paystate.' . $account['estado_pago'])) ?></span>
            </div>
            <ul class="list-group list-group-flush small">
                <li class="list-group-item d-flex justify-content-between"><span><?= e(t('charges.lodging')) ?></span><span><?= e(money($booking['total'], $cur)) ?></span></li>
                <?php if ($account['cargos'] > 0): ?>
                    <li class="list-group-item d-flex justify-content-between"><span><?= e(t('charges.title')) ?></span><span><?= e(money($account['cargos'], $cur)) ?></span></li>
                <?php endif; ?>
                <li class="list-group-item d-flex justify-content-between"><span><?= e(t('bookings.total')) ?></span><span class="fw-semibold"><?= e(money($account['total'], $cur)) ?></span></li>
                <li class="list-group-item d-flex justify-content-between"><span><?= e(t('bookings.collected')) ?></span><span class="text-success"><?= e(money($account['cobrado'], $cur)) ?></span></li>
                <li class="list-group-item d-flex justify-content-between fw-semibold"><span><?= e(t('bookings.balance')) ?></span><span><?= e(money($account['saldo'], $cur)) ?></span></li>
                <?php if ((float) $booking['deposito'] > 0 || $account['deposito_recibido'] > 0): ?>
                    <li class="list-group-item d-flex justify-content-between"><span><?= e(t('bookings.deposit')) ?></span><span><?= e(money($account['deposito_recibido'] - $account['deposito_devuelto'], $cur)) ?> / <?= e(money($booking['deposito'], $cur)) ?></span></li>
                <?php endif; ?>
            </ul>
            <?php if ($charges): ?>
                <div class="card-body border-top small">
                    <div class="fw-semibold mb-1"><?= e(t('charges.title')) ?></div>
                    <?php foreach ($charges as $c): ?>
                        <div class="d-flex justify-content-between align-items-start py-1 <?= $c['anulado_en'] ? 'text-decoration-line-through text-body-tertiary' : '' ?>">
                            <div><?= e($c['concepto']) ?>
                                <div class="text-body-secondary"><?= e(t('charges.origin.' . $c['origen'])) ?> · <?= e(fecha($c['fecha'])) ?> · <?= e($c['usuario'] ?? '') ?></div>
                                <?php if ($c['anulado_en']): ?><div class="text-danger text-decoration-none"><?= e(t('bookings.voided', ['reason' => $c['motivo_anulacion']])) ?></div><?php endif; ?>
                            </div>
                            <div class="text-end text-nowrap"><?= e(money($c['monto'], $c['moneda'])) ?>
                                <?php if (!$c['anulado_en'] && can('finanzas.gestionar')): ?>
                                    <form method="post" action="<?= e(url('/cargos/' . $c['id'] . '/anular')) ?>" class="mt-1" data-prompt-reason="<?= e(t('bookings.void_prompt')) ?>">
                                        <?= csrf_field() ?><input type="hidden" name="motivo" value="">
                                        <button class="btn btn-sm btn-link text-danger p-0" type="submit"><?= e(t('bookings.void')) ?></button>
                                    </form>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
            <span id="pagos"></span>
            <?php if ($payments): ?>
                <div class="card-body border-top small">
                    <?php foreach ($payments as $p): ?>
                        <div class="d-flex justify-content-between align-items-start py-1 <?= $p['anulado_en'] ? 'text-decoration-line-through text-body-tertiary' : '' ?>">
                            <div><?= e(t('payment.type.' . $p['tipo'])) ?> · <?= e(t('payment.method.' . $p['metodo'])) ?><?= $p['referencia'] ? ' · ' . e($p['referencia']) : '' ?>
                                <div class="text-body-secondary"><?= e(fecha($p['fecha'])) ?> · <?= e($p['usuario'] ?? '') ?></div>
                                <?php if ($p['anulado_en']): ?><div class="text-danger text-decoration-none"><?= e(t('bookings.voided', ['reason' => $p['motivo_anulacion']])) ?></div><?php endif; ?>
                            </div>
                            <div class="text-end"><?= e(money($p['monto'], $p['moneda'])) ?>
                                <?php if (!$p['anulado_en']): ?><div><a class="small" href="<?= e(url('/pagos/' . $p['id'] . '/recibo')) ?>" target="_blank" rel="noopener"><i class="bi bi-printer me-1"></i><?= e(t('receipt.print')) ?></a></div><?php endif; ?>
                                <?php if (!$p['anulado_en'] && can('finanzas.gestionar')): ?>
                                    <form method="post" action="<?= e(url('/pagos/' . $p['id'] . '/anular')) ?>" class="mt-1" data-prompt-reason="<?= e(t('bookings.void_prompt')) ?>">
                                        <?= csrf_field() ?><input type="hidden" name="motivo" value="">
                                        <button class="btn btn-sm btn-link text-danger p-0" type="submit"><?= e(t('bookings.void')) ?></button>
                                    </form>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
            <?php if (can('finanzas.cobrar') && !in_array($booking['estado'], ['cancelada', 'no_presentado'], true) || can('finanzas.gestionar')): ?>
                <div class="card-body border-top">
                    <form method="post" action="<?= e(url('/reservas/' . $bid . '/pagos')) ?>" class="row g-2">
                        <?= csrf_field() ?>
                        <div class="col-6"><select class="form-select form-select-sm" name="tipo" aria-label="<?= e(t('bookings.payment_type')) ?>"><?php foreach ($types as $tp): ?><option value="<?= e($tp) ?>" <?= $tp === ($account['cobrado'] > 0 ? 'pago' : 'anticipo') ? 'selected' : '' ?>><?= e(t('payment.type.' . $tp)) ?></option><?php endforeach; ?></select></div>
                        <div class="col-6"><input class="form-control form-control-sm" name="monto" inputmode="decimal" placeholder="<?= e(t('bookings.amount') . ' ' . $cur) ?>" aria-label="<?= e(t('bookings.amount')) ?>" required></div>
                        <div class="col-6"><select class="form-select form-select-sm" name="metodo" aria-label="<?= e(t('bookings.method')) ?>"><?php foreach ($methods as $k => $m): ?><option value="<?= e($k) ?>"><?= e($m) ?></option><?php endforeach; ?></select></div>
                        <div class="col-6"><input class="form-control form-control-sm" name="referencia" maxlength="100" placeholder="<?= e(t('bookings.reference')) ?>" aria-label="<?= e(t('bookings.reference')) ?>"></div>
                        <div class="col-12 d-grid"><button class="btn btn-sm btn-outline-success" type="submit"><i class="bi bi-cash me-1"></i><?= e(t('bookings.register_payment')) ?></button></div>
                    </form>
                </div>
            <?php endif; ?>
            <?php if (can('finanzas.cobrar') && !in_array($booking['estado'], ['cancelada', 'no_presentado'], true)): ?>
                <div class="card-body border-top">
                    <form method="post" action="<?= e(url('/reservas/' . $bid . '/cargos')) ?>" class="row g-2">
                        <?= csrf_field() ?>
                        <div class="col-7"><input class="form-control form-control-sm" name="concepto" maxlength="150" required placeholder="<?= e(t('charges.concept')) ?>" aria-label="<?= e(t('charges.concept')) ?>"></div>
                        <div class="col-5"><input class="form-control form-control-sm" name="monto" inputmode="decimal" required placeholder="<?= e(t('bookings.amount') . ' ' . $cur) ?>" aria-label="<?= e(t('bookings.amount')) ?>"></div>
                        <div class="col-12 d-grid"><button class="btn btn-sm btn-outline-secondary" type="submit"><i class="bi bi-plus-lg me-1"></i><?= e(t('charges.add')) ?></button></div>
                    </form>
                </div>
            <?php endif; ?>
        </div>

        <?php if (delivered(6) && (can('incidentes.reportar') || $incidents)): ?>
            <div class="card mb-3">
                <div class="card-header bg-body fw-semibold"><?= e(t('incidents.title')) ?></div>
                <?php if ($incidents): ?>
                    <ul class="list-group list-group-flush small">
                        <?php foreach ($incidents as $i): ?>
                            <li class="list-group-item d-flex justify-content-between"><a class="font-monospace" href="<?= e(url('/incidentes/' . $i['id'])) ?>"><?= e($i['codigo']) ?></a><?= status_badge(Models\Incident::STATE_COLORS[$i['estado']], t('incident.state.' . $i['estado'])) ?></li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
                <?php if (can('incidentes.reportar')): ?>
                    <div class="card-body"><a class="btn btn-sm btn-outline-danger w-100" href="<?= e(url('/incidentes/nuevo?reserva=' . $bid)) ?>"><i class="bi bi-exclamation-octagon me-1"></i><?= e(t('incidents.new')) ?></a></div>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <div class="card mb-3">
            <div class="card-body small text-body-secondary"><?= e(t('bookings.created_info', ['date' => fecha($booking['creado_en'])])) ?></div>
        </div>
    </div>
</div>
