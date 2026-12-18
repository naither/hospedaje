<?php
/**
 * Galería con carga de fotos. Requiere: $photos (lista), $uploadUrl, $canManage.
 */
?>
<div class="row g-2 mb-2">
    <?php foreach ($photos as $p): ?>
        <div class="col-6 col-md-4">
            <div class="photo-thumb border rounded overflow-hidden position-relative">
                <a href="<?= e(url('/archivos/' . $p['archivo_id'])) ?>" target="_blank" rel="noopener">
                    <img src="<?= e(url('/archivos/' . $p['archivo_id'])) ?>" alt="<?= e($p['nombre_original']) ?>" loading="lazy">
                </a>
                <?php if ($canManage): ?>
                    <form method="post" action="<?= e(url('/fotos/' . $p['id'] . '/eliminar')) ?>" class="photo-delete" data-confirm="<?= e(t('file.delete_confirm')) ?>">
                        <?= csrf_field() ?>
                        <button class="btn btn-sm btn-light border" type="submit" aria-label="<?= e(t('file.delete')) ?>"><i class="bi bi-trash"></i></button>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    <?php endforeach; ?>
    <?php if (!$photos): ?>
        <div class="col-12 small text-body-secondary"><?= e(t('file.no_photos')) ?></div>
    <?php endif; ?>
</div>
<?php if ($canManage): ?>
    <form method="post" action="<?= e(url($uploadUrl)) ?>" enctype="multipart/form-data" class="d-flex gap-2 align-items-start">
        <?= csrf_field() ?>
        <div class="flex-grow-1">
            <input class="form-control form-control-sm" type="file" name="fotos[]" accept="image/jpeg,image/png,image/webp" multiple required aria-label="<?= e(t('file.upload')) ?>">
            <div class="form-text"><?= e(t('file.formats', ['mb' => Core\FileVault::MAX_BYTES / 1048576])) ?></div>
        </div>
        <button class="btn btn-sm btn-outline-primary" type="submit"><i class="bi bi-upload me-1"></i><?= e(t('file.upload')) ?></button>
    </form>
<?php endif; ?>
