<?php /** @var array $user @var array $sessions @var string $currentTokenHash */ ?>
<h1 class="h4 mb-3"><?= e(t('profile.title')) ?></h1>
<div class="row g-3">
    <div class="col-lg-6">
        <div class="card mb-3">
            <div class="card-body">
                <div class="fw-semibold"><?= e($user['nombre']) ?></div>
                <div class="text-body-secondary small mb-2"><?= e($user['email']) ?></div>
                <?php foreach ($user['roles'] as $role): ?>
                    <span class="badge text-bg-light border"><?= e(role_name($role)) ?></span>
                <?php endforeach; ?>
            </div>
        </div>

        <form class="card mb-3" method="post" action="<?= e(url('/perfil/password')) ?>" novalidate>
            <?= csrf_field() ?>
            <div class="card-header bg-body fw-semibold"><?= e(t('profile.change_password')) ?></div>
            <div class="card-body">
                <?php if ((int) $user['debe_cambiar_password']): ?>
                    <div class="alert alert-warning small"><?= e(t('auth.must_change_password')) ?></div>
                <?php endif; ?>
                <div class="mb-3">
                    <label class="form-label" for="password_actual"><?= e(t('profile.current_password')) ?></label>
                    <input class="form-control <?= error_for('password_actual') ? 'is-invalid' : '' ?>" type="password" id="password_actual" name="password_actual" autocomplete="current-password" required>
                    <div class="invalid-feedback"><?= e(error_for('password_actual')) ?></div>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="password"><?= e(t('profile.new_password')) ?></label>
                    <input class="form-control <?= error_for('password') ? 'is-invalid' : '' ?>" type="password" id="password" name="password" autocomplete="new-password" required>
                    <div class="invalid-feedback"><?= e(error_for('password')) ?></div>
                    <div class="form-text"><?= e(t('val.password', ['n' => Core\Config::get('security.password_min_length')])) ?></div>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="password_confirmacion"><?= e(t('profile.confirm_password')) ?></label>
                    <input class="form-control <?= error_for('password_confirmacion') ? 'is-invalid' : '' ?>" type="password" id="password_confirmacion" name="password_confirmacion" autocomplete="new-password" required>
                    <div class="invalid-feedback"><?= e(error_for('password_confirmacion')) ?></div>
                </div>
                <button class="btn btn-primary" type="submit"><?= e(t('profile.change_password')) ?></button>
            </div>
        </form>
    </div>

    <div class="col-lg-6">
        <?php if (two_factor_on()): ?>
        <div class="card mb-3">
            <div class="card-header bg-body fw-semibold"><?= e(t('profile.2fa_title')) ?></div>
            <div class="card-body d-flex justify-content-between align-items-center">
                <span><?= e((int) $user['totp_activo'] ? t('dashboard.2fa_on') : t('dashboard.2fa_off')) ?></span>
                <a class="btn btn-sm btn-outline-primary" href="<?= e(url('/perfil/2fa')) ?>"><?= e((int) $user['totp_activo'] ? t('common.view') : t('profile.2fa_setup')) ?></a>
            </div>
        </div>
        <?php endif; ?>

        <form class="card mb-3" method="post" action="<?= e(url('/perfil/idioma')) ?>">
            <?= csrf_field() ?>
            <div class="card-header bg-body fw-semibold"><?= e(t('field.language')) ?></div>
            <div class="card-body d-flex gap-2">
                <select class="form-select" name="idioma" aria-label="<?= e(t('field.language')) ?>">
                    <option value=""><?= e(t('common.system_default')) ?></option>
                    <?php foreach (Core\Config::get('locales') as $loc): ?>
                        <option value="<?= e($loc) ?>" <?= ($user['idioma'] ?? '') === $loc ? 'selected' : '' ?>><?= e(t('lang.' . $loc)) ?></option>
                    <?php endforeach; ?>
                </select>
                <button class="btn btn-outline-secondary" type="submit"><?= e(t('common.save')) ?></button>
            </div>
        </form>

        <div class="card">
            <div class="card-header bg-body fw-semibold d-flex justify-content-between align-items-center">
                <span><?= e(t('profile.sessions')) ?></span>
                <?php if (count($sessions) > 1): ?>
                    <form method="post" action="<?= e(url('/perfil/sesiones/cerrar')) ?>">
                        <?= csrf_field() ?>
                        <button class="btn btn-sm btn-outline-danger" type="submit"><?= e(t('profile.close_others')) ?></button>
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
            </ul>
        </div>
    </div>
</div>
