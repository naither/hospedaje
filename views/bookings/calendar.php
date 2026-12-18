<?php
/** @var array $properties @var int $pid @var array $rooms @var array $bookings @var string $start @var int $days */
$dates = [];
$d = new DateTimeImmutable($start);
for ($i = 0; $i < $days; $i++) {
    $dates[] = $d->modify("+$i days")->format('Y-m-d');
}
$end = (new DateTimeImmutable($start))->modify("+$days days")->format('Y-m-d');
$byRoom = [];
foreach ($bookings as $b) {
    $byRoom[(int) $b['ambiente_id']][] = $b;
}
$today = hoy();
$canCreate = can('reservas.gestionar');
$weekday = static fn (string $ymd) => t('weekday.' . (new DateTimeImmutable($ymd))->format('N'));
$nav = static fn (string $s) => url('/reservas/calendario') . '?' . http_build_query(['propiedad' => $pid, 'inicio' => $s, 'dias' => $days]);
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h1 class="h4 mb-0"><?= e(t('bookings.calendar')) ?></h1>
    <div class="d-flex gap-2">
        <a class="btn btn-outline-secondary" href="<?= e(url('/reservas')) ?>"><i class="bi bi-list-ul me-1"></i><?= e(t('bookings.list')) ?></a>
        <?php if ($canCreate): ?><a class="btn btn-primary" href="<?= e(url('/reservas/nueva?propiedad=' . $pid)) ?>"><i class="bi bi-plus-lg me-1"></i><?= e(t('bookings.new')) ?></a><?php endif; ?>
    </div>
</div>

<?php if (!$properties): ?>
    <div class="card card-body text-center py-5 text-body-secondary"><?= e(t('rooms.empty_property')) ?></div>
<?php else: ?>
<form class="d-flex flex-wrap gap-2 mb-3" method="get" action="<?= e(url('/reservas/calendario')) ?>">
    <select class="form-select w-auto" name="propiedad" data-autosubmit aria-label="<?= e(t('rooms.map_select')) ?>">
        <?php foreach ($properties as $p): ?><option value="<?= (int) $p['id'] ?>" <?= (int) $p['id'] === $pid ? 'selected' : '' ?>><?= e($p['nombre_comercial']) ?></option><?php endforeach; ?>
    </select>
    <input type="hidden" name="inicio" value="<?= e($start) ?>">
    <select class="form-select w-auto" name="dias" data-autosubmit aria-label="<?= e(t('bookings.days')) ?>">
        <option value="14" <?= $days === 14 ? 'selected' : '' ?>><?= e(t('bookings.days_n', ['n' => 14])) ?></option>
        <option value="30" <?= $days === 30 ? 'selected' : '' ?>><?= e(t('bookings.days_n', ['n' => 30])) ?></option>
    </select>
    <div class="btn-group">
        <a class="btn btn-outline-secondary" href="<?= e($nav((new DateTimeImmutable($start))->modify("-$days days")->format('Y-m-d'))) ?>" aria-label="<?= e(t('bookings.previous')) ?>"><i class="bi bi-chevron-left"></i></a>
        <a class="btn btn-outline-secondary" href="<?= e($nav(hoy(-1))) ?>"><?= e(t('bookings.today')) ?></a>
        <a class="btn btn-outline-secondary" href="<?= e($nav($end)) ?>" aria-label="<?= e(t('bookings.next')) ?>"><i class="bi bi-chevron-right"></i></a>
    </div>
</form>

<div class="card">
    <div class="table-responsive calendar-wrap">
        <table class="table table-bordered mb-0 booking-calendar">
            <thead>
            <tr>
                <th class="room-col"><?= e(t('bookings.room')) ?></th>
                <?php foreach ($dates as $date): ?>
                    <th class="day-col <?= $date === $today ? 'is-today' : '' ?>"><div class="small text-body-secondary"><?= e($weekday($date)) ?></div><?= e(substr($date, 8, 2)) ?>/<?= e(substr($date, 5, 2)) ?></th>
                <?php endforeach; ?>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($rooms as $room):
                $rid = (int) $room['id'];
                $list = $byRoom[$rid] ?? [];
                ?>
                <tr>
                    <th class="room-col"><a href="<?= e(url('/ambientes/' . $rid)) ?>"><?= e($room['numero']) ?></a> <span class="small text-body-secondary fw-normal"><?= e(t('room.type.' . $room['tipo'])) ?></span></th>
                    <?php
                    $i = 0;
                    while ($i < $days):
                        $date = $dates[$i];
                        $current = null;
                        foreach ($list as $b) {
                            if ($b['fecha_ingreso'] <= $date && $b['fecha_salida'] > $date) { $current = $b; break; }
                        }
                        if ($current):
                            $span = 0;
                            while ($i + $span < $days && $dates[$i + $span] < $current['fecha_salida']) { $span++; }
                            ?>
                            <td colspan="<?= $span ?>" class="booking-cell">
                                <a class="booking-bar state-<?= e($current['estado']) ?>" href="<?= e(url('/reservas/' . $current['id'])) ?>" title="<?= e($current['codigo'] . ' · ' . $current['titular_nombre'] . ' · ' . t('booking.state.' . $current['estado'])) ?>">
                                    <?= e($current['titular_nombre']) ?>
                                </a>
                            </td>
                            <?php $i += $span;
                        else: ?>
                            <td class="free-cell <?= $date === $today ? 'is-today' : '' ?>">
                                <?php if ($canCreate && $date >= $today && $room['estado'] !== 'fuera_servicio'): ?>
                                    <a class="free-link" href="<?= e(url('/reservas/nueva?' . http_build_query(['propiedad' => $pid, 'ambiente' => $rid, 'desde' => $date, 'hasta' => (new DateTimeImmutable($date))->modify('+1 day')->format('Y-m-d')]))) ?>" aria-label="<?= e(t('bookings.new') . ' ' . $room['numero'] . ' ' . fecha_dia($date)) ?>"><i class="bi bi-plus"></i></a>
                                <?php endif; ?>
                            </td>
                            <?php $i++;
                        endif;
                    endwhile; ?>
                </tr>
            <?php endforeach; ?>
            <?php if (!$rooms): ?><tr><td colspan="<?= $days + 1 ?>" class="text-center text-body-secondary py-4"><?= e(t('rooms.empty_rooms')) ?></td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
    <div class="card-footer bg-body small d-flex flex-wrap gap-3">
        <?php foreach (['pendiente', 'confirmada', 'en_preparacion', 'en_alojamiento', 'finalizada'] as $st): ?>
            <span><span class="legend-dot state-<?= e($st) ?>"></span><?= e(t('booking.state.' . $st)) ?></span>
        <?php endforeach; ?>
    </div>
</div>
<?php endif; ?>
