<?php
/** @var array $alert @var array $incident @var array $history */
$aid = (int) $alert['id'];
$me = Core\Auth::id();
$open = in_array($alert['estado'], Models\Alert::OPEN, true);
$levels = label_options(Models\Alert::LEVELS, 'alert.level.');
?>
<nav aria-label="breadcrumb"><ol class="breadcrumb small">
    <li class="breadcrumb-item"><a href="<?= e(url('/seguridad')) ?>"><?= e(t('nav.security')) ?></a></li>
    <li class="breadcrumb-item"><a href="<?= e(url('/alertas?estado=' . $alert['estado'])) ?>"><?= e(t('alerts.title')) ?></a></li>
    <li class="breadcrumb-item active" aria-current="page">#<?= $aid ?></li>
</ol></nav>
<div class="d-flex flex-wrap align-items-center gap-2 mb-3">
    <h1 class="h4 mb-0"><?= e(t('alerts.alert')) ?> · <?= e($alert['persona_nombre']) ?></h1>
    <?= status_badge(Models\Alert::LEVEL_COLORS[$alert['nivel']], t('alert.level.' . $alert['nivel'])) ?>
    <?= status_badge(Models\Alert::STATE_COLORS[$alert['estado']], t('alert.state.' . $alert['estado'])) ?>
</div>
<div class="alert alert-light border small"><i class="bi bi-shield-lock me-1"></i><?= e(t('alerts.confidential')) ?></div>

<div class="row g-3">
    <div class="col-xl-8">
        <div class="card mb-3">
            <div class="card-body">
                <h2 class="h6"><?= e(t('alerts.summary')) ?></h2>
                <p class="notice-text"><?= nl2br(e($alert['resumen'])) ?></p>
                <div class="row g-3 small">
                    <div class="col-md-6"><div class="text-body-secondary"><?= e(t('alerts.person')) ?></div><a href="<?= e(url('/huespedes/' . $alert['persona_id'])) ?>"><?= e($alert['persona_nombre']) ?></a> · <?= e(Models\DocumentType::label($alert) . ' ' . Models\Guest::masked($alert['numero_documento_fin']) . ' (' . $alert['pais_emisor'] . ')') ?></div>
                    <div class="col-md-6"><div class="text-body-secondary"><?= e(t('alerts.source')) ?></div><a class="font-monospace" href="<?= e(url('/incidentes/' . $alert['incidente_id'])) ?>"><?= e($alert['incidente_codigo']) ?></a> · <?= e(fecha($alert['fecha_hecho'])) ?></div>
                    <div class="col-md-6"><div class="text-body-secondary"><?= e(t('alerts.scope')) ?></div><?= e($alert['alcance_nombre'] ?? t('rates.all_properties')) ?></div>
                    <div class="col-md-6"><div class="text-body-secondary"><?= e(t('alerts.signatures')) ?></div><?= e(t('alerts.proposed_by', ['name' => $alert['creada_nombre'] ?? '—'])) ?><?= $alert['aprobada_nombre'] ? ' · ' . e(t('alerts.approved_by', ['name' => $alert['aprobada_nombre'], 'date' => fecha((string) $alert['aprobada_en'])])) : '' ?></div>
                    <?php if ($alert['fecha_revision']): ?><div class="col-md-6"><div class="text-body-secondary"><?= e(t('alerts.next_review')) ?></div><?= e(fecha_dia($alert['fecha_revision'])) ?></div><?php endif; ?>
                    <?php if ($alert['vence_en']): ?><div class="col-md-6"><div class="text-body-secondary"><?= e(t('alerts.expires')) ?></div><?= e(fecha_dia($alert['vence_en'])) ?></div><?php endif; ?>
                </div>
            </div>
        </div>
        <div class="card mb-3">
            <div class="card-header bg-body fw-semibold"><?= e(t('alerts.history')) ?></div>
            <ul class="list-group list-group-flush small">
                <?php foreach ($history as $h): ?>
                    <li class="list-group-item">
                        <div class="d-flex justify-content-between"><span class="fw-semibold"><?= e(t('alhist.' . $h['accion'])) ?></span><span class="text-body-secondary"><?= e(fecha($h['fecha'])) ?> · <?= e($h['usuario'] ?? t('bookings.system')) ?></span></div>
                        <?php if ($h['accion'] === 'rectificada'): ?>
                            <div class="text-body-secondary text-decoration-line-through"><?= e((string) $h['valor_anterior']) ?></div><div><?= e((string) $h['valor_nuevo']) ?></div>
                        <?php endif; ?>
                        <?php if ($h['motivo']): ?><div class="fst-italic"><?= e(t('bookings.reason_label')) ?>: <?= e($h['motivo']) ?></div><?php endif; ?>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>

    <div class="col-xl-4">
        <?php if ($alert['estado'] === 'propuesta' && can('alertas.aprobar')): ?>
            <div class="card mb-3 border-warning">
                <div class="card-header bg-body fw-semibold"><?= e(t('alerts.decide')) ?></div>
                <div class="card-body">
                    <?php if ((int) $alert['creada_por'] === $me): ?>
                        <p class="small text-danger mb-0"><?= e(t('alerts.err_self_approve')) ?></p>
                    <?php else: ?>
                        <p class="small text-body-secondary"><?= e(t('alerts.approve_help')) ?></p>
                        <form method="post" action="<?= e(url('/alertas/' . $aid . '/aprobar')) ?>" class="mb-2" data-confirm="<?= e(t('alerts.approve_confirm')) ?>">
                            <?= csrf_field() ?><button class="btn btn-danger w-100" type="submit"><?= e(t('alerts.approve')) ?></button>
                        </form>
                        <form method="post" action="<?= e(url('/alertas/' . $aid . '/rechazar')) ?>">
                            <?= csrf_field() ?>
                            <input class="form-control form-control-sm mb-1" name="motivo" maxlength="500" required placeholder="<?= e(t('alerts.reject_reason')) ?>" aria-label="<?= e(t('alerts.reject_reason')) ?>">
                            <button class="btn btn-outline-secondary btn-sm w-100" type="submit"><?= e(t('alerts.reject')) ?></button>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>

        <?php if ($alert['estado'] === 'vigente' && can('alertas.aprobar')): ?>
            <form class="card card-body mb-3" method="post" action="<?= e(url('/alertas/' . $aid . '/revisar')) ?>">
                <?= csrf_field() ?>
                <div class="fw-semibold mb-1"><?= e(t('alerts.periodic_review')) ?></div>
                <p class="small text-body-secondary"><?= e(t('alerts.periodic_help')) ?></p>
                <input class="form-control form-control-sm mb-2" name="nota" maxlength="500" placeholder="<?= e(t('alerts.review_note')) ?>" aria-label="<?= e(t('alerts.review_note')) ?>">
                <button class="btn btn-outline-primary btn-sm" type="submit"><?= e(t('alerts.confirm_review')) ?></button>
            </form>
        <?php endif; ?>

        <?php if ($open && can('alertas.proponer')): ?>
            <form class="card card-body mb-3" method="post" action="<?= e(url('/alertas/' . $aid . '/rectificar')) ?>">
                <?= csrf_field() ?>
                <div class="fw-semibold mb-1"><?= e(t('alerts.rectify')) ?></div>
                <select class="form-select form-select-sm mb-2" name="nivel" aria-label="<?= e(t('alerts.level')) ?>"><?php foreach ($levels as $k => $l): ?><option value="<?= e($k) ?>" <?= $k === $alert['nivel'] ? 'selected' : '' ?>><?= e($l) ?></option><?php endforeach; ?></select>
                <textarea class="form-control form-control-sm mb-2" name="resumen" rows="3" maxlength="500" aria-label="<?= e(t('alerts.summary')) ?>"><?= e($alert['resumen']) ?></textarea>
                <input class="form-control form-control-sm mb-2" name="motivo" maxlength="500" required placeholder="<?= e(t('bookings.reason_label')) ?>" aria-label="<?= e(t('bookings.reason_label')) ?>">
                <button class="btn btn-outline-secondary btn-sm" type="submit"><?= e(t('alerts.rectify_button')) ?></button>
                <div class="form-text"><?= e(t('alerts.rectify_help')) ?></div>
            </form>
        <?php endif; ?>

        <?php if ($open && (can('alertas.proponer') || can('alertas.aprobar'))): ?>
            <form class="card card-body mb-3" method="post" action="<?= e(url('/alertas/' . $aid . '/retirar')) ?>" data-confirm="<?= e(t('alerts.retire_confirm')) ?>">
                <?= csrf_field() ?>
                <div class="fw-semibold mb-1"><?= e(t('alerts.retire')) ?></div>
                <input class="form-control form-control-sm mb-2" name="motivo" maxlength="500" required placeholder="<?= e(t('bookings.reason_label')) ?>" aria-label="<?= e(t('bookings.reason_label')) ?>">
                <button class="btn btn-outline-danger btn-sm" type="submit"><?= e(t('alerts.retire_button')) ?></button>
            </form>
        <?php endif; ?>
    </div>
</div>
