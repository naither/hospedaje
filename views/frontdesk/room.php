<?php
/** @var array $room @var ?array $stay @var array $guests @var array $payments @var float $balance @var array $next @var ?array $arrivalToday
 *  @var ?array $cleaning @var array $maintenance @var bool $canWalkIn */
$st = $room['estado'];
?>
<nav aria-label="breadcrumb"><ol class="breadcrumb"><li class="breadcrumb-item"><a href="<?= e(url('/')) ?>"><?= e(t('desk.title')) ?></a></li><li class="breadcrumb-item active"><?= e(t('desk.room_title', ['n' => $room['numero']])) ?></li></ol></nav>

<div class="room-hero state-<?= e($st) ?> mb-3">
    <div class="room-number"><?= e($room['numero']) ?></div>
    <div>
        <div class="fs-4 fw-semibold"><?= e(t('room.state.' . $st)) ?></div>
        <div class="small"><?= e(t('room.type.' . $room['tipo'])) ?> · <?= e(t('desk.capacity', ['n' => (int) $room['capacidad_max']])) ?></div>
    </div>
</div>
<p class="lead"><?= e(t('desk.explain.' . $st)) ?></p>

<div class="row g-3">
    <div class="col-lg-6">
        <div class="d-grid gap-2 mb-3 desk-big-buttons">
            <?php if ($stay): ?>
                <?php if (can('checkout.operar')): ?><a class="btn btn-warning btn-lg" href="<?= e(url('/checkout/' . $stay['id'])) ?>"><i class="bi bi-box-arrow-right me-2"></i><?= e(t('desk.do_checkout')) ?></a><?php endif; ?>
                <?php if (can('finanzas.cobrar')): ?><a class="btn btn-success btn-lg" href="<?= e(url('/reservas/' . $stay['id'] . '#pagos')) ?>"><i class="bi bi-cash-coin me-2"></i><?= e(t('desk.charge')) ?></a><?php endif; ?>
                <?php if (can('reservas.gestionar')): ?><a class="btn btn-outline-primary btn-lg" href="<?= e(url('/reservas/' . $stay['id'] . '/editar')) ?>"><i class="bi bi-calendar-plus me-2"></i><?= e(t('desk.extend')) ?></a><?php endif; ?>
                <a class="btn btn-outline-secondary btn-lg" href="<?= e(url('/reservas/' . $stay['id'])) ?>"><i class="bi bi-eye me-2"></i><?= e(t('desk.see_booking')) ?></a>
            <?php elseif ($arrivalToday): ?>
                <?php if (can('checkin.operar')): ?><a class="btn btn-info btn-lg" href="<?= e(url('/checkin/' . $arrivalToday['id'])) ?>"><i class="bi bi-box-arrow-in-right me-2"></i><?= e(t('desk.do_checkin_for', ['name' => $arrivalToday['titular']])) ?></a><?php endif; ?>
                <a class="btn btn-outline-secondary btn-lg" href="<?= e(url('/reservas/' . $arrivalToday['id'])) ?>"><i class="bi bi-eye me-2"></i><?= e(t('desk.see_booking')) ?></a>
            <?php endif; ?>
            <?php if ($canWalkIn && !$stay && !$arrivalToday): ?>
                <a class="btn btn-success btn-lg" href="<?= e(url('/alojar/' . $room['id'])) ?>"><i class="bi bi-person-plus me-2"></i><?= e(t('desk.walkin_here')) ?></a>
            <?php endif; ?>
            <?php if (can('reservas.gestionar') && $st !== 'fuera_servicio'): ?>
                <a class="btn btn-outline-primary btn-lg" href="<?= e(url('/reservas/nueva?' . http_build_query(['propiedad' => $room['propiedad_id'], 'ambiente' => $room['id'], 'desde' => hoy(1), 'hasta' => hoy(2)]))) ?>"><i class="bi bi-calendar-plus me-2"></i><?= e(t('desk.book_later')) ?></a>
            <?php endif; ?>
            <?php if ($cleaning && (can('limpieza.ver'))): ?>
                <a class="btn btn-outline-warning btn-lg" href="<?= e(url('/limpieza/' . $cleaning['id'])) ?>"><i class="bi bi-stars me-2"></i><?= e(t('desk.see_cleaning')) ?></a>
            <?php endif; ?>
            <?php foreach ($maintenance as $m): if (!can('mantenimiento.ver')) { break; } ?>
                <a class="btn btn-outline-danger btn-lg" href="<?= e(url('/mantenimiento/' . $m['id'])) ?>"><i class="bi bi-tools me-2"></i><?= e(t('desk.see_repair', ['code' => $m['codigo']])) ?></a>
            <?php endforeach; ?>
            <?php if (can('ambientes.gestionar') && in_array($st, ['disponible', 'fuera_servicio'], true)): ?>
                <a class="btn btn-outline-dark" href="<?= e(url('/ambientes/' . $room['id'])) ?>"><i class="bi bi-gear me-2"></i><?= e(t($st === 'fuera_servicio' ? 'desk.enable_room' : 'desk.disable_room')) ?></a>
            <?php endif; ?>
        </div>
        <?php if (can('incidentes.reportar')): ?>
            <a class="small text-danger" href="<?= e(url('/incidentes/nuevo?' . http_build_query(['propiedad' => $room['propiedad_id'], 'ambiente' => $room['id']]))) ?>"><i class="bi bi-exclamation-triangle me-1"></i><?= e(t('desk.report_problem')) ?></a>
        <?php endif; ?>
    </div>
    <div class="col-lg-6">
        <?php if ($stay): ?>
        <div class="card mb-3">
            <div class="card-header fw-semibold"><?= e(t('desk.who_is_here')) ?></div>
            <ul class="list-group list-group-flush">
                <?php foreach ($guests as $g): ?><li class="list-group-item"><a href="<?= e(url('/huespedes/' . $g['id'])) ?>"><?= e($g['nombres'] . ' ' . $g['apellidos']) ?></a></li><?php endforeach; ?>
            </ul>
            <div class="card-body small">
                <div><?= e(t('desk.stay_dates', ['from' => fecha_dia($stay['fecha_ingreso']), 'to' => fecha_dia($stay['fecha_salida']), 'time' => substr((string) $stay['hora_salida'], 0, 5)])) ?></div>
                <div class="fs-5 mt-2 <?= $balance > 0 ? 'text-danger fw-semibold' : 'text-success' ?>"><?= e($balance > 0 ? t('desk.owes', ['amount' => money($balance, $stay['moneda'])]) : t('desk.paid_up')) ?></div>
            </div>
            <?php if ($payments): ?>
            <ul class="list-group list-group-flush border-top">
                <?php foreach ($payments as $p): ?>
                    <li class="list-group-item d-flex justify-content-between align-items-center small">
                        <span><?= e(fecha($p['fecha'])) ?> · <?= e(t('payment.type.' . $p['tipo'])) ?> · <?= e(money($p['monto'], $p['moneda'])) ?></span>
                        <a class="btn btn-sm btn-outline-secondary" href="<?= e(url('/pagos/' . $p['id'] . '/recibo')) ?>" target="_blank" rel="noopener"><i class="bi bi-printer me-1"></i><?= e(t('receipt.print')) ?></a>
                    </li>
                <?php endforeach; ?>
            </ul>
            <?php endif; ?>
        </div>
        <?php endif; ?>
        <div class="card">
            <div class="card-header fw-semibold"><?= e(t('desk.next_bookings')) ?></div>
            <ul class="list-group list-group-flush">
                <?php foreach ($next as $b): ?>
                    <li class="list-group-item"><a href="<?= e(url('/reservas/' . $b['id'])) ?>"><?= e(fecha_dia($b['fecha_ingreso']) . ' → ' . fecha_dia($b['fecha_salida'])) ?></a> · <?= e($b['titular']) ?></li>
                <?php endforeach; ?>
                <?php if (!$next): ?><li class="list-group-item text-body-secondary"><?= e(t('desk.no_next')) ?></li><?php endif; ?>
            </ul>
        </div>
    </div>
</div>
