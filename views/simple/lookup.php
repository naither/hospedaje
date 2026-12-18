<?php /** @var string $q @var array $results */
$colors = ['ninguno' => 'success', 'incidente' => 'warning', 'aviso' => 'warning', 'alto' => 'danger', 'riesgo' => 'danger'];
$icons = ['ninguno' => 'check-circle', 'incidente' => 'exclamation-circle', 'aviso' => 'exclamation-triangle', 'alto' => 'exclamation-octagon', 'riesgo' => 'exclamation-octagon-fill'];
?>
<h1 class="h3 mb-1"><?= e(t('risk.title')) ?></h1>
<p class="lead"><?= e(t('risk.intro')) ?></p>

<form class="card card-body mb-3" method="get" action="<?= e(url('/consultar')) ?>">
    <label class="form-label fw-semibold" for="q"><?= e(t('risk.field')) ?></label>
    <div class="input-group input-group-lg">
        <input class="form-control" id="q" name="q" value="<?= e($q) ?>" placeholder="<?= e(t('risk.placeholder')) ?>" autocomplete="off" autofocus required minlength="2">
        <button class="btn btn-primary" type="submit"><i class="bi bi-search me-1"></i><?= e(t('risk.search')) ?></button>
    </div>
    <div class="form-text"><?= e(t('risk.field_help')) ?></div>
</form>

<?php if ($q !== ''): ?>
    <?php if (!$results): ?>
        <div class="alert alert-info fs-5">
            <i class="bi bi-person-x me-2"></i><?= e(t('risk.none_found')) ?>
            <?php if (Controllers\FrontDeskController::canWalkIn()): ?><div class="mt-2"><a class="btn btn-success" href="<?= e(url('/alojar')) ?>"><?= e(t('desk.walkin')) ?></a></div><?php endif; ?>
        </div>
    <?php endif; ?>
    <?php foreach ($results as $g): $r = $g['riesgo']; ?>
        <div class="card mb-3 border-<?= e($colors[$r['nivel']]) ?>">
            <div class="card-header bg-<?= e($colors[$r['nivel']]) ?>-subtle d-flex flex-wrap justify-content-between align-items-center gap-2">
                <span class="fs-5 fw-semibold"><?= e($g['apellidos'] . ', ' . $g['nombres']) ?></span>
                <span class="fw-semibold text-<?= e($colors[$r['nivel']]) ?>-emphasis"><i class="bi bi-<?= e($icons[$r['nivel']]) ?> me-1"></i><?= e(t('risk.level.' . $r['nivel'])) ?></span>
            </div>
            <div class="card-body">
                <div class="small text-body-secondary mb-2"><?= e(Models\DocumentType::label($g) . ' ' . Models\Guest::masked($g['numero_documento_fin']) . ' (' . $g['pais_emisor'] . ')') ?> · <?= e(t('risk.registered_on', ['date' => fecha($g['creado_en'])])) ?></div>
                <?php if ($r['graves']): ?>
                    <div class="alert alert-danger py-2 mb-2">
                        <div class="fw-semibold"><?= e(t('risk.risk_guest_banner')) ?></div>
                        <ul class="mb-1"><?php foreach ($r['graves'] as $gi): ?><li><?= e(t('risk.grave_item', ['cat' => t('incident.cat.' . $gi['categoria']), 'date' => fecha($gi['fecha_hecho'])])) ?></li><?php endforeach; ?></ul>
                    </div>
                <?php endif; ?>
                <?php foreach ($r['avisos'] as $a): ?>
                    <div class="alert alert-<?= $a['nivel'] === 'riesgo_alto_validado' ? 'danger' : 'warning' ?> py-2 mb-2">
                        <strong><?= e(t('alert.level.' . $a['nivel'])) ?>:</strong> <?= e($a['resumen']) ?>
                        <?php if ($a['estado'] === 'en_revision'): ?><div class="small"><?= e(t('risk.under_review')) ?></div><?php endif; ?>
                    </div>
                <?php endforeach; ?>
                <?php if ($r['validados']): ?><p class="mb-2"><i class="bi bi-file-earmark-text me-1"></i><?= e(t('risk.validated_incidents', ['n' => $r['validados']])) ?></p><?php endif; ?>
                <?php if ($r['puede_ver_incidentes'] && $r['incidentes']): ?>
                    <ul class="small mb-2">
                        <?php foreach ($r['incidentes'] as $i): ?>
                            <li><a href="<?= e(url('/incidentes/' . $i['id'])) ?>"><?= e($i['codigo']) ?></a> · <?= e(fecha($i['fecha_hecho'])) ?> · <?= e(t('incident.cat.' . $i['categoria'])) ?> · <?= e(t('incident.state.' . $i['estado'])) ?></li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
                <p class="small <?= $r['nivel'] === 'riesgo' ? 'text-danger fw-semibold' : 'text-body-secondary' ?> mb-3"><?= e(t($r['nivel'] === 'ninguno' ? 'risk.note_clean' : ($r['nivel'] === 'riesgo' ? 'risk.note_risk' : 'risk.note_decide'))) ?></p>
                <div class="d-flex flex-wrap gap-2">
                    <a class="btn btn-outline-primary" href="<?= e(url('/huespedes/' . $g['id'])) ?>"><i class="bi bi-person-vcard me-1"></i><?= e(t('risk.see_file')) ?></a>
                    <?php if (Controllers\FrontDeskController::canWalkIn()): ?><a class="btn btn-success" href="<?= e(url('/alojar?huesped=' . $g['id'])) ?>"><i class="bi bi-person-plus me-1"></i><?= e(t('risk.walkin_person')) ?></a><?php endif; ?>
                    <?php if (can('reservas.gestionar')): ?><a class="btn btn-outline-primary" href="<?= e(url('/reservas/nueva?huesped=' . $g['id'])) ?>"><i class="bi bi-calendar-plus me-1"></i><?= e(t('desk.new_booking')) ?></a><?php endif; ?>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
<?php endif; ?>
<p class="small text-body-secondary"><i class="bi bi-shield-lock me-1"></i><?= e(t('risk.privacy')) ?></p>
