<?php /** @var array $property */ ?>
<nav aria-label="breadcrumb"><ol class="breadcrumb small">
    <li class="breadcrumb-item"><a href="<?= e(url('/propiedades')) ?>"><?= e(t('nav.properties')) ?></a></li>
    <li class="breadcrumb-item"><a href="<?= e(url('/propiedades/' . $property['id'])) ?>"><?= e($property['nombre_comercial']) ?></a></li>
    <li class="breadcrumb-item active" aria-current="page"><?= e(t('rooms.new')) ?></li>
</ol></nav>
<h1 class="h4 mb-3"><?= e(t('rooms.new')) ?> <span class="text-body-secondary fs-6">· <?= e($property['nombre_comercial']) ?></span></h1>

<form class="card" method="post" action="<?= e(url('/ambientes')) ?>" novalidate>
    <?= csrf_field() ?>
    <input type="hidden" name="propiedad_id" value="<?= (int) $property['id'] ?>">
    <div class="card-body">
        <?php $room = null; require BASE_PATH . '/views/rooms/fields.php'; ?>
        <div class="form-text mt-3"><?= e(t('rooms.sector_hint')) ?></div>
    </div>
    <div class="card-footer bg-body d-flex gap-2 justify-content-end">
        <a class="btn btn-outline-secondary" href="<?= e(url('/propiedades/' . $property['id'])) ?>"><?= e(t('common.cancel')) ?></a>
        <button class="btn btn-primary" type="submit"><?= e(t('common.save')) ?></button>
    </div>
</form>
