<?php
/** @var array $booking @var array $room @var array $guests @var array $blockers @var array $notices @var array $seen @var array $credentials @var array $items @var array $account @var array $riskPending @var array $riskAccepted @var string $riskOwner */
$bid = (int) $booking['id'];
$cur = $booking['moneda'];
$ready = $blockers === [];
$self = '/checkin/' . $bid;
$states = label_options(Models\Inventory::STATES, 'inventory.state.');
$oldVer = array_map('intval', (array) old('verificado', []));
$oldCred = array_map('intval', (array) old('credenciales', []));
$oldInv = (array) old('inventario', []);
$ov = static fn (int $id, string $k, mixed $def) => isset($oldInv[$id][$k]) && is_scalar($oldInv[$id][$k]) ? (string) $oldInv[$id][$k] : (string) $def;
?>
<nav aria-label="breadcrumb"><ol class="breadcrumb small">
    <li class="breadcrumb-item"><a href="<?= e(url('/checkin')) ?>"><?= e(t('nav.checkin')) ?></a></li>
    <li class="breadcrumb-item"><a href="<?= e(url('/reservas/' . $bid)) ?>"><?= e($booking['codigo']) ?></a></li>
    <li class="breadcrumb-item active" aria-current="page"><?= e(t('stays.do_checkin')) ?></li>
</ol></nav>

<div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
    <div>
        <h1 class="h4 mb-1"><?= e(t('stays.checkin_of', ['code' => $booking['codigo']])) ?></h1>
        <div class="text-body-secondary small">
            <?= e($booking['titular_nombre']) ?> · <?= e($booking['propiedad_nombre'] . ' · ' . $booking['ambiente_numero']) ?> ·
            <?= e(fecha_dia($booking['fecha_ingreso'])) ?> → <?= e(fecha_dia($booking['fecha_salida'])) ?> (<?= e(t('bookings.nights', ['n' => $booking['noches']])) ?>)
        </div>
    </div>
    <div><?= room_state_badge($room['estado']) ?></div>
</div>

<?php if (!$ready): ?>
    <div class="alert alert-warning">
        <div class="fw-semibold mb-1"><i class="bi bi-exclamation-triangle me-1"></i><?= e(t('stays.pending_title')) ?></div>
        <ul class="mb-0 small">
            <?php foreach ($blockers as [$key, $params]): ?><li><?= e(t($key, $params)) ?></li><?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<?php foreach ($riskPending as $rg): $graves = Modules\GuestRiskService::graveIncidents((int) $rg['id']); ?>
    <div class="card border-danger mb-3">
        <div class="card-header bg-danger text-white fw-semibold"><i class="bi bi-exclamation-octagon me-1"></i><?= e(t('risk.guest_title', ['name' => $rg['nombres'] . ' ' . $rg['apellidos']])) ?></div>
        <div class="card-body">
            <p class="mb-2"><?= e(t('risk.guest_explain')) ?></p>
            <ul class="mb-3">
                <?php foreach ($graves as $gi): ?><li><?= e(t('risk.grave_item', ['cat' => t('incident.cat.' . $gi['categoria']), 'date' => fecha($gi['fecha_hecho'])])) ?><?php if (can('incidentes.ver')): ?> · <a href="<?= e(url('/incidentes/' . $gi['id'])) ?>"><?= e($gi['codigo']) ?></a><?php endif; ?></li><?php endforeach; ?>
            </ul>
            <form method="post" action="<?= e(url('/checkin/' . $bid . '/riesgo')) ?>" class="row g-2">
                <?= csrf_field() ?>
                <input type="hidden" name="persona_id" value="<?= (int) $rg['id'] ?>">
                <div class="col-md-6"><?= form_input('responsable', t('risk.responsible'), (string) old('responsable', $riskOwner), 'maxlength="150" required') ?></div>
                <div class="col-md-6"><?= form_select('medio', t('risk.channel'), label_options(Modules\GuestRiskService::ACCEPT_CHANNELS, 'risk.channel.'), (string) old('medio', 'telefono')) ?></div>
                <div class="col-12"><?= form_input('nota', t('risk.note'), (string) old('nota'), 'maxlength="500"') ?></div>
                <div class="col-12 form-check ms-1"><input class="form-check-input" type="checkbox" name="confirmo" value="1" id="confirmo<?= (int) $rg['id'] ?>" required>
                    <label class="form-check-label" for="confirmo<?= (int) $rg['id'] ?>"><?= e(t('risk.confirm_label')) ?></label></div>
                <div class="col-12"><button class="btn btn-danger" type="submit"><?= e(t('risk.accept_button')) ?></button>
                    <a class="btn btn-outline-secondary ms-2" href="<?= e(url('/reservas/' . $bid)) ?>"><?= e(t('risk.do_not_admit')) ?></a></div>
            </form>
        </div>
    </div>
<?php endforeach; ?>
<?php foreach ($riskAccepted as $ra): ?>
    <div class="alert alert-warning small"><i class="bi bi-person-check me-1"></i><?= e(t('risk.accepted_line', ['name' => $ra['persona'], 'who' => $ra['responsable'], 'channel' => t('risk.channel.' . $ra['medio']), 'date' => fecha($ra['fecha']), 'user' => $ra['usuario'] ?? '—'])) ?></div>
<?php endforeach; ?>

<div class="row g-3">
    <div class="col-xl-8">
        <!-- 1. Huéspedes -->
        <div class="card mb-3" id="huespedes">
            <div class="card-header bg-body fw-semibold d-flex justify-content-between">
                <span>1. <?= e(t('stays.step_guests')) ?></span>
                <span class="small fw-normal text-body-secondary"><?= count($guests) ?> / <?= (int) $booking['num_huespedes'] ?></span>
            </div>
            <ul class="list-group list-group-flush">
                <?php foreach ($guests as $g): ?>
                    <li class="list-group-item">
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                            <div>
                                <a href="<?= e(url('/huespedes/' . $g['id'])) ?>" target="_blank" rel="noopener"><?= e($g['apellidos'] . ', ' . $g['nombres']) ?> <i class="bi bi-box-arrow-up-right small"></i></a>
                                <?php if ($g['rol'] === 'titular'): ?><span class="badge text-bg-primary-subtle text-primary-emphasis ms-1"><?= e(t('bookings.titular')) ?></span><?php endif; ?>
                                <div class="small text-body-secondary"><?= e(Models\DocumentType::label($g) . ' ' . Models\Guest::masked($g['numero_documento_fin']) . ' (' . $g['pais_emisor'] . ')') ?></div>
                            </div>
                            <div class="d-flex flex-wrap align-items-center gap-3">
                                <?php if ($g['consentimiento']): ?>
                                    <span class="small text-success"><i class="bi bi-check-circle me-1"></i><?= e(t('stays.consent_ok')) ?></span>
                                <?php elseif (can('huespedes.gestionar')): ?>
                                    <form method="post" action="<?= e(url('/huespedes/' . $g['id'] . '/consentimiento')) ?>" data-confirm="<?= e(t('stays.consent_confirm')) ?>">
                                        <?= csrf_field() ?><input type="hidden" name="volver" value="<?= e($self) ?>">
                                        <button class="btn btn-sm btn-outline-danger" type="submit"><i class="bi bi-shield-check me-1"></i><?= e(t('stays.consent_record')) ?></button>
                                    </form>
                                <?php else: ?>
                                    <span class="small text-danger"><?= e(t('stays.consent_missing')) ?></span>
                                <?php endif; ?>
                                <div class="form-check mb-0">
                                    <input class="form-check-input" type="checkbox" name="verificado[]" value="<?= (int) $g['id'] ?>" id="ver<?= (int) $g['id'] ?>" form="checkin-form" <?= in_array((int) $g['id'], $oldVer, true) ? 'checked' : '' ?>>
                                    <label class="form-check-label small" for="ver<?= (int) $g['id'] ?>"><?= e(t('stays.doc_seen')) ?></label>
                                </div>
                            </div>
                        </div>
                    </li>
                <?php endforeach; ?>
            </ul>
            <?php if (can('reservas.gestionar') && count($guests) < (int) $booking['num_huespedes']): ?>
                <div class="card-body border-top" data-guest-picker data-api-guests="<?= e(url('/api/huespedes')) ?>" data-msg-no-guests="<?= e(t('bookings.no_guests_found')) ?>">
                    <form method="post" action="<?= e(url('/reservas/' . $bid . '/huespedes')) ?>" class="d-flex gap-2">
                        <?= csrf_field() ?><input type="hidden" name="volver" value="<?= e($self) ?>">
                        <input type="hidden" name="persona_id" value="" data-guest-id>
                        <div class="flex-grow-1">
                            <input class="form-control" type="search" placeholder="<?= e(t('bookings.add_companion')) ?>" aria-label="<?= e(t('bookings.add_companion')) ?>" data-guest-search autocomplete="off">
                            <div class="list-group mt-1" data-guest-results></div>
                            <div class="small mt-1 d-none" data-guest-selected><i class="bi bi-person-check me-1"></i><span data-guest-name></span></div>
                        </div>
                        <button class="btn btn-outline-primary align-self-start" type="submit"><?= e(t('bookings.add')) ?></button>
                    </form>
                    <a class="small d-inline-block mt-2" href="<?= e(url('/huespedes/nuevo')) ?>" target="_blank" rel="noopener"><i class="bi bi-person-plus me-1"></i><?= e(t('bookings.register_guest')) ?></a>
                    <div class="form-text"><?= e(t('stays.fewer_guests_help')) ?></div>
                </div>
            <?php endif; ?>
            <div class="card-footer bg-body small text-body-secondary"><?= e(t('stays.doc_seen_help')) ?></div>
        </div>

        <!-- 2. Alertas -->
        <div class="card mb-3" id="avisos">
            <div class="card-header bg-body fw-semibold">2. <?= e(t('stays.step_alerts')) ?></div>
            <?php if (!$notices): ?>
                <div class="card-body small text-success"><i class="bi bi-check-circle me-1"></i><?= e(t('stays.no_notices')) ?></div>
            <?php elseif (!can('alertas.ver_aviso')): ?>
                <div class="card-body small text-danger"><?= e(t('stays.notices_no_permission')) ?></div>
            <?php else: ?>
                <div class="card-body">
                    <?php foreach ($notices as $n): $seenIt = in_array((int) $n['id'], $seen, true); ?>
                        <div class="alert-notice level-<?= e($n['nivel']) ?> bg-body-tertiary rounded p-2 mb-2 small">
                            <div class="d-flex justify-content-between flex-wrap gap-1">
                                <span class="fw-semibold"><?= e($n['persona_nombre']) ?></span>
                                <span><?= status_badge(Models\Alert::LEVEL_COLORS[$n['nivel']], t('alert.level.' . $n['nivel'])) ?><?= $n['estado'] === 'en_revision' ? ' ' . status_badge('warning', t('alert.state.en_revision')) : '' ?><?= $seenIt ? ' <i class="bi bi-eye text-success" title="' . e(t('stays.notice_seen')) . '"></i>' : '' ?></span>
                            </div>
                            <div><?= e($n['resumen']) ?></div>
                        </div>
                    <?php endforeach; ?>
                    <p class="small text-body-secondary mb-2"><?= e(t('stays.notices_help')) ?></p>
                    <?php if (count(array_intersect(array_map('intval', array_column($notices, 'id')), $seen)) < count($notices)): ?>
                        <form method="post" action="<?= e(url('/checkin/' . $bid . '/avisos')) ?>" class="d-flex flex-wrap gap-2">
                            <?= csrf_field() ?>
                            <input class="form-control form-control-sm flex-grow-1 w-auto" name="nota" maxlength="255" placeholder="<?= e(t('stays.notice_note')) ?>" aria-label="<?= e(t('stays.notice_note')) ?>">
                            <button class="btn btn-sm btn-warning" type="submit"><i class="bi bi-eye me-1"></i><?= e(t('stays.notice_record')) ?></button>
                        </form>
                    <?php else: ?>
                        <div class="small text-success"><i class="bi bi-check-circle me-1"></i><?= e(t('stays.notice_all_seen')) ?></div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>

        <form method="post" action="<?= e(url($self)) ?>" id="checkin-form" novalidate>
            <?= csrf_field() ?>
            <!-- 3. Llaves -->
            <div class="card mb-3">
                <div class="card-header bg-body fw-semibold">3. <?= e(t('stays.step_keys')) ?></div>
                <div class="card-body">
                    <?php if ($credentials): ?>
                        <div class="row g-2">
                            <?php foreach ($credentials as $c): ?>
                                <div class="col-sm-6 col-lg-4">
                                    <div class="form-check border rounded py-2 ps-5 pe-3">
                                        <input class="form-check-input" type="checkbox" name="credenciales[]" value="<?= (int) $c['id'] ?>" id="cred<?= (int) $c['id'] ?>" <?= in_array((int) $c['id'], $oldCred, true) ? 'checked' : '' ?>>
                                        <label class="form-check-label" for="cred<?= (int) $c['id'] ?>"><i class="bi bi-<?= e(credential_icon($c['tipo'])) ?> me-1"></i><?= e(t('credential.type.' . $c['tipo'])) ?> <span class="fw-semibold"><?= e($c['identificador']) ?></span></label>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <div class="small text-body-secondary"><?= e(t('stays.no_keys')) ?>
                            <?php if (can('inventario.ver')): ?><a href="<?= e(url('/inventario/ambiente/' . $room['id'] . '#credenciales')) ?>"><?= e(t('stays.manage_keys')) ?></a><?php endif; ?></div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- 4. Inventario -->
            <div class="card mb-3">
                <div class="card-header bg-body fw-semibold">4. <?= e(t('stays.step_inventory_in')) ?></div>
                <?php if ($items): ?>
                    <div class="table-responsive">
                        <table class="table table-sm align-middle mb-0 small">
                            <thead class="table-light"><tr><th><?= e(t('inventory.item')) ?></th><th class="col-qty"><?= e(t('inventory.quantity')) ?></th><th class="col-state"><?= e(t('inventory.state_label')) ?></th><th><?= e(t('inventory.note')) ?></th></tr></thead>
                            <tbody>
                            <?php foreach ($items as $i): $iid = (int) $i['id']; ?>
                                <tr>
                                    <td><?= e($i['descripcion']) ?><div class="text-body-secondary"><?= e(t('inventory.category.' . $i['categoria'])) ?></div></td>
                                    <td><input class="form-control form-control-sm" type="number" min="0" max="9999" name="inventario[<?= $iid ?>][cantidad]" value="<?= e($ov($iid, 'cantidad', $i['cantidad'])) ?>" aria-label="<?= e(t('inventory.quantity')) ?>"></td>
                                    <td><select class="form-select form-select-sm" name="inventario[<?= $iid ?>][estado]" aria-label="<?= e(t('inventory.state_label')) ?>">
                                        <?php foreach ($states as $k => $l): ?><option value="<?= e($k) ?>" <?= $k === $ov($iid, 'estado', $i['estado']) ? 'selected' : '' ?>><?= e($l) ?></option><?php endforeach; ?>
                                    </select></td>
                                    <td><input class="form-control form-control-sm" name="inventario[<?= $iid ?>][observacion]" maxlength="255" value="<?= e($ov($iid, 'observacion', '')) ?>" aria-label="<?= e(t('inventory.note')) ?>"></td>
                                </tr>
                            <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <div class="card-footer bg-body small text-body-secondary"><?= e(t('stays.inventory_in_help')) ?></div>
                <?php else: ?>
                    <div class="card-body small text-body-secondary"><?= e(t('stays.no_inventory')) ?>
                        <?php if (can('inventario.ver')): ?><a href="<?= e(url('/inventario/ambiente/' . $room['id'])) ?>"><?= e(t('stays.manage_inventory')) ?></a><?php endif; ?></div>
                <?php endif; ?>
            </div>

            <!-- 5. Confirmar -->
            <div class="card mb-3">
                <div class="card-header bg-body fw-semibold">5. <?= e(t('stays.step_confirm')) ?></div>
                <div class="card-body">
                    <?= form_textarea('observaciones', t('stays.notes'), '', 2) ?>
                    <div class="d-flex flex-wrap justify-content-end gap-2 mt-3">
                        <a class="btn btn-outline-secondary" href="<?= e(url('/reservas/' . $bid)) ?>"><?= e(t('common.cancel')) ?></a>
                        <button class="btn btn-success" type="submit" <?= $ready ? '' : 'disabled' ?>><i class="bi bi-box-arrow-in-right me-1"></i><?= e(t('stays.confirm_checkin')) ?></button>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <div class="col-xl-4">
        <div class="card mb-3">
            <div class="card-header bg-body fw-semibold"><?= e(t('bookings.account')) ?></div>
            <ul class="list-group list-group-flush small">
                <li class="list-group-item d-flex justify-content-between"><span><?= e(t('bookings.total')) ?></span><span><?= e(money($account['total'], $cur)) ?></span></li>
                <li class="list-group-item d-flex justify-content-between"><span><?= e(t('bookings.collected')) ?></span><span class="text-success"><?= e(money($account['cobrado'], $cur)) ?></span></li>
                <li class="list-group-item d-flex justify-content-between fw-semibold"><span><?= e(t('bookings.balance')) ?></span><span><?= e(money($account['saldo'], $cur)) ?></span></li>
                <?php if ((float) $booking['deposito'] > 0): ?>
                    <li class="list-group-item d-flex justify-content-between"><span><?= e(t('bookings.deposit')) ?></span><span><?= e(money($account['deposito_recibido'] - $account['deposito_devuelto'], $cur)) ?> / <?= e(money($booking['deposito'], $cur)) ?></span></li>
                <?php endif; ?>
            </ul>
            <div class="card-body small text-body-secondary"><?= e(t('stays.account_help')) ?> <a href="<?= e(url('/reservas/' . $bid . '#cuenta')) ?>"><?= e(t('stays.go_account')) ?></a></div>
        </div>
        <div class="card">
            <div class="card-body small">
                <div class="fw-semibold mb-1"><?= e(t('stays.after_checkin')) ?></div>
                <ul class="mb-0 ps-3 text-body-secondary">
                    <li><?= e(t('stays.after_1')) ?></li>
                    <li><?= e(t('stays.after_2')) ?></li>
                    <li><?= e(t('stays.after_3')) ?></li>
                </ul>
            </div>
        </div>
    </div>
</div>
