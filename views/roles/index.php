<?php /** @var array $roles */ ?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h1 class="h4 mb-0"><?= e(t('nav.roles')) ?></h1>
    <a class="btn btn-primary" href="<?= e(url('/roles/nuevo')) ?>"><i class="bi bi-plus-lg me-1"></i><?= e(t('roles.new')) ?></a>
</div>
<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
            <tr>
                <th><?= e(t('field.role')) ?></th>
                <th class="text-center"><?= e(t('roles.permissions')) ?></th>
                <th class="text-center"><?= e(t('nav.users')) ?></th>
                <?php if (two_factor_on()): ?><th class="text-center">2FA</th><?php endif; ?>
                <th></th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($roles as $r): ?>
                <tr>
                    <td>
                        <div class="fw-semibold"><?= e(role_name($r)) ?></div>
                        <div class="small text-body-secondary"><?= e($r['descripcion']) ?></div>
                    </td>
                    <td class="text-center"><?= $r['codigo'] === 'superadmin' ? e(t('roles.all')) : (int) $r['permisos'] ?></td>
                    <td class="text-center"><?= (int) $r['usuarios'] ?></td>
                    <?php if (two_factor_on()): ?><td class="text-center"><?= (int) $r['requiere_2fa'] ? '<i class="bi bi-shield-lock text-success"></i>' : '<i class="bi bi-dash text-body-tertiary"></i>' ?></td><?php endif; ?>
                    <td class="text-end"><a class="btn btn-sm btn-outline-secondary" href="<?= e(url('/roles/' . $r['id'])) ?>"><?= e($r['codigo'] === 'superadmin' ? t('common.view') : t('common.edit')) ?></a></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
