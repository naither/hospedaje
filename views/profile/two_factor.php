<?php /** @var array $user @var ?string $secret @var ?string $uri @var string $serverTime @var string $zone */ ?>
<h1 class="h4 mb-3"><?= e(t('profile.2fa_title')) ?></h1>
<div class="row">
    <div class="col-xl-9">
    <?php if ($secret === null): ?>
        <div class="card">
            <div class="card-body">
                <p class="mb-3"><i class="bi bi-shield-check text-success me-1"></i><?= e(t('dashboard.2fa_on')) ?></p>
                <?php if ($user['requiere_2fa']): ?>
                    <p class="small text-body-secondary mb-0"><?= e(t('profile.2fa_required_by_role')) ?></p>
                <?php else: ?>
                    <form method="post" action="<?= e(url('/perfil/2fa/desactivar')) ?>" class="row g-2 align-items-end" data-confirm="<?= e(t('common.confirm')) ?>">
                        <?= csrf_field() ?>
                        <div class="col-sm-8">
                            <label class="form-label small" for="password_actual"><?= e(t('profile.current_password')) ?></label>
                            <input class="form-control" type="password" id="password_actual" name="password_actual" autocomplete="current-password" required>
                        </div>
                        <div class="col-sm-4 d-grid"><button class="btn btn-outline-danger" type="submit"><?= e(t('profile.2fa_disable')) ?></button></div>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    <?php else: ?>
        <div class="card">
            <div class="card-body">
                <div class="row g-4">
                    <div class="col-md-auto text-center">
                        <div class="qr-box border rounded p-2 bg-white d-inline-block" data-qr="<?= e($uri) ?>" role="img" aria-label="<?= e(t('profile.2fa_qr_alt')) ?>"></div>
                        <div class="small text-body-secondary mt-1"><?= e(t('profile.2fa_scan')) ?></div>
                    </div>
                    <div class="col-md">
                        <ol class="mb-0 ps-3">
                            <li class="mb-2"><?= e(t('profile.2fa_step1')) ?></li>
                            <li class="mb-2"><?= e(t('profile.2fa_step2_qr')) ?></li>
                            <li class="mb-2"><?= e(t('profile.2fa_step3')) ?></li>
                        </ol>
                        <details class="small mt-2">
                            <summary class="text-body-secondary"><?= e(t('profile.2fa_manual')) ?></summary>
                            <div class="d-flex align-items-center gap-2 mt-2">
                                <span class="totp-secret border rounded px-2 py-1 bg-body-tertiary"><?= e(trim(chunk_split($secret, 4, ' '))) ?></span>
                                <button class="btn btn-sm btn-outline-secondary" type="button" data-copy="<?= e($secret) ?>" data-copied="<?= e(t('common.copied')) ?>" aria-label="<?= e(t('common.copied')) ?>"><i class="bi bi-clipboard"></i></button>
                            </div>
                            <div class="text-body-secondary mt-1"><?= e(t('profile.2fa_type_note')) ?></div>
                            <a class="d-inline-block mt-1" href="<?= e($uri) ?>"><?= e(t('profile.2fa_open_app')) ?></a>
                        </details>
                    </div>
                </div>

                <form method="post" action="<?= e(url('/perfil/2fa')) ?>" class="row g-2 mt-3">
                    <?= csrf_field() ?>
                    <div class="col-sm-6">
                        <input class="form-control form-control-lg text-center code-input" name="codigo" inputmode="numeric" maxlength="7" autocomplete="one-time-code" required autofocus aria-label="<?= e(t('field.code')) ?>" placeholder="000000">
                    </div>
                    <div class="col-sm-6 d-grid"><button class="btn btn-primary" type="submit"><?= e(t('profile.2fa_enable')) ?></button></div>
                </form>

                <hr>
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 small">
                    <span class="text-body-secondary">
                        <i class="bi bi-clock me-1"></i><?= e(t('profile.2fa_server_time')) ?>
                        <strong class="font-monospace" data-clock="<?= e($serverTime) ?>"><?= e($serverTime) ?></strong> (<?= e($zone) ?>).
                        <?= e(t('profile.2fa_compare_clock')) ?>
                    </span>
                    <form method="post" action="<?= e(url('/perfil/2fa/nueva')) ?>">
                        <?= csrf_field() ?>
                        <button class="btn btn-sm btn-outline-secondary" type="submit"><i class="bi bi-arrow-repeat me-1"></i><?= e(t('profile.2fa_new_key')) ?></button>
                    </form>
                </div>
            </div>
        </div>
    <?php endif; ?>
    </div>
</div>
<?php if ($secret !== null): ?>
<script src="<?= e(asset('vendor/qrcode/qrcode.js')) ?>"></script>
<?php endif; ?>
