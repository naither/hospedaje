<?php /** @var array $orders @var string $state @var bool $manager */ ?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h1 class="h4 mb-1"><?= e(t('nav.maintenance')) ?></h1>
        <p class="text-body-secondary small mb-0"><?= e(t($manager ? 'maintenance.intro_manager' : (can('mantenimiento.operar') ? 'maintenance.intro_tech' : 'maintenance.intro'))) ?></p>
    </div>
    <?php if (can('mantenimiento.ver') || $manager): ?><a class="btn btn-warning" href="<?= e(url('/mantenimiento/nueva')) ?>"><i class="bi bi-tools me-1"></i><?= e(t($manager ? 'maintenance.new' : 'maintenance.report')) ?></a><?php endif; ?>
</div>
<ul class="nav nav-pills mb-3 small">
    <?php foreach (['abiertas', 'resuelta', 'cancelada'] as $st): ?><li class="nav-item"><a class="nav-link <?= $state === $st ? 'active' : '' ?>" href="<?= e(url('/mantenimiento?estado=' . $st)) ?>"><?= e(t('maintenance.filter.' . $st)) ?></a></li><?php endforeach; ?>
</ul>
<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light small"><tr><th><?= e(t('bookings.code')) ?></th><th><?= e(t('bookings.room')) ?></th><th><?= e(t('incidents.description')) ?></th><th><?= e(t('maintenance.priority')) ?></th><th><?= e(t('cleaning.assigned_to')) ?></th><th><?= e(t('stays.status')) ?></th></tr></thead>
            <tbody>
            <?php foreach ($orders as $o): ?>
                <tr>
                    <td><a class="font-monospace" href="<?= e(url('/mantenimiento/' . $o['id'])) ?>"><?= e($o['codigo']) ?></a><div class="small text-body-secondary"><?= e(t('maintenance.origin.' . $o['origen'])) ?></div></td>
                    <td><?= e($o['propiedad_codigo'] . ' · ' . $o['ambiente_numero']) ?><?= (int) $o['bloquea_ambiente'] ? '<div><span class="badge text-bg-dark">' . e(t('maintenance.blocks')) . '</span></div>' : '' ?></td>
                    <td class="small"><?= e(mb_strimwidth(str_replace("\n", ' ', $o['descripcion']), 0, 100, '…')) ?></td>
                    <td><?= status_badge(Models\Maintenance::PRIORITY_COLORS[$o['prioridad']], t('maintenance.prio.' . $o['prioridad'])) ?></td>
                    <td class="small"><?= e($o['asignado_nombre'] ?? '—') ?></td>
                    <td><?= status_badge(Models\Maintenance::STATE_COLORS[$o['estado']], t('maintenance.state.' . $o['estado'])) ?></td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$orders): ?><tr><td colspan="6" class="text-center text-body-secondary py-4"><?= e(t('maintenance.empty')) ?></td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
