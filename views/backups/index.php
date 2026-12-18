<?php /** @var array $backups @var string $dir @var bool $auto @var int $keep @var bool $retentionActive @var array $periods @var array $preview @var array $history */ ?>
<div class="mb-3">
    <h1 class="h4 mb-1"><?= e(t('backups.title')) ?></h1>
    <p class="text-body-secondary small mb-0"><?= e(t('backups.intro')) ?></p>
</div>

<div class="alert alert-warning small"><i class="bi bi-key me-1"></i><?= e(t('backups.key_warning')) ?></div>

<div class="row g-3">
    <div class="col-xl-7">
        <div class="card mb-3">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><?= e(t('backups.list')) ?></span>
                <form method="post" action="<?= e(url('/respaldos')) ?>"><?= csrf_field() ?><button class="btn btn-primary btn-sm" type="submit"><i class="bi bi-cloud-arrow-down me-1"></i><?= e(t('backups.create_now')) ?></button></form>
            </div>
            <div class="table-responsive"><table class="table table-sm align-middle mb-0 small">
                <thead class="table-light"><tr><th><?= e(t('backups.date')) ?></th><th><?= e(t('backups.origin')) ?></th><th class="text-end"><?= e(t('backups.size')) ?></th><th class="text-end"><?= e(t('backups.rows')) ?></th><th><?= e(t('backups.verified_col')) ?></th><th></th></tr></thead>
                <tbody>
                <?php foreach ($backups as $b): ?>
                    <tr class="<?= $b['existe'] ? '' : 'text-body-secondary' ?>">
                        <td><?= e(fecha($b['creado_en'])) ?><div class="font-monospace text-body-secondary"><?= e($b['archivo']) ?></div></td>
                        <td><?= e(t('backups.origin.' . $b['origen'])) ?><?= $b['creado_nombre'] ? '<div class="text-body-secondary">' . e($b['creado_nombre']) . '</div>' : '' ?></td>
                        <td class="text-end text-nowrap"><?= e(number_format($b['tamano'] / 1048576, 2, ',', '.')) ?> MB</td>
                        <td class="text-end"><?= e(number_format((int) $b['filas'], 0, ',', '.')) ?><div class="text-body-secondary"><?= e(t('backups.files', ['n' => $b['archivos']])) ?></div></td>
                        <td><?= $b['verificado_en'] ? e(fecha($b['verificado_en'])) : '—' ?></td>
                        <td class="text-end text-nowrap">
                            <?php if ($b['existe']): ?>
                                <form class="d-inline" method="post" action="<?= e(url('/respaldos/' . $b['id'] . '/verificar')) ?>"><?= csrf_field() ?><button class="btn btn-outline-secondary btn-sm" type="submit" title="<?= e(t('backups.verify')) ?>"><i class="bi bi-check2-circle"></i></button></form>
                                <a class="btn btn-outline-primary btn-sm" href="<?= e(url('/respaldos/' . $b['id'] . '/descargar')) ?>" title="<?= e(t('backups.download')) ?>"><i class="bi bi-download"></i></a>
                            <?php else: ?><span class="badge text-bg-light border"><?= e(t('backups.removed')) ?></span><?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if (!$backups): ?><tr><td colspan="6" class="text-center text-body-secondary py-3"><?= e(t('backups.empty')) ?></td></tr><?php endif; ?>
                </tbody>
            </table></div>
            <div class="card-footer small text-body-secondary"><?= e(t('backups.folder', ['dir' => $dir])) ?> <?= e(t('backups.restore_hint')) ?></div>
        </div>

        <div class="card">
            <div class="card-header"><?= e(t('retention.history')) ?></div>
            <ul class="list-group list-group-flush small">
                <?php foreach ($history as $h): $r = json_decode($h['resultado'], true) ?: []; ?>
                    <li class="list-group-item"><?= e(fecha($h['fecha'])) ?> · <?= e(t('backups.origin.' . $h['origen'])) ?><?= $h['usuario'] ? ' · ' . e($h['usuario']) : '' ?><br>
                        <span class="text-body-secondary"><?= e(t('retention.done', ['docs' => $r['documentos'] ?? 0, 'notes' => $r['observaciones'] ?? 0, 'visits' => $r['visitas'] ?? 0, 'people' => $r['huespedes'] ?? 0])) ?></span></li>
                <?php endforeach; ?>
                <?php if (!$history): ?><li class="list-group-item text-body-secondary"><?= e(t('retention.never')) ?></li><?php endif; ?>
            </ul>
        </div>
    </div>

    <div class="col-xl-5">
        <form class="card mb-3" method="post" action="<?= e(url('/respaldos/configuracion')) ?>">
            <?= csrf_field() ?>
            <div class="card-header"><?= e(t('backups.settings')) ?></div>
            <div class="card-body">
                <div class="form-check form-switch mb-2">
                    <input class="form-check-input" type="checkbox" role="switch" id="respaldo_automatico" name="respaldo_automatico" value="1" <?= $auto ? 'checked' : '' ?>>
                    <label class="form-check-label" for="respaldo_automatico"><?= e(t('backups.auto')) ?></label>
                </div>
                <?= form_input('respaldo_conservar', t('backups.keep'), (string) old('respaldo_conservar', (string) $keep), 'type="number" min="1" max="365" required') ?>

                <h2 class="h6 mt-4"><?= e(t('retention.title')) ?></h2>
                <p class="small text-body-secondary"><?= e(t('retention.intro')) ?></p>
                <table class="table table-sm align-middle small">
                    <thead><tr><th><?= e(t('retention.category')) ?></th><th class="col-qty"><?= e(t('retention.months')) ?></th><th class="text-end"><?= e(t('retention.today')) ?></th></tr></thead>
                    <tbody>
                    <?php foreach (Modules\RetentionService::CATEGORIES as $c): ?>
                        <tr><td><?= e(t('retention.cat.' . $c)) ?><div class="text-body-secondary"><?= e(t('retention.cat.' . $c . '_help')) ?></div></td>
                            <td><input class="form-control form-control-sm" type="number" min="0" max="240" name="retencion_<?= e($c) ?>_meses" value="<?= e((string) old('retencion_' . $c . '_meses', (string) $periods[$c])) ?>" aria-label="<?= e(t('retention.cat.' . $c)) ?>"></td>
                            <td class="text-end"><?= $preview[$c] === null ? '<span class="text-body-secondary">' . e(t('retention.off')) . '</span>' : e((string) $preview[$c]) ?></td></tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
                <p class="small text-body-secondary"><?= e(t('retention.protected')) ?></p>
                <div class="form-check form-switch mb-2">
                    <input class="form-check-input" type="checkbox" role="switch" id="retencion_activa" name="retencion_activa" value="1" <?= $retentionActive ? 'checked' : '' ?>>
                    <label class="form-check-label" for="retencion_activa"><?= e(t('retention.active')) ?></label>
                </div>
                <?php if (!$retentionActive): ?>
                <div class="form-check mb-2">
                    <input class="form-check-input" type="checkbox" id="confirmar_retencion" name="confirmar_retencion" value="1">
                    <label class="form-check-label small" for="confirmar_retencion"><?= e(t('retention.confirm_label')) ?></label>
                </div>
                <?php endif; ?>
            </div>
            <div class="card-footer d-flex justify-content-end"><button class="btn btn-primary" type="submit"><?= e(t('common.save')) ?></button></div>
        </form>
        <?php if ($retentionActive): ?>
        <form class="card card-body" method="post" action="<?= e(url('/respaldos/depurar')) ?>" data-confirm="<?= e(t('retention.run_confirm')) ?>">
            <?= csrf_field() ?>
            <p class="small mb-2"><?= e(t('retention.run_help')) ?></p>
            <button class="btn btn-outline-danger" type="submit"><i class="bi bi-eraser me-1"></i><?= e(t('retention.run_now')) ?></button>
        </form>
        <?php endif; ?>
    </div>
</div>
