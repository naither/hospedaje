<?php
/** @var ?array $property @var array $admins @var array $defaults */
$editing = $property !== null;
$v = static fn (string $k) => $editing ? ($property[$k] ?? '') : ($defaults[$k] ?? '');
$taxLabel = Models\Setting::get('etiqueta_id_tributario') ?: t('settings.tax_label');
$adminOptions = ['' => t('properties.no_admin')] + array_column($admins, 'nombre', 'id');
?>
<nav aria-label="breadcrumb"><ol class="breadcrumb small">
    <li class="breadcrumb-item"><a href="<?= e(url('/propiedades')) ?>"><?= e(t('nav.properties')) ?></a></li>
    <?php if ($editing): ?><li class="breadcrumb-item"><a href="<?= e(url('/propiedades/' . $property['id'])) ?>"><?= e($property['nombre_comercial']) ?></a></li><?php endif; ?>
    <li class="breadcrumb-item active" aria-current="page"><?= e($title) ?></li>
</ol></nav>
<h1 class="h4 mb-3"><?= e($title) ?></h1>

<form method="post" action="<?= e(url($editing ? '/propiedades/' . $property['id'] : '/propiedades')) ?>" novalidate>
    <?= csrf_field() ?>
    <div class="row g-3">
        <div class="col-xl-6">
            <div class="card mb-3">
                <div class="card-header bg-body fw-semibold"><?= e(t('properties.identification')) ?></div>
                <div class="card-body row g-3">
                    <div class="col-sm-4">
                        <?php if ($editing): ?>
                            <label class="form-label" for="codigo"><?= e(t('properties.code')) ?></label>
                            <input class="form-control font-monospace" id="codigo" value="<?= e($property['codigo']) ?>" readonly>
                        <?php else: ?>
                            <?= form_input('codigo', t('properties.code'), '', 'maxlength="10" required', t('properties.code_help')) ?>
                        <?php endif; ?>
                    </div>
                    <div class="col-sm-8"><?= form_input('nombre_comercial', t('properties.name'), $v('nombre_comercial'), 'maxlength="150" required') ?></div>
                    <div class="col-sm-6"><?= form_select('tipo', t('properties.type'), label_options(Models\Property::TYPES, 'property.type.'), $v('tipo')) ?></div>
                    <div class="col-sm-6"><?= form_select('estado', t('properties.state'), label_options(Models\Property::STATES, 'property.state.'), $v('estado')) ?></div>
                </div>
            </div>
            <div class="card mb-3">
                <div class="card-header bg-body fw-semibold"><?= e(t('properties.legal')) ?></div>
                <div class="card-body row g-3">
                    <div class="col-sm-7"><?= form_input('razon_social', t('properties.legal_name'), $v('razon_social'), 'maxlength="150"') ?></div>
                    <div class="col-sm-5"><?= form_input('id_tributario', $taxLabel, $v('id_tributario'), 'maxlength="40"') ?></div>
                </div>
            </div>
        </div>
        <div class="col-xl-6">
            <div class="card mb-3">
                <div class="card-header bg-body fw-semibold"><?= e(t('properties.location')) ?></div>
                <div class="card-body row g-3">
                    <div class="col-12"><?= form_input('direccion', t('properties.address'), $v('direccion'), 'maxlength="255" required') ?></div>
                    <div class="col-sm-8"><?= form_input('ciudad', t('properties.city'), $v('ciudad'), 'maxlength="100" required') ?></div>
                    <div class="col-sm-4"><?= form_input('pais', t('properties.country'), $v('pais'), 'maxlength="2" required', 'ISO: BO, PE, MX…') ?></div>
                    <div class="col-sm-6"><?= form_input('telefono', t('properties.phone'), $v('telefono'), 'maxlength="40" inputmode="tel"') ?></div>
                    <div class="col-sm-6"><?= form_input('email', t('field.email'), $v('email'), 'type="email" maxlength="190"') ?></div>
                </div>
            </div>
            <div class="card mb-3">
                <div class="card-header bg-body fw-semibold"><?= e(t('properties.responsibles')) ?></div>
                <div class="card-body row g-3">
                    <div class="col-12"><?= form_select('administrador_id', t('properties.admin'), $adminOptions, $v('administrador_id')) ?></div>
                    <div class="col-sm-7"><?= form_input('emergencia_nombre', t('properties.emergency_name'), $v('emergencia_nombre'), 'maxlength="120"') ?></div>
                    <div class="col-sm-5"><?= form_input('emergencia_telefono', t('properties.emergency_phone'), $v('emergencia_telefono'), 'maxlength="40" inputmode="tel"') ?></div>
                </div>
            </div>
        </div>
        <div class="col-12">
            <div class="card mb-3"><div class="card-body"><?= form_textarea('observaciones', t('properties.notes'), $v('observaciones')) ?></div></div>
        </div>
    </div>
    <div class="d-flex gap-2 justify-content-end">
        <a class="btn btn-outline-secondary" href="<?= e(url($editing ? '/propiedades/' . $property['id'] : '/propiedades')) ?>"><?= e(t('common.cancel')) ?></a>
        <button class="btn btn-primary" type="submit"><?= e(t('common.save')) ?></button>
    </div>
</form>
