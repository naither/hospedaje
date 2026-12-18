<?php
/** @var array $settings @var array $timezones @var array $locales @var array $formats @var bool $canEdit */
$val = static fn (string $k) => old($k, $settings[$k] ?? '');
$sample = new DateTimeImmutable('2026-03-31 14:30:00');
$field = static function (string $name, string $label, string $help = '') use ($val): string {
    $err = error_for($name);
    return '<label class="form-label" for="' . e($name) . '">' . e($label) . '</label>'
        . '<input class="form-control ' . ($err ? 'is-invalid' : '') . '" id="' . e($name) . '" name="' . e($name) . '" value="' . e($val($name)) . '">'
        . ($err ? '<div class="invalid-feedback">' . e($err) . '</div>' : '')
        . ($help ? '<div class="form-text">' . e($help) . '</div>' : '');
};
?>
<h1 class="h4 mb-3"><?= e(t('nav.settings')) ?></h1>
<form method="post" action="<?= e(url('/configuracion')) ?>" novalidate>
    <?= csrf_field() ?>
    <fieldset <?= $canEdit ? '' : 'disabled' ?>>
    <div class="card mb-3">
        <div class="card-header bg-body fw-semibold"><?= e(t('settings.general')) ?></div>
        <div class="card-body row g-3">
            <div class="col-md-6"><?= $field('nombre_sistema', t('settings.system_name')) ?></div>
            <div class="col-md-6">
                <label class="form-label" for="idioma"><?= e(t('settings.language')) ?></label>
                <select class="form-select" id="idioma" name="idioma">
                    <?php foreach ($locales as $loc): ?>
                        <option value="<?= e($loc) ?>" <?= $val('idioma') === $loc ? 'selected' : '' ?>><?= e(t('lang.' . $loc)) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
    </div>
    <div class="card mb-3">
        <div class="card-header bg-body fw-semibold"><?= e(t('settings.regional')) ?></div>
        <div class="card-body row g-3">
            <div class="col-md-4"><?= $field('pais', t('settings.country'), t('settings.country_help')) ?></div>
            <div class="col-md-8">
                <label class="form-label" for="zona_horaria"><?= e(t('settings.timezone')) ?></label>
                <select class="form-select <?= error_for('zona_horaria') ? 'is-invalid' : '' ?>" id="zona_horaria" name="zona_horaria">
                    <?php foreach ($timezones as $tz): ?>
                        <option value="<?= e($tz) ?>" <?= $val('zona_horaria') === $tz ? 'selected' : '' ?>><?= e($tz) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label" for="formato_fecha"><?= e(t('settings.date_format')) ?></label>
                <select class="form-select" id="formato_fecha" name="formato_fecha">
                    <?php foreach ($formats as $f): ?>
                        <option value="<?= e($f) ?>" <?= $val('formato_fecha') === $f ? 'selected' : '' ?>><?= e($sample->format($f)) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-4"><?= $field('etiqueta_id_tributario', t('settings.tax_label'), t('settings.tax_label_help')) ?></div>
            <div class="col-6 col-md-2"><?= $field('hora_ingreso', t('settings.check_in_time'), 'HH:MM') ?></div>
            <div class="col-6 col-md-2"><?= $field('hora_salida', t('settings.check_out_time'), 'HH:MM') ?></div>
            <div class="col-6 col-md-2"><?= $field('visitas_hora_limite', t('settings.visit_limit'), 'HH:MM') ?></div>
        </div>
    </div>
    <div class="card mb-3">
        <div class="card-header bg-body fw-semibold"><?= e(t('settings.currencies')) ?></div>
        <div class="card-body row g-3">
            <div class="col-md-4"><?= $field('moneda_base', t('settings.base_currency'), t('settings.base_currency_help')) ?></div>
            <div class="col-md-8"><?= $field('monedas_habilitadas', t('settings.other_currencies'), t('settings.other_currencies_help')) ?></div>
        </div>
    </div>
    <div class="card mb-3">
        <div class="card-header bg-body fw-semibold"><?= e(t('settings.security')) ?></div>
        <div class="card-body row g-3">
            <div class="col-md-6">
                <label class="form-label" for="verificacion_dos_pasos"><?= e(t('settings.two_factor')) ?></label>
                <select class="form-select" id="verificacion_dos_pasos" name="verificacion_dos_pasos">
                    <option value="0" <?= $val('verificacion_dos_pasos') !== '1' ? 'selected' : '' ?>><?= e(t('settings.two_factor_off')) ?></option>
                    <option value="1" <?= $val('verificacion_dos_pasos') === '1' ? 'selected' : '' ?>><?= e(t('settings.two_factor_app')) ?></option>
                </select>
                <div class="form-text"><?= e(t('settings.two_factor_help')) ?></div>
            </div>
        </div>
    </div>
    <div class="card mb-3">
        <div class="card-header bg-body fw-semibold"><?= e(t('settings.alerts')) ?></div>
        <div class="card-body row g-3">
            <div class="col-md-6">
                <label class="form-label" for="alertas_compartidas"><?= e(t('settings.alert_scope')) ?></label>
                <select class="form-select" id="alertas_compartidas" name="alertas_compartidas">
                    <option value="0" <?= $val('alertas_compartidas') !== '1' ? 'selected' : '' ?>><?= e(t('settings.alert_scope_own')) ?></option>
                    <option value="1" <?= $val('alertas_compartidas') === '1' ? 'selected' : '' ?>><?= e(t('settings.alert_scope_all')) ?></option>
                </select>
                <div class="form-text"><?= e(t('settings.alert_scope_help')) ?></div>
            </div>
            <div class="col-6 col-md-2"><?= $field('alerta_revision_meses', t('settings.alert_review_months')) ?></div>
            <div class="col-6 col-md-2"><?= $field('alerta_vigencia_meses', t('settings.alert_expiry_months')) ?></div>
            <div class="col-6 col-md-2"><?= $field('plazo_respuesta_dias', t('settings.response_days')) ?></div>
            <div class="col-12 form-text"><?= e(t('settings.alerts_legal')) ?></div>
        </div>
    </div>
    <?php if ($canEdit): ?>
        <div class="d-flex justify-content-end"><button class="btn btn-primary" type="submit"><?= e(t('common.save')) ?></button></div>
    <?php endif; ?>
    </fieldset>
</form>

<form class="card mb-3" id="aviso" method="post" action="<?= e(url('/configuracion/aviso')) ?>">
    <?= csrf_field() ?>
    <div class="card-header bg-body fw-semibold d-flex justify-content-between">
        <span><?= e(t('settings.notice')) ?></span>
        <span class="badge text-bg-light border"><?= e(t('settings.notice_version', ['v' => $settings['aviso_privacidad_version'] ?? '1'])) ?></span>
    </div>
    <fieldset class="card-body" <?= $canEdit ? '' : 'disabled' ?>>
        <textarea class="form-control" name="aviso_privacidad_texto" rows="6" maxlength="5000" aria-label="<?= e(t('settings.notice')) ?>"><?= e($settings['aviso_privacidad_texto'] ?? '') ?></textarea>
        <div class="form-text"><?= e(t('settings.notice_help')) ?></div>
        <?php if ($canEdit): ?>
            <div class="d-flex justify-content-end mt-2"><button class="btn btn-outline-primary" type="submit"><?= e(t('settings.notice_save')) ?></button></div>
        <?php endif; ?>
    </fieldset>
</form>
