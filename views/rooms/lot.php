<?php /** @var array $property @var array $services @var array $currencies */
$sectorType = $property['tipo'] === 'condominio' ? 'bloque' : 'piso';
$defaultType = $property['tipo'] === 'edificio' ? 'departamento' : 'habitacion';
?>
<nav aria-label="breadcrumb"><ol class="breadcrumb small">
    <li class="breadcrumb-item"><a href="<?= e(url('/propiedades')) ?>"><?= e(t('nav.properties')) ?></a></li>
    <li class="breadcrumb-item"><a href="<?= e(url('/propiedades/' . $property['id'])) ?>"><?= e($property['nombre_comercial']) ?></a></li>
    <li class="breadcrumb-item active" aria-current="page"><?= e(t('rooms.lot_title')) ?></li>
</ol></nav>
<h1 class="h4 mb-1"><?= e(t('rooms.lot_title')) ?></h1>
<p class="text-body-secondary small mb-3"><?= e(t('rooms.lot_intro')) ?></p>

<form method="post" action="<?= e(url('/ambientes/lote')) ?>" novalidate data-lot-preview data-msg-floor="<?= e(t('sector.type.piso')) ?>">
    <?= csrf_field() ?>
    <input type="hidden" name="propiedad_id" value="<?= (int) $property['id'] ?>">
    <div class="row g-3">
        <div class="col-lg-7">
            <div class="card mb-3">
                <div class="card-header bg-body fw-semibold"><?= e(t('rooms.lot_numbering_title')) ?></div>
                <div class="card-body row g-3">
                    <div class="col-sm-4"><?= form_select('sector_tipo', t('rooms.lot_sector_type'), label_options(Models\Sector::TYPES, 'sector.type.'), $sectorType) ?></div>
                    <div class="col-6 col-sm-4"><?= form_input('desde', t('rooms.lot_from'), 1, 'inputmode="numeric" required data-lot="desde"') ?></div>
                    <div class="col-6 col-sm-4"><?= form_input('hasta', t('rooms.lot_to'), 5, 'inputmode="numeric" required data-lot="hasta"') ?></div>
                    <div class="col-6 col-sm-4"><?= form_input('por_piso', t('rooms.lot_per'), 4, 'inputmode="numeric" required data-lot="por"') ?></div>
                    <div class="col-6 col-sm-4"><?= form_input('inicio', t('rooms.lot_start'), 1, 'inputmode="numeric" required data-lot="inicio"') ?></div>
                    <div class="col-12">
                        <div class="alert alert-light border small mb-0">
                            <div class="fw-semibold mb-1"><?= e(t('rooms.lot_preview')) ?></div>
                            <div data-lot-output class="font-monospace">—</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="card mb-3">
                <div class="card-header bg-body fw-semibold"><?= e(t('rooms.lot_defaults')) ?></div>
                <div class="card-body row g-3">
                    <div class="col-12"><?= form_select('tipo', t('properties.type'), label_options(Models\Room::TYPES, 'room.type.'), $defaultType) ?></div>
                    <div class="col-4"><?= form_input('capacidad_max', t('rooms.capacity'), 2, 'inputmode="numeric" required') ?></div>
                    <div class="col-4"><?= form_input('camas', t('rooms.beds'), 1, 'inputmode="numeric" required') ?></div>
                    <div class="col-4"><?= form_input('banos', t('rooms.baths'), 1, 'inputmode="decimal" required') ?></div>
                    <div class="col-7"><?= form_input('tarifa_referencial', t('rooms.rate'), '', 'inputmode="decimal"') ?></div>
                    <div class="col-5"><?= form_select('moneda', t('rooms.currency'), array_combine($currencies, $currencies), $currencies[0] ?? '') ?></div>
                    <div class="col-12">
                        <div class="form-label"><?= e(t('rooms.services')) ?></div>
                        <div class="row row-cols-2 g-1">
                            <?php foreach ($services as $s): ?>
                                <div class="col"><div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="servicios[]" value="<?= (int) $s['id'] ?>" id="lsrv<?= (int) $s['id'] ?>">
                                    <label class="form-check-label small" for="lsrv<?= (int) $s['id'] ?>"><?= e(Models\Service::label($s)) ?></label>
                                </div></div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="d-flex gap-2 justify-content-end">
        <a class="btn btn-outline-secondary" href="<?= e(url('/propiedades/' . $property['id'])) ?>"><?= e(t('common.cancel')) ?></a>
        <button class="btn btn-primary" type="submit"><?= e(t('rooms.lot_submit')) ?></button>
    </div>
</form>
