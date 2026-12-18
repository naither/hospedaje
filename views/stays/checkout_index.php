<?php
/** @var array $stays */
$today = hoy();
?>
<h1 class="h4 mb-1"><?= e(t('nav.checkout')) ?></h1>
<p class="text-body-secondary small mb-3"><?= e(t('stays.checkout_intro')) ?></p>

<div class="card">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="table-light small"><tr>
                <th><?= e(t('bookings.code')) ?></th><th><?= e(t('bookings.titular')) ?></th><th><?= e(t('bookings.room')) ?></th>
                <th><?= e(t('stays.real_checkin')) ?></th><th><?= e(t('bookings.check_out_date')) ?></th><th></th>
            </tr></thead>
            <tbody>
            <?php foreach ($stays as $b): ?>
                <tr>
                    <td><a class="font-monospace" href="<?= e(url('/reservas/' . $b['id'])) ?>"><?= e($b['codigo']) ?></a></td>
                    <td><?= e($b['titular_nombre']) ?><?php if ($b['titular_telefono']): ?><div class="small text-body-secondary"><?= e($b['titular_telefono']) ?></div><?php endif; ?></td>
                    <td><?= e($b['propiedad_codigo'] . ' · ' . $b['ambiente_numero']) ?></td>
                    <td class="small text-nowrap"><?= e(fecha((string) $b['checkin_en'])) ?></td>
                    <td class="text-nowrap"><?= e(fecha_dia($b['fecha_salida'])) ?> <?= e(substr($b['hora_salida'], 0, 5)) ?>
                        <?php if ($b['fecha_salida'] < $today): ?><div><span class="badge text-bg-danger"><?= e(t('stays.overdue')) ?></span></div>
                        <?php elseif ($b['fecha_salida'] === $today): ?><div><span class="badge text-bg-warning"><?= e(t('stays.leaves_today')) ?></span></div><?php endif; ?>
                    </td>
                    <td class="text-end"><a class="btn btn-sm btn-warning" href="<?= e(url('/checkout/' . $b['id'])) ?>"><i class="bi bi-box-arrow-right me-1"></i><?= e(t('stays.do_checkout')) ?></a></td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$stays): ?><tr><td colspan="6" class="text-center text-body-secondary py-4"><?= e(t('stays.no_stays')) ?></td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
