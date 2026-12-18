<?php /** @var ?int $openIncidents @var ?array $counts @var array $proposals @var array $toReview @var ?int $openRights */ ?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h1 class="h4 mb-1"><?= e(t('nav.security')) ?></h1>
        <p class="text-body-secondary small mb-0"><?= e(t('security.intro')) ?></p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a class="btn btn-danger" href="<?= e(url('/incidentes/nuevo')) ?>"><i class="bi bi-exclamation-octagon me-1"></i><?= e(t('incidents.new')) ?></a>
        <?php if (can('derechos.recibir')): ?><a class="btn btn-outline-secondary" href="<?= e(url('/derechos/nueva')) ?>"><i class="bi bi-envelope-paper me-1"></i><?= e(t('rights.new')) ?></a><?php endif; ?>
    </div>
</div>

<div class="row g-3 mb-3">
    <div class="col-6 col-xl-3">
        <div class="card stat-card h-100"><div class="card-body">
            <span class="text-body-secondary small"><?= e(t(can('incidentes.ver') ? 'security.open_incidents' : 'security.my_reports')) ?></span>
            <div class="value mt-1"><?= $openIncidents !== null ? (int) $openIncidents : '—' ?></div>
            <a class="small stretched-link" href="<?= e(url('/incidentes')) ?>"><?= e(t('common.view')) ?></a>
        </div></div>
    </div>
    <?php if ($counts !== null): ?>
        <?php foreach ([['propuestas', 'security.pending_approval', 'propuesta'], ['vigentes', 'security.active_alerts', 'vigente'], ['por_revisar', 'security.to_review', 'por_revisar']] as [$k, $label, $st]): ?>
            <div class="col-6 col-xl-2">
                <div class="card stat-card h-100"><div class="card-body">
                    <span class="text-body-secondary small"><?= e(t($label)) ?></span>
                    <div class="value mt-1"><?= (int) ($counts[$k] ?? 0) ?></div>
                    <a class="small stretched-link" href="<?= e(url('/alertas?estado=' . $st)) ?>"><?= e(t('common.view')) ?></a>
                </div></div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
    <?php if ($openRights !== null): ?>
        <div class="col-6 col-xl-3">
            <div class="card stat-card h-100"><div class="card-body">
                <span class="text-body-secondary small"><?= e(t('security.open_rights')) ?></span>
                <div class="value mt-1"><?= (int) $openRights ?></div>
                <a class="small stretched-link" href="<?= e(url('/derechos')) ?>"><?= e(t('common.view')) ?></a>
            </div></div>
        </div>
    <?php endif; ?>
</div>

<?php foreach ([['security.approve_title', $proposals, 'security.approve_help'], ['security.review_title', $toReview, 'security.review_help']] as [$title, $list, $help]): if (!$list) { continue; } ?>
    <div class="card mb-3">
        <div class="card-header bg-body fw-semibold"><?= e(t($title)) ?></div>
        <div class="list-group list-group-flush">
            <?php foreach ($list as $a): ?>
                <a class="list-group-item list-group-item-action" href="<?= e(url('/alertas/' . $a['id'])) ?>">
                    <div class="d-flex justify-content-between">
                        <span class="fw-semibold"><?= e($a['persona_nombre']) ?></span>
                        <?= status_badge(Models\Alert::LEVEL_COLORS[$a['nivel']], t('alert.level.' . $a['nivel'])) ?>
                    </div>
                    <div class="small text-body-secondary"><?= e($a['incidente_codigo']) ?> · <?= e(mb_strimwidth($a['resumen'], 0, 140, '…')) ?></div>
                </a>
            <?php endforeach; ?>
        </div>
        <div class="card-footer bg-body small text-body-secondary"><?= e(t($help)) ?></div>
    </div>
<?php endforeach; ?>

<div class="card">
    <div class="card-body small">
        <div class="fw-semibold mb-1"><?= e(t('security.principles')) ?></div>
        <ul class="mb-0 ps-3 text-body-secondary">
            <li><?= e(t('security.p1')) ?></li>
            <li><?= e(t('security.p2')) ?></li>
            <li><?= e(t('security.p3')) ?></li>
            <li><?= e(t('security.p4')) ?></li>
        </ul>
    </div>
</div>
