<?php
/** @var array $properties @var int $pid @var array $rates @var array $rooms @var array $seasons @var array $currencies */
$roomOptions = ['' => t('rates.all_rooms')];
foreach ($rooms as $r) {
    $roomOptions[$r['id']] = $r['numero'] . ' (' . t('room.type.' . $r['tipo']) . ')';
}
$seasonOptions = ['' => t('rates.no_season')];
foreach ($seasons as $s) {
    $seasonOptions[$s['id']] = $s['nombre'] . ' (' . fecha_dia($s['desde']) . ' – ' . fecha_dia($s['hasta']) . ')';
}
?>
<h1 class="h4 mb-1"><?= e(t('nav.rates')) ?></h1>
<p class="text-body-secondary small mb-3"><?= e(t('rates.intro')) ?></p>

<?php if (!$properties): ?>
    <div class="card card-body text-center py-5 text-body-secondary"><?= e(t('rooms.empty_property')) ?></div>
<?php else: ?>
<form class="mb-3" method="get" action="<?= e(url('/tarifas')) ?>">
    <select class="form-select w-auto" name="propiedad" data-autosubmit aria-label="<?= e(t('rooms.map_select')) ?>">
        <?php foreach ($properties as $p): ?><option value="<?= (int) $p['id'] ?>" <?= (int) $p['id'] === $pid ? 'selected' : '' ?>><?= e($p['nombre_comercial']) ?></option><?php endforeach; ?>
    </select>
</form>

<div class="row g-3">
    <div class="col-xl-8">
        <div class="card mb-3">
            <div class="card-header bg-body fw-semibold"><?= e(t('rates.rules')) ?></div>
            <div class="table-responsive">
                <table class="table table-sm align-middle mb-0 small">
                    <thead class="table-light"><tr><th><?= e(t('field.name')) ?></th><th><?= e(t('rates.applies_to')) ?></th><th><?= e(t('rates.when')) ?></th><th class="text-end"><?= e(t('rates.per_night')) ?></th><th class="text-center"><?= e(t('rates.min_nights_short')) ?></th><th></th></tr></thead>
                    <tbody>
                    <?php foreach ($rates as $r): ?>
                        <tr class="<?= (int) $r['activo'] ? '' : 'text-body-tertiary' ?>">
                            <td class="fw-semibold"><?= e($r['nombre']) ?></td>
                            <td><?= e($r['ambiente_numero'] ? t('rates.room_n', ['n' => $r['ambiente_numero']]) : ($r['tipo_ambiente'] ? t('room.type.' . $r['tipo_ambiente']) : t('rates.whole_property'))) ?></td>
                            <td><?= e($r['desde'] ? fecha_dia($r['desde']) . ' – ' . fecha_dia($r['hasta']) : ($r['temporada_nombre'] ? $r['temporada_nombre'] : t('rates.base'))) ?></td>
                            <td class="text-end text-nowrap"><?= e(money($r['monto'], $r['moneda'])) ?></td>
                            <td class="text-center"><?= (int) $r['minimo_noches'] ?></td>
                            <td class="text-end">
                                <form method="post" action="<?= e(url('/tarifas/' . $r['id'] . '/estado')) ?>">
                                    <?= csrf_field() ?><button class="btn btn-sm btn-link p-0" type="submit"><?= e((int) $r['activo'] ? t('rates.deactivate') : t('rates.activate')) ?></button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (!$rates): ?><tr><td colspan="6" class="text-center text-body-secondary py-3"><?= e(t('rates.empty')) ?></td></tr><?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <form class="card mb-3" method="post" action="<?= e(url('/tarifas')) ?>" novalidate>
            <?= csrf_field() ?>
            <input type="hidden" name="propiedad_id" value="<?= $pid ?>">
            <div class="card-header bg-body fw-semibold"><?= e(t('rates.new')) ?></div>
            <div class="card-body row g-3">
                <div class="col-md-6"><?= form_input('nombre', t('field.name'), '', 'maxlength="80" required placeholder="' . e(t('rates.name_placeholder')) . '"') ?></div>
                <div class="col-md-3"><?= form_input('monto', t('rates.per_night'), '', 'inputmode="decimal" required') ?></div>
                <div class="col-md-3"><?= form_select('moneda', t('rooms.currency'), array_combine($currencies, $currencies), $currencies[0] ?? '') ?></div>
                <div class="col-md-6"><?= form_select('ambiente_id', t('rates.room'), $roomOptions, '') ?></div>
                <div class="col-md-6"><?= form_select('tipo_ambiente', t('rates.room_type'), ['' => t('rates.all_types')] + label_options(Models\Room::TYPES, 'room.type.'), '') ?></div>
                <div class="col-md-6"><?= form_select('temporada_id', t('rates.season'), $seasonOptions, '') ?></div>
                <div class="col-6 col-md-3"><?= form_input('desde', t('rates.special_from'), '', 'type="date"') ?></div>
                <div class="col-6 col-md-3"><?= form_input('hasta', t('rates.special_to'), '', 'type="date"') ?></div>
                <div class="col-md-3"><?= form_input('minimo_noches', t('rates.min_nights'), 1, 'type="number" min="1" max="60" required') ?></div>
                <div class="col-md-9 small text-body-secondary d-flex align-items-end"><?= e(t('rates.priority_help')) ?></div>
            </div>
            <div class="card-footer bg-body d-flex justify-content-end"><button class="btn btn-primary" type="submit"><?= e(t('rates.create')) ?></button></div>
        </form>
    </div>

    <div class="col-xl-4">
        <div class="card mb-3" id="temporadas">
            <div class="card-header bg-body fw-semibold"><?= e(t('rates.seasons')) ?></div>
            <ul class="list-group list-group-flush small">
                <?php foreach ($seasons as $s): ?>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <div><span class="fw-semibold"><?= e($s['nombre']) ?></span><div class="text-body-secondary"><?= e(fecha_dia($s['desde']) . ' – ' . fecha_dia($s['hasta'])) ?> · <?= e($s['propiedad'] ?? t('rates.all_properties')) ?></div></div>
                        <form method="post" action="<?= e(url('/temporadas/' . $s['id'] . '/eliminar')) ?>" data-confirm="<?= e(t('rates.season_delete_confirm')) ?>">
                            <?= csrf_field() ?><input type="hidden" name="volver" value="<?= $pid ?>">
                            <button class="btn btn-sm btn-link text-danger p-0" type="submit"><?= e(t('sectors.delete')) ?></button>
                        </form>
                    </li>
                <?php endforeach; ?>
                <?php if (!$seasons): ?><li class="list-group-item text-body-secondary"><?= e(t('rates.no_seasons')) ?></li><?php endif; ?>
            </ul>
            <form class="card-body border-top row g-2" method="post" action="<?= e(url('/temporadas')) ?>">
                <?= csrf_field() ?><input type="hidden" name="volver" value="<?= $pid ?>">
                <div class="col-12"><input class="form-control form-control-sm" name="nombre" maxlength="80" required placeholder="<?= e(t('rates.season_placeholder')) ?>" aria-label="<?= e(t('field.name')) ?>"></div>
                <div class="col-6"><input class="form-control form-control-sm" type="date" name="desde" required aria-label="<?= e(t('common.from')) ?>"></div>
                <div class="col-6"><input class="form-control form-control-sm" type="date" name="hasta" required aria-label="<?= e(t('common.to')) ?>"></div>
                <div class="col-12"><select class="form-select form-select-sm" name="propiedad_id" aria-label="<?= e(t('rooms.map_select')) ?>">
                    <?php if (Core\Auth::hasGlobalScope()): ?><option value=""><?= e(t('rates.all_properties')) ?></option><?php endif; ?>
                    <?php foreach ($properties as $p): ?><option value="<?= (int) $p['id'] ?>" <?= (int) $p['id'] === $pid && !Core\Auth::hasGlobalScope() ? 'selected' : '' ?>><?= e($p['nombre_comercial']) ?></option><?php endforeach; ?>
                </select></div>
                <div class="col-12 d-grid"><button class="btn btn-sm btn-outline-primary" type="submit"><?= e(t('rates.add_season')) ?></button></div>
            </form>
        </div>
    </div>
</div>
<?php endif; ?>
