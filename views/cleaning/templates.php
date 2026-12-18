<?php /** @var array $templates @var array $items */
$types = ['' => t('cleaning.any_type')] + label_options(Models\Room::TYPES, 'room.type.'); ?>
<nav aria-label="breadcrumb"><ol class="breadcrumb small">
    <li class="breadcrumb-item"><a href="<?= e(url('/limpieza')) ?>"><?= e(t('nav.cleaning')) ?></a></li>
    <li class="breadcrumb-item active" aria-current="page"><?= e(t('cleaning.checklists')) ?></li>
</ol></nav>
<h1 class="h4 mb-1"><?= e(t('cleaning.checklists')) ?></h1>
<p class="text-body-secondary small mb-3"><?= e(t('cleaning.checklists_intro')) ?></p>
<div class="row g-3">
    <div class="col-xl-8">
        <?php foreach ($templates as $tpl): $tid = (int) $tpl['id']; ?>
            <div class="card mb-3 <?= (int) $tpl['activo'] ? '' : 'opacity-75' ?>" id="t<?= $tid ?>">
                <div class="card-header bg-body d-flex justify-content-between align-items-center">
                    <span class="fw-semibold"><?= e($tpl['nombre']) ?> <span class="small fw-normal text-body-secondary">· <?= e($types[$tpl['tipo_ambiente'] ?? ''] ?? '') ?></span></span>
                    <form method="post" action="<?= e(url('/limpieza/listas/' . $tid . '/estado')) ?>"><?= csrf_field() ?><button class="btn btn-sm btn-link p-0" type="submit"><?= e(t((int) $tpl['activo'] ? 'rates.deactivate' : 'rates.activate')) ?></button></form>
                </div>
                <ul class="list-group list-group-flush small">
                    <?php foreach ($items[$tid] ?? [] as $it): ?>
                        <li class="list-group-item d-flex justify-content-between align-items-center <?= (int) $it['activo'] ? '' : 'text-body-tertiary text-decoration-line-through' ?>">
                            <span><?= e($it['texto']) ?><?= (int) $it['obligatorio'] ? '' : ' <span class="text-body-secondary">(' . e(t('cleaning.optional')) . ')</span>' ?></span>
                            <form method="post" action="<?= e(url('/limpieza/items/' . $it['id'] . '/estado')) ?>"><?= csrf_field() ?><button class="btn btn-sm btn-link p-0" type="submit"><?= e(t((int) $it['activo'] ? 'inventory.retire' : 'inventory.restore')) ?></button></form>
                        </li>
                    <?php endforeach; ?>
                </ul>
                <form class="card-body border-top d-flex flex-wrap gap-2 align-items-center" method="post" action="<?= e(url('/limpieza/listas/' . $tid . '/items')) ?>">
                    <?= csrf_field() ?>
                    <input class="form-control form-control-sm flex-grow-1 w-auto" name="texto" maxlength="150" required placeholder="<?= e(t('cleaning.new_item')) ?>" aria-label="<?= e(t('cleaning.new_item')) ?>">
                    <div class="form-check mb-0"><input class="form-check-input" type="checkbox" name="obligatorio" value="1" id="ob<?= $tid ?>" checked><label class="form-check-label small" for="ob<?= $tid ?>"><?= e(t('cleaning.required')) ?></label></div>
                    <button class="btn btn-sm btn-outline-primary" type="submit"><?= e(t('bookings.add')) ?></button>
                </form>
            </div>
        <?php endforeach; ?>
    </div>
    <div class="col-xl-4">
        <form class="card card-body" method="post" action="<?= e(url('/limpieza/listas')) ?>">
            <?= csrf_field() ?>
            <div class="fw-semibold mb-2"><?= e(t('cleaning.new_checklist')) ?></div>
            <input class="form-control form-control-sm mb-2" name="nombre" maxlength="100" required placeholder="<?= e(t('field.name')) ?>" aria-label="<?= e(t('field.name')) ?>">
            <select class="form-select form-select-sm mb-2" name="tipo_ambiente" aria-label="<?= e(t('rates.room_type')) ?>"><?php foreach ($types as $k => $l): ?><option value="<?= e($k) ?>"><?= e($l) ?></option><?php endforeach; ?></select>
            <button class="btn btn-sm btn-primary" type="submit"><?= e(t('cleaning.create')) ?></button>
            <div class="form-text"><?= e(t('cleaning.type_help')) ?></div>
        </form>
    </div>
</div>
