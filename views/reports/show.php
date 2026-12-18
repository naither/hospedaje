<?php /** @var string $code @var array $filters @var array $properties @var array $report @var string $subtitle */
$qs = http_build_query(['r' => $code, 'desde' => $filters['desde'], 'hasta' => $filters['hasta'], 'propiedad' => $filters['propiedad']]);
$limit = 1000;
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h1 class="h4 mb-1"><?= e(t('reports.' . $code)) ?></h1>
        <p class="text-body-secondary small mb-0"><?= e($subtitle) ?></p>
    </div>
    <div class="d-flex gap-2">
        <a class="btn btn-outline-secondary" href="<?= e(url('/reportes')) ?>"><i class="bi bi-arrow-left me-1"></i><?= e(t('nav.reports')) ?></a>
        <a class="btn btn-success" href="<?= e(url('/reportes/ver?' . $qs . '&formato=xlsx')) ?>"><i class="bi bi-file-earmark-excel me-1"></i>Excel</a>
        <a class="btn btn-danger" href="<?= e(url('/reportes/ver?' . $qs . '&formato=pdf')) ?>"><i class="bi bi-file-earmark-pdf me-1"></i>PDF</a>
    </div>
</div>
<form class="card card-body mb-3" method="get" action="<?= e(url('/reportes/ver')) ?>">
    <input type="hidden" name="r" value="<?= e($code) ?>">
    <div class="row g-2 align-items-end">
        <div class="col-6 col-md-3"><label class="form-label small" for="desde"><?= e(t('common.from')) ?></label><input class="form-control" type="date" id="desde" name="desde" value="<?= e($filters['desde']) ?>"></div>
        <div class="col-6 col-md-3"><label class="form-label small" for="hasta"><?= e(t('common.to')) ?></label><input class="form-control" type="date" id="hasta" name="hasta" value="<?= e($filters['hasta']) ?>"></div>
        <div class="col-md-4"><label class="form-label small" for="propiedad"><?= e(t('rooms.map_select')) ?></label>
            <select class="form-select" id="propiedad" name="propiedad"><option value="0"><?= e(t('common.all')) ?></option>
                <?php foreach ($properties as $p): ?><option value="<?= (int) $p['id'] ?>" <?= (int) $p['id'] === $filters['propiedad'] ? 'selected' : '' ?>><?= e($p['nombre_comercial']) ?></option><?php endforeach; ?>
            </select></div>
        <div class="col d-flex justify-content-end"><button class="btn btn-secondary" type="submit"><?= e(t('common.filter')) ?></button></div>
    </div>
</form>
<?php if (!empty($report['note'])): ?><p class="small text-body-secondary"><i class="bi bi-info-circle me-1"></i><?= e(t($report['note'])) ?></p><?php endif; ?>
<div class="card">
    <div class="card-header small"><?= e(t('reports.rows', ['n' => count($report['rows'])])) ?><?= count($report['rows']) > $limit ? ' · ' . e(t('reports.screen_limit', ['n' => $limit])) : '' ?></div>
    <div class="table-responsive"><table class="table table-sm table-hover align-middle mb-0 small">
        <thead class="table-light"><tr><?php foreach ($report['columns'] as $c): ?><th class="<?= in_array($c[2], ['int', 'money', 'percent'], true) ? 'text-end' : '' ?>"><?= e(t($c[1])) ?></th><?php endforeach; ?></tr></thead>
        <tbody>
        <?php foreach (array_slice($report['rows'], 0, $limit) as $row): ?>
            <tr><?php foreach ($report['columns'] as $i => $c): ?><td class="<?= in_array($c[2], ['int', 'money', 'percent'], true) ? 'text-end text-nowrap' : '' ?>"><?= e(Modules\ReportService::format($row[$i] ?? null, $c[2])) ?></td><?php endforeach; ?></tr>
        <?php endforeach; ?>
        <?php if (!$report['rows']): ?><tr><td colspan="<?= count($report['columns']) ?>" class="text-center text-body-secondary py-4"><?= e(t('reports.empty')) ?></td></tr><?php endif; ?>
        </tbody>
    </table></div>
</div>
