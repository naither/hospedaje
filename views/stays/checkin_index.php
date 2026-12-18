<?php
/** @var array $arrivals */
$today = hoy();
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h1 class="h4 mb-1"><?= e(t('nav.checkin')) ?></h1>
        <p class="text-body-secondary small mb-0"><?= e(t('stays.checkin_intro')) ?></p>
    </div>
    <?php if (can('reservas.gestionar')): ?>
        <a class="btn btn-outline-primary" href="<?= e(url('/reservas/nueva?' . http_build_query(['desde' => $today, 'hasta' => hoy(1)]))) ?>"><i class="bi bi-person-walking me-1"></i><?= e(t('stays.walk_in')) ?></a>
    <?php endif; ?>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="table-light small"><tr>
                <th><?= e(t('bookings.code')) ?></th><th><?= e(t('bookings.titular')) ?></th><th><?= e(t('bookings.room')) ?></th>
                <th><?= e(t('bookings.check_in_date')) ?></th><th><?= e(t('bookings.check_out_date')) ?></th><th><?= e(t('stays.status')) ?></th><th></th>
            </tr></thead>
            <tbody>
            <?php foreach ($arrivals as $b):
                $late = $b['fecha_ingreso'] < $today;
                $tomorrow = $b['fecha_ingreso'] > $today; ?>
                <tr>
                    <td><a class="font-monospace" href="<?= e(url('/reservas/' . $b['id'])) ?>"><?= e($b['codigo']) ?></a></td>
                    <td><?= e($b['titular_nombre']) ?><div class="small text-body-secondary"><?= e(t('bookings.nights', ['n' => $b['noches']])) ?> · <?= (int) $b['num_huespedes'] ?> <i class="bi bi-person"></i></div></td>
                    <td><?= e($b['propiedad_codigo'] . ' · ' . $b['ambiente_numero']) ?></td>
                    <td class="text-nowrap"><?= e(fecha_dia($b['fecha_ingreso'])) ?> <?= e(substr($b['hora_ingreso'], 0, 5)) ?>
                        <?php if ($late): ?><div><span class="badge text-bg-danger"><?= e(t('stays.late_arrival')) ?></span></div><?php elseif ($tomorrow): ?><div><span class="badge text-bg-light border"><?= e(t('stays.tomorrow')) ?></span></div><?php endif; ?>
                    </td>
                    <td class="text-nowrap"><?= e(fecha_dia($b['fecha_salida'])) ?></td>
                    <td><?= booking_state_badge($b['estado']) ?></td>
                    <td class="text-end">
                        <?php if ($b['estado'] === 'pendiente'): ?>
                            <a class="btn btn-sm btn-outline-secondary" href="<?= e(url('/reservas/' . $b['id'])) ?>"><?= e(t('stays.confirm_first')) ?></a>
                        <?php elseif (!$tomorrow): ?>
                            <a class="btn btn-sm btn-success" href="<?= e(url('/checkin/' . $b['id'])) ?>"><i class="bi bi-box-arrow-in-right me-1"></i><?= e(t('stays.do_checkin')) ?></a>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$arrivals): ?><tr><td colspan="7" class="text-center text-body-secondary py-4"><?= e(t('stays.no_arrivals')) ?></td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
