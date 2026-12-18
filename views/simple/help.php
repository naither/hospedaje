<?php
/** Ayuda en palabras simples: qué hacer en cada tarea diaria. */
$tasks = [
    ['lookup', 'shield-check', '/consultar', 'huespedes.ver'],
    ['walkin', 'person-plus', '/alojar', 'reservas.gestionar'],
    ['checkin', 'box-arrow-in-right', '/checkin', 'checkin.operar'],
    ['checkout', 'box-arrow-right', '/checkout', 'checkout.operar'],
    ['charge', 'cash-coin', '/', 'finanzas.cobrar'],
    ['extend', 'calendar-plus', '/', 'reservas.gestionar'],
    ['booking', 'calendar-check', '/reservas/nueva', 'reservas.gestionar'],
    ['visit', 'people', '/visitantes', 'visitantes.ver'],
    ['cleaning', 'stars', '/limpieza', 'limpieza.ver'],
    ['problem', 'exclamation-triangle', '/incidentes/nuevo', 'incidentes.reportar'],
    ['cash', 'safe', '/finanzas/caja', 'finanzas.cobrar'],
    ['backup', 'database-lock', '/respaldos', 'respaldos.gestionar'],
];
?>
<h1 class="h3 mb-1"><?= e(t('help.title')) ?></h1>
<p class="lead"><?= e(t('help.intro')) ?></p>

<div class="card mb-4">
    <div class="card-header fw-semibold"><?= e(t('help.colors')) ?></div>
    <div class="card-body d-flex flex-wrap gap-2">
        <?php foreach (Models\Room::STATES as $st): ?>
            <div class="room-legend state-<?= e($st) ?> p-2"><strong><?= e(t('room.state.' . $st)) ?></strong><br><span class="small"><?= e(t('desk.explain.' . $st)) ?></span></div>
        <?php endforeach; ?>
    </div>
</div>

<div class="accordion help-list" id="help">
<?php $n = 0; foreach ($tasks as [$key, $icon, $link, $perm]): if (!can($perm)) { continue; } $n++; ?>
    <div class="accordion-item">
        <h2 class="accordion-header">
            <button class="accordion-button <?= $n > 1 ? 'collapsed' : '' ?> fs-5" type="button" data-bs-toggle="collapse" data-bs-target="#h-<?= e($key) ?>" aria-expanded="<?= $n === 1 ? 'true' : 'false' ?>">
                <i class="bi bi-<?= e($icon) ?> me-2"></i><?= e(t('help.' . $key . '.title')) ?>
            </button>
        </h2>
        <div id="h-<?= e($key) ?>" class="accordion-collapse collapse <?= $n === 1 ? 'show' : '' ?>" data-bs-parent="#help">
            <div class="accordion-body">
                <ol class="fs-6 mb-3">
                    <?php foreach (explode('|', t('help.' . $key . '.steps')) as $step): ?><li class="mb-1"><?= e(trim($step)) ?></li><?php endforeach; ?>
                </ol>
                <a class="btn btn-primary" href="<?= e(url($link)) ?>"><?= e(t('help.go')) ?></a>
            </div>
        </div>
    </div>
<?php endforeach; ?>
</div>
<p class="mt-4 small text-body-secondary"><?= e(t('help.font_hint')) ?></p>
