<?php /** @var array $reports */ ?>
<div class="mb-3">
    <h1 class="h4 mb-1"><?= e(t('nav.reports')) ?></h1>
    <p class="text-body-secondary small mb-0"><?= e(t('reports.intro')) ?></p>
</div>
<div class="row g-3">
    <?php foreach ($reports as $code => [, $icon]): ?>
        <div class="col-md-6 col-xl-4">
            <div class="card h-100 position-relative">
                <div class="card-body">
                    <h2 class="h6"><i class="bi bi-<?= e($icon) ?> me-1"></i><a class="stretched-link text-decoration-none" href="<?= e(url('/reportes/ver?r=' . $code)) ?>"><?= e(t('reports.' . $code)) ?></a></h2>
                    <p class="small text-body-secondary mb-0"><?= e(t('reports.' . $code . '_help')) ?></p>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
    <?php if (!$reports): ?><div class="col-12"><p class="text-body-secondary"><?= e(t('reports.none')) ?></p></div><?php endif; ?>
</div>
