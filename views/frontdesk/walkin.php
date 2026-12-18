<?php
/** @var array $room @var float $perNight @var string $currency @var bool $hasTariff @var ?array $guest @var array $docTypes @var string $country
 *  @var array $keys @var bool $hasInventory @var string $checkout @var ?array $risk @var string $riskOwner */
$methods = label_options(Models\Payment::METHODS, 'payment.method.');
$genders = ['' => t('guests.gender_choose')] + label_options(Models\Guest::GENDERS, 'gender.');
$docs = [];
foreach ($docTypes as $d) { $docs[$d['id']] = Models\DocumentType::label($d); }
$num = static fn (string $k, string $def) => (string) old($k, $def);
?>
<nav aria-label="breadcrumb"><ol class="breadcrumb"><li class="breadcrumb-item"><a href="<?= e(url('/')) ?>"><?= e(t('desk.title')) ?></a></li><li class="breadcrumb-item"><a href="<?= e(url('/alojar')) ?>"><?= e(t('desk.walkin')) ?></a></li><li class="breadcrumb-item active"><?= e($room['numero']) ?></li></ol></nav>
<h1 class="h3 mb-1"><?= e(t('desk.walkin_in', ['n' => $room['numero']])) ?></h1>
<p class="text-body-secondary"><?= e(t('desk.walkin_intro', ['time' => $checkout])) ?></p>

<form method="post" action="<?= e(url('/alojar/' . $room['id'])) ?>" class="walkin-form" data-confirm="<?= e(t('desk.walkin_confirm')) ?>">
    <?= csrf_field() ?>
    <div class="row g-3">
        <div class="col-xl-7">
            <div class="card mb-3">
                <div class="card-header fw-semibold"><span class="badge text-bg-primary me-2">2</span><?= e(t('desk.step_person')) ?></div>
                <div class="card-body" id="guest-picker" data-msg-risk="<?= e(t('risk.badge')) ?>" data-guest-picker data-api-guests="<?= e(url('/api/huespedes')) ?>" data-msg-no-guests="<?= e(t('desk.not_found_new')) ?>" data-hide-on-pick="#new-person">
                    <label class="form-label"><?= e(t('desk.search_before')) ?></label>
                    <input type="hidden" name="huesped_id" value="<?= (int) old('huesped_id', $guest['id'] ?? 0) ?>" data-guest-id>
                    <div class="alert alert-success py-2 <?= $guest || old('huesped_id') ? '' : 'd-none' ?>" data-guest-selected>
                        <i class="bi bi-person-check me-1"></i><span data-guest-name><?= $guest ? e($guest['apellidos'] . ', ' . $guest['nombres']) : '' ?></span>
                    </div>
                    <?php if (!empty($risk) && $risk['nivel'] !== 'ninguno'): ?>
                        <div class="alert alert-<?= in_array($risk['nivel'], ['alto', 'riesgo'], true) ? 'danger' : 'warning' ?>">
                            <div class="fw-semibold"><?= e(t('risk.level.' . $risk['nivel'])) ?></div>
                            <ul class="mb-1">
                                <?php foreach ($risk['graves'] as $gi): ?><li><?= e(t('risk.grave_item', ['cat' => t('incident.cat.' . $gi['categoria']), 'date' => fecha($gi['fecha_hecho'])])) ?></li><?php endforeach; ?>
                                <?php foreach ($risk['avisos'] as $a): ?><li><?= e(t('alert.level.' . $a['nivel']) . ': ' . $a['resumen']) ?></li><?php endforeach; ?>
                                <?php if ($risk['validados']): ?><li><?= e(t('risk.validated_incidents', ['n' => $risk['validados']])) ?></li><?php endif; ?></ul>
                            <div class="small"><?= e(t($risk['nivel'] === 'riesgo' ? 'risk.note_risk' : 'risk.note_decide')) ?></div>
                            <?php if ($risk['nivel'] === 'riesgo'): ?>
                                <div class="row g-2 mt-2">
                                    <div class="col-md-6"><?= form_input('acepta_responsable', t('risk.responsible'), (string) old('acepta_responsable', $riskOwner), 'maxlength="150"') ?></div>
                                    <div class="col-md-6"><?= form_select('acepta_medio', t('risk.channel'), label_options(Modules\GuestRiskService::ACCEPT_CHANNELS, 'risk.channel.'), (string) old('acepta_medio', 'telefono')) ?></div>
                                    <div class="col-12"><div class="form-check"><input class="form-check-input" type="checkbox" name="acepta_confirmo" value="1" id="acepta_confirmo" <?= old('acepta_confirmo') ? 'checked' : '' ?>>
                                        <label class="form-check-label" for="acepta_confirmo"><?= e(t('risk.confirm_label')) ?></label></div></div>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                    <input class="form-control form-control-lg" type="search" placeholder="<?= e(t('desk.search_placeholder')) ?>" aria-label="<?= e(t('desk.search_before')) ?>" data-guest-search autocomplete="off">
                    <div class="list-group mt-1" data-guest-results></div>

                    <div id="new-person" class="mt-4 <?= $guest || old('huesped_id') ? 'd-none' : '' ?>">
                        <p class="fw-semibold mb-2"><?= e(t('desk.new_person')) ?></p>
                        <div class="row g-2">
                            <div class="col-md-6"><?= form_input('nombres', t('guests.first_names'), old('nombres'), 'maxlength="100" autocomplete="off"') ?></div>
                            <div class="col-md-6"><?= form_input('apellidos', t('guests.last_names'), old('apellidos'), 'maxlength="100" autocomplete="off"') ?></div>
                            <div class="col-md-6"><?= form_select('tipo_documento_id', t('guests.doc_type'), $docs, (string) old('tipo_documento_id', (string) array_key_first($docs))) ?></div>
                            <div class="col-md-6"><?= form_input('numero_documento', t('guests.doc_number'), old('numero_documento'), 'maxlength="40" autocomplete="off"') ?></div>
                            <div class="col-6 col-md-3"><?= form_input('pais_emisor', t('desk.doc_country'), old('pais_emisor', $country), 'maxlength="2"') ?></div>
                            <div class="col-6 col-md-3"><?= form_input('nacionalidad', t('guests.nationality'), old('nacionalidad', $country), 'maxlength="2"') ?></div>
                            <div class="col-md-6"><?= form_select('genero', t('guests.gender'), $genders, (string) old('genero', '')) ?></div>
                            <div class="col-md-6"><?= form_input('telefono', t('desk.phone_optional'), old('telefono'), 'maxlength="40" inputmode="tel"') ?></div>
                        </div>
                        <div class="form-text"><?= e(t('desk.country_help')) ?></div>
                        <button class="btn btn-outline-primary mt-2" type="button" data-doc-check="#doc-check" data-api="<?= e(url('/api/huespedes/verificar')) ?>" data-use-picker="#guest-picker"
                                data-msg-wait="<?= e(t('risk.checking')) ?>" data-msg-file="<?= e(t('risk.see_file')) ?>"><i class="bi bi-shield-check me-1"></i><?= e(t('risk.check_doc')) ?></button>
                        <div class="form-text"><?= e(t('risk.check_doc_help')) ?></div>
                        <div id="doc-check" class="mt-2" aria-live="polite"></div>
                    </div>
                    <div class="form-check mt-3">
                        <input class="form-check-input" type="checkbox" id="consentimiento" name="consentimiento" value="1" <?= old('consentimiento') ? 'checked' : '' ?>>
                        <label class="form-check-label" for="consentimiento"><?= e(t('desk.consent')) ?></label>
                    </div>
                    <div class="form-check mt-2">
                        <input class="form-check-input" type="checkbox" id="documento_visto" name="documento_visto" value="1" required <?= old('documento_visto') ? 'checked' : '' ?>>
                        <label class="form-check-label" for="documento_visto"><?= e(t('desk.document_seen')) ?></label>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-5">
            <div class="card mb-3">
                <div class="card-header fw-semibold"><span class="badge text-bg-primary me-2">3</span><?= e(t('desk.step_stay')) ?></div>
                <div class="card-body">
                    <div class="row g-2">
                        <div class="col-6"><?= form_input('noches', t('desk.nights'), $num('noches', '1'), 'type="number" min="1" max="90" required inputmode="numeric"') ?></div>
                        <div class="col-6"><?= form_input('personas', t('desk.people'), $num('personas', '1'), 'type="number" min="1" max="' . (int) $room['capacidad_max'] . '" required inputmode="numeric"') ?></div>
                        <div class="col-12"><?= form_input('precio_noche', t('desk.price_night', ['cur' => $currency]), $num('precio_noche', $perNight > 0 ? number_format($perNight, 2, '.', '') : ''), 'type="number" step="0.01" min="0" required inputmode="decimal"') ?>
                            <div class="form-text"><?= e($hasTariff ? t('desk.price_from_tariff') : t('desk.price_no_tariff_help')) ?></div></div>
                        <div class="col-12"><?= form_input('motivo_precio', t('desk.price_reason'), old('motivo_precio'), 'maxlength="200"') ?></div>
                    </div>
                    <p class="small text-body-secondary mt-2 mb-0"><?= e(t('desk.people_help')) ?></p>
                </div>
            </div>
            <?php if (can('finanzas.cobrar')): ?>
            <div class="card mb-3">
                <div class="card-header fw-semibold"><span class="badge text-bg-primary me-2">4</span><?= e(t('desk.step_payment')) ?></div>
                <div class="card-body row g-2">
                    <div class="col-7"><?= form_input('cobro', t('desk.received', ['cur' => $currency]), $num('cobro', ''), 'type="number" step="0.01" min="0" inputmode="decimal"') ?></div>
                    <div class="col-5"><?= form_select('metodo', t('finance.method'), $methods, (string) old('metodo', 'efectivo')) ?></div>
                    <div class="col-12 form-text mt-0"><?= e(t('desk.payment_help')) ?></div>
                </div>
            </div>
            <?php endif; ?>
            <?php if ($keys || $hasInventory): ?>
            <div class="card mb-3">
                <div class="card-header fw-semibold"><span class="badge text-bg-primary me-2">5</span><?= e(t('desk.step_handover')) ?></div>
                <div class="card-body">
                    <?php foreach ($keys as $k): ?>
                        <div class="form-check"><input class="form-check-input" type="checkbox" name="credenciales[]" value="<?= (int) $k['id'] ?>" id="key<?= (int) $k['id'] ?>" checked>
                            <label class="form-check-label" for="key<?= (int) $k['id'] ?>"><?= e(t('desk.key_given', ['key' => t('credential.type.' . $k['tipo']) . ' ' . $k['identificador']])) ?></label></div>
                    <?php endforeach; ?>
                    <?php if ($hasInventory): ?>
                        <div class="form-check mt-2"><input class="form-check-input" type="checkbox" name="inventario_ok" value="1" id="inventario_ok" required <?= old('inventario_ok') ? 'checked' : '' ?>>
                            <label class="form-check-label" for="inventario_ok"><?= e(t('desk.inventory_ok')) ?></label></div>
                        <div class="form-text"><?= e(t('desk.inventory_help')) ?></div>
                    <?php endif; ?>
                </div>
            </div>
            <?php endif; ?>
            <div class="d-grid gap-2">
                <button class="btn btn-success btn-lg py-3" type="submit"><i class="bi bi-check2-circle me-2"></i><?= e(t('desk.walkin_submit')) ?></button>
                <a class="btn btn-outline-secondary" href="<?= e(url('/')) ?>"><?= e(t('common.cancel')) ?></a>
            </div>
        </div>
    </div>
</form>
