<?php
/**
 * Menú lateral (entrega 10: ordenado por tareas diarias y con palabras simples).
 * Cada entrada aparece solo si el usuario tiene el permiso. "Más opciones"
 * agrupa lo que se usa poco y queda cerrado salvo que se esté dentro de una de esas pantallas.
 */
$desk = Controllers\FrontDeskController::usesDesk();
$sections = [
    'nav.section_main' => [
        ['/', $desk ? 'grid-3x3-gap' : 'speedometer2', $desk ? 'nav.desk' : 'nav.dashboard', null, null],
    ],
    'nav.section_daily' => [
        ['/reservas', 'calendar-check', 'nav.bookings', 'reservas.ver', 4],
        ['/checkin', 'box-arrow-in-right', 'nav.checkin', 'checkin.operar', 5],
        ['/checkout', 'box-arrow-right', 'nav.checkout', 'checkout.operar', 5],
        ['/huespedes', 'person-vcard', 'nav.guests', 'huespedes.ver', 3],
        ['/consultar', 'shield-check', 'nav.lookup', 'huespedes.ver', 10],
        ['/visitantes', 'people', 'nav.visitors', 'visitantes.ver', 7],
        ['/limpieza', 'stars', 'nav.cleaning', 'limpieza.ver', 7],
        ['/mantenimiento', 'tools', 'nav.maintenance', 'mantenimiento.ver', 7],
        ['/finanzas/caja', 'safe', 'nav.cash', 'finanzas.cobrar', 8],
        ['/seguridad', 'shield-exclamation', 'nav.security', 'incidentes.reportar', 6],
    ],
    'nav.section_more' => [
        ['/resumen', 'speedometer2', 'nav.summary', $desk ? null : '__never__', null],
        ['/ambientes', 'door-open', 'nav.rooms', 'ambientes.ver', 2],
        ['/propiedades', 'building', 'nav.properties', 'propiedades.ver', 2],
        ['/inventario', 'box-seam', 'nav.inventory', 'inventario.ver', 5],
        ['/tarifas', 'tags', 'nav.rates', 'finanzas.gestionar', 4],
        ['/finanzas', 'cash-coin', 'nav.finance', 'finanzas.ver', 8],
        ['/reportes', 'file-earmark-bar-graph', 'nav.reports', 'reportes.ver', 9],
    ],
    'nav.section_admin' => [
        ['/usuarios', 'person-gear', 'nav.users', 'usuarios.ver', null],
        ['/roles', 'key', 'nav.roles', 'roles.gestionar', null],
        ['/auditoria', 'journal-check', 'nav.audit', 'auditoria.ver', null],
        ['/configuracion', 'gear', 'nav.settings', 'configuracion.ver', null],
        ['/respaldos', 'database-lock', 'nav.backups', 'respaldos.gestionar', 9],
    ],
];
$isActive = static fn (string $path): bool => nav_active($path) !== '' && !($path === '/finanzas' && nav_active('/finanzas/caja') !== '');
$link = static function (array $i) use ($isActive): string {
    [$path, $icon, $label, , $delivery] = $i;
    if ($delivery !== null && !delivered($delivery)) {
        return '<span class="nav-link disabled" aria-disabled="true"><i class="bi bi-' . e($icon) . '"></i><span class="flex-grow-1">' . e(t($label)) . '</span></span>';
    }
    return '<a class="nav-link ' . ($isActive($path) ? 'active' : '') . '" href="' . e(url($path)) . '"><i class="bi bi-' . e($icon) . '"></i><span>' . e(t($label)) . '</span></a>';
};
?>
<nav class="nav flex-column">
<?php foreach ($sections as $sectionKey => $items):
    // La caja está dentro de Finanzas para quien la ve; en el menú diario se muestra igual porque es una tarea de todos los días.
    $visible = array_values(array_filter($items, static fn ($i) => $i[3] === null || ($i[3] !== '__never__' && can($i[3]))));
    if (!$visible) { continue; }
    if ($sectionKey === 'nav.section_more'):
        $open = (bool) array_filter($visible, static fn ($i) => $isActive($i[0])); ?>
        <details class="nav-more" <?= $open ? 'open' : '' ?>>
            <summary class="nav-section"><?= e(t($sectionKey)) ?></summary>
            <?php foreach ($visible as $i) { echo $link($i); } ?>
        </details>
    <?php else: ?>
        <div class="nav-section"><?= e(t($sectionKey)) ?></div>
        <?php foreach ($visible as $i) { echo $link($i); } ?>
    <?php endif; ?>
<?php endforeach; ?>
    <div class="nav-section"><?= e(t('nav.section_help')) ?></div>
    <a class="nav-link <?= nav_active('/ayuda') ?>" href="<?= e(url('/ayuda')) ?>"><i class="bi bi-question-circle"></i><span><?= e(t('nav.help')) ?></span></a>
</nav>
