<?php
/** @var array $stats @var array $settings */
$user = auth_user();
$cards = [
    'huespedes'    => ['person-vcard', 'dashboard.guests', '/huespedes'],
    'usuarios'     => ['people', 'dashboard.active_users', '/usuarios'],
    'sesiones'     => ['broadcast', 'dashboard.active_sessions', null],
    'eventos_hoy'  => ['journal-text', 'dashboard.events_today', '/auditoria'],
    'fallidos_24h' => ['shield-lock', 'dashboard.failed_logins', '/auditoria?accion=login_fallido'],
];
$deliveries = [
    1 => 'dashboard.d1', 2 => 'dashboard.d2', 3 => 'dashboard.d3', 4 => 'dashboard.d4', 5 => 'dashboard.d5',
    6 => 'dashboard.d6', 7 => 'dashboard.d7', 8 => 'dashboard.d8', 9 => 'dashboard.d9',
];
?>
<div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-4">
    <div>
        <h1 class="h4 mb-1"><?= e(t('dashboard.hello', ['name' => explode(' ', (string) $user['nombre'])[0]])) ?></h1>
        <div class="text-body-secondary small"><?= e(t('dashboard.subtitle')) ?></div>
    </div>
    <div class="small text-body-secondary">
        <i class="bi bi-globe2 me-1"></i><?= e($settings['pais'] ?? '') ?> · <?= e($settings['zona_horaria'] ?? '') ?> · <?= e($settings['moneda_base'] ?? '') ?>
    </div>
</div>

<?php if (!empty($setup)): ?>
<div class="card border-primary mb-4">
    <div class="card-header bg-primary-subtle fw-semibold"><i class="bi bi-list-check me-1"></i><?= e(t('setup.title')) ?></div>
    <ul class="list-group list-group-flush">
        <?php foreach ($setup as [$key, $done, $link]): ?>
            <li class="list-group-item d-flex justify-content-between align-items-center gap-2">
                <span><i class="bi <?= $done ? 'bi-check-circle-fill text-success' : 'bi-circle text-body-tertiary' ?> me-2"></i><span class="<?= $done ? 'text-body-secondary' : 'fw-semibold' ?>"><?= e(t($key)) ?></span></span>
                <?php if (!$done): ?><a class="btn btn-sm btn-primary" href="<?= e(url($link)) ?>"><?= e(t('setup.do')) ?></a><?php endif; ?>
            </li>
        <?php endforeach; ?>
    </ul>
</div>
<?php endif; ?>

<?php if ($bookings !== null): ?>
<div class="row g-3 mb-3">
    <?php foreach ([
        ['llegadas', 'box-arrow-in-right', 'dashboard.arrivals_today', can('checkin.operar') && delivered(5) ? '/checkin' : '/reservas?' . http_build_query(['llegada' => hoy(), 'estado' => 'activas'])],
        ['salidas', 'box-arrow-right', 'dashboard.departures_today', can('checkout.operar') && delivered(5) ? '/checkout' : '/reservas?' . http_build_query(['salida' => hoy(), 'estado' => 'activas'])],
        ['alojados', 'house-check', 'dashboard.in_house', '/reservas?estado=en_alojamiento'],
        ['pendientes', 'hourglass-split', 'dashboard.pending_bookings', '/reservas?estado=pendiente'],
    ] as [$key, $icon, $label, $link]): ?>
        <div class="col-6 col-xl-3">
            <div class="card stat-card h-100 border-primary-subtle">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <span class="text-body-secondary small"><?= e(t($label)) ?></span>
                        <i class="bi bi-<?= e($icon) ?> text-primary"></i>
                    </div>
                    <div class="value mt-1"><?= (int) $bookings[$key] ?></div>
                    <a class="small stretched-link" href="<?= e(url($link)) ?>"><?= e(t('common.view')) ?></a>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>
<?php endif; ?>

<?php if (!empty($ops)): ?>
<div class="row g-3 mb-3">
    <?php if ($ops['visitas'] !== null): ?>
        <div class="col-6 col-xl-3"><div class="card stat-card h-100 <?= $ops['visitas'] ? 'border-danger' : '' ?>"><div class="card-body">
            <div class="d-flex justify-content-between"><span class="text-body-secondary small"><?= e(t('dashboard.visits_overdue')) ?></span><i class="bi bi-people <?= $ops['visitas'] ? 'text-danger' : 'text-body-secondary' ?>"></i></div>
            <div class="value mt-1"><?= (int) $ops['visitas'] ?></div><a class="small stretched-link" href="<?= e(url('/visitantes')) ?>"><?= e(t('common.view')) ?></a></div></div></div>
    <?php endif; ?>
    <?php if ($ops['limpieza'] !== null): ?>
        <div class="col-6 col-xl-3"><div class="card stat-card h-100"><div class="card-body">
            <div class="d-flex justify-content-between"><span class="text-body-secondary small"><?= e(t('dashboard.cleaning_pending')) ?></span><i class="bi bi-stars text-warning"></i></div>
            <div class="value mt-1"><?= (int) (($ops['limpieza']['pendientes'] ?? 0) + ($ops['limpieza']['en_curso'] ?? 0)) ?></div><a class="small stretched-link" href="<?= e(url('/limpieza')) ?>"><?= e(t('common.view')) ?></a></div></div></div>
        <div class="col-6 col-xl-3"><div class="card stat-card h-100"><div class="card-body">
            <div class="d-flex justify-content-between"><span class="text-body-secondary small"><?= e(t('dashboard.to_inspect')) ?></span><i class="bi bi-clipboard-check text-primary"></i></div>
            <div class="value mt-1"><?= (int) ($ops['limpieza']['por_inspeccionar'] ?? 0) ?></div><a class="small stretched-link" href="<?= e(url('/limpieza')) ?>"><?= e(t('common.view')) ?></a></div></div></div>
    <?php endif; ?>
    <?php if ($ops['mantenimiento'] !== null): ?>
        <div class="col-6 col-xl-3"><div class="card stat-card h-100"><div class="card-body">
            <div class="d-flex justify-content-between"><span class="text-body-secondary small"><?= e(t('dashboard.maintenance_open')) ?></span><i class="bi bi-tools text-danger"></i></div>
            <div class="value mt-1"><?= (int) $ops['mantenimiento'] ?></div><a class="small stretched-link" href="<?= e(url('/mantenimiento')) ?>"><?= e(t('common.view')) ?></a></div></div></div>
    <?php endif; ?>
</div>
<?php endif; ?>

<?php if ($occupancy !== null): ?>
<div class="row g-3 mb-3">
    <?php foreach ([
        ['propiedades', 'building', 'dashboard.properties', '/propiedades', null],
        ['ambientes', 'door-open', 'dashboard.rooms', '/ambientes', null],
        ['disponible', 'check-circle', 'room.state.disponible', '/ambientes?estado=disponible', 'success'],
        ['ocupado', 'person-fill', 'room.state.ocupado', '/ambientes?estado=ocupado', 'primary'],
        ['limpieza', 'stars', 'room.state.limpieza', '/ambientes?estado=limpieza', 'warning'],
        ['mantenimiento', 'tools', 'room.state.mantenimiento', '/ambientes?estado=mantenimiento', 'danger'],
    ] as [$key, $icon, $label, $link, $color]): ?>
        <div class="col-6 col-md-4 col-xl-2">
            <div class="card stat-card h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <span class="text-body-secondary small"><?= e(t($label)) ?></span>
                        <i class="bi bi-<?= e($icon) ?> <?= $color ? 'text-' . $color : 'text-body-tertiary' ?>"></i>
                    </div>
                    <div class="value mt-1"><?= (int) ($occupancy[$key] ?? 0) ?></div>
                    <a class="small stretched-link" href="<?= e(url($link)) ?>"><?= e(t('common.view')) ?></a>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>
<?php endif; ?>

<?php if ($stats): ?>
<div class="row g-3 mb-4">
    <?php foreach ($cards as $key => [$icon, $label, $link]): if (!array_key_exists($key, $stats)) { continue; } ?>
        <div class="col-6 col-xl-3">
            <div class="card stat-card h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <span class="text-body-secondary small"><?= e(t($label)) ?></span>
                        <i class="bi bi-<?= e($icon) ?> text-body-tertiary"></i>
                    </div>
                    <div class="value mt-1"><?= e($stats[$key]) ?></div>
                    <?php if ($link): ?><a class="small stretched-link" href="<?= e(url($link)) ?>"><?= e(t('common.view')) ?></a><?php endif; ?>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>
<?php endif; ?>
