<?php
/** @var array $room @var array $property @var array $photos @var array $children @var bool $canEdit */
$rid = (int) $room['id'];
$locked = in_array($room['estado'], ['ocupado', 'reservado'], true);
?>
<nav aria-label="breadcrumb"><ol class="breadcrumb small">
    <li class="breadcrumb-item"><a href="<?= e(url('/propiedades')) ?>"><?= e(t('nav.properties')) ?></a></li>
    <li class="breadcrumb-item"><a href="<?= e(url('/propiedades/' . $property['id'])) ?>"><?= e($property['nombre_comercial']) ?></a></li>
    <li class="breadcrumb-item"><a href="<?= e(url('/ambientes?propiedad=' . $property['id'])) ?>"><?= e(t('rooms.map_title')) ?></a></li>
    <li class="breadcrumb-item active" aria-current="page"><?= e($room['numero']) ?></li>
</ol></nav>

<div class="d-flex flex-wrap align-items-center gap-2 mb-3">
    <h1 class="h4 mb-0"><?= e(t('room.type.' . $room['tipo'])) ?> <?= e($room['numero']) ?></h1>
    <span class="badge text-bg-light border font-monospace"><?= e($room['codigo']) ?></span>
    <?= room_state_badge($room['estado']) ?>
    <?php if (can('inventario.ver') && delivered(5)): ?>
        <a class="btn btn-sm btn-outline-secondary ms-auto" href="<?= e(url('/inventario/ambiente/' . $rid)) ?>"><i class="bi bi-box-seam me-1"></i><?= e(t('inventory.goods_and_keys')) ?></a>
    <?php endif; ?>
</div>

<div class="row g-3">
    <div class="col-xl-8">
        <form class="card mb-3" method="post" action="<?= e(url('/ambientes/' . $rid)) ?>" novalidate>
            <?= csrf_field() ?>
            <div class="card-header bg-body fw-semibold"><?= e(t('rooms.data')) ?></div>
            <fieldset class="card-body" <?= $canEdit ? '' : 'disabled' ?>>
                <?php require BASE_PATH . '/views/rooms/fields.php'; ?>
            </fieldset>
            <?php if ($canEdit): ?>
                <div class="card-footer bg-body d-flex justify-content-end"><button class="btn btn-primary" type="submit"><?= e(t('common.save')) ?></button></div>
            <?php endif; ?>
        </form>
    </div>

    <div class="col-xl-4">
        <div class="card mb-3">
            <div class="card-header bg-body fw-semibold"><?= e(t('rooms.operational_state')) ?></div>
            <div class="card-body">
                <div class="mb-3"><?= room_state_badge($room['estado']) ?></div>
                <?php if ($locked): ?>
                    <p class="small text-body-secondary mb-0"><?= e(t('rooms.state_locked')) ?></p>
                <?php elseif ($canEdit): ?>
                    <form method="post" action="<?= e(url('/ambientes/' . $rid . '/estado')) ?>">
                        <?= csrf_field() ?>
                        <label class="form-label small" for="estado"><?= e(t('rooms.change_state')) ?></label>
                        <select class="form-select mb-2" id="estado" name="estado">
                            <?php foreach (Models\Room::MANUAL_STATES as $st): ?>
                                <option value="<?= e($st) ?>" <?= $room['estado'] === $st ? 'selected' : '' ?>><?= e(t('room.state.' . $st)) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <input class="form-control mb-2" name="motivo" maxlength="255" placeholder="<?= e(t('rooms.reason')) ?>" aria-label="<?= e(t('rooms.reason')) ?>">
                        <button class="btn btn-outline-primary w-100" type="submit"><?= e(t('rooms.change_state')) ?></button>
                        <div class="form-text"><?= e(t('rooms.state_help')) ?></div>
                    </form>
                <?php endif; ?>
            </div>
        </div>

        <?php if (delivered(7) && !empty($orders)): ?>
            <div class="card mb-3">
                <div class="card-header bg-body fw-semibold"><?= e(t('nav.maintenance')) ?></div>
                <ul class="list-group list-group-flush small">
                    <?php foreach (array_slice($orders, 0, 8) as $o): ?>
                        <li class="list-group-item d-flex justify-content-between"><a class="font-monospace" href="<?= e(url('/mantenimiento/' . $o['id'])) ?>"><?= e($o['codigo']) ?></a><?= status_badge(Models\Maintenance::STATE_COLORS[$o['estado']], t('maintenance.state.' . $o['estado'])) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>
        <?php if ($children): ?>
            <div class="card mb-3">
                <div class="card-header bg-body fw-semibold"><?= e(t('rooms.children')) ?></div>
                <ul class="list-group list-group-flush small">
                    <?php foreach ($children as $c): ?>
                        <li class="list-group-item d-flex justify-content-between"><a href="<?= e(url('/ambientes/' . $c['id'])) ?>"><?= e(t('room.type.' . $c['tipo']) . ' ' . $c['numero']) ?></a><?= room_state_badge($c['estado']) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <div class="card mb-3" id="fotos">
            <div class="card-header bg-body fw-semibold"><?= e(t('properties.photos')) ?></div>
            <div class="card-body">
                <?php $uploadUrl = '/ambientes/' . $rid . '/fotos'; $canManage = $canEdit; require BASE_PATH . '/views/partials/photos.php'; ?>
            </div>
        </div>

        <?php if ($canEdit && !$locked): ?>
            <form method="post" action="<?= e(url('/ambientes/' . $rid . '/eliminar')) ?>" data-confirm="<?= e(t('rooms.delete_confirm', ['code' => $room['codigo']])) ?>">
                <?= csrf_field() ?>
                <button class="btn btn-outline-danger btn-sm w-100" type="submit"><i class="bi bi-trash me-1"></i><?= e(t('rooms.delete')) ?></button>
            </form>
        <?php endif; ?>
    </div>
</div>
