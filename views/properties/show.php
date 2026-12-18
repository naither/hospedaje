<?php
/** @var array $property @var array $sectors @var array $rooms @var array $counts @var array $photos @var bool $canEdit @var bool $canRooms */
$pid = (int) $property['id'];
$taxLabel = Models\Setting::get('etiqueta_id_tributario') ?: t('settings.tax_label');
$bySector = [];
foreach ($rooms as $r) {
    $bySector[$r['sector_id'] ? (int) $r['sector_id'] : 0][] = $r;
}
$sectorLabels = [];
foreach ($sectors as $s) {
    $sectorLabels[(int) $s['id']] = Models\Sector::label($s);
}
$sectorLabels[0] = t('rooms.no_sector');
$info = static function (string $label, ?string $value): string {
    return $value === null || $value === '' ? '' : '<dt class="col-5 fw-normal text-body-secondary">' . e($label) . '</dt><dd class="col-7">' . e($value) . '</dd>';
};
?>
<nav aria-label="breadcrumb"><ol class="breadcrumb small">
    <li class="breadcrumb-item"><a href="<?= e(url('/propiedades')) ?>"><?= e(t('nav.properties')) ?></a></li>
    <li class="breadcrumb-item active" aria-current="page"><?= e($property['nombre_comercial']) ?></li>
</ol></nav>

<div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
    <div>
        <h1 class="h4 mb-1"><?= e($property['nombre_comercial']) ?>
            <span class="badge text-bg-light border font-monospace align-middle fs-6"><?= e($property['codigo']) ?></span>
            <?php if ($property['estado'] === 'inactiva'): ?><span class="badge text-bg-secondary align-middle fs-6"><?= e(t('property.state.inactiva')) ?></span><?php endif; ?>
        </h1>
        <div class="text-body-secondary small"><?= e(t('property.type.' . $property['tipo'])) ?> · <?= e($property['direccion']) ?>, <?= e($property['ciudad']) ?> (<?= e($property['pais']) ?>)</div>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a class="btn btn-outline-secondary" href="<?= e(url('/ambientes?propiedad=' . $pid)) ?>"><i class="bi bi-grid-3x3-gap me-1"></i><?= e(t('properties.view_map')) ?></a>
        <?php if ($canRooms): ?>
            <a class="btn btn-outline-primary" href="<?= e(url('/ambientes/lote?propiedad=' . $pid)) ?>"><i class="bi bi-layers me-1"></i><?= e(t('properties.add_lot')) ?></a>
            <a class="btn btn-primary" href="<?= e(url('/ambientes/nuevo?propiedad=' . $pid)) ?>"><i class="bi bi-plus-lg me-1"></i><?= e(t('properties.add_room')) ?></a>
        <?php endif; ?>
        <?php if ($canEdit): ?>
            <a class="btn btn-outline-secondary" href="<?= e(url('/propiedades/' . $pid . '/editar')) ?>"><i class="bi bi-pencil me-1"></i><?= e(t('common.edit')) ?></a>
        <?php endif; ?>
    </div>
</div>

<div class="row g-3">
    <div class="col-xl-8">
        <div class="card mb-3">
            <div class="card-body d-flex flex-wrap gap-2 align-items-center">
                <span class="fw-semibold me-2"><?= e(t('properties.rooms_count', ['n' => count($rooms)])) ?></span>
                <?php foreach (Models\Room::STATES as $st): if (empty($counts[$st])) { continue; } ?>
                    <a class="text-decoration-none" href="<?= e(url('/ambientes?propiedad=' . $pid . '&estado=' . $st)) ?>"><?= room_state_badge($st) ?> <span class="small text-body-secondary me-2"><?= (int) $counts[$st] ?></span></a>
                <?php endforeach; ?>
            </div>
        </div>

        <?php if (!$rooms): ?>
            <div class="card card-body text-center py-5">
                <i class="bi bi-door-open fs-1 text-body-tertiary"></i>
                <p class="mt-2 mb-1 fw-semibold"><?= e(t('rooms.empty_rooms')) ?></p>
                <p class="small text-body-secondary"><?= e(t('rooms.empty_rooms_hint')) ?></p>
            </div>
        <?php endif; ?>

        <?php foreach ($bySector as $sid => $list): ?>
            <div class="card mb-3">
                <div class="card-header bg-body fw-semibold d-flex justify-content-between">
                    <span><?= e($sectorLabels[$sid] ?? t('rooms.no_sector')) ?></span>
                    <span class="small text-body-secondary fw-normal"><?= count($list) ?></span>
                </div>
                <div class="table-responsive">
                    <table class="table table-sm table-hover align-middle mb-0">
                        <thead class="table-light small">
                        <tr>
                            <th><?= e(t('rooms.number')) ?></th>
                            <th><?= e(t('properties.type')) ?></th>
                            <th class="text-center"><i class="bi bi-people" title="<?= e(t('rooms.capacity')) ?>"></i></th>
                            <th class="text-end"><?= e(t('rooms.rate')) ?></th>
                            <th><?= e(t('properties.state')) ?></th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($list as $r): ?>
                            <tr>
                                <td><a class="fw-semibold" href="<?= e(url('/ambientes/' . $r['id'])) ?>"><?= e($r['numero']) ?></a>
                                    <?php if ($r['nombre']): ?><span class="small text-body-secondary"><?= e($r['nombre']) ?></span><?php endif; ?>
                                    <?php if ($r['padre_numero']): ?><span class="small text-body-secondary">· <?= e(t('rooms.inside', ['n' => $r['padre_numero']])) ?></span><?php endif; ?>
                                </td>
                                <td class="small"><?= e(t('room.type.' . $r['tipo'])) ?></td>
                                <td class="text-center small"><?= (int) $r['capacidad_max'] ?></td>
                                <td class="text-end small text-nowrap"><?= e(money($r['tarifa_referencial'], $r['moneda'])) ?></td>
                                <td><?= room_state_badge($r['estado']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="col-xl-4">
        <div class="card mb-3">
            <div class="card-header bg-body fw-semibold"><?= e(t('properties.details')) ?></div>
            <dl class="card-body row mb-0 small">
                <?= $info(t('properties.legal_name'), $property['razon_social']) ?>
                <?= $info($taxLabel, $property['id_tributario']) ?>
                <?= $info(t('properties.phone'), $property['telefono']) ?>
                <?= $info(t('field.email'), $property['email']) ?>
                <?= $info(t('properties.admin'), $property['administrador']) ?>
                <?= $info(t('properties.emergency'), trim(($property['emergencia_nombre'] ?? '') . ' ' . ($property['emergencia_telefono'] ?? ''))) ?>
                <?= $info(t('properties.notes'), $property['observaciones']) ?>
            </dl>
        </div>

        <div class="card mb-3" id="sectores">
            <div class="card-header bg-body fw-semibold"><?= e(t('properties.sectors')) ?></div>
            <ul class="list-group list-group-flush">
                <?php foreach ($sectors as $s): ?>
                    <li class="list-group-item small">
                        <div class="d-flex justify-content-between align-items-center">
                            <span><?= e(Models\Sector::label($s)) ?> <span class="text-body-secondary">· <?= e(t('properties.rooms_count', ['n' => (int) $s['ambientes']])) ?></span></span>
                            <?php if ($canEdit): ?>
                                <button class="btn btn-sm btn-link p-0" type="button" data-bs-toggle="collapse" data-bs-target="#sector<?= (int) $s['id'] ?>" aria-expanded="false"><?= e(t('common.edit')) ?></button>
                            <?php endif; ?>
                        </div>
                        <?php if ($canEdit): ?>
                            <div class="collapse mt-2" id="sector<?= (int) $s['id'] ?>">
                                <form method="post" action="<?= e(url('/sectores/' . $s['id'])) ?>" class="row g-1">
                                    <?= csrf_field() ?>
                                    <div class="col-4"><select class="form-select form-select-sm" name="tipo" aria-label="<?= e(t('properties.type')) ?>">
                                        <?php foreach (Models\Sector::TYPES as $tp): ?><option value="<?= e($tp) ?>" <?= $s['tipo'] === $tp ? 'selected' : '' ?>><?= e(t('sector.type.' . $tp)) ?></option><?php endforeach; ?>
                                    </select></div>
                                    <div class="col-4"><input class="form-control form-control-sm" name="nombre" value="<?= e($s['nombre']) ?>" maxlength="60" required aria-label="<?= e(t('sectors.name')) ?>"></div>
                                    <div class="col-2"><input class="form-control form-control-sm" name="orden" value="<?= (int) $s['orden'] ?>" inputmode="numeric" aria-label="<?= e(t('sectors.order')) ?>" title="<?= e(t('sectors.order')) ?>"></div>
                                    <div class="col-2 d-grid"><button class="btn btn-sm btn-primary" type="submit"><i class="bi bi-check-lg"></i></button></div>
                                </form>
                                <?php if ((int) $s['ambientes'] === 0): ?>
                                    <form method="post" action="<?= e(url('/sectores/' . $s['id'] . '/eliminar')) ?>" class="mt-1" data-confirm="<?= e(t('common.confirm')) ?>">
                                        <?= csrf_field() ?>
                                        <button class="btn btn-sm btn-link text-danger p-0" type="submit"><?= e(t('sectors.delete')) ?></button>
                                    </form>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>
                    </li>
                <?php endforeach; ?>
                <?php if (!$sectors): ?><li class="list-group-item small text-body-secondary"><?= e(t('sectors.empty')) ?></li><?php endif; ?>
            </ul>
            <?php if ($canEdit): ?>
                <div class="card-body border-top">
                    <form method="post" action="<?= e(url('/propiedades/' . $pid . '/sectores')) ?>" class="row g-1">
                        <?= csrf_field() ?>
                        <div class="col-4"><select class="form-select form-select-sm" name="tipo" aria-label="<?= e(t('properties.type')) ?>">
                            <?php foreach (Models\Sector::TYPES as $tp): ?><option value="<?= e($tp) ?>" <?= ($property['tipo'] === 'condominio' ? 'bloque' : 'piso') === $tp ? 'selected' : '' ?>><?= e(t('sector.type.' . $tp)) ?></option><?php endforeach; ?>
                        </select></div>
                        <div class="col-4"><input class="form-control form-control-sm" name="nombre" maxlength="60" required placeholder="<?= e(t('sectors.name_placeholder')) ?>" aria-label="<?= e(t('sectors.name')) ?>"></div>
                        <div class="col-2"><input class="form-control form-control-sm" name="orden" value="<?= count($sectors) + 1 ?>" inputmode="numeric" aria-label="<?= e(t('sectors.order')) ?>" title="<?= e(t('sectors.order')) ?>"></div>
                        <div class="col-2 d-grid"><button class="btn btn-sm btn-outline-primary" type="submit" aria-label="<?= e(t('sectors.add')) ?>"><i class="bi bi-plus-lg"></i></button></div>
                    </form>
                    <div class="form-text"><?= e(t('sectors.help')) ?></div>
                </div>
            <?php endif; ?>
        </div>

        <div class="card mb-3" id="fotos">
            <div class="card-header bg-body fw-semibold"><?= e(t('properties.photos')) ?></div>
            <div class="card-body">
                <?php $uploadUrl = '/propiedades/' . $pid . '/fotos'; $canManage = $canEdit; require BASE_PATH . '/views/partials/photos.php'; ?>
            </div>
        </div>
    </div>
</div>
