<?php
/** @var array $properties @var int $pid @var array $stays @var array $rooms @var array $docTypes @var ?array $guest @var string $defaultLimit */
$propOptions = [];
foreach ($properties as $p) { $propOptions[$p['id']] = $p['nombre_comercial']; }
$stayOptions = ['' => t('visits.no_stay')];
foreach ($stays as $b) { $stayOptions[$b['id']] = $b['ambiente_numero'] . ' · ' . $b['titular_nombre'] . ' (' . $b['codigo'] . ')'; }
$roomOptions = ['' => t('incidents.no_room')];
foreach ($rooms as $r) { $roomOptions[$r['id']] = $r['numero']; }
$typeOptions = [];
foreach ($docTypes as $d) { $typeOptions[$d['id']] = Models\DocumentType::label($d); }
$notices = (array) old('aviso_requerido', []);
$personId = $guest ? (int) $guest['id'] : (int) old('persona_id', 0);
?>
<nav aria-label="breadcrumb"><ol class="breadcrumb small">
    <li class="breadcrumb-item"><a href="<?= e(url('/visitantes')) ?>"><?= e(t('nav.visitors')) ?></a></li>
    <li class="breadcrumb-item active" aria-current="page"><?= e(t('visits.new')) ?></li>
</ol></nav>
<h1 class="h4 mb-3"><?= e(t('visits.new')) ?></h1>

<form method="post" action="<?= e(url('/visitantes')) ?>" novalidate>
    <?= csrf_field() ?>
    <div class="row g-3">
        <div class="col-xl-7">
            <div class="card mb-3">
                <div class="card-header bg-body fw-semibold">1. <?= e(t('alerts.person')) ?></div>
                <div class="card-body">
                    <?php if ($guest): ?>
                        <input type="hidden" name="persona_id" value="<?= (int) $guest['id'] ?>">
                        <div class="fw-semibold"><?= e($guest['apellidos'] . ', ' . $guest['nombres']) ?></div>
                        <div class="small text-body-secondary"><?= e(Models\DocumentType::label($guest) . ' ' . Models\Guest::masked($guest['numero_documento_fin']) . ' (' . $guest['pais_emisor'] . ')') ?></div>
                        <a class="small" href="<?= e(url('/visitantes/nuevo?propiedad=' . $pid)) ?>"><?= e(t('visits.other_person')) ?></a>
                    <?php else: ?>
                        <div data-guest-picker data-api-guests="<?= e(url('/api/huespedes')) ?>" data-msg-no-guests="<?= e(t('visits.not_found_register')) ?>">
                            <input type="hidden" name="persona_id" value="" data-guest-id>
                            <input class="form-control" type="search" placeholder="<?= e(t('guests.search')) ?>" aria-label="<?= e(t('alerts.person')) ?>" data-guest-search autocomplete="off">
                            <div class="list-group mt-1" data-guest-results></div>
                            <div class="small mt-1 d-none" data-guest-selected><i class="bi bi-person-check me-1"></i><span data-guest-name></span></div>
                        </div>
                        <div class="text-body-secondary small my-3"><?= e(t('visits.or_register')) ?></div>
                        <div class="row g-2">
                            <div class="col-md-6"><?= form_input('nombres', t('guests.first_names'), '', 'maxlength="100"') ?></div>
                            <div class="col-md-6"><?= form_input('apellidos', t('guests.last_names'), '', 'maxlength="100"') ?></div>
                            <div class="col-md-5"><?= form_select('tipo_documento_id', t('guests.doc_type'), $typeOptions, '') ?></div>
                            <div class="col-md-4"><?= form_input('numero_documento', t('guests.doc_number'), '', 'maxlength="40" autocomplete="off"') ?></div>
                            <div class="col-md-3"><?= form_input('pais_emisor', t('guests.issuing_country'), (string) Models\Setting::get('pais', ''), 'maxlength="2"') ?></div>
                            <div class="col-md-5"><?= form_select('genero', t('guests.gender'), ['' => t('guests.gender_choose')] + label_options(Models\Guest::GENDERS, 'gender.'), '') ?></div>
                            <div class="col-12 form-check ms-1"><input class="form-check-input" type="checkbox" name="consentimiento" value="1" id="consentimiento"><label class="form-check-label small" for="consentimiento"><?= e(t('visits.consent')) ?></label></div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            <?php if ($notices): ?>
                <div class="card mb-3 border-warning">
                    <div class="card-body small">
                        <?php foreach ($notices as $n): ?><div class="alert-notice bg-body-tertiary rounded p-2 mb-2"><?= e((string) $n) ?></div><?php endforeach; ?>
                        <p class="text-body-secondary"><?= e(t('stays.notices_help')) ?></p>
                        <div class="form-check"><input class="form-check-input" type="checkbox" name="aviso_visto" value="1" id="aviso_visto"><label class="form-check-label" for="aviso_visto"><?= e(t('stays.notice_record')) ?></label></div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
        <div class="col-xl-5">
            <div class="card mb-3">
                <div class="card-header bg-body fw-semibold">2. <?= e(t('visits.details')) ?></div>
                <div class="card-body row g-3">
                    <div class="col-12" data-reload-param="propiedad"><?= form_select('propiedad_id', t('nav.properties'), $propOptions, (string) $pid) ?></div>
                    <div class="col-md-6"><?= form_select('tipo', t('rights.type'), label_options(Models\Visit::TYPES, 'visit.type.'), (string) old('tipo', 'visitante')) ?></div>
                    <div class="col-md-6"><?= form_input('hora_limite', t('visits.limit_time'), $defaultLimit, 'type="time" required') ?></div>
                    <div class="col-12"><?= form_select('reserva_id', t('visits.stay'), $stayOptions, '') ?><div class="form-text"><?= e(t('visits.stay_help')) ?></div></div>
                    <div class="col-12"><?= form_select('ambiente_destino_id', t('visits.room_service'), $roomOptions, '') ?></div>
                    <div class="col-12"><?= form_input('motivo', t('visits.reason'), '', 'maxlength="255" required') ?></div>
                    <div class="col-md-7"><?= form_input('empresa', t('visits.company'), '', 'maxlength="120"') ?></div>
                    <div class="col-md-5"><?= form_input('credencial_temporal', t('visits.pass'), '', 'maxlength="40"') ?></div>
                    <div class="col-12"><?= form_input('observaciones', t('stays.notes'), '', 'maxlength="255"') ?></div>
                </div>
                <div class="card-footer bg-body d-flex justify-content-end gap-2">
                    <a class="btn btn-outline-secondary" href="<?= e(url('/visitantes')) ?>"><?= e(t('common.cancel')) ?></a>
                    <button class="btn btn-primary" type="submit"><i class="bi bi-box-arrow-in-right me-1"></i><?= e(t('visits.register_entry')) ?></button>
                </div>
            </div>
        </div>
    </div>
</form>
