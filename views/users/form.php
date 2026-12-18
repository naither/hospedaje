<?php
/** @var ?array $user @var array $roles @var array $userRoleIds @var array $sessions */
$editing = $user !== null;
$action = $editing ? '/usuarios/' . $user['id'] : '/usuarios';
$isSuper = Core\Auth::isSuperadmin();
$val = static fn (string $k) => old($k, $editing ? ($user[$k] ?? '') : '');
?>
<nav aria-label="breadcrumb"><ol class="breadcrumb small">
    <li class="breadcrumb-item"><a href="<?= e(url('/usuarios')) ?>"><?= e(t('nav.users')) ?></a></li>
    <li class="breadcrumb-item active" aria-current="page"><?= e($editing ? $user['nombre'] : t('users.new')) ?></li>
</ol></nav>
<h1 class="h4 mb-3"><?= e($title) ?></h1>

<div class="row g-3">
    <div class="col-lg-7">
        <form class="card" method="post" action="<?= e(url($action)) ?>" novalidate>
            <?= csrf_field() ?>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label" for="nombre"><?= e(t('field.name')) ?></label>
                    <input class="form-control <?= error_for('nombre') ? 'is-invalid' : '' ?>" id="nombre" name="nombre" value="<?= e($val('nombre')) ?>" maxlength="120" required>
                    <div class="invalid-feedback"><?= e(error_for('nombre')) ?></div>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="email"><?= e(t('field.email')) ?></label>
                    <input class="form-control <?= error_for('email') ? 'is-invalid' : '' ?>" type="email" id="email" name="email" value="<?= e($val('email')) ?>" maxlength="190" required>
                    <div class="invalid-feedback"><?= e(error_for('email')) ?></div>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="idioma"><?= e(t('field.language')) ?></label>
                    <select class="form-select" id="idioma" name="idioma">
                        <option value=""><?= e(t('common.system_default')) ?></option>
                        <?php foreach (Core\Config::get('locales') as $loc): ?>
                            <option value="<?= e($loc) ?>" <?= $val('idioma') === $loc ? 'selected' : '' ?>><?= e(t('lang.' . $loc)) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <?php if (!$editing): ?>
                    <div class="mb-3">
                        <label class="form-label" for="password"><?= e(t('users.initial_password')) ?></label>
                        <input class="form-control <?= error_for('password') ? 'is-invalid' : '' ?>" type="password" id="password" name="password" autocomplete="new-password">
                        <div class="invalid-feedback"><?= e(error_for('password')) ?></div>
                        <div class="form-text"><?= e(t('users.initial_password_help')) ?></div>
                    </div>
                <?php endif; ?>
                <fieldset>
                    <legend class="form-label fs-6"><?= e(t('field.roles')) ?></legend>
                    <?php if (error_for('roles')): ?><div class="text-danger small mb-2"><?= e(error_for('roles')) ?></div><?php endif; ?>
                    <div class="row row-cols-1 row-cols-md-2 g-2">
                        <?php foreach ($roles as $role):
                            $locked = $role['codigo'] === 'superadmin' && !$isSuper; ?>
                            <div class="col">
                                <div class="form-check border rounded p-2 ps-5 h-100">
                                    <input class="form-check-input" type="checkbox" name="roles[]" value="<?= (int) $role['id'] ?>" id="rol<?= (int) $role['id'] ?>"
                                        <?= in_array((int) $role['id'], $userRoleIds, true) ? 'checked' : '' ?> <?= $locked ? 'disabled' : '' ?>>
                                    <label class="form-check-label" for="rol<?= (int) $role['id'] ?>">
                                        <span class="fw-semibold"><?= e(role_name($role)) ?></span>
                                        <?php if (two_factor_on() && (int) $role['requiere_2fa']): ?><i class="bi bi-shield-lock text-body-secondary ms-1" title="<?= e(t('roles.requires_2fa')) ?>"></i><?php endif; ?>
                                        <span class="d-block small text-body-secondary"><?= e($role['descripcion']) ?></span>
                                    </label>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </fieldset>
                <?php if ($properties): ?>
                <fieldset class="mt-3">
                    <legend class="form-label fs-6 mb-1"><?= e(t('users.scope_title')) ?></legend>
                    <div class="form-text mt-0 mb-2"><?= e(Core\Auth::hasGlobalScope() ? t('users.scope_help') : t('users.scope_help_limited')) ?></div>
                    <div class="row row-cols-1 row-cols-md-2 g-1">
                        <?php foreach ($properties as $p): ?>
                            <div class="col"><div class="form-check">
                                <input class="form-check-input" type="checkbox" name="propiedades[]" value="<?= (int) $p['id'] ?>" id="prop<?= (int) $p['id'] ?>" <?= in_array((int) $p['id'], $userPropertyIds, true) ? 'checked' : '' ?>>
                                <label class="form-check-label small" for="prop<?= (int) $p['id'] ?>"><?= e($p['nombre_comercial']) ?> <span class="text-body-secondary font-monospace">(<?= e($p['codigo']) ?>)</span></label>
                            </div></div>
                        <?php endforeach; ?>
                    </div>
                </fieldset>
                <?php endif; ?>
            </div>
            <div class="card-footer bg-body d-flex gap-2 justify-content-end">
                <a class="btn btn-outline-secondary" href="<?= e(url('/usuarios')) ?>"><?= e(t('common.cancel')) ?></a>
                <button class="btn btn-primary" type="submit"><?= e(t('common.save')) ?></button>
            </div>
        </form>
    </div>

    <?php if ($editing): ?>
    <div class="col-lg-5">
        <div class="card mb-3">
            <div class="card-header bg-body fw-semibold"><?= e(t('users.account')) ?></div>
            <ul class="list-group list-group-flush small">
                <li class="list-group-item d-flex justify-content-between"><span class="text-body-secondary"><?= e(t('field.status')) ?></span><span><?= e((int) $user['activo'] ? t('common.active') : t('common.inactive')) ?></span></li>
                <?php if (two_factor_on()): ?>
                <li class="list-group-item d-flex justify-content-between"><span class="text-body-secondary">2FA</span><span><?= e((int) $user['totp_activo'] ? t('common.yes') : t('common.no')) ?></span></li>
                <?php endif; ?>
                <li class="list-group-item d-flex justify-content-between"><span class="text-body-secondary"><?= e(t('users.last_access')) ?></span><span><?= e(fecha($user['ultimo_acceso'])) ?></span></li>
                <li class="list-group-item d-flex justify-content-between"><span class="text-body-secondary"><?= e(t('users.created_at')) ?></span><span><?= e(fecha($user['creado_en'])) ?></span></li>
            </ul>
            <div class="card-body d-grid gap-2">
                <?php if ((int) $user['id'] !== Core\Auth::id()): ?>
                <form method="post" action="<?= e(url('/usuarios/' . $user['id'] . '/estado')) ?>" data-confirm="<?= e(t('common.confirm')) ?>">
                    <?= csrf_field() ?>
                    <button class="btn btn-outline-<?= (int) $user['activo'] ? 'danger' : 'success' ?> w-100" type="submit">
                        <?= e((int) $user['activo'] ? t('users.deactivate') : t('users.activate')) ?>
                    </button>
                </form>
                <?php endif; ?>
                <form method="post" action="<?= e(url('/usuarios/' . $user['id'] . '/password')) ?>" data-confirm="<?= e(t('users.reset_password_confirm')) ?>">
                    <?= csrf_field() ?>
                    <button class="btn btn-outline-secondary w-100" type="submit"><?= e(t('users.reset_password')) ?></button>
                </form>
                <?php if (two_factor_on() && (int) $user['totp_activo']): ?>
                <form method="post" action="<?= e(url('/usuarios/' . $user['id'] . '/2fa')) ?>" data-confirm="<?= e(t('users.reset_2fa_confirm')) ?>">
                    <?= csrf_field() ?>
                    <button class="btn btn-outline-secondary w-100" type="submit"><?= e(t('users.reset_2fa')) ?></button>
                </form>
                <?php endif; ?>
            </div>
        </div>
        <div class="card">
            <div class="card-header bg-body fw-semibold d-flex justify-content-between align-items-center">
                <span><?= e(t('profile.sessions')) ?></span>
                <?php if ($sessions): ?>
                <form method="post" action="<?= e(url('/usuarios/' . $user['id'] . '/sesiones')) ?>" data-confirm="<?= e(t('common.confirm')) ?>">
                    <?= csrf_field() ?>
                    <button class="btn btn-sm btn-outline-danger" type="submit"><?= e(t('users.close_all_sessions')) ?></button>
                </form>
                <?php endif; ?>
            </div>
            <ul class="list-group list-group-flush small">
                <?php foreach ($sessions as $s): ?>
                    <li class="list-group-item">
                        <div><?= e($s['ip']) ?> · <?= e(fecha($s['ultimo_uso'])) ?></div>
                        <div class="text-body-secondary text-truncate"><?= e($s['user_agent']) ?></div>
                    </li>
                <?php endforeach; ?>
                <?php if (!$sessions): ?><li class="list-group-item text-body-secondary"><?= e(t('profile.no_sessions')) ?></li><?php endif; ?>
            </ul>
        </div>
    </div>
    <?php endif; ?>
</div>
