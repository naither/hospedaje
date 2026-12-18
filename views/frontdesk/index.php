<?php
/** @var array $properties @var int $propertyId @var array $groups @var array $counts @var array $arriving @var array $leaving */
$user = auth_user();
$canWalkIn = Controllers\FrontDeskController::canWalkIn();
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h1 class="h3 mb-0"><?= e(t('desk.hello', ['name' => explode(' ', (string) ($user['nombre'] ?? ''))[0]])) ?></h1>
        <p class="text-body-secondary mb-0"><?= e(t('desk.intro')) ?></p>
    </div>
    <?php $action = '/'; require __DIR__ . '/_property.php'; ?>
</div>

<div class="row g-2 mb-4 desk-actions">
    <?php if ($canWalkIn): ?>
    <div class="col-6 col-lg-3"><a class="btn btn-success btn-lg w-100 h-100 py-3" href="<?= e(url('/alojar')) ?>"><i class="bi bi-person-plus d-block fs-2"></i><?= e(t('desk.walkin')) ?><small class="d-block fw-normal"><?= e(t('desk.walkin_hint')) ?></small></a></div>
    <?php endif; ?>
    <?php if (can('reservas.gestionar')): ?>
    <div class="col-6 col-lg-3"><a class="btn btn-primary btn-lg w-100 h-100 py-3" href="<?= e(url('/reservas/nueva')) ?>"><i class="bi bi-calendar-plus d-block fs-2"></i><?= e(t('desk.new_booking')) ?><small class="d-block fw-normal"><?= e(t('desk.new_booking_hint')) ?></small></a></div>
    <?php endif; ?>
    <div class="col-6 col-lg-3"><a class="btn btn-outline-primary btn-lg w-100 h-100 py-3" href="<?= e(url('/consultar')) ?>"><i class="bi bi-search d-block fs-2"></i><?= e(t('desk.find_guest')) ?><small class="d-block fw-normal"><?= e(t('desk.find_guest_hint')) ?></small></a></div>
    <?php if (can('finanzas.cobrar')): ?>
    <div class="col-6 col-lg-3"><a class="btn btn-outline-primary btn-lg w-100 h-100 py-3" href="<?= e(url('/finanzas/caja')) ?>"><i class="bi bi-safe d-block fs-2"></i><?= e(t('desk.my_cash')) ?><small class="d-block fw-normal"><?= e(t('desk.my_cash_hint')) ?></small></a></div>
    <?php endif; ?>
</div>

<?php if ($arriving || $leaving): ?>
<div class="row g-3 mb-4">
    <?php if ($arriving): ?>
    <div class="col-lg-6"><div class="card border-info h-100">
        <div class="card-header bg-info-subtle fw-semibold"><i class="bi bi-box-arrow-in-right me-1"></i><?= e(t('desk.arriving_today', ['n' => count($arriving)])) ?></div>
        <ul class="list-group list-group-flush">
            <?php foreach ($arriving as $r): ?>
                <li class="list-group-item d-flex justify-content-between align-items-center gap-2">
                    <span><strong><?= e($r['numero']) ?></strong> · <?= e($r['llegada']['titular']) ?><?= $r['llegada']['fecha_ingreso'] < hoy() ? ' <span class="badge text-bg-warning">' . e(t('desk.late')) . '</span>' : '' ?></span>
                    <?php if (can('checkin.operar')): ?><a class="btn btn-info" href="<?= e(url('/checkin/' . $r['llegada']['id'])) ?>"><?= e(t('desk.do_checkin')) ?></a><?php endif; ?>
                </li>
            <?php endforeach; ?>
        </ul>
    </div></div>
    <?php endif; ?>
    <?php if ($leaving): ?>
    <div class="col-lg-6"><div class="card border-warning h-100">
        <div class="card-header bg-warning-subtle fw-semibold"><i class="bi bi-box-arrow-right me-1"></i><?= e(t('desk.leaving_today', ['n' => count($leaving)])) ?></div>
        <ul class="list-group list-group-flush">
            <?php foreach ($leaving as $r): ?>
                <li class="list-group-item d-flex justify-content-between align-items-center gap-2">
                    <span><strong><?= e($r['numero']) ?></strong> · <?= e($r['estadia']['titular']) ?><?= $r['estadia']['saldo'] > 0 ? ' <span class="badge text-bg-danger">' . e(t('desk.owes', ['amount' => money($r['estadia']['saldo'], $r['estadia']['moneda'])])) . '</span>' : '' ?></span>
                    <?php if (can('checkout.operar')): ?><a class="btn btn-warning" href="<?= e(url('/checkout/' . $r['estadia']['id'])) ?>"><?= e(t('desk.do_checkout')) ?></a><?php endif; ?>
                </li>
            <?php endforeach; ?>
        </ul>
    </div></div>
    <?php endif; ?>
</div>
<?php endif; ?>

<div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-2">
    <h2 class="h5 mb-0"><?= e(t('desk.rooms')) ?></h2>
    <div class="d-flex flex-wrap gap-2 small" aria-label="<?= e(t('desk.legend')) ?>">
        <?php foreach (Models\Room::STATES as $st): if (!$counts[$st]) { continue; } ?>
            <span class="room-legend state-<?= e($st) ?>"><?= e(t('room.state.' . $st)) ?>: <strong><?= (int) $counts[$st] ?></strong></span>
        <?php endforeach; ?>
    </div>
</div>
<p class="small text-body-secondary"><?= e(t('desk.tap_room')) ?></p>

<?php foreach ($groups as $group => $rooms): ?>
    <?php if (count($groups) > 1): ?><h3 class="h6 text-body-secondary mt-3"><?= e($group) ?></h3><?php endif; ?>
    <div class="room-grid mb-2">
        <?php foreach ($rooms as $r): $s = $r['estadia']; $a = $r['llegada']; ?>
            <a class="room-tile state-<?= e($r['estado']) ?>" href="<?= e(url('/mostrador/ambiente/' . $r['id'])) ?>">
                <span class="room-number"><?= e($r['numero']) ?></span>
                <span class="room-state"><?= e(t('room.state.' . $r['estado'])) ?></span>
                <?php if ($s): ?>
                    <span class="room-who text-truncate"><?= e($s['titular']) ?></span>
                    <?php if ($s['sale_hoy']): ?><span class="badge text-bg-warning"><?= e(t('desk.leaves_today')) ?></span><?php else: ?><span class="room-meta"><?= e(t('desk.leaves_on', ['date' => fecha_dia($s['fecha_salida'])])) ?></span><?php endif; ?>
                    <?php if ($s['saldo'] > 0): ?><span class="badge text-bg-danger"><?= e(t('desk.owes', ['amount' => money($s['saldo'], $s['moneda'])])) ?></span><?php endif; ?>
                <?php elseif ($a): ?>
                    <span class="room-who text-truncate"><?= e(t('desk.arrives', ['name' => $a['titular']])) ?></span>
                <?php endif; ?>
            </a>
        <?php endforeach; ?>
    </div>
<?php endforeach; ?>
<?php if (!$groups): ?><div class="alert alert-light border"><?= e(t('desk.no_rooms')) ?></div><?php endif; ?>
