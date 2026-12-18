<?php
/** @var array $rows @var int $total @var int $page @var int $pages @var array $filters @var array $actions */
$query = static fn (int $p) => url('/auditoria') . '?' . http_build_query(array_filter($filters + ['pagina' => $p]));
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h1 class="h4 mb-0"><?= e(t('nav.audit')) ?></h1>
    <?php if (can('auditoria.verificar')): ?>
        <form method="post" action="<?= e(url('/auditoria/verificar')) ?>">
            <?= csrf_field() ?>
            <button class="btn btn-outline-primary" type="submit"><i class="bi bi-patch-check me-1"></i><?= e(t('audit.verify')) ?></button>
        </form>
    <?php endif; ?>
</div>

<form class="card card-body mb-3" method="get" action="<?= e(url('/auditoria')) ?>">
    <div class="row g-2 align-items-end">
        <div class="col-md-4">
            <label class="form-label small" for="accion"><?= e(t('audit.action')) ?></label>
            <select class="form-select" id="accion" name="accion">
                <option value=""><?= e(t('common.all')) ?></option>
                <?php foreach ($actions as $a): ?>
                    <option value="<?= e($a) ?>" <?= $filters['accion'] === $a ? 'selected' : '' ?>><?= e(Core\I18n::has('action.' . $a) ? t('action.' . $a) : $a) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-6 col-md-3">
            <label class="form-label small" for="desde"><?= e(t('common.from')) ?> (UTC)</label>
            <input class="form-control" type="date" id="desde" name="desde" value="<?= e($filters['desde']) ?>">
        </div>
        <div class="col-6 col-md-3">
            <label class="form-label small" for="hasta"><?= e(t('common.to')) ?> (UTC)</label>
            <input class="form-control" type="date" id="hasta" name="hasta" value="<?= e($filters['hasta']) ?>">
        </div>
        <div class="col-md-2 d-grid">
            <button class="btn btn-secondary" type="submit"><?= e(t('common.filter')) ?></button>
        </div>
    </div>
</form>

<div class="card">
    <div class="table-responsive">
        <table class="table table-sm table-hover align-middle mb-0 small">
            <thead class="table-light">
            <tr>
                <th>#</th>
                <th><?= e(t('audit.date')) ?></th>
                <th><?= e(t('audit.user')) ?></th>
                <th><?= e(t('audit.action')) ?></th>
                <th><?= e(t('audit.entity')) ?></th>
                <th><?= e(t('audit.detail')) ?></th>
                <th>IP</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($rows as $r): ?>
                <tr>
                    <td class="text-body-secondary"><?= (int) $r['id'] ?></td>
                    <td class="text-nowrap"><?= e(fecha($r['fecha'])) ?></td>
                    <td><?= e($r['usuario'] ?? '—') ?></td>
                    <td><span class="badge text-bg-light border"><?= e(Core\I18n::has('action.' . $r['accion']) ? t('action.' . $r['accion']) : $r['accion']) ?></span></td>
                    <td class="text-nowrap"><?= e($r['entidad'] ? $r['entidad'] . ($r['entidad_id'] ? ' #' . $r['entidad_id'] : '') : '—') ?></td>
                    <td class="audit-detail"><code><?= e($r['detalle'] ?? '') ?></code></td>
                    <td class="text-nowrap"><?= e($r['ip']) ?></td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$rows): ?>
                <tr><td colspan="7" class="text-center text-body-secondary py-4"><?= e(t('common.no_results')) ?></td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
    <div class="card-footer bg-body d-flex justify-content-between align-items-center small">
        <span class="text-body-secondary"><?= e(t('audit.total', ['n' => $total])) ?></span>
        <?php if ($pages > 1): ?>
        <nav aria-label="<?= e(t('common.pages')) ?>"><ul class="pagination pagination-sm mb-0">
            <li class="page-item <?= $page <= 1 ? 'disabled' : '' ?>"><a class="page-link" href="<?= e($query($page - 1)) ?>">&laquo;</a></li>
            <li class="page-item disabled"><span class="page-link"><?= $page ?> / <?= $pages ?></span></li>
            <li class="page-item <?= $page >= $pages ? 'disabled' : '' ?>"><a class="page-link" href="<?= e($query($page + 1)) ?>">&raquo;</a></li>
        </ul></nav>
        <?php endif; ?>
    </div>
</div>
