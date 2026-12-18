<?php
/** @var array $properties @var ?array $property @var array $groups @var array $counts @var int $total @var string $state */
$pid = $property ? (int) $property['id'] : 0;
$canManage = can('ambientes.gestionar');
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h1 class="h4 mb-0"><?= e(t('rooms.map_title')) ?></h1>
    <?php if ($property && $canManage): ?>
        <div class="d-flex gap-2">
            <a class="btn btn-outline-primary" href="<?= e(url('/ambientes/lote?propiedad=' . $pid)) ?>"><i class="bi bi-layers me-1"></i><?= e(t('properties.add_lot')) ?></a>
            <a class="btn btn-primary" href="<?= e(url('/ambientes/nuevo?propiedad=' . $pid)) ?>"><i class="bi bi-plus-lg me-1"></i><?= e(t('properties.add_room')) ?></a>
        </div>
    <?php endif; ?>
</div>

<?php if (!$properties): ?>
    <div class="card card-body text-center py-5">
        <i class="bi bi-building fs-1 text-body-tertiary"></i>
        <p class="mt-2 mb-2 fw-semibold"><?= e(t('rooms.empty_property')) ?></p>
        <?php if (can('propiedades.gestionar') && Core\Auth::hasGlobalScope()): ?>
            <div><a class="btn btn-primary" href="<?= e(url('/propiedades/nueva')) ?>"><?= e(t('properties.new')) ?></a></div>
        <?php endif; ?>
    </div>
<?php else: ?>
    <form class="row g-2 mb-3" method="get" action="<?= e(url('/ambientes')) ?>">
        <div class="col-md-6">
            <select class="form-select" name="propiedad" data-autosubmit aria-label="<?= e(t('rooms.map_select')) ?>">
                <?php foreach ($properties as $p): ?>
                    <option value="<?= (int) $p['id'] ?>" <?= (int) $p['id'] === $pid ? 'selected' : '' ?>><?= e($p['nombre_comercial'] . ' (' . $p['codigo'] . ')' . ($p['estado'] === 'inactiva' ? ' · ' . t('property.state.inactiva') : '')) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <?php if ($state !== ''): ?><input type="hidden" name="estado" value=""><?php endif; ?>
        <noscript><div class="col-auto"><button class="btn btn-secondary" type="submit"><?= e(t('common.filter')) ?></button></div></noscript>
    </form>

    <div class="d-flex flex-wrap gap-2 mb-3 legend">
        <a class="btn btn-sm <?= $state === '' ? 'btn-dark' : 'btn-outline-secondary' ?>" href="<?= e(url('/ambientes?propiedad=' . $pid)) ?>"><?= e(t('common.all')) ?> <span class="badge text-bg-light ms-1"><?= $total ?></span></a>
        <?php foreach (Models\Room::STATES as $st): $c = (int) ($counts[$st] ?? 0); ?>
            <a class="btn btn-sm <?= $state === $st ? 'btn-' . Models\Room::STATE_COLORS[$st] : 'btn-outline-' . Models\Room::STATE_COLORS[$st] ?> <?= $c === 0 ? 'disabled' : '' ?>"
               href="<?= e(url('/ambientes?propiedad=' . $pid . '&estado=' . $st)) ?>"><?= e(t('room.state.' . $st)) ?> <span class="badge text-bg-light ms-1"><?= $c ?></span></a>
        <?php endforeach; ?>
    </div>

    <?php if (!$groups): ?>
        <div class="card card-body text-center py-5">
            <i class="bi bi-door-open fs-1 text-body-tertiary"></i>
            <p class="mt-2 mb-1 fw-semibold"><?= e($total ? t('common.no_results') : t('rooms.empty_rooms')) ?></p>
            <?php if (!$total): ?><p class="small text-body-secondary mb-0"><?= e(t('rooms.empty_rooms_hint')) ?></p><?php endif; ?>
        </div>
    <?php endif; ?>

    <?php foreach ($groups as $group): ?>
        <section class="mb-4">
            <h2 class="h6 text-body-secondary text-uppercase small mb-2"><?= e($group['label']) ?> <span class="fw-normal">· <?= count($group['rooms']) ?></span></h2>
            <div class="room-grid">
                <?php foreach ($group['rooms'] as $r): ?>
                    <a class="room-tile state-<?= e($r['estado']) ?>" href="<?= e(url('/ambientes/' . $r['id'])) ?>" title="<?= e($r['codigo'] . ' · ' . t('room.state.' . $r['estado'])) ?>">
                        <span class="room-number"><?= e($r['numero']) ?></span>
                        <span class="room-type"><?= e(t('room.type.' . $r['tipo'])) ?></span>
                        <span class="room-meta"><i class="bi bi-people"></i> <?= (int) $r['capacidad_max'] ?></span>
                        <span class="room-state"><?= e(t('room.state.' . $r['estado'])) ?></span>
                    </a>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endforeach; ?>
<?php endif; ?>
