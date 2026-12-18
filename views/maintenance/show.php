<?php /** @var array $order @var array $materials @var array $staff @var string $currency */
$id = (int) $order['id'];
$manager = can('mantenimiento.gestionar');
$own = (int) $order['asignado_a'] === Core\Auth::id() || $order['asignado_a'] === null;
$canWork = $manager || (can('mantenimiento.operar') && $own);
$open = in_array($order['estado'], ['abierta', 'en_curso'], true); ?>
<nav aria-label="breadcrumb"><ol class="breadcrumb small">
    <li class="breadcrumb-item"><a href="<?= e(url('/mantenimiento')) ?>"><?= e(t('nav.maintenance')) ?></a></li>
    <li class="breadcrumb-item active" aria-current="page"><?= e($order['codigo']) ?></li>
</ol></nav>
<div class="d-flex flex-wrap align-items-center gap-2 mb-3">
    <h1 class="h4 mb-0"><span class="font-monospace"><?= e($order['codigo']) ?></span> · <?= e($order['propiedad_nombre'] . ' ' . $order['ambiente_numero']) ?></h1>
    <?= status_badge(Models\Maintenance::STATE_COLORS[$order['estado']], t('maintenance.state.' . $order['estado'])) ?>
    <?= status_badge(Models\Maintenance::PRIORITY_COLORS[$order['prioridad']], t('maintenance.prio.' . $order['prioridad'])) ?>
    <?= room_state_badge($order['ambiente_estado']) ?>
</div>
<div class="row g-3">
    <div class="col-xl-8">
        <div class="card mb-3"><div class="card-body">
            <div class="row g-2 small mb-3">
                <div class="col-md-4"><span class="text-body-secondary"><?= e(t('maintenance.kind')) ?>:</span> <?= e(t('maintenance.origin.' . $order['origen'])) ?><?= $order['incidente_codigo'] ? ' · <a href="' . e(url('/incidentes/' . $order['incidente_id'])) . '">' . e($order['incidente_codigo']) . '</a>' : '' ?></div>
                <div class="col-md-4"><span class="text-body-secondary"><?= e(t('incidents.reported_by')) ?>:</span> <?= e(($order['creado_nombre'] ?? '—') . ' · ' . fecha($order['creado_en'])) ?></div>
                <div class="col-md-4"><span class="text-body-secondary"><?= e(t('maintenance.scheduled')) ?>:</span> <?= $order['programada'] ? e(fecha_dia($order['programada'])) : '—' ?></div>
                <?php if ((int) $order['bloquea_ambiente']): ?><div class="col-12"><span class="badge text-bg-dark"><?= e(t('maintenance.blocks')) ?></span></div><?php endif; ?>
            </div>
            <div class="notice-text"><?= nl2br(e($order['descripcion'])) ?></div>
            <?php if ($order['solucion']): ?><hr><div class="small"><strong><?= e(t($order['estado'] === 'cancelada' ? 'bookings.reason_label' : 'maintenance.solution')) ?>:</strong> <?= nl2br(e($order['solucion'])) ?></div>
                <?php if ($order['costo'] !== null): ?><div class="small"><strong><?= e(t('maintenance.cost')) ?>:</strong> <?= e(money($order['costo'], $order['moneda'])) ?></div><?php endif; ?>
                <div class="small text-body-secondary"><?= $order['inicio'] ? e(fecha($order['inicio'])) . ' → ' : '' ?><?= $order['fin'] ? e(fecha($order['fin'])) : '' ?></div>
            <?php endif; ?>
        </div></div>

        <?php if ($open && $canWork): ?>
            <?php if ($order['estado'] === 'abierta'): ?>
                <form class="card card-body mb-3 d-flex flex-row justify-content-between align-items-center" method="post" action="<?= e(url('/mantenimiento/' . $id . '/iniciar')) ?>">
                    <?= csrf_field() ?><span class="small"><?= e(t('maintenance.start_help')) ?></span>
                    <button class="btn btn-info" type="submit"><i class="bi bi-play-fill me-1"></i><?= e(t('maintenance.start')) ?></button>
                </form>
            <?php endif; ?>
            <form class="card mb-3" method="post" action="<?= e(url('/mantenimiento/' . $id . '/resolver')) ?>">
                <?= csrf_field() ?>
                <div class="card-header bg-body fw-semibold"><?= e(t('maintenance.close')) ?></div>
                <div class="card-body row g-2">
                    <div class="col-12"><textarea class="form-control" name="solucion" rows="3" maxlength="4000" required placeholder="<?= e(t('maintenance.solution_ph')) ?>" aria-label="<?= e(t('maintenance.solution')) ?>"></textarea></div>
                    <div class="col-6 col-md-3"><input class="form-control" name="costo" inputmode="decimal" placeholder="<?= e(t('maintenance.cost')) ?>" aria-label="<?= e(t('maintenance.cost')) ?>"></div>
                    <div class="col-6 col-md-2"><input class="form-control" name="moneda" value="<?= e($currency) ?>" maxlength="3" aria-label="<?= e(t('rooms.currency')) ?>"></div>
                    <div class="col-md-7 d-flex justify-content-end align-items-center"><button class="btn btn-success" type="submit"><i class="bi bi-check2-circle me-1"></i><?= e(t('maintenance.resolve')) ?></button></div>
                    <div class="col-12 form-text"><?= e(t('maintenance.resolve_help')) ?></div>
                </div>
            </form>
        <?php endif; ?>
    </div>
    <div class="col-xl-4">
        <?php if ($manager && $open): ?>
            <div class="card mb-3"><div class="card-body">
                <form method="post" action="<?= e(url('/mantenimiento/' . $id . '/asignar')) ?>" class="mb-2">
                    <?= csrf_field() ?><label class="form-label small" for="asig"><?= e(t('cleaning.assigned_to')) ?></label>
                    <select class="form-select form-select-sm" id="asig" name="asignado_a" data-autosubmit><option value=""><?= e(t('cleaning.unassigned')) ?></option>
                        <?php foreach ($staff as $s): ?><option value="<?= (int) $s['id'] ?>" <?= (int) $order['asignado_a'] === (int) $s['id'] ? 'selected' : '' ?>><?= e($s['nombre']) ?></option><?php endforeach; ?></select>
                </form>
                <form method="post" action="<?= e(url('/mantenimiento/' . $id . '/cancelar')) ?>" class="d-flex gap-1" data-confirm="<?= e(t('common.confirm')) ?>">
                    <?= csrf_field() ?><input class="form-control form-control-sm" name="motivo" maxlength="255" required placeholder="<?= e(t('bookings.reason_label')) ?>" aria-label="<?= e(t('bookings.reason_label')) ?>">
                    <button class="btn btn-sm btn-outline-danger" type="submit"><?= e(t('maintenance.cancel')) ?></button>
                </form>
            </div></div>
        <?php else: ?>
            <div class="card mb-3"><div class="card-body small"><span class="text-body-secondary"><?= e(t('cleaning.assigned_to')) ?>:</span> <?= e($order['asignado_nombre'] ?? t('cleaning.unassigned')) ?></div></div>
        <?php endif; ?>
        <div class="card mb-3" id="materiales">
            <div class="card-header bg-body fw-semibold"><?= e(t('maintenance.materials')) ?></div>
            <ul class="list-group list-group-flush small">
                <?php foreach ($materials as $m): ?><li class="list-group-item d-flex justify-content-between"><span><?= e($m['descripcion']) ?> × <?= e(rtrim(rtrim(number_format((float) $m['cantidad'], 2, '.', ''), '0'), '.')) ?></span><span><?= $m['costo'] !== null ? e(money($m['costo'], $currency)) : '' ?></span></li><?php endforeach; ?>
                <?php if (!$materials): ?><li class="list-group-item text-body-secondary"><?= e(t('maintenance.no_materials')) ?></li><?php endif; ?>
            </ul>
            <?php if ($canWork && $open): ?>
                <form class="card-body border-top row g-1" method="post" action="<?= e(url('/mantenimiento/' . $id . '/materiales')) ?>">
                    <?= csrf_field() ?>
                    <div class="col-12"><input class="form-control form-control-sm" name="descripcion" maxlength="120" required placeholder="<?= e(t('maintenance.material')) ?>" aria-label="<?= e(t('maintenance.material')) ?>"></div>
                    <div class="col-4"><input class="form-control form-control-sm" name="cantidad" value="1" inputmode="decimal" aria-label="<?= e(t('inventory.quantity')) ?>"></div>
                    <div class="col-5"><input class="form-control form-control-sm" name="costo" inputmode="decimal" placeholder="<?= e(t('maintenance.cost')) ?>" aria-label="<?= e(t('maintenance.cost')) ?>"></div>
                    <div class="col-3 d-grid"><button class="btn btn-sm btn-outline-secondary" type="submit"><?= e(t('bookings.add')) ?></button></div>
                </form>
            <?php endif; ?>
        </div>
    </div>
</div>
