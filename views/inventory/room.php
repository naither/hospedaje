<?php
/** @var array $room @var array $items @var array $credentials @var array $history @var array $siblings @var array $currencies */
$rid = (int) $room['id'];
$canItems = can('inventario.gestionar');
$canKeys = can('llaves.gestionar');
$cats = label_options(Models\Inventory::CATEGORIES, 'inventory.category.');
$states = label_options(Models\Inventory::STATES, 'inventory.state.');
$curOptions = ['' => '—'] + array_combine($currencies, $currencies);
?>
<nav aria-label="breadcrumb"><ol class="breadcrumb small">
    <li class="breadcrumb-item"><a href="<?= e(url('/inventario?propiedad=' . $room['propiedad_id'])) ?>"><?= e(t('nav.inventory')) ?></a></li>
    <li class="breadcrumb-item active" aria-current="page"><?= e($room['propiedad_codigo'] . ' · ' . $room['numero']) ?></li>
</ol></nav>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h1 class="h4 mb-0"><?= e(t('inventory.of_room', ['room' => $room['propiedad_nombre'] . ' · ' . $room['numero']])) ?> <?= room_state_badge($room['estado']) ?></h1>
    <a class="btn btn-outline-secondary btn-sm" href="<?= e(url('/ambientes/' . $rid)) ?>"><i class="bi bi-door-open me-1"></i><?= e(t('inventory.room_sheet')) ?></a>
</div>

<div class="row g-3">
    <div class="col-xl-8">
        <div class="card mb-3">
            <div class="card-header bg-body fw-semibold d-flex justify-content-between"><span><?= e(t('inventory.goods')) ?></span><span class="small fw-normal text-body-secondary"><?= count(array_filter($items, static fn ($i) => (int) $i['activo'])) ?></span></div>
            <div class="table-responsive">
                <table class="table table-sm align-middle mb-0 small">
                    <thead class="table-light"><tr><th><?= e(t('inventory.item')) ?></th><th class="text-center"><?= e(t('inventory.quantity')) ?></th><th><?= e(t('inventory.state_label')) ?></th><th class="text-end"><?= e(t('inventory.ref_value')) ?></th><th></th></tr></thead>
                    <tbody>
                    <?php foreach ($items as $i): $iid = (int) $i['id']; ?>
                        <tr class="<?= (int) $i['activo'] ? '' : 'text-body-tertiary' ?>">
                            <td><span class="fw-semibold"><?= e($i['descripcion']) ?></span><div class="text-body-secondary"><?= e($cats[$i['categoria']] ?? $i['categoria']) ?><?= $i['observaciones'] ? ' · ' . e($i['observaciones']) : '' ?><?= (int) $i['activo'] ? '' : ' · ' . e(t('inventory.retired')) ?></div></td>
                            <td class="text-center"><?= (int) $i['cantidad'] ?></td>
                            <td><?= status_badge(Models\Inventory::STATE_COLORS[$i['estado']] ?? 'secondary', $states[$i['estado']] ?? $i['estado']) ?></td>
                            <td class="text-end text-nowrap"><?= $i['valor_referencial'] !== null ? e(money($i['valor_referencial'], $i['moneda'])) : '—' ?></td>
                            <td class="text-end text-nowrap">
                                <?php if ($canItems): ?>
                                    <?php if ((int) $i['activo']): ?>
                                        <button class="btn btn-sm btn-link p-0 me-2" type="button" data-bs-toggle="collapse" data-bs-target="#edit<?= $iid ?>" aria-expanded="false"><?= e(t('common.edit')) ?></button>
                                    <?php endif; ?>
                                    <form class="d-inline" method="post" action="<?= e(url('/inventario/items/' . $iid . '/estado')) ?>" data-confirm="<?= e(t('common.confirm')) ?>">
                                        <?= csrf_field() ?><button class="btn btn-sm btn-link p-0 <?= (int) $i['activo'] ? 'text-danger' : '' ?>" type="submit"><?= e(t((int) $i['activo'] ? 'inventory.retire' : 'inventory.restore')) ?></button>
                                    </form>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php if ($canItems && (int) $i['activo']): ?>
                            <tr class="collapse" id="edit<?= $iid ?>"><td colspan="5" class="bg-body-tertiary">
                                <form method="post" action="<?= e(url('/inventario/items/' . $iid)) ?>" class="row g-2 align-items-end">
                                    <?= csrf_field() ?>
                                    <div class="col-md-4"><label class="form-label small"><?= e(t('inventory.description')) ?><input class="form-control form-control-sm" name="descripcion" value="<?= e($i['descripcion']) ?>" maxlength="120" required></label></div>
                                    <div class="col-md-3"><label class="form-label small"><?= e(t('inventory.category_label')) ?><select class="form-select form-select-sm" name="categoria"><?php foreach ($cats as $k => $l): ?><option value="<?= e($k) ?>" <?= $k === $i['categoria'] ? 'selected' : '' ?>><?= e($l) ?></option><?php endforeach; ?></select></label></div>
                                    <div class="col-4 col-md-1"><label class="form-label small"><?= e(t('inventory.quantity')) ?><input class="form-control form-control-sm" type="number" min="0" max="9999" name="cantidad" value="<?= (int) $i['cantidad'] ?>"></label></div>
                                    <div class="col-8 col-md-2"><label class="form-label small"><?= e(t('inventory.state_label')) ?><select class="form-select form-select-sm" name="estado"><?php foreach ($states as $k => $l): ?><option value="<?= e($k) ?>" <?= $k === $i['estado'] ? 'selected' : '' ?>><?= e($l) ?></option><?php endforeach; ?></select></label></div>
                                    <div class="col-6 col-md-2"><label class="form-label small"><?= e(t('inventory.ref_value')) ?><input class="form-control form-control-sm" name="valor_referencial" inputmode="decimal" value="<?= e((string) $i['valor_referencial']) ?>"></label></div>
                                    <div class="col-6 col-md-2"><label class="form-label small"><?= e(t('rooms.currency')) ?><select class="form-select form-select-sm" name="moneda"><?php foreach ($curOptions as $k => $l): ?><option value="<?= e($k) ?>" <?= (string) $i['moneda'] === $k ? 'selected' : '' ?>><?= e($l) ?></option><?php endforeach; ?></select></label></div>
                                    <div class="col-md-8"><label class="form-label small w-100"><?= e(t('inventory.note')) ?><input class="form-control form-control-sm" name="observaciones" maxlength="255" value="<?= e((string) $i['observaciones']) ?>"></label></div>
                                    <div class="col-md-2 d-grid"><button class="btn btn-sm btn-primary" type="submit"><?= e(t('common.save')) ?></button></div>
                                </form>
                            </td></tr>
                        <?php endif; ?>
                    <?php endforeach; ?>
                    <?php if (!$items): ?><tr><td colspan="5" class="text-center text-body-secondary py-3"><?= e(t('inventory.empty')) ?></td></tr><?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <?php if ($canItems): ?>
            <form class="card mb-3" id="nuevo" method="post" action="<?= e(url('/inventario/ambiente/' . $rid . '/items')) ?>" novalidate>
                <?= csrf_field() ?>
                <div class="card-header bg-body fw-semibold"><?= e(t('inventory.add_item')) ?></div>
                <div class="card-body row g-3">
                    <div class="col-md-6"><?= form_input('descripcion', t('inventory.description'), '', 'maxlength="120" required placeholder="' . e(t('inventory.description_ph')) . '"') ?></div>
                    <div class="col-md-3"><?= form_select('categoria', t('inventory.category_label'), $cats, 'mobiliario') ?></div>
                    <div class="col-md-3"><?= form_input('cantidad', t('inventory.quantity'), 1, 'type="number" min="0" max="9999" required') ?></div>
                    <div class="col-md-3"><?= form_select('estado', t('inventory.state_label'), $states, 'bueno') ?></div>
                    <div class="col-md-3"><?= form_input('valor_referencial', t('inventory.ref_value'), '', 'inputmode="decimal"') ?></div>
                    <div class="col-md-2"><?= form_select('moneda', t('rooms.currency'), $curOptions, $currencies[0] ?? '') ?></div>
                    <div class="col-md-4"><?= form_input('fecha_incorporacion', t('inventory.added_on'), '', 'type="date"') ?></div>
                    <div class="col-12"><?= form_input('observaciones', t('inventory.note'), '', 'maxlength="255"') ?></div>
                </div>
                <div class="card-footer bg-body d-flex justify-content-between align-items-center">
                    <span class="small text-body-secondary"><?= e(t('inventory.ref_value_help')) ?></span>
                    <button class="btn btn-primary" type="submit"><?= e(t('inventory.add_item')) ?></button>
                </div>
            </form>
            <?php if ($siblings): ?>
                <form class="card card-body mb-3 d-flex flex-row flex-wrap align-items-center gap-2" method="post" action="<?= e(url('/inventario/ambiente/' . $rid . '/copiar')) ?>" data-confirm="<?= e(t('inventory.copy_confirm')) ?>">
                    <?= csrf_field() ?>
                    <span class="small"><?= e(t('inventory.copy_from')) ?></span>
                    <select class="form-select form-select-sm w-auto" name="origen" aria-label="<?= e(t('inventory.copy_from')) ?>">
                        <?php foreach ($siblings as $s): ?><option value="<?= (int) $s['id'] ?>"><?= e($s['numero']) ?></option><?php endforeach; ?>
                    </select>
                    <button class="btn btn-sm btn-outline-secondary" type="submit"><?= e(t('inventory.copy')) ?></button>
                </form>
            <?php endif; ?>
        <?php endif; ?>
    </div>

    <div class="col-xl-4">
        <div class="card mb-3" id="credenciales">
            <div class="card-header bg-body fw-semibold"><?= e(t('credentials.title')) ?></div>
            <ul class="list-group list-group-flush small">
                <?php foreach ($credentials as $c): $next = Models\Credential::MANUAL[$c['estado']] ?? []; ?>
                    <li class="list-group-item <?= $c['estado'] === 'baja' ? 'text-body-tertiary' : '' ?>">
                        <div class="d-flex justify-content-between align-items-center">
                            <span><i class="bi bi-<?= e(credential_icon($c['tipo'])) ?> me-1"></i><?= e(t('credential.type.' . $c['tipo'])) ?> <span class="fw-semibold"><?= e($c['identificador']) ?></span></span>
                            <?= status_badge(Models\Credential::STATE_COLORS[$c['estado']] ?? 'secondary', t('credential.state.' . $c['estado'])) ?>
                        </div>
                        <?php if ($c['observaciones']): ?><div class="text-body-secondary"><?= e($c['observaciones']) ?></div><?php endif; ?>
                        <?php if ($canKeys && $next): ?>
                            <form class="d-flex gap-1 mt-1" method="post" action="<?= e(url('/credenciales/' . $c['id'] . '/estado')) ?>">
                                <?= csrf_field() ?>
                                <select class="form-select form-select-sm w-auto" name="estado" aria-label="<?= e(t('credentials.change')) ?>">
                                    <?php foreach ($next as $st): ?><option value="<?= e($st) ?>"><?= e(t('credential.action.' . $st)) ?></option><?php endforeach; ?>
                                </select>
                                <input class="form-control form-control-sm" name="motivo" maxlength="255" required placeholder="<?= e(t('bookings.reason_label')) ?>" aria-label="<?= e(t('bookings.reason_label')) ?>">
                                <button class="btn btn-sm btn-outline-secondary" type="submit"><?= e(t('bookings.apply')) ?></button>
                            </form>
                        <?php endif; ?>
                    </li>
                <?php endforeach; ?>
                <?php if (!$credentials): ?><li class="list-group-item text-body-secondary"><?= e(t('credentials.empty')) ?></li><?php endif; ?>
            </ul>
            <?php if ($canKeys): ?>
                <form class="card-body border-top row g-2" method="post" action="<?= e(url('/inventario/ambiente/' . $rid . '/credenciales')) ?>">
                    <?= csrf_field() ?>
                    <div class="col-5"><select class="form-select form-select-sm" name="tipo" aria-label="<?= e(t('credentials.type')) ?>"><?php foreach (Models\Credential::TYPES as $tp): ?><option value="<?= e($tp) ?>"><?= e(t('credential.type.' . $tp)) ?></option><?php endforeach; ?></select></div>
                    <div class="col-7"><input class="form-control form-control-sm" name="identificador" maxlength="60" required placeholder="<?= e(t('credentials.label_ph')) ?>" aria-label="<?= e(t('credentials.label')) ?>"></div>
                    <div class="col-12"><input class="form-control form-control-sm" name="observaciones" maxlength="255" placeholder="<?= e(t('inventory.note')) ?>" aria-label="<?= e(t('inventory.note')) ?>"></div>
                    <div class="col-12 d-grid"><button class="btn btn-sm btn-outline-primary" type="submit"><i class="bi bi-plus-lg me-1"></i><?= e(t('credentials.add')) ?></button></div>
                    <div class="col-12 form-text"><?= e(t('credentials.no_secrets')) ?></div>
                </form>
            <?php endif; ?>
        </div>

        <div class="card mb-3">
            <div class="card-header bg-body fw-semibold"><?= e(t('credentials.history')) ?></div>
            <ul class="list-group list-group-flush small">
                <?php foreach ($history as $h): ?>
                    <li class="list-group-item">
                        <div class="d-flex justify-content-between"><span><?= e(t('credential.move.' . $h['accion'])) ?> · <?= e(t('credential.type.' . $h['tipo']) . ' ' . $h['identificador']) ?></span>
                            <?php if ($h['reserva_codigo']): ?><a class="font-monospace" href="<?= e(url('/reservas/' . $h['reserva_id'])) ?>"><?= e($h['reserva_codigo']) ?></a><?php endif; ?></div>
                        <div class="text-body-secondary"><?= e(fecha($h['fecha'])) ?> · <?= e($h['usuario'] ?? t('bookings.system')) ?><?= $h['motivo'] ? ' · ' . e($h['motivo']) : '' ?></div>
                    </li>
                <?php endforeach; ?>
                <?php if (!$history): ?><li class="list-group-item text-body-secondary"><?= e(t('credentials.no_history')) ?></li><?php endif; ?>
            </ul>
        </div>
    </div>
</div>
