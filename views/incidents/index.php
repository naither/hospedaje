<?php /** @var array $incidents @var int $total @var int $page @var array $filters @var array $properties */ ?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h1 class="h4 mb-0"><?= e(t('incidents.title')) ?></h1>
    <a class="btn btn-danger" href="<?= e(url('/incidentes/nuevo')) ?>"><i class="bi bi-exclamation-octagon me-1"></i><?= e(t('incidents.new')) ?></a>
</div>
<?php if (!can('incidentes.ver')): ?><div class="alert alert-light border small"><?= e(t('incidents.only_own')) ?></div><?php endif; ?>
<form class="card card-body mb-3" method="get" action="<?= e(url('/incidentes')) ?>">
    <div class="row g-2 align-items-end">
        <div class="col-md-4"><label class="form-label small" for="q"><?= e(t('incidents.search')) ?></label><input class="form-control" id="q" name="q" value="<?= e($filters['q']) ?>"></div>
        <div class="col-md-3"><label class="form-label small" for="estado"><?= e(t('stays.status')) ?></label>
            <select class="form-select" id="estado" name="estado">
                <option value=""><?= e(t('incidents.all')) ?></option>
                <option value="abiertos" <?= $filters['estado'] === 'abiertos' ? 'selected' : '' ?>><?= e(t('incidents.open')) ?></option>
                <?php foreach (Models\Incident::STATES as $st): ?><option value="<?= e($st) ?>" <?= $filters['estado'] === $st ? 'selected' : '' ?>><?= e(t('incident.state.' . $st)) ?></option><?php endforeach; ?>
            </select></div>
        <div class="col-md-3"><label class="form-label small" for="propiedad"><?= e(t('nav.properties')) ?></label>
            <select class="form-select" id="propiedad" name="propiedad"><option value="0"><?= e(t('rates.all_properties')) ?></option>
                <?php foreach ($properties as $p): ?><option value="<?= (int) $p['id'] ?>" <?= (int) $p['id'] === $filters['propiedad'] ? 'selected' : '' ?>><?= e($p['nombre_comercial']) ?></option><?php endforeach; ?>
            </select></div>
        <div class="col-md-2 d-grid"><button class="btn btn-outline-primary" type="submit"><?= e(t('bookings.apply')) ?></button></div>
    </div>
</form>
<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light small"><tr><th><?= e(t('bookings.code')) ?></th><th><?= e(t('incidents.when')) ?></th><th><?= e(t('incidents.category')) ?></th><th><?= e(t('incidents.place')) ?></th><th><?= e(t('stays.status')) ?></th></tr></thead>
            <tbody>
            <?php foreach ($incidents as $i): ?>
                <tr>
                    <td><a class="font-monospace" href="<?= e(url('/incidentes/' . $i['id'])) ?>"><?= e($i['codigo']) ?></a><?= $i['origen'] === 'checkout' ? ' <span class="badge text-bg-light border">' . e(t('incidents.from_checkout')) . '</span>' : '' ?></td>
                    <td class="small text-nowrap"><?= e(fecha($i['fecha_hecho'])) ?></td>
                    <td><?= e(t('incident.cat.' . $i['categoria'])) ?><div class="small text-body-secondary"><?= e(mb_strimwidth(str_replace("\n", ' ', $i['descripcion']), 0, 90, '…')) ?></div></td>
                    <td class="small"><?= e($i['propiedad_codigo'] . ($i['ambiente_numero'] ? ' · ' . $i['ambiente_numero'] : '')) ?><?= $i['reserva_codigo'] ? '<div class="font-monospace">' . e($i['reserva_codigo']) . '</div>' : '' ?></td>
                    <td><?= status_badge(Models\Incident::STATE_COLORS[$i['estado']], t('incident.state.' . $i['estado'])) ?></td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$incidents): ?><tr><td colspan="5" class="text-center text-body-secondary py-4"><?= e(t('incidents.empty')) ?></td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
    <div class="card-footer bg-body small text-body-secondary d-flex justify-content-between">
        <span><?= e(t('incidents.total', ['n' => $total])) ?></span>
        <span>
            <?php if ($page > 1): ?><a href="<?= e(url('/incidentes?' . http_build_query($filters + ['pagina' => $page - 1]))) ?>"><?= e(t('bookings.previous')) ?></a><?php endif; ?>
            <?php if ($page * Models\Incident::PER_PAGE < $total): ?> <a href="<?= e(url('/incidentes?' . http_build_query($filters + ['pagina' => $page + 1]))) ?>"><?= e(t('bookings.next')) ?></a><?php endif; ?>
        </span>
    </div>
</div>
