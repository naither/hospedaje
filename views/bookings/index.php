<?php /** @var array $bookings @var int $total @var array $filters @var int $page @var int $pages @var array $properties */
$stateOptions = ['activas' => t('bookings.filter_active'), '' => t('common.all')] + label_options(Models\Booking::STATES, 'booking.state.');
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h1 class="h4 mb-0"><?= e(t('nav.bookings')) ?></h1>
    <div class="d-flex gap-2">
        <a class="btn btn-outline-secondary" href="<?= e(url('/reservas/calendario')) ?>"><i class="bi bi-calendar3 me-1"></i><?= e(t('bookings.calendar')) ?></a>
        <?php if (can('reservas.gestionar')): ?>
            <a class="btn btn-primary" href="<?= e(url('/reservas/nueva')) ?>"><i class="bi bi-plus-lg me-1"></i><?= e(t('bookings.new')) ?></a>
        <?php endif; ?>
    </div>
</div>

<form class="card card-body mb-3" method="get" action="<?= e(url('/reservas')) ?>">
    <div class="row g-2 align-items-end">
        <div class="col-md-3"><label class="form-label small" for="q"><?= e(t('bookings.search')) ?></label><input class="form-control" id="q" name="q" value="<?= e($filters['q']) ?>" placeholder="R2612-…"></div>
        <div class="col-md-3"><label class="form-label small" for="propiedad"><?= e(t('rooms.map_select')) ?></label>
            <select class="form-select" id="propiedad" name="propiedad"><option value="0"><?= e(t('common.all')) ?></option>
                <?php foreach ($properties as $p): ?><option value="<?= (int) $p['id'] ?>" <?= (int) $p['id'] === $filters['propiedad'] ? 'selected' : '' ?>><?= e($p['nombre_comercial']) ?></option><?php endforeach; ?>
            </select></div>
        <div class="col-md-2"><label class="form-label small" for="estado"><?= e(t('properties.state')) ?></label>
            <select class="form-select" id="estado" name="estado"><?php foreach ($stateOptions as $k => $v): ?><option value="<?= e($k) ?>" <?= $filters['estado'] === (string) $k ? 'selected' : '' ?>><?= e($v) ?></option><?php endforeach; ?></select></div>
        <div class="col-6 col-md-2"><label class="form-label small" for="desde"><?= e(t('common.from')) ?></label><input class="form-control" type="date" id="desde" name="desde" value="<?= e($filters['desde']) ?>"></div>
        <div class="col-6 col-md-2"><label class="form-label small" for="hasta"><?= e(t('common.to')) ?></label><input class="form-control" type="date" id="hasta" name="hasta" value="<?= e($filters['hasta']) ?>"></div>
        <?php foreach (['llegada', 'salida'] as $k): if ($filters[$k] !== ''): ?>
            <input type="hidden" name="<?= $k ?>" value="<?= e($filters[$k]) ?>">
            <div class="col-12 small"><span class="badge text-bg-primary"><?= e(t('bookings.filter_' . $k, ['date' => fecha_dia($filters[$k])])) ?></span> <a href="<?= e(url('/reservas')) ?>"><?= e(t('bookings.clear_filter')) ?></a></div>
        <?php endif; endforeach; ?>
        <div class="col-12 d-flex justify-content-end"><button class="btn btn-secondary" type="submit"><?= e(t('common.filter')) ?></button></div>
    </div>
</form>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light"><tr>
                <th><?= e(t('bookings.code')) ?></th><th><?= e(t('bookings.titular')) ?></th><th><?= e(t('bookings.room')) ?></th>
                <th><?= e(t('bookings.stay')) ?></th><th class="text-center"><i class="bi bi-people"></i></th><th class="text-end"><?= e(t('bookings.total')) ?></th><th><?= e(t('properties.state')) ?></th>
            </tr></thead>
            <tbody>
            <?php foreach ($bookings as $b): ?>
                <tr>
                    <td><a class="fw-semibold font-monospace" href="<?= e(url('/reservas/' . $b['id'])) ?>"><?= e($b['codigo']) ?></a>
                        <div class="small text-body-secondary"><?= e(t('channel.' . $b['canal_codigo'])) ?><?= $b['codigo_externo'] ? ' · ' . e($b['codigo_externo']) : '' ?></div></td>
                    <td><?= e($b['titular_nombre']) ?></td>
                    <td class="small"><?= e($b['propiedad_codigo'] . ' ' . $b['ambiente_numero']) ?></td>
                    <td class="small text-nowrap"><?= e(fecha_dia($b['fecha_ingreso'])) ?> → <?= e(fecha_dia($b['fecha_salida'])) ?><div class="text-body-secondary"><?= e(t('bookings.nights', ['n' => $b['noches']])) ?></div></td>
                    <td class="text-center small"><?= (int) $b['num_huespedes'] ?></td>
                    <td class="text-end small text-nowrap"><?= e(money($b['total'], $b['moneda'])) ?></td>
                    <td><?= booking_state_badge($b['estado']) ?></td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$bookings): ?><tr><td colspan="7" class="text-center text-body-secondary py-4"><?= e(t('common.no_results')) ?></td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
    <div class="card-footer bg-body d-flex justify-content-between align-items-center small">
        <span class="text-body-secondary"><?= e(t('bookings.total_count', ['n' => $total])) ?></span>
        <?php if ($pages > 1): $link = static fn (int $p) => url('/reservas') . '?' . http_build_query(array_filter($filters + ['pagina' => $p])); ?>
            <ul class="pagination pagination-sm mb-0">
                <li class="page-item <?= $page <= 1 ? 'disabled' : '' ?>"><a class="page-link" href="<?= e($link($page - 1)) ?>">&laquo;</a></li>
                <li class="page-item disabled"><span class="page-link"><?= $page ?> / <?= $pages ?></span></li>
                <li class="page-item <?= $page >= $pages ? 'disabled' : '' ?>"><a class="page-link" href="<?= e($link($page + 1)) ?>">&raquo;</a></li>
            </ul>
        <?php endif; ?>
    </div>
</div>
