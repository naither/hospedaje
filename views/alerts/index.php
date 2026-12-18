<?php /** @var array $alerts @var string $state */ ?>
<h1 class="h4 mb-1"><?= e(t('alerts.title')) ?></h1>
<p class="text-body-secondary small mb-3"><?= e(t('alerts.intro')) ?></p>
<ul class="nav nav-pills mb-3 small">
    <?php foreach (['propuesta', 'vigente', 'por_revisar', 'en_revision', 'retirada', 'rechazada', 'vencida'] as $st): ?>
        <li class="nav-item"><a class="nav-link <?= $state === $st ? 'active' : '' ?>" href="<?= e(url('/alertas?estado=' . $st)) ?>"><?= e(t('alert.filter.' . $st)) ?></a></li>
    <?php endforeach; ?>
</ul>
<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light small"><tr><th><?= e(t('alerts.person')) ?></th><th><?= e(t('alerts.level')) ?></th><th><?= e(t('alerts.summary')) ?></th><th><?= e(t('alerts.scope')) ?></th><th><?= e(t('stays.status')) ?></th></tr></thead>
            <tbody>
            <?php foreach ($alerts as $a): ?>
                <tr>
                    <td><a href="<?= e(url('/alertas/' . $a['id'])) ?>"><?= e($a['persona_nombre']) ?></a><div class="small text-body-secondary font-monospace"><?= e($a['incidente_codigo']) ?></div></td>
                    <td><?= status_badge(Models\Alert::LEVEL_COLORS[$a['nivel']], t('alert.level.' . $a['nivel'])) ?></td>
                    <td class="small"><?= e(mb_strimwidth($a['resumen'], 0, 120, '…')) ?></td>
                    <td class="small"><?= e($a['alcance_nombre'] ?? t('rates.all_properties')) ?></td>
                    <td><?= status_badge(Models\Alert::STATE_COLORS[$a['estado']], t('alert.state.' . $a['estado'])) ?><?php if ($a['estado'] === 'vigente' && $a['fecha_revision'] && $a['fecha_revision'] <= hoy()): ?><div class="small text-danger"><?= e(t('alerts.review_due')) ?></div><?php endif; ?></td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$alerts): ?><tr><td colspan="5" class="text-center text-body-secondary py-4"><?= e(t('alerts.empty')) ?></td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
