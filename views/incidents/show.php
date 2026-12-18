<?php
/** @var array $incident @var array $persons @var array $evidences @var array $history @var array $alerts @var array $transitions @var bool $sharedAlerts */
$iid = (int) $incident['id'];
$open = in_array($incident['estado'], ['reportado', 'en_investigacion', 'validado'], true);
$canValidate = can('incidentes.validar');
$canAdd = ($open || ($canValidate && $incident['estado'] === 'validado')) && ($canValidate || (int) $incident['reportado_por'] === Core\Auth::id());
$validated = in_array($incident['estado'], ['validado', 'cerrado'], true);
$involved = array_values(array_filter($persons, static fn ($p) => $p['rol'] === 'involucrado'));
?>
<nav aria-label="breadcrumb"><ol class="breadcrumb small">
    <li class="breadcrumb-item"><a href="<?= e(url('/incidentes')) ?>"><?= e(t('incidents.title')) ?></a></li>
    <li class="breadcrumb-item active" aria-current="page"><?= e($incident['codigo']) ?></li>
</ol></nav>
<div class="d-flex flex-wrap align-items-center gap-2 mb-3">
    <h1 class="h4 mb-0"><span class="font-monospace"><?= e($incident['codigo']) ?></span> · <?= e(t('incident.cat.' . $incident['categoria'])) ?></h1>
    <?= status_badge(Models\Incident::STATE_COLORS[$incident['estado']], t('incident.state.' . $incident['estado'])) ?>
    <?php if ($incident['origen'] === 'checkout'): ?><span class="badge text-bg-light border"><?= e(t('incidents.from_checkout')) ?></span><?php endif; ?>
    <?php if ((int) $incident['grave']): ?><span class="badge text-bg-danger"><i class="bi bi-exclamation-octagon me-1"></i><?= e(t('incidents.grave_badge')) ?></span><?php endif; ?>
</div>
<?php if ((int) $incident['grave'] && $incident['estado'] !== 'desestimado'): ?>
    <div class="alert alert-danger small"><?= e(t('incidents.grave_effect')) ?></div>
<?php endif; ?>

<div class="row g-3">
    <div class="col-xl-8">
        <div class="card mb-3">
            <div class="card-body">
                <div class="row g-3 small mb-3">
                    <div class="col-md-4"><div class="text-body-secondary"><?= e(t('incidents.when')) ?></div><div class="fw-semibold"><?= e(fecha($incident['fecha_hecho'])) ?></div></div>
                    <div class="col-md-4"><div class="text-body-secondary"><?= e(t('incidents.place')) ?></div><div class="fw-semibold"><?= e($incident['propiedad_nombre'] . ($incident['ambiente_numero'] ? ' · ' . $incident['ambiente_numero'] : '')) ?></div></div>
                    <div class="col-md-4"><div class="text-body-secondary"><?= e(t('bookings.booking')) ?></div><div class="fw-semibold"><?= $incident['reserva_codigo'] ? '<a class="font-monospace" href="' . e(url('/reservas/' . $incident['reserva_id'])) . '">' . e($incident['reserva_codigo']) . '</a>' : '—' ?></div></div>
                    <div class="col-md-4"><div class="text-body-secondary"><?= e(t('incidents.reported_by')) ?></div><div><?= e($incident['reportado_nombre'] ?? t('bookings.system')) ?> · <?= e(fecha($incident['creado_en'])) ?></div></div>
                    <?php if ($incident['validado_nombre']): ?><div class="col-md-4"><div class="text-body-secondary"><?= e(t('incidents.validated_by')) ?></div><div><?= e($incident['validado_nombre']) ?> · <?= e(fecha((string) $incident['fecha_validacion'])) ?></div></div><?php endif; ?>
                </div>
                <h2 class="h6"><?= e(t('incidents.description')) ?></h2>
                <div class="notice-text small mb-3"><?= nl2br(e($incident['descripcion'])) ?></div>
                <?php if ($incident['danos']): ?><h2 class="h6"><?= e(t('incidents.damages')) ?></h2><div class="notice-text small mb-3"><?= nl2br(e($incident['danos'])) ?></div><?php endif; ?>
                <?php if ($incident['medidas']): ?><h2 class="h6"><?= e(t('incidents.measures')) ?></h2><div class="notice-text small mb-3"><?= nl2br(e($incident['medidas'])) ?></div><?php endif; ?>
                <?php if ($incident['resolucion']): ?><div class="alert alert-light border small mb-0"><strong><?= e(t('incidents.resolution')) ?>:</strong> <?= nl2br(e($incident['resolucion'])) ?></div><?php endif; ?>
            </div>
        </div>

        <div class="card mb-3" id="personas">
            <div class="card-header bg-body fw-semibold"><?= e(t('incidents.persons')) ?></div>
            <ul class="list-group list-group-flush small">
                <?php foreach ($persons as $p): ?>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <div><a href="<?= e(url('/huespedes/' . $p['id'])) ?>"><?= e($p['apellidos'] . ', ' . $p['nombres']) ?></a>
                            <span class="badge text-bg-light border ms-1"><?= e(t('incident.role.' . $p['rol'])) ?></span>
                            <div class="text-body-secondary"><?= e(Models\DocumentType::label($p) . ' ' . Models\Guest::masked($p['numero_documento_fin']) . ' (' . $p['pais_emisor'] . ')') ?></div></div>
                        <?php if ($canValidate && $open): ?>
                            <form method="post" action="<?= e(url('/incidentes/' . $iid . '/personas/quitar')) ?>" data-confirm="<?= e(t('common.confirm')) ?>">
                                <?= csrf_field() ?><input type="hidden" name="persona_id" value="<?= (int) $p['id'] ?>"><input type="hidden" name="rol" value="<?= e($p['rol']) ?>">
                                <button class="btn btn-sm btn-link text-danger p-0" type="submit"><?= e(t('bookings.remove')) ?></button>
                            </form>
                        <?php endif; ?>
                    </li>
                <?php endforeach; ?>
                <?php if (!$persons): ?><li class="list-group-item text-body-secondary"><?= e(t('incidents.no_persons')) ?></li><?php endif; ?>
            </ul>
            <?php if ($canAdd): ?>
                <div class="card-body border-top" data-guest-picker data-api-guests="<?= e(url('/api/huespedes')) ?>" data-msg-no-guests="<?= e(t('bookings.no_guests_found')) ?>">
                    <form method="post" action="<?= e(url('/incidentes/' . $iid . '/personas')) ?>" class="row g-2">
                        <?= csrf_field() ?><input type="hidden" name="persona_id" value="" data-guest-id>
                        <div class="col-md-7">
                            <input class="form-control form-control-sm" type="search" placeholder="<?= e(t('guests.search')) ?>" aria-label="<?= e(t('guests.search')) ?>" data-guest-search autocomplete="off">
                            <div class="list-group mt-1" data-guest-results></div>
                            <div class="small mt-1 d-none" data-guest-selected><i class="bi bi-person-check me-1"></i><span data-guest-name></span></div>
                        </div>
                        <div class="col-7 col-md-3"><select class="form-select form-select-sm" name="rol" aria-label="<?= e(t('incidents.role')) ?>"><?php foreach (Models\Incident::ROLES as $r): ?><option value="<?= e($r) ?>"><?= e(t('incident.role.' . $r)) ?></option><?php endforeach; ?></select></div>
                        <div class="col-5 col-md-2 d-grid"><button class="btn btn-sm btn-outline-primary align-self-start" type="submit"><?= e(t('bookings.add')) ?></button></div>
                    </form>
                    <div class="form-text"><?= e(t('incidents.persons_help')) ?></div>
                </div>
            <?php endif; ?>
        </div>

        <div class="card mb-3" id="evidencias">
            <div class="card-header bg-body fw-semibold"><?= e(t('incidents.evidence')) ?> <span class="small fw-normal text-body-secondary">(<?= count($evidences) ?>)</span></div>
            <div class="card-body">
                <?php if ($evidences): ?>
                    <div class="photo-grid mb-3">
                        <?php foreach ($evidences as $ev): ?>
                            <figure class="photo-item">
                                <a href="<?= e(url('/archivos/' . $ev['archivo_id'])) ?>" target="_blank" rel="noopener"><img src="<?= e(url('/archivos/' . $ev['archivo_id'])) ?>" alt="<?= e($ev['descripcion'] ?? t('incidents.evidence')) ?>" loading="lazy"></a>
                                <figcaption class="small text-body-secondary"><?= e($ev['descripcion'] ?? '') ?><br><?= e(fecha($ev['fecha'])) ?> · <?= e($ev['usuario'] ?? '') ?></figcaption>
                            </figure>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?><p class="small text-body-secondary"><?= e(t('incidents.no_evidence')) ?></p><?php endif; ?>
                <?php if ($canAdd): ?>
                    <form method="post" action="<?= e(url('/incidentes/' . $iid . '/evidencias')) ?>" enctype="multipart/form-data" class="row g-2">
                        <?= csrf_field() ?>
                        <div class="col-md-5"><input class="form-control form-control-sm" type="file" name="imagen[]" accept="image/jpeg,image/png,image/webp" multiple required aria-label="<?= e(t('incidents.evidence')) ?>"></div>
                        <div class="col-md-5"><input class="form-control form-control-sm" name="descripcion" maxlength="255" placeholder="<?= e(t('incidents.evidence_desc')) ?>" aria-label="<?= e(t('incidents.evidence_desc')) ?>"></div>
                        <div class="col-md-2 d-grid"><button class="btn btn-sm btn-outline-primary" type="submit"><?= e(t('incidents.upload')) ?></button></div>
                    </form>
                    <div class="form-text"><?= e(t('incidents.evidence_help')) ?></div>
                <?php endif; ?>
            </div>
        </div>

        <?php if ($alerts || ($validated && can('alertas.proponer'))): ?>
            <div class="card mb-3" id="alertas">
                <div class="card-header bg-body fw-semibold"><?= e(t('alerts.title')) ?></div>
                <ul class="list-group list-group-flush small">
                    <?php foreach ($alerts as $a): ?>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <div><a href="<?= e(url('/alertas/' . $a['id'])) ?>"><?= e($a['persona_nombre']) ?></a> · <?= e(mb_strimwidth($a['resumen'], 0, 100, '…')) ?></div>
                            <div class="text-nowrap"><?= status_badge(Models\Alert::LEVEL_COLORS[$a['nivel']], t('alert.level.' . $a['nivel'])) ?> <?= status_badge(Models\Alert::STATE_COLORS[$a['estado']], t('alert.state.' . $a['estado'])) ?></div>
                        </li>
                    <?php endforeach; ?>
                    <?php if (!$alerts): ?><li class="list-group-item text-body-secondary"><?= e(t('alerts.none_for_incident')) ?></li><?php endif; ?>
                </ul>
                <?php if ($validated && can('alertas.proponer')): ?>
                    <?php if ($involved): ?>
                        <form class="card-body border-top row g-2" method="post" action="<?= e(url('/incidentes/' . $iid . '/alertas')) ?>">
                            <?= csrf_field() ?>
                            <div class="col-12 fw-semibold small"><?= e(t('alerts.propose')) ?></div>
                            <div class="col-md-6"><select class="form-select form-select-sm" name="persona_id" aria-label="<?= e(t('alerts.person')) ?>"><?php foreach ($involved as $p): ?><option value="<?= (int) $p['id'] ?>"><?= e($p['apellidos'] . ', ' . $p['nombres']) ?></option><?php endforeach; ?></select></div>
                            <div class="col-md-6"><select class="form-select form-select-sm" name="nivel" aria-label="<?= e(t('alerts.level')) ?>"><?php foreach (Models\Alert::LEVELS as $lv): ?><option value="<?= e($lv) ?>"><?= e(t('alert.level.' . $lv)) ?></option><?php endforeach; ?></select></div>
                            <div class="col-12"><textarea class="form-control form-control-sm" name="resumen" rows="3" maxlength="500" required placeholder="<?= e(t('alerts.summary_ph')) ?>" aria-label="<?= e(t('alerts.summary')) ?>"><?= e((string) old('resumen')) ?></textarea>
                                <div class="form-text"><?= e(t('alerts.summary_help')) ?></div></div>
                            <?php if ($sharedAlerts): ?>
                                <div class="col-12"><div class="form-check"><input class="form-check-input" type="checkbox" name="todas" value="1" id="todas"><label class="form-check-label small" for="todas"><?= e(t('alerts.share_all')) ?></label></div></div>
                            <?php endif; ?>
                            <div class="col-12 d-flex justify-content-between align-items-center">
                                <span class="small text-body-secondary"><?= e(t('alerts.propose_help')) ?></span>
                                <button class="btn btn-sm btn-warning" type="submit"><?= e(t('alerts.propose_button')) ?></button>
                            </div>
                        </form>
                    <?php else: ?>
                        <div class="card-body border-top small text-body-secondary"><?= e(t('alerts.need_involved')) ?></div>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>

    <div class="col-xl-4">
        <?php if (delivered(7) && can('mantenimiento.gestionar') && $incident['ambiente_id'] && in_array($incident['categoria'], ['dano', 'faltante', 'otro'], true)): ?>
            <a class="btn btn-outline-warning w-100 mb-3" href="<?= e(url('/mantenimiento/nueva?incidente=' . $iid)) ?>"><i class="bi bi-tools me-1"></i><?= e(t('maintenance.from_incident_button')) ?></a>
        <?php endif; ?>
        <?php if ($canValidate && $incident['estado'] !== 'desestimado'): ?>
            <form class="card card-body mb-3" method="post" action="<?= e(url('/incidentes/' . $iid . '/grave')) ?>">
                <?= csrf_field() ?>
                <input type="hidden" name="grave" value="<?= (int) $incident['grave'] ? '0' : '1' ?>">
                <div class="small fw-semibold mb-1"><?= e(t((int) $incident['grave'] ? 'incidents.ungrave_title' : 'incidents.make_grave_title')) ?></div>
                <input class="form-control form-control-sm mb-2" name="motivo" maxlength="255" required placeholder="<?= e(t('incidents.grave_reason_ph')) ?>" aria-label="<?= e(t('incidents.grave_reason_ph')) ?>">
                <button class="btn btn-sm <?= (int) $incident['grave'] ? 'btn-outline-secondary' : 'btn-outline-danger' ?>" type="submit"><?= e(t((int) $incident['grave'] ? 'incidents.ungrave' : 'incidents.make_grave')) ?></button>
            </form>
        <?php endif; ?>
        <?php if ($transitions): ?>
            <div class="card mb-3">
                <div class="card-header bg-body fw-semibold"><?= e(t('incidents.investigation')) ?></div>
                <form class="card-body" method="post" action="<?= e(url('/incidentes/' . $iid . '/estado')) ?>">
                    <?= csrf_field() ?>
                    <select class="form-select mb-2" name="estado" aria-label="<?= e(t('bookings.change_state')) ?>">
                        <?php foreach ($transitions as $st): ?><option value="<?= e($st) ?>"><?= e(t('incident.action.' . $st)) ?></option><?php endforeach; ?>
                    </select>
                    <textarea class="form-control mb-2" name="texto" rows="4" maxlength="4000" placeholder="<?= e(t('incidents.state_text_ph')) ?>" aria-label="<?= e(t('incidents.resolution')) ?>"><?= e((string) old('texto')) ?></textarea>
                    <button class="btn btn-outline-primary w-100" type="submit"><?= e(t('bookings.apply')) ?></button>
                    <div class="form-text"><?= e(t('incidents.state_help')) ?></div>
                </form>
            </div>
        <?php endif; ?>
        <div class="card mb-3">
            <div class="card-header bg-body fw-semibold"><?= e(t('bookings.history')) ?></div>
            <ul class="list-group list-group-flush small">
                <?php foreach ($history as $h): $d = json_decode((string) $h['detalle'], true) ?: []; ?>
                    <li class="list-group-item">
                        <div class="d-flex justify-content-between"><span class="fw-semibold"><?= e(t('ihist.' . $h['accion'])) ?></span><span class="text-body-secondary"><?= e(fecha($h['fecha'])) ?></span></div>
                        <?php if ($h['accion'] === 'estado'): ?><div><?= e(t('incident.state.' . ($d['antes'] ?? ''))) ?> → <?= e(t('incident.state.' . ($d['despues'] ?? ''))) ?></div><?php endif; ?>
                        <div class="text-body-secondary"><?= e($h['usuario'] ?? t('bookings.system')) ?></div>
                        <?php if ($h['motivo']): ?><div class="fst-italic"><?= nl2br(e($h['motivo'])) ?></div><?php endif; ?>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
</div>
