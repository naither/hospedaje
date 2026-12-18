<?php
/** @var ?array $role @var array $groups @var array $selected */
$editing = $role !== null;
$locked = $editing && $role['codigo'] === 'superadmin';
$val = static fn (string $k) => old($k, $editing ? ($role[$k] ?? '') : '');
$perm = static fn (array $p) => Core\I18n::has('perm.' . $p['codigo']) ? t('perm.' . $p['codigo']) : $p['descripcion'];
?>
<nav aria-label="breadcrumb"><ol class="breadcrumb small">
    <li class="breadcrumb-item"><a href="<?= e(url('/roles')) ?>"><?= e(t('nav.roles')) ?></a></li>
    <li class="breadcrumb-item active" aria-current="page"><?= e($editing ? role_name($role) : t('roles.new')) ?></li>
</ol></nav>
<h1 class="h4 mb-3"><?= e($title) ?></h1>

<?php if ($locked): ?>
    <div class="alert alert-info"><?= e(t('roles.superadmin_locked')) ?></div>
<?php endif; ?>

<form method="post" action="<?= e(url($editing ? '/roles/' . $role['id'] : '/roles')) ?>" novalidate>
    <?= csrf_field() ?>
    <fieldset <?= $locked ? 'disabled' : '' ?>>
    <div class="card mb-3">
        <div class="card-body row g-3">
            <div class="col-md-4">
                <label class="form-label" for="codigo"><?= e(t('field.code')) ?></label>
                <input class="form-control" id="codigo" name="codigo" value="<?= e($val('codigo')) ?>" <?= $editing ? 'readonly' : 'required' ?> pattern="[a-z][a-z0-9_]{2,39}">
                <?php if (!$editing): ?><div class="form-text"><?= e(t('roles.code_help')) ?></div><?php endif; ?>
            </div>
            <div class="col-md-8">
                <label class="form-label" for="nombre"><?= e(t('field.name')) ?></label>
                <input class="form-control <?= error_for('nombre') ? 'is-invalid' : '' ?>" id="nombre" name="nombre" value="<?= e($val('nombre')) ?>" maxlength="80" required>
                <div class="invalid-feedback"><?= e(error_for('nombre')) ?></div>
            </div>
            <div class="col-12">
                <label class="form-label" for="descripcion"><?= e(t('field.description')) ?></label>
                <input class="form-control" id="descripcion" name="descripcion" value="<?= e($val('descripcion')) ?>" maxlength="255">
            </div>
            <?php if (two_factor_on()): ?>
            <div class="col-12">
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" role="switch" id="requiere_2fa" name="requiere_2fa" value="1" <?= (int) $val('requiere_2fa') ? 'checked' : '' ?>>
                    <label class="form-check-label" for="requiere_2fa"><?= e(t('roles.requires_2fa')) ?></label>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <?php if (!$locked): ?>
    <h2 class="h6 text-body-secondary text-uppercase small mb-2"><?= e(t('roles.permissions')) ?></h2>
    <div class="row row-cols-1 row-cols-md-2 row-cols-xxl-3 g-3 mb-3">
        <?php foreach ($groups as $module => $permissions): ?>
            <div class="col">
                <div class="card h-100">
                    <div class="card-header bg-body fw-semibold small"><?= e(t('module.' . $module)) ?></div>
                    <div class="card-body py-2">
                        <?php foreach ($permissions as $p): ?>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="permisos[]" value="<?= (int) $p['id'] ?>" id="p<?= (int) $p['id'] ?>" <?= in_array((int) $p['id'], $selected, true) ? 'checked' : '' ?>>
                                <label class="form-check-label small" for="p<?= (int) $p['id'] ?>"><?= e($perm($p)) ?> <code class="text-body-tertiary"><?= e($p['codigo']) ?></code></label>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
    <div class="d-flex gap-2 justify-content-end">
        <a class="btn btn-outline-secondary" href="<?= e(url('/roles')) ?>"><?= e(t('common.cancel')) ?></a>
        <button class="btn btn-primary" type="submit"><?= e(t('common.save')) ?></button>
    </div>
    <?php endif; ?>
    </fieldset>
</form>
