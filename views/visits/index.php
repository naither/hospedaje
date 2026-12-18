<?php /** @var array $inside @var array $history @var string $day */
$now = gmdate('Y-m-d H:i:s');
$row = static function (array $v, bool $live) use ($now): string {
    ob_start(); ?>
    <tr class="<?= $live && $v['hora_limite'] < $now ? 'table-danger' : '' ?>">
        <td><a href="<?= e(url('/huespedes/' . $v['persona_id'])) ?>"><?= e($v['persona_nombre']) ?></a>
            <div class="small text-body-secondary"><?= e(Models\DocumentType::label($v) . ' ' . Models\Guest::masked($v['numero_documento_fin']) . ' (' . $v['pais_emisor'] . ')') ?></div></td>
        <td><?= e(t('visit.type.' . $v['tipo'])) ?><?= $v['empresa'] ? '<div class="small text-body-secondary">' . e($v['empresa']) . '</div>' : '' ?></td>
        <td class="small"><?= e($v['propiedad_codigo'] . ($v['ambiente_numero'] ? ' · ' . $v['ambiente_numero'] : '')) ?>
            <?= $v['anfitrion_nombre'] ? '<div class="text-body-secondary">' . e(t('visits.visits', ['name' => $v['anfitrion_nombre']])) . '</div>' : '' ?>
            <div class="text-body-secondary"><?= e($v['motivo']) ?></div></td>
        <td class="small text-nowrap"><?= e(fecha($v['ingreso'])) ?><?= $v['credencial_temporal'] ? '<div>' . e(t('visits.pass')) . ': ' . e($v['credencial_temporal']) . '</div>' : '' ?></td>
        <td class="small text-nowrap"><?= e(fecha($v['hora_limite'])) ?><?= $live && $v['hora_limite'] < $now ? '<div><span class="badge text-bg-danger">' . e(t('visits.overdue')) . '</span></div>' : '' ?></td>
        <td class="text-end text-nowrap">
            <?php if ($live): ?>
                <?php if (can('visitantes.gestionar')): ?>
                    <form method="post" action="<?= e(url('/visitantes/' . $v['id'] . '/salida')) ?>" data-confirm="<?= e(t('visits.exit_confirm', ['name' => $v['persona_nombre']])) ?>">
                        <?= csrf_field() ?><button class="btn btn-sm btn-outline-secondary" type="submit"><i class="bi bi-box-arrow-right me-1"></i><?= e(t('visits.exit')) ?></button>
                    </form>
                <?php endif; ?>
            <?php else: ?>
                <span class="small"><?= $v['salida'] ? e(fecha($v['salida'])) : '<span class="badge text-bg-warning">' . e(t('visits.inside')) . '</span>' ?></span>
            <?php endif; ?>
        </td>
    </tr>
    <?php return (string) ob_get_clean();
};
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h1 class="h4 mb-1"><?= e(t('nav.visitors')) ?></h1>
        <p class="text-body-secondary small mb-0"><?= e(t('visits.intro')) ?></p>
    </div>
    <?php if (can('visitantes.gestionar')): ?><a class="btn btn-primary" href="<?= e(url('/visitantes/nuevo')) ?>"><i class="bi bi-person-plus me-1"></i><?= e(t('visits.new')) ?></a><?php endif; ?>
</div>

<div class="card mb-3">
    <div class="card-header bg-body fw-semibold d-flex justify-content-between"><span><?= e(t('visits.inside_now')) ?></span><span class="badge text-bg-secondary"><?= count($inside) ?></span></div>
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="table-light small"><tr><th><?= e(t('alerts.person')) ?></th><th><?= e(t('rights.type')) ?></th><th><?= e(t('visits.destination')) ?></th><th><?= e(t('visits.entry')) ?></th><th><?= e(t('visits.limit')) ?></th><th></th></tr></thead>
            <tbody>
                <?php foreach ($inside as $v): echo $row($v, true); endforeach; ?>
                <?php if (!$inside): ?><tr><td colspan="6" class="text-center text-body-secondary py-3"><?= e(t('visits.nobody')) ?></td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="card">
    <div class="card-header bg-body d-flex flex-wrap justify-content-between align-items-center gap-2">
        <span class="fw-semibold"><?= e(t('visits.log')) ?></span>
        <form method="get" action="<?= e(url('/visitantes')) ?>"><input class="form-control form-control-sm" type="date" name="fecha" value="<?= e($day) ?>" data-autosubmit aria-label="<?= e(t('incidents.date')) ?>"></form>
    </div>
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="table-light small"><tr><th><?= e(t('alerts.person')) ?></th><th><?= e(t('rights.type')) ?></th><th><?= e(t('visits.destination')) ?></th><th><?= e(t('visits.entry')) ?></th><th><?= e(t('visits.limit')) ?></th><th class="text-end"><?= e(t('visits.exit_time')) ?></th></tr></thead>
            <tbody>
                <?php foreach ($history as $v): echo $row($v, false); endforeach; ?>
                <?php if (!$history): ?><tr><td colspan="6" class="text-center text-body-secondary py-3"><?= e(t('visits.none_day')) ?></td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
