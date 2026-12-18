<?php /** @var array $properties @var int $propertyId @var string $action */ ?>
<?php if (count($properties) > 1): ?>
<form method="get" action="<?= e(url($action)) ?>" class="d-flex align-items-center gap-2">
    <label class="small text-body-secondary text-nowrap" for="desk-prop"><?= e(t('desk.property')) ?></label>
    <select class="form-select" id="desk-prop" name="propiedad" data-autosubmit>
        <?php foreach ($properties as $p): ?><option value="<?= (int) $p['id'] ?>" <?= (int) $p['id'] === $propertyId ? 'selected' : '' ?>><?= e($p['nombre_comercial']) ?></option><?php endforeach; ?>
    </select>
    <noscript><button class="btn btn-secondary" type="submit"><?= e(t('finance.show')) ?></button></noscript>
</form>
<?php endif; ?>
