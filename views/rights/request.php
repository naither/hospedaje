<?php /** @var array $request */
$id = (int) $request['id'];
$closed = in_array($request['estado'], ['atendida', 'rechazada'], true); ?>
<nav aria-label="breadcrumb"><ol class="breadcrumb small">
    <li class="breadcrumb-item"><a href="<?= e(url('/derechos')) ?>"><?= e(t('rights.title')) ?></a></li>
    <li class="breadcrumb-item active" aria-current="page"><?= e(t('rights.request')) ?> #<?= $id ?></li>
</ol></nav>
<div class="d-flex flex-wrap align-items-center gap-2 mb-3">
    <h1 class="h4 mb-0"><?= e(t('rights.kind.' . $request['tipo'])) ?> #<?= $id ?> · <?= e($request['persona_nombre']) ?></h1>
    <span class="badge text-bg-<?= $closed ? 'secondary' : 'warning' ?>"><?= e(t('rights.state.' . $request['estado'])) ?></span>
</div>
<div class="row g-3">
    <div class="col-xl-7">
        <div class="card mb-3"><div class="card-body small">
            <div class="row g-2 mb-2">
                <div class="col-md-4"><div class="text-body-secondary"><?= e(t('rights.received')) ?></div><?= e(fecha($request['fecha'])) ?> · <?= e($request['recibido_nombre'] ?? '') ?></div>
                <div class="col-md-4"><div class="text-body-secondary"><?= e(t('rights.channel')) ?></div><?= e(t('rights.channel.' . $request['canal'])) ?></div>
                <div class="col-md-4"><div class="text-body-secondary"><?= e(t('rights.deadline')) ?></div><span class="<?= !$closed && $request['plazo'] < hoy() ? 'text-danger fw-semibold' : '' ?>"><?= e(fecha_dia($request['plazo'])) ?></span></div>
            </div>
            <div class="text-body-secondary"><?= e(t('rights.detail')) ?></div>
            <div class="notice-text"><?= nl2br(e($request['detalle'])) ?></div>
            <?php if ($request['respuesta']): ?><hr><div class="text-body-secondary"><?= e(t('rights.answer')) ?></div><div class="notice-text"><?= nl2br(e($request['respuesta'])) ?></div>
                <?php if ($request['fecha_respuesta']): ?><div class="text-body-secondary"><?= e(fecha($request['fecha_respuesta'])) ?> · <?= e($request['resuelto_nombre'] ?? '') ?></div><?php endif; ?><?php endif; ?>
        </div></div>
    </div>
    <div class="col-xl-5">
        <div class="card mb-3"><div class="card-body small">
            <div class="fw-semibold mb-1"><?= e(t('rights.tools')) ?></div>
            <ul class="mb-0 ps-3">
                <li><a href="<?= e(url('/huespedes/' . $request['persona_id'])) ?>"><?= e(t('rights.open_file')) ?></a></li>
                <?php if (can('derechos.resolver')): ?><li><a href="<?= e(url('/huespedes/' . $request['persona_id'] . '/informe-datos')) ?>" target="_blank" rel="noopener"><?= e(t('rights.access_report')) ?></a></li><?php endif; ?>
                <?php if (can('huespedes.gestionar')): ?><li><a href="<?= e(url('/huespedes/' . $request['persona_id'] . '/editar')) ?>"><?= e(t('rights.rectify_data')) ?></a></li><?php endif; ?>
            </ul>
            <?php if ($request['tipo'] === 'eliminacion'): ?><p class="text-body-secondary mt-2 mb-0"><?= e(t('rights.erasure_note')) ?></p><?php endif; ?>
        </div></div>
        <?php if (!$closed && can('derechos.resolver')): ?>
            <form class="card card-body" method="post" action="<?= e(url('/solicitudes/' . $id)) ?>">
                <?= csrf_field() ?>
                <label class="form-label small" for="estado"><?= e(t('stays.status')) ?></label>
                <select class="form-select form-select-sm mb-2" id="estado" name="estado">
                    <?php foreach (['en_proceso', 'atendida', 'rechazada'] as $st): ?><option value="<?= e($st) ?>"><?= e(t('rights.state.' . $st)) ?></option><?php endforeach; ?>
                </select>
                <label class="form-label small" for="respuesta"><?= e(t('rights.answer')) ?></label>
                <textarea class="form-control form-control-sm mb-2" id="respuesta" name="respuesta" rows="5" maxlength="4000"><?= e((string) old('respuesta')) ?></textarea>
                <button class="btn btn-primary btn-sm" type="submit"><?= e(t('common.save')) ?></button>
                <div class="form-text"><?= e(t('rights.answer_help')) ?></div>
            </form>
        <?php endif; ?>
    </div>
</div>
