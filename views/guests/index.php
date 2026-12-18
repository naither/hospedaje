<?php /** @var array $guests @var int $total @var string $q @var int $page @var int $pages */
$full = can('huespedes.documentos');
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h1 class="h4 mb-0"><?= e(t('nav.guests')) ?></h1>
    <?php if (can('huespedes.gestionar')): ?>
        <a class="btn btn-primary" href="<?= e(url('/huespedes/nuevo')) ?>"><i class="bi bi-person-plus me-1"></i><?= e(t('guests.new')) ?></a>
    <?php endif; ?>
</div>

<form class="mb-3" method="get" action="<?= e(url('/huespedes')) ?>" role="search">
    <div class="input-group search-wide">
        <span class="input-group-text"><i class="bi bi-search"></i></span>
        <input class="form-control" type="search" name="q" value="<?= e($q) ?>" placeholder="<?= e(t('guests.search')) ?>" aria-label="<?= e(t('guests.search')) ?>" autofocus>
        <button class="btn btn-secondary" type="submit"><?= e(t('guests.search_button')) ?></button>
    </div>
    <div class="form-text"><?= e(t('guests.search_help')) ?></div>
</form>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
            <tr>
                <th><?= e(t('guests.full_name')) ?></th>
                <th><?= e(t('guests.document')) ?></th>
                <th><?= e(t('guests.nationality')) ?></th>
                <th><?= e(t('guests.phone')) ?></th>
                <th class="text-center"><i class="bi bi-camera" title="<?= e(t('guests.documents')) ?>"></i></th>
                <th><?= e(t('guests.registered')) ?></th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($guests as $g): ?>
                <tr>
                    <td><a class="fw-semibold" href="<?= e(url('/huespedes/' . $g['id'])) ?>"><?= e($g['apellidos'] . ', ' . $g['nombres']) ?></a></td>
                    <td class="small"><?= e(Models\DocumentType::label($g)) ?> <span class="font-monospace"><?= e(Models\Guest::masked($g['numero_documento_fin'])) ?></span> <span class="text-body-secondary">(<?= e($g['pais_emisor']) ?>)</span></td>
                    <td class="small"><?= e($g['nacionalidad']) ?></td>
                    <td class="small"><?= e($g['telefono'] ?? '—') ?></td>
                    <td class="text-center small"><?= $full ? (int) $g['documentos'] : '—' ?></td>
                    <td class="small text-body-secondary"><?= e(fecha($g['creado_en'], false)) ?></td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$guests): ?>
                <tr><td colspan="6" class="text-center text-body-secondary py-4">
                    <?= e($q !== '' ? t('guests.not_found') : t('guests.empty')) ?>
                    <?php if ($q !== '' && can('huespedes.gestionar')): ?>
                        <div class="mt-2"><a class="btn btn-sm btn-primary" href="<?= e(url('/huespedes/nuevo')) ?>"><?= e(t('guests.new')) ?></a></div>
                    <?php endif; ?>
                </td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
    <div class="card-footer bg-body d-flex justify-content-between align-items-center small">
        <span class="text-body-secondary"><?= e(t('guests.total', ['n' => $total])) ?></span>
        <?php if ($pages > 1): $link = static fn (int $p) => url('/huespedes') . '?' . http_build_query(array_filter(['q' => $q, 'pagina' => $p])); ?>
            <ul class="pagination pagination-sm mb-0">
                <li class="page-item <?= $page <= 1 ? 'disabled' : '' ?>"><a class="page-link" href="<?= e($link($page - 1)) ?>">&laquo;</a></li>
                <li class="page-item disabled"><span class="page-link"><?= $page ?> / <?= $pages ?></span></li>
                <li class="page-item <?= $page >= $pages ? 'disabled' : '' ?>"><a class="page-link" href="<?= e($link($page + 1)) ?>">&raquo;</a></li>
            </ul>
        <?php endif; ?>
    </div>
</div>
