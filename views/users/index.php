<?php /** @var array $users @var array $roles @var string $search */ ?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h1 class="h4 mb-0"><?= e(t('nav.users')) ?></h1>
    <?php if (can('usuarios.gestionar')): ?>
        <a class="btn btn-primary" href="<?= e(url('/usuarios/nuevo')) ?>"><i class="bi bi-plus-lg me-1"></i><?= e(t('users.new')) ?></a>
    <?php endif; ?>
</div>
<form class="mb-3" method="get" action="<?= e(url('/usuarios')) ?>" role="search">
    <div class="input-group search-box">
        <span class="input-group-text"><i class="bi bi-search"></i></span>
        <input class="form-control" type="search" name="q" value="<?= e($search) ?>" placeholder="<?= e(t('users.search')) ?>" aria-label="<?= e(t('users.search')) ?>">
    </div>
</form>
<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
            <tr>
                <th><?= e(t('field.name')) ?></th>
                <th><?= e(t('field.roles')) ?></th>
                <th><?= e(t('field.status')) ?></th>
                <?php if (two_factor_on()): ?><th>2FA</th><?php endif; ?>
                <th><?= e(t('users.last_access')) ?></th>
                <th></th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($users as $u): ?>
                <tr>
                    <td>
                        <div class="fw-semibold"><?= e($u['nombre']) ?></div>
                        <div class="small text-body-secondary"><?= e($u['email']) ?></div>
                    </td>
                    <td>
                        <?php foreach (array_filter(explode(',', (string) $u['roles'])) as $code): ?>
                            <span class="badge text-bg-light border"><?= e(isset($roles[$code]) ? role_name($roles[$code]) : $code) ?></span>
                        <?php endforeach; ?>
                    </td>
                    <td>
                        <?php if ((int) $u['activo']): ?>
                            <span class="badge text-bg-success-subtle text-success-emphasis"><?= e(t('common.active')) ?></span>
                        <?php else: ?>
                            <span class="badge text-bg-secondary"><?= e(t('common.inactive')) ?></span>
                        <?php endif; ?>
                    </td>
                    <?php if (two_factor_on()): ?><td><?= (int) $u['totp_activo'] ? '<i class="bi bi-shield-check text-success" title="' . e(t('common.yes')) . '"></i>' : '<i class="bi bi-dash text-body-tertiary"></i>' ?></td><?php endif; ?>
                    <td class="small text-body-secondary"><?= e(fecha($u['ultimo_acceso'])) ?></td>
                    <td class="text-end">
                        <?php if (can('usuarios.gestionar')): ?>
                            <a class="btn btn-sm btn-outline-secondary" href="<?= e(url('/usuarios/' . $u['id'])) ?>"><?= e(t('common.edit')) ?></a>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$users): ?>
                <tr><td colspan="6" class="text-center text-body-secondary py-4"><?= e(t('common.no_results')) ?></td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
