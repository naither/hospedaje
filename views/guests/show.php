<?php
/** @var array $guest @var bool $full @var array $documents @var array $consents @var bool $consentCurrent @var array $notice */
$gid = (int) $guest['id'];
$age = Models\Guest::age($guest['fecha_nacimiento']);
$canEdit = can('huespedes.gestionar');
$bySlot = [];
$others = [];
foreach ($documents as $d) {
    if ($d['tipo'] === 'otro') {
        $others[] = $d;
    } else {
        $bySlot[$d['tipo']] = $d;
    }
}
$row = static function (string $label, ?string $value): string {
    return '<dt class="col-sm-4 fw-normal text-body-secondary">' . e($label) . '</dt><dd class="col-sm-8">' . ($value === null || $value === '' ? '<span class="text-body-tertiary">—</span>' : e($value)) . '</dd>';
};
$restricted = '<span class="text-body-tertiary"><i class="bi bi-lock me-1"></i>' . e(t('guests.restricted')) . '</span>';
?>
<nav aria-label="breadcrumb"><ol class="breadcrumb small">
    <li class="breadcrumb-item"><a href="<?= e(url('/huespedes')) ?>"><?= e(t('nav.guests')) ?></a></li>
    <li class="breadcrumb-item active" aria-current="page"><?= e($guest['nombres'] . ' ' . $guest['apellidos']) ?></li>
</ol></nav>

<div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
    <div class="d-flex align-items-center gap-3">
        <div class="guest-avatar border rounded">
            <?php if ($full && isset($bySlot['foto_rostro'])): ?>
                <img src="<?= e(url('/archivos/' . $bySlot['foto_rostro']['archivo_id'])) ?>" alt="<?= e(t('guestdoc.foto_rostro')) ?>">
            <?php else: ?>
                <i class="bi bi-person"></i>
            <?php endif; ?>
        </div>
        <div>
            <h1 class="h4 mb-1"><?= e($guest['nombres'] . ' ' . $guest['apellidos']) ?></h1>
            <div class="small text-body-secondary">
                <?= e(Models\DocumentType::label($guest)) ?>
                <span class="font-monospace"><?= e($full ? $guest['numero_documento'] : Models\Guest::masked($guest['numero_documento_fin'])) ?></span>
                (<?= e($guest['pais_emisor']) ?>) · <?= e(t('guests.nationality')) ?> <?= e($guest['nacionalidad']) ?>
            </div>
            <?php if ($age !== null && $age < 18): ?>
                <span class="badge text-bg-warning mt-1"><i class="bi bi-exclamation-triangle me-1"></i><?= e(t('guests.minor')) ?></span>
            <?php endif; ?>
        </div>
    </div>
    <div class="d-flex gap-2">
        <?php if (can('huespedes.imprimir')): ?>
            <a class="btn btn-outline-secondary" href="<?= e(url('/huespedes/' . $gid . '/ficha')) ?>" target="_blank" rel="noopener"><i class="bi bi-printer me-1"></i><?= e(t('guests.print')) ?></a>
        <?php endif; ?>
        <?php if ($canEdit): ?>
            <a class="btn btn-outline-primary" href="<?= e(url('/huespedes/' . $gid . '/editar')) ?>"><i class="bi bi-pencil me-1"></i><?= e(t('guests.rectify')) ?></a>
        <?php endif; ?>
    </div>
</div>

<div class="row g-3">
    <div class="col-xl-8">
        <div class="card mb-3">
            <div class="card-header bg-body fw-semibold"><?= e(t('guests.personal_data')) ?></div>
            <dl class="card-body row mb-0 small">
                <?= $row(t('guests.first_names'), $guest['nombres']) ?>
                <?= $row(t('guests.last_names'), $guest['apellidos']) ?>
                <dt class="col-sm-4 fw-normal text-body-secondary"><?= e(t('guests.birth_date')) ?></dt>
                <dd class="col-sm-8"><?= $full ? ($guest['fecha_nacimiento'] ? e(fecha_dia($guest['fecha_nacimiento'])) . ($age !== null ? ' · ' . e(t('guests.age', ['n' => $age])) : '') : '<span class="text-body-tertiary">—</span>') : $restricted ?></dd>
                <?= $row(t('guests.gender'), $guest['genero'] ? t('gender.' . $guest['genero']) : null) ?>
                <?= $row(t('guests.phone'), $guest['telefono']) ?>
                <?= $row(t('field.email'), $guest['email']) ?>
                <dt class="col-sm-4 fw-normal text-body-secondary"><?= e(t('guests.address')) ?></dt>
                <dd class="col-sm-8"><?= $full ? ($guest['direccion'] ? e($guest['direccion']) : '<span class="text-body-tertiary">—</span>') : $restricted ?></dd>
                <?= $row(t('guests.city'), $guest['ciudad_residencia']) ?>
                <?= $row(t('properties.emergency'), trim(($guest['emergencia_nombre'] ?? '') . ' ' . ($guest['emergencia_telefono'] ?? ''))) ?>
                <?= $row(t('properties.notes'), $guest['observaciones']) ?>
            </dl>
        </div>

        <div class="card mb-3" id="documentos">
            <div class="card-header bg-body fw-semibold"><?= e(t('guests.documents')) ?></div>
            <div class="card-body">
                <?php if (!$full): ?>
                    <p class="small text-body-secondary mb-0"><i class="bi bi-lock me-1"></i><?= e(t('guests.documents_restricted')) ?></p>
                <?php else: ?>
                    <div class="row g-3 mb-3">
                        <?php foreach (['foto_rostro', 'doc_anverso', 'doc_reverso'] as $slot): $d = $bySlot[$slot] ?? null; ?>
                            <div class="col-md-4">
                                <div class="small fw-semibold mb-1"><?= e(t('guestdoc.' . $slot)) ?></div>
                                <div class="doc-slot border rounded position-relative">
                                    <?php if ($d): ?>
                                        <a href="<?= e(url('/archivos/' . $d['archivo_id'])) ?>" target="_blank" rel="noopener"><img src="<?= e(url('/archivos/' . $d['archivo_id'])) ?>" alt="<?= e(t('guestdoc.' . $slot)) ?>"></a>
                                        <form method="post" action="<?= e(url('/documentos/' . $d['id'] . '/eliminar')) ?>" class="photo-delete" data-confirm="<?= e(t('file.delete_confirm')) ?>">
                                            <?= csrf_field() ?>
                                            <button class="btn btn-sm btn-light border" type="submit" aria-label="<?= e(t('file.delete')) ?>"><i class="bi bi-trash"></i></button>
                                        </form>
                                    <?php else: ?>
                                        <div class="doc-empty"><i class="bi bi-<?= $slot === 'foto_rostro' ? 'person-bounding-box' : 'person-vcard' ?>"></i><span><?= e(t('guests.missing')) ?></span></div>
                                    <?php endif; ?>
                                </div>
                                <?php if ($d): ?><div class="small text-body-secondary mt-1"><?= e(fecha($d['creado_en'])) ?> · <?= e(t('origin.' . $d['origen'])) ?></div><?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <?php if ($others): ?>
                        <div class="small fw-semibold mb-1"><?= e(t('guestdoc.otro')) ?></div>
                        <ul class="list-group list-group-flush small mb-3">
                            <?php foreach ($others as $d): ?>
                                <li class="list-group-item px-0 d-flex justify-content-between align-items-center">
                                    <a href="<?= e(url('/archivos/' . $d['archivo_id'])) ?>" target="_blank" rel="noopener"><i class="bi bi-file-earmark-image me-1"></i><?= e($d['descripcion'] ?: t('guestdoc.otro')) ?></a>
                                    <form method="post" action="<?= e(url('/documentos/' . $d['id'] . '/eliminar')) ?>" data-confirm="<?= e(t('file.delete_confirm')) ?>">
                                        <?= csrf_field() ?>
                                        <button class="btn btn-sm btn-link text-danger p-0" type="submit"><?= e(t('sectors.delete')) ?></button>
                                    </form>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>

                    <form method="post" action="<?= e(url('/huespedes/' . $gid . '/documentos')) ?>" enctype="multipart/form-data" class="border rounded p-3 bg-body-tertiary" data-camera
                          data-msg-unavailable="<?= e(t('camera.unavailable')) ?>" data-msg-denied="<?= e(t('camera.denied')) ?>">
                        <?= csrf_field() ?>
                        <input type="hidden" name="origen" value="archivo" data-camera-origin>
                        <div class="row g-2 align-items-end">
                            <div class="col-sm-5">
                                <label class="form-label small" for="tipo"><?= e(t('guests.add_document')) ?></label>
                                <select class="form-select" id="tipo" name="tipo" data-camera-type>
                                    <?php $suggested = current(array_diff(Models\GuestDocument::SINGLE, array_keys($bySlot))) ?: 'otro'; ?>
                                    <?php foreach (Models\GuestDocument::TYPES as $tp): ?>
                                        <option value="<?= e($tp) ?>" <?= $tp === $suggested ? 'selected' : '' ?>><?= e(t('guestdoc.' . $tp)) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-sm-7">
                                <input class="form-control" name="descripcion" maxlength="150" placeholder="<?= e(t('guests.doc_description')) ?>" aria-label="<?= e(t('guests.doc_description')) ?>">
                            </div>
                        </div>
                        <div class="camera-area mt-3 d-none" data-camera-area>
                            <video playsinline muted data-camera-video></video>
                            <canvas hidden data-camera-canvas></canvas>
                        </div>
                        <img class="camera-preview mt-3 d-none" alt="" data-camera-preview>
                        <div class="small text-danger mt-2 d-none" data-camera-error></div>
                        <div class="d-flex flex-wrap gap-2 mt-3">
                            <button class="btn btn-outline-primary" type="button" data-camera-start><i class="bi bi-camera me-1"></i><?= e(t('camera.start')) ?></button>
                            <button class="btn btn-primary d-none" type="button" data-camera-shot><i class="bi bi-camera-fill me-1"></i><?= e(t('camera.shot')) ?></button>
                            <label class="btn btn-outline-secondary mb-0"><i class="bi bi-upload me-1"></i><?= e(t('camera.file')) ?>
                                <input class="visually-hidden" type="file" name="imagen" accept="image/jpeg,image/png,image/webp" capture="environment" data-camera-input>
                            </label>
                            <button class="btn btn-success ms-auto" type="submit" data-camera-submit disabled><i class="bi bi-check-lg me-1"></i><?= e(t('camera.save')) ?></button>
                        </div>
                        <div class="form-text"><?= e(t('camera.help')) ?></div>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="col-xl-4">
        <div class="card mb-3">
            <div class="card-header bg-body fw-semibold"><?= e(t('guests.stays')) ?></div>
            <?php if ($stays): ?>
                <ul class="list-group list-group-flush small">
                    <?php foreach ($stays as $s): ?>
                        <li class="list-group-item">
                            <div class="d-flex justify-content-between"><a class="font-monospace" href="<?= e(url('/reservas/' . $s['id'])) ?>"><?= e($s['codigo']) ?></a><?= booking_state_badge($s['estado']) ?></div>
                            <div class="text-body-secondary"><?= e($s['propiedad_nombre'] . ' · ' . $s['ambiente_numero']) ?> · <?= e(fecha_dia($s['fecha_ingreso'])) ?> → <?= e(fecha_dia($s['fecha_salida'])) ?></div>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php else: ?>
                <div class="card-body small text-body-secondary"><?= e(t('guests.no_stays')) ?></div>
            <?php endif; ?>
            <?php if (can('reservas.gestionar')): ?>
                <div class="card-footer bg-body"><a class="btn btn-sm btn-outline-primary" href="<?= e(url('/reservas/nueva?huesped=' . $gid)) ?>"><i class="bi bi-calendar-plus me-1"></i><?= e(t('guests.new_booking')) ?></a></div>
            <?php endif; ?>
        </div>

        <div class="card mb-3">
            <div class="card-header bg-body fw-semibold"><?= e(t('guests.privacy')) ?></div>
            <div class="card-body small">
                <?php if ($consentCurrent): ?>
                    <p class="mb-2"><i class="bi bi-check-circle text-success me-1"></i><?= e(t('guests.consent_current', ['v' => $notice['version']])) ?></p>
                <?php else: ?>
                    <p class="mb-2"><i class="bi bi-exclamation-circle text-warning me-1"></i><?= e(t('guests.consent_outdated', ['v' => $notice['version']])) ?></p>
                    <?php if ($canEdit): ?>
                        <form method="post" action="<?= e(url('/huespedes/' . $gid . '/consentimiento')) ?>" data-confirm="<?= e(t('guests.consent_label')) ?>">
                            <?= csrf_field() ?>
                            <button class="btn btn-sm btn-outline-primary" type="submit"><?= e(t('guests.consent_register')) ?></button>
                        </form>
                    <?php endif; ?>
                <?php endif; ?>
                <ul class="list-unstyled mb-0 mt-2 text-body-secondary">
                    <?php foreach ($consents as $c): ?>
                        <li><?= e(t('guests.consent_line', ['v' => $c['version'], 'date' => fecha($c['fecha']), 'by' => $c['registrado_por_nombre'] ?? '—'])) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>

        <?php if (delivered(6) && ($secAlerts || $secIncidents || can('derechos.recibir') || can('derechos.resolver'))): ?>
            <div class="card mb-3" id="seguridad">
                <div class="card-header bg-body fw-semibold"><?= e(t('guests.security')) ?></div>
                <?php if ($secAlerts || $secIncidents): ?>
                    <ul class="list-group list-group-flush small">
                        <?php foreach ($secAlerts as $a): ?>
                            <li class="list-group-item d-flex justify-content-between align-items-center"><a href="<?= e(url('/alertas/' . $a['id'])) ?>"><?= e(t('alerts.alert')) ?> #<?= (int) $a['id'] ?></a>
                                <span><?= status_badge(Models\Alert::LEVEL_COLORS[$a['nivel']], t('alert.level.' . $a['nivel'])) ?> <?= status_badge(Models\Alert::STATE_COLORS[$a['estado']], t('alert.state.' . $a['estado'])) ?></span></li>
                        <?php endforeach; ?>
                        <?php foreach ($secIncidents as $i): ?>
                            <li class="list-group-item d-flex justify-content-between align-items-center"><a class="font-monospace" href="<?= e(url('/incidentes/' . $i['id'])) ?>"><?= e($i['codigo']) ?></a>
                                <?= status_badge(Models\Incident::STATE_COLORS[$i['estado']], t('incident.state.' . $i['estado'])) ?></li>
                        <?php endforeach; ?>
                    </ul>
                <?php elseif (can('alertas.ver_expediente') || can('incidentes.ver')): ?>
                    <div class="card-body small text-body-secondary"><?= e(t('guests.no_security')) ?></div>
                <?php endif; ?>
                <?php if (can('derechos.recibir') || can('derechos.resolver')): ?>
                    <div class="card-footer bg-body d-flex flex-wrap gap-2">
                        <?php if (can('derechos.recibir')): ?><a class="btn btn-sm btn-outline-secondary" href="<?= e(url('/derechos/nueva?persona=' . $gid)) ?>"><i class="bi bi-envelope-paper me-1"></i><?= e(t('rights.new')) ?></a><?php endif; ?>
                        <?php if (can('derechos.resolver')): ?><a class="btn btn-sm btn-outline-secondary" href="<?= e(url('/huespedes/' . $gid . '/informe-datos')) ?>" target="_blank" rel="noopener"><i class="bi bi-file-earmark-person me-1"></i><?= e(t('rights.access_report')) ?></a><?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <div class="card mb-3">
            <div class="card-body small text-body-secondary">
                <?= e(t('guests.created_info', ['date' => fecha($guest['creado_en']), 'by' => $guest['creado_por_nombre'] ?? '—'])) ?><br>
                <?= e(t('guests.updated_info', ['date' => fecha($guest['actualizado_en'])])) ?>
            </div>
        </div>
    </div>
</div>
