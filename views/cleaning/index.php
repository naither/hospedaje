<?php
/** @var bool $manager @var array $tasks @var array $upcoming @var array $staff @var array $properties @var array $rooms @var int $pid @var array $templates */
$staffOptions = ['' => t('cleaning.unassigned')];
foreach ($staff as $s) { $staffOptions[$s['id']] = $s['nombre']; }
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h1 class="h4 mb-1"><?= e($manager ? t('nav.cleaning') : t('cleaning.my_tasks')) ?></h1>
        <p class="text-body-secondary small mb-0"><?= e(t($manager ? 'cleaning.intro_manager' : 'cleaning.intro_staff')) ?></p>
    </div>
    <?php if ($manager): ?><a class="btn btn-outline-secondary btn-sm" href="<?= e(url('/limpieza/listas')) ?>"><i class="bi bi-list-check me-1"></i><?= e(t('cleaning.checklists')) ?></a><?php endif; ?>
</div>

<div class="row g-3">
    <?php foreach ($tasks as $k): $mine = (int) $k['asignado_a'] === Core\Auth::id(); ?>
        <div class="col-md-6 col-xl-4">
            <div class="card h-100 <?= $k['prioridad'] === 'alta' && $k['estado'] !== 'aprobada' ? 'border-danger' : '' ?>">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-1">
                        <div><span class="h5 mb-0"><?= e($k['ambiente_numero']) ?></span> <span class="small text-body-secondary"><?= e($k['propiedad_codigo'] . ($k['sector_nombre'] ? ' · ' . $k['sector_nombre'] : '')) ?></span></div>
                        <?= status_badge(Models\Cleaning::STATE_COLORS[$k['estado']], t('cleaning.state.' . $k['estado'])) ?>
                    </div>
                    <div class="small mb-2"><?= e(t('cleaning.type.' . $k['tipo'])) ?><?= $k['prioridad'] === 'alta' ? ' · <span class="text-danger fw-semibold">' . e(t('cleaning.urgent_arrival')) . '</span>' : '' ?>
                        <?= $k['programada'] < hoy() ? ' · <span class="text-danger">' . e(t('cleaning.late', ['date' => fecha_dia($k['programada'])])) . '</span>' : '' ?></div>
                    <?php if ($manager && in_array($k['estado'], ['pendiente', 'en_curso'], true)): ?>
                        <form method="post" action="<?= e(url('/limpieza/' . $k['id'] . '/asignar')) ?>" class="mb-2 above-stretch">
                            <?= csrf_field() ?><input type="hidden" name="volver" value="lista">
                            <select class="form-select form-select-sm" name="asignado_a" data-autosubmit aria-label="<?= e(t('cleaning.assigned_to')) ?>">
                                <?php foreach ($staffOptions as $id => $name): ?><option value="<?= e((string) $id) ?>" <?= (string) $k['asignado_a'] === (string) $id ? 'selected' : '' ?>><?= e($name) ?></option><?php endforeach; ?>
                            </select>
                        </form>
                    <?php else: ?>
                        <div class="small text-body-secondary mb-2"><i class="bi bi-person me-1"></i><?= e($k['asignado_nombre'] ?? t('cleaning.unassigned')) ?></div>
                    <?php endif; ?>
                    <?php if ($k['inspeccion_nota'] && $k['estado'] === 'en_curso'): ?><div class="small text-danger mb-2"><i class="bi bi-arrow-counterclockwise me-1"></i><?= e($k['inspeccion_nota']) ?></div><?php endif; ?>
                    <a class="btn btn-sm <?= $k['estado'] === 'terminada' && $manager ? 'btn-primary' : ($mine && $k['estado'] !== 'aprobada' ? 'btn-success' : 'btn-outline-primary') ?> stretched-link" href="<?= e(url('/limpieza/' . $k['id'])) ?>">
                        <?= e(t($k['estado'] === 'terminada' && $manager ? 'cleaning.inspect' : ($k['estado'] === 'pendiente' ? 'cleaning.open_task' : 'common.view'))) ?>
                    </a>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
    <?php if (!$tasks): ?><div class="col-12"><div class="card card-body text-center text-body-secondary py-4"><?= e(t($manager ? 'cleaning.none' : 'cleaning.none_mine')) ?></div></div><?php endif; ?>
</div>

<?php if ($manager): ?>
    <div class="row g-3 mt-1">
        <div class="col-xl-7">
            <form class="card" method="post" action="<?= e(url('/limpieza')) ?>" novalidate>
                <?= csrf_field() ?>
                <div class="card-header bg-body fw-semibold"><?= e(t('cleaning.new')) ?></div>
                <div class="card-body row g-2">
                    <div class="col-md-6" data-reload-param="propiedad">
                        <label class="form-label small" for="prop"><?= e(t('nav.properties')) ?></label>
                        <select class="form-select form-select-sm" id="prop"><?php foreach ($properties as $p): ?><option value="<?= (int) $p['id'] ?>" <?= (int) $p['id'] === $pid ? 'selected' : '' ?>><?= e($p['nombre_comercial']) ?></option><?php endforeach; ?></select>
                    </div>
                    <div class="col-md-6"><label class="form-label small" for="ambiente_id"><?= e(t('bookings.room')) ?></label>
                        <select class="form-select form-select-sm" id="ambiente_id" name="ambiente_id"><?php foreach ($rooms as $r): ?><option value="<?= (int) $r['id'] ?>"><?= e($r['numero'] . ' · ' . t('room.state.' . $r['estado'])) ?></option><?php endforeach; ?></select></div>
                    <div class="col-md-4"><label class="form-label small" for="tipo"><?= e(t('rights.type')) ?></label>
                        <select class="form-select form-select-sm" id="tipo" name="tipo"><?php foreach (Models\Cleaning::TYPES as $tp): ?><option value="<?= e($tp) ?>" <?= $tp === 'repaso' ? 'selected' : '' ?>><?= e(t('cleaning.type.' . $tp)) ?></option><?php endforeach; ?></select></div>
                    <div class="col-md-4"><label class="form-label small" for="programada"><?= e(t('cleaning.date')) ?></label><input class="form-control form-control-sm" type="date" id="programada" name="programada" value="<?= e(hoy()) ?>"></div>
                    <div class="col-md-4"><label class="form-label small" for="prioridad"><?= e(t('maintenance.priority')) ?></label>
                        <select class="form-select form-select-sm" id="prioridad" name="prioridad"><option value="normal"><?= e(t('cleaning.priority.normal')) ?></option><option value="alta"><?= e(t('cleaning.priority.alta')) ?></option></select></div>
                    <div class="col-md-6"><label class="form-label small" for="asignado_a"><?= e(t('cleaning.assigned_to')) ?></label>
                        <select class="form-select form-select-sm" id="asignado_a" name="asignado_a"><?php foreach ($staffOptions as $id => $name): ?><option value="<?= e((string) $id) ?>"><?= e($name) ?></option><?php endforeach; ?></select></div>
                    <div class="col-md-6"><label class="form-label small" for="plantilla_id"><?= e(t('cleaning.checklist')) ?></label>
                        <select class="form-select form-select-sm" id="plantilla_id" name="plantilla_id"><option value=""><?= e(t('cleaning.auto_checklist')) ?></option><?php foreach ($templates as $tp): ?><option value="<?= (int) $tp['id'] ?>"><?= e($tp['nombre']) ?></option><?php endforeach; ?></select></div>
                    <div class="col-12"><input class="form-control form-control-sm" name="observaciones" maxlength="500" placeholder="<?= e(t('stays.notes')) ?>" aria-label="<?= e(t('stays.notes')) ?>"></div>
                </div>
                <div class="card-footer bg-body d-flex justify-content-between align-items-center">
                    <span class="small text-body-secondary"><?= e(t('cleaning.auto_help')) ?></span>
                    <button class="btn btn-sm btn-primary" type="submit"><?= e(t('cleaning.create')) ?></button>
                </div>
            </form>
        </div>
        <div class="col-xl-5">
            <div class="card">
                <div class="card-header bg-body fw-semibold"><?= e(t('cleaning.upcoming')) ?></div>
                <ul class="list-group list-group-flush small">
                    <?php foreach ($upcoming as $k): ?>
                        <li class="list-group-item d-flex justify-content-between"><a href="<?= e(url('/limpieza/' . $k['id'])) ?>"><?= e($k['propiedad_codigo'] . ' · ' . $k['ambiente_numero']) ?> · <?= e(t('cleaning.type.' . $k['tipo'])) ?></a><span><?= e(fecha_dia($k['programada'])) ?></span></li>
                    <?php endforeach; ?>
                    <?php if (!$upcoming): ?><li class="list-group-item text-body-secondary"><?= e(t('cleaning.no_upcoming')) ?></li><?php endif; ?>
                </ul>
            </div>
        </div>
    </div>
<?php endif; ?>
