<?php
/** @var ?array $booking @var array $properties @var array $rooms @var int $pid @var int $roomId @var array $stayGuests */
$now = new DateTimeImmutable('now', new DateTimeZone((string) Models\Setting::get('zona_horaria', 'UTC')));
$roomOptions = ['' => t('incidents.no_room')];
foreach ($rooms as $r) {
    $roomOptions[$r['id']] = $r['numero'];
}
$propOptions = [];
foreach ($properties as $p) {
    $propOptions[$p['id']] = $p['nombre_comercial'];
}
?>
<nav aria-label="breadcrumb"><ol class="breadcrumb small">
    <li class="breadcrumb-item"><a href="<?= e(url('/incidentes')) ?>"><?= e(t('incidents.title')) ?></a></li>
    <li class="breadcrumb-item active" aria-current="page"><?= e(t('incidents.new')) ?></li>
</ol></nav>
<h1 class="h4 mb-3"><?= e(t('incidents.new')) ?></h1>

<div class="row g-3">
    <div class="col-xl-8">
        <form class="card" method="post" action="<?= e(url('/incidentes')) ?>" novalidate>
            <?= csrf_field() ?>
            <div class="card-body row g-3">
                <?php if ($booking): ?>
                    <input type="hidden" name="propiedad_id" value="<?= (int) $booking['propiedad_id'] ?>">
                    <input type="hidden" name="ambiente_id" value="<?= (int) $booking['ambiente_id'] ?>">
                    <input type="hidden" name="reserva_id" value="<?= (int) $booking['id'] ?>">
                    <div class="col-12"><div class="alert alert-light border small mb-0"><?= e(t('incidents.linked_booking', ['code' => $booking['codigo'], 'room' => $booking['propiedad_nombre'] . ' · ' . $booking['ambiente_numero']])) ?></div></div>
                    <?php if ($stayGuests): ?>
                    <div class="col-12">
                        <div class="form-label fw-semibold"><?= e(t('incidents.who_involved')) ?></div>
                        <?php foreach ($stayGuests as $g): ?>
                            <div class="form-check"><input class="form-check-input" type="checkbox" name="involucrados[]" value="<?= (int) $g['id'] ?>" id="inv<?= (int) $g['id'] ?>">
                                <label class="form-check-label" for="inv<?= (int) $g['id'] ?>"><?= e($g['nombres'] . ' ' . $g['apellidos']) ?></label></div>
                        <?php endforeach; ?>
                        <div class="form-text"><?= e(t('incidents.who_involved_help')) ?></div>
                    </div>
                    <?php endif; ?>
                <?php else: ?>
                    <input type="hidden" name="reserva_id" value="">
                    <div class="col-md-6" data-reload-param="propiedad"><?= form_select('propiedad_id', t('nav.properties'), $propOptions, (string) $pid) ?></div>
                    <div class="col-md-6"><?= form_select('ambiente_id', t('incidents.room_optional'), $roomOptions, $roomId ? (string) $roomId : '') ?><div class="form-text"><?= e(t('incidents.room_help')) ?></div></div>
                <?php endif; ?>
                <div class="col-md-6"><?= form_select('categoria', t('incidents.category'), label_options(Models\Incident::CATEGORIES, 'incident.cat.'), 'otro') ?></div>
                <div class="col-7 col-md-3"><?= form_input('fecha', t('incidents.date'), $now->format('Y-m-d'), 'type="date" required') ?></div>
                <div class="col-5 col-md-3"><?= form_input('hora', t('bookings.time'), $now->format('H:i'), 'type="time" required') ?></div>
                <div class="col-12">
                    <div class="form-check p-3 border border-danger rounded bg-danger-subtle">
                        <input class="form-check-input ms-0 me-2" type="checkbox" name="grave" value="1" id="grave" <?= old('grave') ? 'checked' : '' ?>>
                        <label class="form-check-label fw-semibold" for="grave"><?= e(t('incidents.grave_label')) ?></label>
                        <div class="small mt-1"><?= e(t('incidents.grave_help')) ?></div>
                    </div>
                </div>
                <div class="col-12"><?= form_textarea('descripcion', t('incidents.description'), '', 5) ?><div class="form-text"><?= e(t('incidents.description_help')) ?></div></div>
                <div class="col-12" data-guest-picker data-api-guests="<?= e(url('/api/huespedes')) ?>" data-msg-no-guests="<?= e(t('bookings.no_guests_found')) ?>">
                    <label class="form-label"><?= e(t($stayGuests ? 'incidents.other_person' : 'incidents.person_optional')) ?></label>
                    <input type="hidden" name="persona_id" value="<?= (int) old('persona_id', 0) ?>" data-guest-id>
                    <div class="alert alert-light border py-2 d-none" data-guest-selected><i class="bi bi-person me-1"></i><span data-guest-name></span></div>
                    <input class="form-control" type="search" placeholder="<?= e(t('desk.search_placeholder')) ?>" aria-label="<?= e(t('incidents.person_optional')) ?>" data-guest-search autocomplete="off">
                    <div class="list-group mt-1" data-guest-results></div>
                </div>
                <details class="col-12 more-options">
                    <summary class="fw-semibold text-primary"><?= e(t('incidents.more_details')) ?></summary>
                    <div class="row g-3 mt-1">
                        <div class="col-md-6"><?= form_textarea('danos', t('incidents.damages'), '', 3) ?></div>
                        <div class="col-md-6"><?= form_textarea('medidas', t('incidents.measures'), '', 3) ?></div>
                    </div>
                </details>
            </div>
            <div class="card-footer bg-body d-flex justify-content-between align-items-center">
                <span class="small text-body-secondary"><?= e(t('incidents.after_create')) ?></span>
                <button class="btn btn-danger" type="submit"><?= e(t('incidents.report')) ?></button>
            </div>
        </form>
    </div>
    <div class="col-xl-4">
        <div class="card"><div class="card-body small">
            <div class="fw-semibold mb-1"><?= e(t('incidents.how_title')) ?></div>
            <ul class="mb-0 ps-3 text-body-secondary"><li><?= e(t('incidents.how_1')) ?></li><li><?= e(t('incidents.how_2')) ?></li><li><?= e(t('incidents.how_3')) ?></li></ul>
        </div></div>
    </div>
</div>
