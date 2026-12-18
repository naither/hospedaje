<?php
/** @var ?array $guest @var array $types @var array $defaults @var ?array $notice */
$editing = $guest !== null;
$v = static fn (string $k) => $editing ? ($guest[$k] ?? '') : ($defaults[$k] ?? '');
$typeOptions = [];
foreach ($types as $tp) {
    $typeOptions[$tp['id']] = Models\DocumentType::label($tp);
}
$genders = label_options(Models\Guest::GENDERS, 'gender.');
?>
<nav aria-label="breadcrumb"><ol class="breadcrumb small">
    <li class="breadcrumb-item"><a href="<?= e(url('/huespedes')) ?>"><?= e(t('nav.guests')) ?></a></li>
    <?php if ($editing): ?><li class="breadcrumb-item"><a href="<?= e(url('/huespedes/' . $guest['id'])) ?>"><?= e($guest['nombres'] . ' ' . $guest['apellidos']) ?></a></li><?php endif; ?>
    <li class="breadcrumb-item active" aria-current="page"><?= e($title) ?></li>
</ol></nav>
<h1 class="h4 mb-3"><?= e($title) ?></h1>

<form method="post" action="<?= e(url($editing ? '/huespedes/' . $guest['id'] : '/huespedes')) ?>" novalidate autocomplete="off">
    <?= csrf_field() ?>
    <div class="row g-3">
        <div class="col-xl-6">
            <div class="card mb-3">
                <div class="card-header bg-body fw-semibold"><?= e(t('guests.identity')) ?></div>
                <div class="card-body row g-3">
                    <div class="col-sm-6"><?= form_input('nombres', t('guests.first_names'), $v('nombres'), 'maxlength="100" required autofocus') ?></div>
                    <div class="col-sm-6"><?= form_input('apellidos', t('guests.last_names'), $v('apellidos'), 'maxlength="100" required') ?></div>
                    <div class="col-sm-6"><?= form_select('tipo_documento_id', t('guests.doc_type'), $typeOptions, $v('tipo_documento_id')) ?></div>
                    <div class="col-sm-6"><?= form_input('numero_documento', t('guests.doc_number'), $v('numero_documento'), 'maxlength="40" required') ?></div>
                    <div class="col-6"><?= form_input('pais_emisor', t('guests.issuing_country'), $v('pais_emisor'), 'maxlength="2" required', t('guests.iso_help')) ?></div>
                    <div class="col-6"><?= form_input('nacionalidad', t('guests.nationality'), $v('nacionalidad'), 'maxlength="2" required') ?></div>
                    <?php if (!$editing): ?>
                    <div class="col-12">
                        <button class="btn btn-outline-primary" type="button" data-doc-check="#doc-check" data-api="<?= e(url('/api/huespedes/verificar')) ?>"
                                data-msg-wait="<?= e(t('risk.checking')) ?>" data-msg-file="<?= e(t('risk.see_file')) ?>"><i class="bi bi-shield-check me-1"></i><?= e(t('risk.check_doc')) ?></button>
                        <div class="form-text"><?= e(t('risk.check_doc_help')) ?></div>
                        <div id="doc-check" class="mt-2" aria-live="polite"></div>
                    </div>
                    <?php endif; ?>
                    <div class="col-sm-6"><?= form_input('fecha_nacimiento', t('guests.birth_date'), $v('fecha_nacimiento'), 'type="date"', t('guests.optional')) ?></div>
                    <div class="col-sm-6">
                        <?php $g = (string) old('genero', $v('genero')); ?>
                        <label class="form-label" for="genero"><?= e(t('guests.gender')) ?></label>
                        <select class="form-select<?= error_for('genero') ? ' is-invalid' : '' ?>" id="genero" name="genero" required>
                            <option value="" disabled hidden <?= in_array($g, Models\Guest::GENDERS, true) ? '' : 'selected' ?>><?= e(t('guests.gender_choose')) ?></option>
                            <?php foreach ($genders as $code => $label): ?><option value="<?= e($code) ?>" <?= $g === $code ? 'selected' : '' ?>><?= e($label) ?></option><?php endforeach; ?>
                        </select>
                        <?php if ($err = error_for('genero')): ?><div class="invalid-feedback"><?= e($err) ?></div><?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-6">
            <div class="card mb-3">
                <div class="card-header bg-body fw-semibold"><?= e(t('guests.contact')) ?></div>
                <div class="card-body row g-3">
                    <div class="col-sm-6"><?= form_input('telefono', t('guests.phone'), $v('telefono'), 'maxlength="40" inputmode="tel"') ?></div>
                    <div class="col-sm-6"><?= form_input('email', t('field.email'), $v('email'), 'type="email" maxlength="190"') ?></div>
                    <div class="col-sm-8"><?= form_input('direccion', t('guests.address'), $v('direccion'), 'maxlength="255"', t('guests.optional')) ?></div>
                    <div class="col-sm-4"><?= form_input('ciudad_residencia', t('guests.city'), $v('ciudad_residencia'), 'maxlength="100"') ?></div>
                    <div class="col-sm-7"><?= form_input('emergencia_nombre', t('properties.emergency_name'), $v('emergencia_nombre'), 'maxlength="120"') ?></div>
                    <div class="col-sm-5"><?= form_input('emergencia_telefono', t('properties.emergency_phone'), $v('emergencia_telefono'), 'maxlength="40" inputmode="tel"') ?></div>
                </div>
            </div>
        </div>
        <div class="col-12">
            <div class="card mb-3"><div class="card-body"><?= form_textarea('observaciones', t('properties.notes'), $v('observaciones')) ?></div></div>
        </div>
        <?php if (!$editing && $notice): ?>
            <div class="col-12">
                <div class="card mb-3 border-primary-subtle">
                    <div class="card-header bg-primary-subtle fw-semibold"><?= e(t('guests.privacy_title', ['v' => $notice['version']])) ?></div>
                    <div class="card-body">
                        <p class="small mb-3 notice-text"><?= nl2br(e($notice['text'])) ?></p>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="consentimiento" value="1" id="consentimiento" required>
                            <label class="form-check-label" for="consentimiento"><?= e(t('guests.consent_label')) ?></label>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
    <div class="d-flex gap-2 justify-content-end">
        <a class="btn btn-outline-secondary" href="<?= e(url($editing ? '/huespedes/' . $guest['id'] : '/huespedes')) ?>"><?= e(t('common.cancel')) ?></a>
        <button class="btn btn-primary" type="submit"><?= e($editing ? t('common.save') : t('guests.save_and_docs')) ?></button>
    </div>
</form>
