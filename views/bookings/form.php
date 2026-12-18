<?php
/** @var ?array $booking @var array $properties @var array $channels @var ?array $guest @var array $defaults */
$editing = $booking !== null;
$v = static fn (string $k) => old($k, $defaults[$k] ?? '');
$channelOptions = [];
foreach ($channels as $c) {
    $channelOptions[$c['id']] = t('channel.' . $c['codigo']);
}
$methods = label_options(Models\Payment::METHODS, 'payment.method.');
?>
<nav aria-label="breadcrumb"><ol class="breadcrumb small">
    <li class="breadcrumb-item"><a href="<?= e(url('/reservas')) ?>"><?= e(t('nav.bookings')) ?></a></li>
    <?php if ($editing): ?><li class="breadcrumb-item"><a href="<?= e(url('/reservas/' . $booking['id'])) ?>"><?= e($booking['codigo']) ?></a></li><?php endif; ?>
    <li class="breadcrumb-item active" aria-current="page"><?= e($editing ? t('bookings.edit') : t('bookings.new')) ?></li>
</ol></nav>
<h1 class="h4 mb-3"><?= e($title) ?></h1>

<form method="post" action="<?= e(url($editing ? '/reservas/' . $booking['id'] : '/reservas')) ?>" novalidate
      data-booking-form data-api-availability="<?= e(url('/api/disponibilidad')) ?>" data-api-guests="<?= e(url('/api/huespedes')) ?>"
      data-booking-id="<?= $editing ? (int) $booking['id'] : '' ?>" data-selected-room="<?= (int) $v('ambiente_id') ?>"
      data-msg-searching="<?= e(t('bookings.searching')) ?>" data-msg-none="<?= e(t('bookings.none_available')) ?>"
      data-msg-nights="<?= e(t('bookings.nights_js')) ?>" data-msg-min="<?= e(t('bookings.min_nights_js')) ?>"
      data-msg-capacity="<?= e(t('bookings.capacity_js')) ?>" data-msg-per-night="<?= e(t('bookings.per_night_js')) ?>" data-msg-no-guests="<?= e(t('bookings.no_guests_found')) ?>">
    <?= csrf_field() ?>
    <noscript><div class="alert alert-warning"><?= e(t('bookings.needs_js')) ?></div></noscript>
    <div class="row g-3">
        <div class="col-xl-7">
            <div class="card mb-3">
                <div class="card-header bg-body fw-semibold">1. <?= e(t('bookings.stay')) ?></div>
                <div class="card-body row g-3">
                    <div class="col-12">
                        <?php if ($editing): ?>
                            <input type="hidden" name="propiedad_id" value="<?= (int) $booking['propiedad_id'] ?>" data-booking-property>
                            <div class="form-label"><?= e(t('rooms.map_select')) ?></div>
                            <div class="fw-semibold"><?= e($booking['propiedad_nombre']) ?></div>
                        <?php else: ?>
                            <?= form_select('propiedad_id', t('rooms.map_select'), array_column($properties, 'nombre_comercial', 'id'), $v('propiedad_id'), 'data-booking-property required') ?>
                        <?php endif; ?>
                    </div>
                    <div class="col-7 col-md-7 col-xxl-4"><?= form_input('fecha_ingreso', t('bookings.check_in_date'), $v('fecha_ingreso'), 'type="date" required data-booking-from') ?></div>
                    <div class="col-5 col-md-5 col-xxl-2"><?= form_input('hora_ingreso', t('bookings.time'), $v('hora_ingreso'), 'type="time" required') ?></div>
                    <div class="col-7 col-md-7 col-xxl-4"><?= form_input('fecha_salida', t('bookings.check_out_date'), $v('fecha_salida'), 'type="date" required data-booking-to') ?></div>
                    <div class="col-5 col-md-5 col-xxl-2"><?= form_input('hora_salida', t('bookings.time'), $v('hora_salida'), 'type="time" required') ?></div>
                    <div class="col-6 col-md-4"><?= form_input('num_huespedes', t('bookings.guests_count'), $v('num_huespedes'), 'type="number" min="1" max="50" required data-booking-guests') ?></div>
                    <div class="col-6 col-md-8 d-flex align-items-end">
                        <button class="btn btn-outline-primary w-100" type="button" data-booking-search><i class="bi bi-search me-1"></i><?= e(t('bookings.search_rooms')) ?></button>
                    </div>
                    <div class="col-12">
                        <input type="hidden" name="ambiente_id" value="<?= (int) $v('ambiente_id') ?>" data-booking-room>
                        <div class="small text-body-secondary mb-2" data-booking-summary></div>
                        <div class="room-options" data-booking-results></div>
                        <?php if (error_for('ambiente_id')): ?><div class="text-danger small"><?= e(error_for('ambiente_id')) ?></div><?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-5">
            <div class="card mb-3">
                <div class="card-header bg-body fw-semibold">2. <?= e(t('bookings.titular')) ?></div>
                <div class="card-body">
                    <?php if ($editing): ?>
                        <div class="fw-semibold"><?= e($guest['nombres'] . ' ' . $guest['apellidos']) ?></div>
                        <div class="small text-body-secondary"><?= e(t('bookings.titular_fixed')) ?></div>
                    <?php else: ?>
                        <input type="hidden" name="titular_id" value="<?= (int) old('titular_id', $guest['id'] ?? 0) ?>" data-guest-id>
                        <div class="alert alert-light border py-2 <?= $guest ? '' : 'd-none' ?>" data-guest-selected>
                            <i class="bi bi-person-check me-1"></i><span data-guest-name><?= $guest ? e($guest['apellidos'] . ', ' . $guest['nombres']) : '' ?></span>
                        </div>
                        <input class="form-control" type="search" placeholder="<?= e(t('guests.search')) ?>" aria-label="<?= e(t('guests.search')) ?>" data-guest-search autocomplete="off">
                        <div class="list-group mt-1" data-guest-results></div>
                        <a class="small d-inline-block mt-2" href="<?= e(url('/huespedes/nuevo')) ?>" target="_blank" rel="noopener"><i class="bi bi-person-plus me-1"></i><?= e(t('bookings.register_guest')) ?></a>
                    <?php endif; ?>
                </div>
            </div>

            <div class="card mb-3">
                <div class="card-header bg-body fw-semibold">3. <?= e(t('bookings.conditions')) ?></div>
                <div class="card-body row g-3">
                    <?php if (!$editing): ?>
                        <div class="col-sm-6 d-flex align-items-center">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" role="switch" id="confirmar" name="confirmar" value="1" <?= old('confirmar', old('ambiente_id', '') === '' ? '1' : '') ? 'checked' : '' ?>>
                                <label class="form-check-label" for="confirmar"><?= e(t('bookings.confirm_now')) ?></label>
                            </div>
                        </div>
                    <?php endif; ?>
                    <?php if (!$editing && can('finanzas.cobrar')): ?>
                        <div class="col-12"><div class="form-label mb-1"><?= e(t('bookings.advance')) ?></div>
                            <div class="row g-2">
                                <div class="col-4"><input class="form-control" name="anticipo" inputmode="decimal" placeholder="0,00" aria-label="<?= e(t('bookings.advance')) ?>" value="<?= e(old('anticipo')) ?>"></div>
                                <div class="col-4"><select class="form-select" name="anticipo_metodo" aria-label="<?= e(t('bookings.method')) ?>"><?php foreach ($methods as $k => $m): ?><option value="<?= e($k) ?>"><?= e($m) ?></option><?php endforeach; ?></select></div>
                                <div class="col-4"><input class="form-control" name="anticipo_referencia" maxlength="100" placeholder="<?= e(t('bookings.reference')) ?>" aria-label="<?= e(t('bookings.reference')) ?>"></div>
                            </div>
                        </div>
                    <?php endif; ?>
                    <details class="col-12 more-options" <?= ($editing || old('precio_manual') || old('codigo_externo') || old('deposito')) ? 'open' : '' ?>>
                        <summary class="fw-semibold text-primary"><?= e(t('bookings.more_options')) ?></summary>
                        <div class="row g-3 mt-1">
                    <div class="col-sm-6"><?= form_select('canal_id', t('bookings.channel'), $channelOptions, $v('canal_id')) ?></div>
                    <div class="col-sm-6"><?= form_input('codigo_externo', t('bookings.external_code'), $v('codigo_externo'), 'maxlength="60"') ?></div>
                    <div class="col-sm-6"><?= form_input('deposito', t('bookings.deposit'), $v('deposito') !== '' ? (string) (float) $v('deposito') : '', 'inputmode="decimal"', t('bookings.deposit_help')) ?></div>
                    <div class="col-12">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="precio_manual" name="precio_manual" value="1" data-toggle-target="#manual-price" <?= old('precio_manual') ? 'checked' : '' ?>>
                            <label class="form-check-label" for="precio_manual"><?= e(t('bookings.manual_price')) ?></label>
                        </div>
                        <div class="row g-2 mt-1 <?= old('precio_manual') ? '' : 'd-none' ?>" id="manual-price">
                            <div class="col-5"><input class="form-control" name="total_manual" inputmode="decimal" placeholder="<?= e(t('bookings.total')) ?>" aria-label="<?= e(t('bookings.total')) ?>" value="<?= e(old('total_manual')) ?>"></div>
                            <div class="col-7"><input class="form-control" name="motivo_precio" maxlength="150" placeholder="<?= e(t('bookings.manual_reason')) ?>" aria-label="<?= e(t('bookings.manual_reason')) ?>" value="<?= e(old('motivo_precio')) ?>"></div>
                        </div>
                    </div>
                        </div>
                    </details>
                    <div class="col-12"><?= form_textarea('observaciones', t('properties.notes'), $v('observaciones'), 2) ?></div>
                    <?php if ($editing): ?>
                        <div class="col-12"><?= form_input('motivo_cambio', t('bookings.change_reason'), '', 'maxlength="255" required') ?></div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    <div class="d-flex gap-2 justify-content-end">
        <a class="btn btn-outline-secondary" href="<?= e(url($editing ? '/reservas/' . $booking['id'] : '/reservas')) ?>"><?= e(t('common.cancel')) ?></a>
        <button class="btn btn-primary" type="submit"><?= e($editing ? t('common.save') : t('bookings.create')) ?></button>
    </div>
</form>
