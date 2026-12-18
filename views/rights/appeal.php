<?php /** @var array $appeal @var ?array $alert @var array $candidates @var array $alertHistory */
$id = (int) $appeal['id'];
$closed = $appeal['estado'] === 'resuelta';
$canSeeAlert = can('alertas.ver_expediente') || can('derechos.resolver'); ?>
<nav aria-label="breadcrumb"><ol class="breadcrumb small">
    <li class="breadcrumb-item"><a href="<?= e(url('/derechos')) ?>"><?= e(t('rights.title')) ?></a></li>
    <li class="breadcrumb-item active" aria-current="page"><?= e(t('rights.appeal')) ?> #<?= $id ?></li>
</ol></nav>
<div class="d-flex flex-wrap align-items-center gap-2 mb-3">
    <h1 class="h4 mb-0"><?= e(t('rights.appeal')) ?> #<?= $id ?> · <?= e($appeal['persona_nombre']) ?></h1>
    <span class="badge text-bg-<?= $closed ? 'secondary' : 'warning' ?>"><?= e(t('rights.state.' . $appeal['estado'])) ?></span>
</div>
<div class="row g-3">
    <div class="col-xl-7">
        <div class="card mb-3"><div class="card-body small">
            <div class="row g-2 mb-2">
                <div class="col-md-4"><div class="text-body-secondary"><?= e(t('rights.received')) ?></div><?= e(fecha($appeal['fecha'])) ?> · <?= e($appeal['recibido_nombre'] ?? '') ?></div>
                <div class="col-md-4"><div class="text-body-secondary"><?= e(t('rights.channel')) ?></div><?= e(t('rights.channel.' . $appeal['canal'])) ?></div>
                <div class="col-md-4"><div class="text-body-secondary"><?= e(t('rights.deadline')) ?></div><span class="<?= !$closed && $appeal['plazo'] < hoy() ? 'text-danger fw-semibold' : '' ?>"><?= e(fecha_dia($appeal['plazo'])) ?></span></div>
            </div>
            <div class="text-body-secondary"><?= e(t('rights.grounds')) ?></div>
            <div class="notice-text"><?= nl2br(e($appeal['fundamentos'])) ?></div>
            <?php if ($closed): ?>
                <hr><div class="fw-semibold"><?= e(t('rights.decision.' . $appeal['decision'])) ?></div>
                <div class="notice-text"><?= nl2br(e((string) $appeal['resolucion'])) ?></div>
                <div class="text-body-secondary"><?= e(fecha((string) $appeal['fecha_resolucion'])) ?> · <?= e($appeal['resuelto_nombre'] ?? '') ?></div>
            <?php endif; ?>
        </div></div>
        <?php if ($alert && $canSeeAlert): ?>
            <div class="card mb-3"><div class="card-body small">
                <div class="d-flex justify-content-between"><a href="<?= e(url('/alertas/' . $alert['id'])) ?>"><?= e(t('alerts.alert')) ?> #<?= (int) $alert['id'] ?></a>
                    <span><?= status_badge(Models\Alert::LEVEL_COLORS[$alert['nivel']], t('alert.level.' . $alert['nivel'])) ?> <?= status_badge(Models\Alert::STATE_COLORS[$alert['estado']], t('alert.state.' . $alert['estado'])) ?></span></div>
                <p class="notice-text mt-2 mb-0"><?= nl2br(e($alert['resumen'])) ?></p>
            </div></div>
        <?php elseif (!$alert): ?>
            <div class="alert alert-warning small"><?= e(t('rights.no_alert_linked')) ?></div>
        <?php endif; ?>
    </div>
    <div class="col-xl-5">
        <?php if (!$closed && !$alert && can('alertas.proponer')): ?>
            <form class="card card-body mb-3" method="post" action="<?= e(url('/impugnaciones/' . $id . '/vincular')) ?>">
                <?= csrf_field() ?>
                <div class="fw-semibold mb-1"><?= e(t('rights.link_alert')) ?></div>
                <?php if ($candidates): ?>
                    <select class="form-select form-select-sm mb-2" name="alerta_id" aria-label="<?= e(t('alerts.alert')) ?>"><?php foreach ($candidates as $c): ?><option value="<?= (int) $c['id'] ?>">#<?= (int) $c['id'] ?> · <?= e(t('alert.level.' . $c['nivel'])) ?> · <?= e(mb_strimwidth($c['resumen'], 0, 60, '…')) ?></option><?php endforeach; ?></select>
                    <button class="btn btn-sm btn-outline-primary" type="submit"><?= e(t('rights.link')) ?></button>
                <?php else: ?><p class="small text-body-secondary mb-0"><?= e(t('rights.no_open_alerts')) ?></p><?php endif; ?>
            </form>
        <?php endif; ?>
        <?php if (!$closed && $alert && can('derechos.resolver')): ?>
            <form class="card card-body mb-3" method="post" action="<?= e(url('/impugnaciones/' . $id . '/resolver')) ?>">
                <?= csrf_field() ?>
                <div class="fw-semibold mb-2"><?= e(t('rights.resolve')) ?></div>
                <?php foreach (Models\RightsRequest::DECISIONS as $d): ?>
                    <div class="form-check"><input class="form-check-input" type="radio" name="decision" value="<?= e($d) ?>" id="dec-<?= e($d) ?>" <?= old('decision', 'confirmada') === $d ? 'checked' : '' ?>><label class="form-check-label small" for="dec-<?= e($d) ?>"><?= e(t('rights.decision.' . $d)) ?></label></div>
                <?php endforeach; ?>
                <div class="small text-body-secondary mt-2"><?= e(t('rights.rectify_fields')) ?></div>
                <select class="form-select form-select-sm my-1" name="nivel" aria-label="<?= e(t('alerts.level')) ?>"><?php foreach (Models\Alert::LEVELS as $lv): ?><option value="<?= e($lv) ?>" <?= $lv === $alert['nivel'] ? 'selected' : '' ?>><?= e(t('alert.level.' . $lv)) ?></option><?php endforeach; ?></select>
                <textarea class="form-control form-control-sm mb-2" name="resumen" rows="3" maxlength="500" aria-label="<?= e(t('alerts.summary')) ?>"><?= e((string) old('resumen', $alert['resumen'])) ?></textarea>
                <label class="form-label small" for="resolucion"><?= e(t('rights.resolution')) ?></label>
                <textarea class="form-control form-control-sm mb-2" id="resolucion" name="resolucion" rows="4" maxlength="4000" required><?= e((string) old('resolucion')) ?></textarea>
                <button class="btn btn-primary btn-sm" type="submit"><?= e(t('rights.resolve_button')) ?></button>
                <div class="form-text"><?= e(t('rights.resolve_help')) ?></div>
            </form>
        <?php endif; ?>
        <?php if ($alertHistory && $canSeeAlert): ?>
            <div class="card"><div class="card-header bg-body fw-semibold"><?= e(t('alerts.history')) ?></div>
                <ul class="list-group list-group-flush small"><?php foreach ($alertHistory as $h): ?><li class="list-group-item"><span class="fw-semibold"><?= e(t('alhist.' . $h['accion'])) ?></span> · <?= e(fecha($h['fecha'])) ?><?= $h['motivo'] ? '<div class="fst-italic">' . e($h['motivo']) . '</div>' : '' ?></li><?php endforeach; ?></ul>
            </div>
        <?php endif; ?>
    </div>
</div>
