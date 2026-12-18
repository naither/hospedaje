<?php /** @var ?array $guest @var array $alerts */
$types = ['impugnacion' => t('rights.kind.impugnacion')] + label_options(Models\RightsRequest::TYPES, 'rights.kind.'); ?>
<nav aria-label="breadcrumb"><ol class="breadcrumb small">
    <li class="breadcrumb-item"><a href="<?= e(url('/derechos')) ?>"><?= e(t('rights.title')) ?></a></li>
    <li class="breadcrumb-item active" aria-current="page"><?= e(t('rights.new')) ?></li>
</ol></nav>
<h1 class="h4 mb-3"><?= e(t('rights.new')) ?></h1>
<div class="row g-3">
    <div class="col-xl-8">
        <form class="card" method="post" action="<?= e(url('/derechos')) ?>" novalidate>
            <?= csrf_field() ?>
            <div class="card-body row g-3">
                <div class="col-12">
                    <label class="form-label"><?= e(t('rights.person')) ?></label>
                    <?php if ($guest): ?>
                        <input type="hidden" name="persona_id" value="<?= (int) $guest['id'] ?>">
                        <div class="form-control-plaintext fw-semibold"><?= e($guest['apellidos'] . ', ' . $guest['nombres']) ?></div>
                    <?php else: ?>
                        <div data-guest-picker data-api-guests="<?= e(url('/api/huespedes')) ?>" data-msg-no-guests="<?= e(t('bookings.no_guests_found')) ?>">
                            <input type="hidden" name="persona_id" value="" data-guest-id>
                            <input class="form-control" type="search" placeholder="<?= e(t('guests.search')) ?>" aria-label="<?= e(t('rights.person')) ?>" data-guest-search autocomplete="off">
                            <div class="list-group mt-1" data-guest-results></div>
                            <div class="small mt-1 d-none" data-guest-selected><i class="bi bi-person-check me-1"></i><span data-guest-name></span></div>
                        </div>
                        <div class="form-text"><?= e(t('rights.person_help')) ?></div>
                    <?php endif; ?>
                </div>
                <div class="col-md-6"><?= form_select('tipo', t('rights.type'), $types, (string) old('tipo', 'acceso')) ?></div>
                <div class="col-md-6"><?= form_select('canal', t('rights.channel'), label_options(Models\RightsRequest::CHANNELS, 'rights.channel.'), 'presencial') ?></div>
                <?php if ($alerts): ?>
                    <div class="col-12"><?= form_select('alerta_id', t('rights.alert_appealed'), ['' => t('rights.alert_unknown')] + array_combine(array_column($alerts, 'id'), array_map(static fn ($a) => '#' . $a['id'] . ' · ' . t('alert.level.' . $a['nivel']) . ' · ' . mb_strimwidth($a['resumen'], 0, 70, '…'), $alerts)), '') ?></div>
                <?php endif; ?>
                <div class="col-12"><?= form_textarea('detalle', t('rights.detail'), '', 5) ?><div class="form-text"><?= e(t('rights.detail_help')) ?></div></div>
            </div>
            <div class="card-footer bg-body d-flex justify-content-between align-items-center">
                <span class="small text-body-secondary"><?= e(t('rights.deadline_info', ['n' => Models\Setting::get('plazo_respuesta_dias', '15')])) ?></span>
                <button class="btn btn-primary" type="submit"><?= e(t('rights.register')) ?></button>
            </div>
        </form>
    </div>
    <div class="col-xl-4"><div class="card"><div class="card-body small">
        <div class="fw-semibold mb-1"><?= e(t('rights.kinds_title')) ?></div>
        <ul class="mb-0 ps-3 text-body-secondary">
            <?php foreach ($types as $k => $l): ?><li><strong><?= e($l) ?>:</strong> <?= e(t('rights.kind_help.' . $k)) ?></li><?php endforeach; ?>
        </ul>
    </div></div></div>
</div>
