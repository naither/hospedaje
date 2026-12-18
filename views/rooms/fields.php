<?php
/**
 * Campos del ambiente, compartidos por el alta y la edición.
 * Requiere: $property, $room (o null), $sectors, $parents, $services, $selectedServices, $currencies.
 */
$v = static fn (string $k, mixed $default = '') => $room[$k] ?? $default;
$sectorOptions = ['' => t('rooms.no_sector')];
foreach ($sectors as $s) {
    $sectorOptions[$s['id']] = Models\Sector::label($s);
}
$parentOptions = ['' => t('rooms.no_parent')];
foreach ($parents as $p) {
    $parentOptions[$p['id']] = $p['numero'] . ' (' . t('room.type.' . $p['tipo']) . ')';
}
$defaultType = match ($property['tipo']) { 'casa' => 'casa', 'cabana' => 'cabana', 'edificio' => 'departamento', default => 'departamento' };
?>
<div class="row g-3">
    <div class="col-sm-4"><?= form_input('numero', t('rooms.number'), $v('numero'), 'maxlength="20" required', t('rooms.number_help')) ?></div>
    <div class="col-sm-4"><?= form_select('tipo', t('properties.type'), label_options(Models\Room::TYPES, 'room.type.'), $v('tipo', $defaultType)) ?></div>
    <div class="col-sm-4"><?= form_input('nombre', t('rooms.name'), $v('nombre'), 'maxlength="100"', t('rooms.name_help')) ?></div>
    <div class="col-sm-6"><?= form_select('sector_id', t('rooms.sector'), $sectorOptions, $v('sector_id')) ?></div>
    <div class="col-sm-6"><?= form_select('padre_id', t('rooms.parent'), $parentOptions, $v('padre_id')) ?></div>
    <div class="col-4 col-sm-2"><?= form_input('capacidad_max', t('rooms.capacity'), $v('capacidad_max', 2), 'inputmode="numeric" required') ?></div>
    <div class="col-4 col-sm-2"><?= form_input('camas', t('rooms.beds'), $v('camas', 1), 'inputmode="numeric" required') ?></div>
    <div class="col-4 col-sm-2"><?= form_input('banos', t('rooms.baths'), $v('banos', 1), 'inputmode="decimal" required') ?></div>
    <div class="col-7 col-sm-4"><?= form_input('tarifa_referencial', t('rooms.rate'), $v('tarifa_referencial'), 'inputmode="decimal"', t('rooms.rate_help')) ?></div>
    <div class="col-5 col-sm-2"><?= form_select('moneda', t('rooms.currency'), array_combine($currencies, $currencies), $v('moneda', $currencies[0] ?? '')) ?></div>
    <div class="col-12"><?= form_input('propietario', t('rooms.owner'), $v('propietario'), 'maxlength="150"', t('rooms.owner_help')) ?></div>
    <div class="col-12">
        <fieldset>
            <legend class="form-label fs-6"><?= e(t('rooms.services')) ?></legend>
            <div class="row row-cols-2 row-cols-md-3 g-1">
                <?php foreach ($services as $s): ?>
                    <div class="col">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="servicios[]" value="<?= (int) $s['id'] ?>" id="srv<?= (int) $s['id'] ?>" <?= in_array((int) $s['id'], $selectedServices, true) ? 'checked' : '' ?>>
                            <label class="form-check-label small" for="srv<?= (int) $s['id'] ?>"><i class="bi bi-<?= e($s['icono']) ?> me-1 text-body-secondary"></i><?= e(Models\Service::label($s)) ?></label>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </fieldset>
    </div>
    <div class="col-md-6"><?= form_textarea('equipamiento', t('rooms.equipment'), $v('equipamiento')) ?></div>
    <div class="col-md-6"><?= form_textarea('observaciones', t('properties.notes'), $v('observaciones')) ?></div>
</div>
