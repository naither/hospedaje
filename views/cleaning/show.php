<?php
/** @var array $task @var array $items @var array $results @var array $materials @var array $staff @var array $orders */
$id = (int) $task['id'];
$manager = can('limpieza.gestionar');
$mine = (int) $task['asignado_a'] === Core\Auth::id();
$canWork = $manager || ($mine && can('limpieza.operar'));
$working = $task['estado'] === 'en_curso' && $canWork;
$oldItems = (array) old('item', []);
?>
<nav aria-label="breadcrumb"><ol class="breadcrumb small">
    <li class="breadcrumb-item"><a href="<?= e(url('/limpieza')) ?>"><?= e(t('nav.cleaning')) ?></a></li>
    <li class="breadcrumb-item active" aria-current="page"><?= e($task['propiedad_codigo'] . ' · ' . $task['ambiente_numero']) ?></li>
</ol></nav>
<div class="d-flex flex-wrap align-items-center gap-2 mb-3">
    <h1 class="h4 mb-0"><?= e(t('cleaning.type.' . $task['tipo'])) ?> · <?= e($task['propiedad_nombre'] . ' ' . $task['ambiente_numero']) ?></h1>
    <?= status_badge(Models\Cleaning::STATE_COLORS[$task['estado']], t('cleaning.state.' . $task['estado'])) ?>
    <?= room_state_badge($task['ambiente_estado']) ?>
</div>

<div class="row g-3">
    <div class="col-xl-8">
        <?php if ($task['inspeccion_nota'] && $task['estado'] === 'en_curso'): ?>
            <div class="alert alert-warning small"><strong><?= e(t('cleaning.returned')) ?>:</strong> <?= e($task['inspeccion_nota']) ?></div>
        <?php endif; ?>
        <?php if ($task['estado'] === 'pendiente' && $canWork): ?>
            <form method="post" action="<?= e(url('/limpieza/' . $id . '/iniciar')) ?>" class="card card-body mb-3 d-flex flex-row align-items-center justify-content-between gap-2">
                <?= csrf_field() ?>
                <span class="small"><?= e(t('cleaning.start_help')) ?></span>
                <button class="btn btn-success" type="submit"><i class="bi bi-play-fill me-1"></i><?= e(t('cleaning.start')) ?></button>
            </form>
        <?php endif; ?>

        <form class="card mb-3" method="post" action="<?= e(url('/limpieza/' . $id . '/terminar')) ?>">
            <?= csrf_field() ?>
            <div class="card-header bg-body fw-semibold"><?= e(t('cleaning.checklist')) ?><?= $task['plantilla_nombre'] ? ' · <span class="fw-normal">' . e($task['plantilla_nombre']) . '</span>' : '' ?></div>
            <div class="card-body">
                <?php foreach ($items as $it): $iid = (int) $it['id']; $res = $results[$iid] ?? null;
                    $checked = isset($oldItems[$iid]) ? !empty($oldItems[$iid]['cumplido']) : (bool) ($res['cumplido'] ?? false);
                    $note = (string) ($oldItems[$iid]['nota'] ?? $res['nota'] ?? ''); ?>
                    <div class="checklist-row">
                        <input class="form-check-input" type="checkbox" name="item[<?= $iid ?>][cumplido]" value="1" id="it<?= $iid ?>" <?= $checked ? 'checked' : '' ?> <?= $working ? '' : 'disabled' ?>>
                        <div class="flex-grow-1">
                            <label class="form-check-label" for="it<?= $iid ?>"><?= e($it['texto']) ?><?= (int) $it['obligatorio'] ? '' : ' <span class="small text-body-secondary">(' . e(t('cleaning.optional')) . ')</span>' ?></label>
                            <?php if ($working): ?>
                                <input class="form-control form-control-sm mt-1" name="item[<?= $iid ?>][nota]" maxlength="255" value="<?= e($note) ?>" placeholder="<?= e(t('cleaning.note_if_not')) ?>" aria-label="<?= e(t('inventory.note')) ?>">
                            <?php elseif ($note !== ''): ?><div class="small text-body-secondary"><?= e($note) ?></div><?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
                <?php if (!$items): ?><p class="small text-body-secondary mb-0"><?= e(t('cleaning.no_checklist')) ?></p><?php endif; ?>
                <?php if ($working): ?>
                    <label class="form-label small mt-3" for="observaciones"><?= e(t('stays.notes')) ?></label>
                    <textarea class="form-control" id="observaciones" name="observaciones" rows="2" maxlength="500"><?= e((string) old('observaciones', $task['observaciones'] ?? '')) ?></textarea>
                <?php elseif ($task['observaciones']): ?>
                    <div class="small mt-3"><strong><?= e(t('stays.notes')) ?>:</strong> <?= e($task['observaciones']) ?></div>
                <?php endif; ?>
            </div>
            <?php if ($working): ?>
                <div class="card-footer bg-body d-flex justify-content-between align-items-center">
                    <span class="small text-body-secondary"><?= e(t('cleaning.finish_help')) ?></span>
                    <button class="btn btn-primary" type="submit"><i class="bi bi-check2-all me-1"></i><?= e(t('cleaning.finish')) ?></button>
                </div>
            <?php endif; ?>
        </form>

        <?php if ($task['estado'] === 'terminada' && $manager): ?>
            <form class="card card-body mb-3 border-primary" method="post" action="<?= e(url('/limpieza/' . $id . '/inspeccion')) ?>">
                <?= csrf_field() ?>
                <div class="fw-semibold mb-1"><?= e(t('cleaning.inspection')) ?></div>
                <p class="small text-body-secondary"><?= e(t('cleaning.inspection_help')) ?></p>
                <input class="form-control mb-2" name="nota" maxlength="500" placeholder="<?= e(t('cleaning.inspection_note')) ?>" aria-label="<?= e(t('cleaning.inspection_note')) ?>">
                <div class="d-flex gap-2">
                    <button class="btn btn-success" type="submit" name="decision" value="aprobar"><i class="bi bi-check-circle me-1"></i><?= e(t('cleaning.approve')) ?></button>
                    <button class="btn btn-outline-danger" type="submit" name="decision" value="rechazar"><i class="bi bi-arrow-counterclockwise me-1"></i><?= e(t('cleaning.reject')) ?></button>
                </div>
            </form>
        <?php endif; ?>

        <?php if ($canWork && in_array($task['estado'], ['pendiente', 'en_curso'], true)): ?>
            <form class="card card-body mb-3" method="post" action="<?= e(url('/limpieza/' . $id . '/desperfecto')) ?>">
                <?= csrf_field() ?>
                <div class="fw-semibold mb-1"><i class="bi bi-tools me-1"></i><?= e(t('cleaning.report_issue')) ?></div>
                <textarea class="form-control mb-2" name="descripcion" rows="2" maxlength="2000" required placeholder="<?= e(t('cleaning.issue_ph')) ?>" aria-label="<?= e(t('cleaning.report_issue')) ?>"></textarea>
                <div class="d-flex flex-wrap gap-3 align-items-center">
                    <select class="form-select form-select-sm w-auto" name="prioridad" aria-label="<?= e(t('maintenance.priority')) ?>"><?php foreach (['media', 'alta', 'urgente'] as $p): ?><option value="<?= e($p) ?>"><?= e(t('maintenance.prio.' . $p)) ?></option><?php endforeach; ?></select>
                    <div class="form-check mb-0"><input class="form-check-input" type="checkbox" name="bloquea" value="1" id="bloquea"><label class="form-check-label small" for="bloquea"><?= e(t('cleaning.issue_blocks')) ?></label></div>
                    <button class="btn btn-sm btn-outline-warning ms-auto" type="submit"><?= e(t('cleaning.send_issue')) ?></button>
                </div>
            </form>
        <?php endif; ?>
    </div>

    <div class="col-xl-4">
        <div class="card mb-3">
            <ul class="list-group list-group-flush small">
                <li class="list-group-item"><span class="text-body-secondary"><?= e(t('cleaning.date')) ?>:</span> <?= e(fecha_dia($task['programada'])) ?><?= $task['prioridad'] === 'alta' ? ' · <span class="text-danger">' . e(t('cleaning.urgent_arrival')) . '</span>' : '' ?></li>
                <li class="list-group-item"><span class="text-body-secondary"><?= e(t('cleaning.assigned_to')) ?>:</span> <?= e($task['asignado_nombre'] ?? t('cleaning.unassigned')) ?></li>
                <?php if ($task['reserva_codigo']): ?><li class="list-group-item"><span class="text-body-secondary"><?= e(t('bookings.booking')) ?>:</span> <?= e($task['reserva_codigo']) ?></li><?php endif; ?>
                <?php if ($task['inicio']): ?><li class="list-group-item"><span class="text-body-secondary"><?= e(t('cleaning.started_at')) ?>:</span> <?= e(fecha($task['inicio'])) ?></li><?php endif; ?>
                <?php if ($task['fin']): ?><li class="list-group-item"><span class="text-body-secondary"><?= e(t('cleaning.finished_at')) ?>:</span> <?= e(fecha($task['fin'])) ?></li><?php endif; ?>
                <?php if ($task['inspeccion_en'] && $task['estado'] === 'aprobada'): ?><li class="list-group-item"><span class="text-body-secondary"><?= e(t('cleaning.approved_by')) ?>:</span> <?= e(($task['inspector_nombre'] ?? '') . ' · ' . fecha($task['inspeccion_en'])) ?></li><?php endif; ?>
                <?php if ((int) $task['rechazos'] > 0): ?><li class="list-group-item text-danger"><?= e(t('cleaning.rejections', ['n' => (int) $task['rechazos']])) ?></li><?php endif; ?>
            </ul>
            <?php if ($manager && in_array($task['estado'], ['pendiente', 'en_curso'], true)): ?>
                <div class="card-body border-top">
                    <form method="post" action="<?= e(url('/limpieza/' . $id . '/asignar')) ?>" class="mb-2">
                        <?= csrf_field() ?>
                        <select class="form-select form-select-sm" name="asignado_a" data-autosubmit aria-label="<?= e(t('cleaning.assigned_to')) ?>">
                            <option value=""><?= e(t('cleaning.unassigned')) ?></option>
                            <?php foreach ($staff as $s): ?><option value="<?= (int) $s['id'] ?>" <?= (int) $task['asignado_a'] === (int) $s['id'] ? 'selected' : '' ?>><?= e($s['nombre']) ?></option><?php endforeach; ?>
                        </select>
                    </form>
                    <form method="post" action="<?= e(url('/limpieza/' . $id . '/cancelar')) ?>" class="d-flex gap-1" data-confirm="<?= e(t('common.confirm')) ?>">
                        <?= csrf_field() ?>
                        <input class="form-control form-control-sm" name="motivo" maxlength="255" required placeholder="<?= e(t('bookings.reason_label')) ?>" aria-label="<?= e(t('bookings.reason_label')) ?>">
                        <button class="btn btn-sm btn-outline-danger" type="submit"><?= e(t('cleaning.cancel')) ?></button>
                    </form>
                </div>
            <?php endif; ?>
        </div>

        <?php if ($orders): ?>
            <div class="card mb-3"><div class="card-header bg-body fw-semibold"><?= e(t('cleaning.issues')) ?></div>
                <ul class="list-group list-group-flush small"><?php foreach ($orders as $o): ?>
                    <li class="list-group-item d-flex justify-content-between"><?= can('mantenimiento.ver') || can('mantenimiento.gestionar') ? '<a href="' . e(url('/mantenimiento/' . $o['id'])) . '">' . e($o['codigo']) . '</a>' : e($o['codigo']) ?><?= status_badge(Models\Maintenance::STATE_COLORS[$o['estado']], t('maintenance.state.' . $o['estado'])) ?></li>
                <?php endforeach; ?></ul></div>
        <?php endif; ?>

        <div class="card mb-3" id="materiales">
            <div class="card-header bg-body fw-semibold"><?= e(t('maintenance.materials')) ?></div>
            <ul class="list-group list-group-flush small">
                <?php foreach ($materials as $m): ?><li class="list-group-item d-flex justify-content-between"><span><?= e($m['descripcion']) ?></span><span><?= e(rtrim(rtrim(number_format((float) $m['cantidad'], 2, '.', ''), '0'), '.')) ?></span></li><?php endforeach; ?>
                <?php if (!$materials): ?><li class="list-group-item text-body-secondary"><?= e(t('maintenance.no_materials')) ?></li><?php endif; ?>
            </ul>
            <?php if ($canWork && in_array($task['estado'], ['en_curso', 'terminada'], true)): ?>
                <form class="card-body border-top d-flex gap-1" method="post" action="<?= e(url('/limpieza/' . $id . '/materiales')) ?>">
                    <?= csrf_field() ?>
                    <input class="form-control form-control-sm" name="descripcion" maxlength="120" required placeholder="<?= e(t('maintenance.material')) ?>" aria-label="<?= e(t('maintenance.material')) ?>">
                    <input class="form-control form-control-sm w-25" name="cantidad" value="1" inputmode="decimal" aria-label="<?= e(t('inventory.quantity')) ?>">
                    <button class="btn btn-sm btn-outline-secondary" type="submit"><?= e(t('bookings.add')) ?></button>
                </form>
            <?php endif; ?>
        </div>
    </div>
</div>
