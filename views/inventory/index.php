<?php /** @var array $properties @var int $pid @var array $rooms */ ?>
<h1 class="h4 mb-1"><?= e(t('nav.inventory')) ?></h1>
<p class="text-body-secondary small mb-3"><?= e(t('inventory.intro')) ?></p>

<?php if (!$properties): ?>
    <div class="card card-body text-center py-5 text-body-secondary"><?= e(t('rooms.empty_property')) ?></div>
<?php else: ?>
<form class="mb-3" method="get" action="<?= e(url('/inventario')) ?>">
    <select class="form-select w-auto" name="propiedad" data-autosubmit aria-label="<?= e(t('rooms.map_select')) ?>">
        <?php foreach ($properties as $p): ?><option value="<?= (int) $p['id'] ?>" <?= (int) $p['id'] === $pid ? 'selected' : '' ?>><?= e($p['nombre_comercial']) ?></option><?php endforeach; ?>
    </select>
</form>
<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light small"><tr>
                <th><?= e(t('bookings.room')) ?></th><th><?= e(t('stays.status')) ?></th>
                <th class="text-center"><?= e(t('inventory.items')) ?></th><th class="text-center"><?= e(t('inventory.damaged')) ?></th>
                <th class="text-center"><?= e(t('credentials.title')) ?></th><th></th>
            </tr></thead>
            <tbody>
            <?php foreach ($rooms as $r): ?>
                <tr>
                    <td class="fw-semibold"><?= e($r['numero']) ?> <span class="small text-body-secondary fw-normal"><?= e(t('room.type.' . $r['tipo'])) ?></span></td>
                    <td><?= room_state_badge($r['estado']) ?></td>
                    <td class="text-center"><?= (int) $r['items'] ?: '<span class="text-danger small">' . e(t('inventory.none')) . '</span>' ?></td>
                    <td class="text-center"><?= (int) $r['danados'] ? '<span class="badge text-bg-danger">' . (int) $r['danados'] . '</span>' : '—' ?></td>
                    <td class="text-center"><?= (int) $r['credenciales'] ?><?= (int) $r['credenciales_alerta'] ? ' <span class="badge text-bg-warning" title="' . e(t('credentials.attention')) . '"><i class="bi bi-exclamation-triangle"></i> ' . (int) $r['credenciales_alerta'] . '</span>' : '' ?></td>
                    <td class="text-end"><a class="btn btn-sm btn-outline-primary" href="<?= e(url('/inventario/ambiente/' . $r['id'])) ?>"><?= e(t('common.view')) ?></a></td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$rooms): ?><tr><td colspan="6" class="text-center text-body-secondary py-4"><?= e(t('rooms.empty_rooms')) ?></td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php endif; ?>
