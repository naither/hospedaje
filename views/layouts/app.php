<?php
/** @var string $content @var string $title */
$user = auth_user();
?>
<!doctype html>
<html lang="<?= e(Core\I18n::locale()) ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?= e(csrf_token()) ?>">
    <meta name="base-url" content="<?= e(url('/')) ?>">
    <title><?= e(($title ?? '') . ' · ' . app_name()) ?></title>
    <link rel="icon" type="image/svg+xml" href="<?= e(asset('img/favicon.svg')) ?>">
    <link rel="stylesheet" href="<?= e(asset('vendor/bootstrap/css/bootstrap.min.css')) ?>">
    <link rel="stylesheet" href="<?= e(asset('vendor/bootstrap-icons/bootstrap-icons.min.css')) ?>">
    <link rel="stylesheet" href="<?= e(asset('css/app.css')) ?>">
</head>
<body class="app<?= !empty($user['letra_grande']) ? ' text-large' : '' ?>" data-session="on" data-msg-expiring="<?= e(t('auth.session_expiring')) ?>">
<nav class="navbar topbar bg-body border-bottom px-3 flex-nowrap">
    <div class="d-flex align-items-center gap-2">
        <button class="btn btn-outline-secondary btn-sm d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#sidebar" aria-controls="sidebar" aria-label="<?= e(t('nav.menu')) ?>">
            <i class="bi bi-list"></i>
        </button>
        <a class="navbar-brand fw-semibold d-flex align-items-center gap-2" href="<?= e(url('/')) ?>">
            <i class="bi bi-buildings text-primary"></i><span class="d-none d-sm-inline"><?= e(app_name()) ?></span>
        </a>
    </div>
    <div class="d-flex align-items-center gap-2">
    <a class="btn btn-sm btn-outline-primary" href="<?= e(url('/ayuda')) ?>"><i class="bi bi-question-circle me-1"></i><span class="d-none d-sm-inline"><?= e(t('nav.help')) ?></span></a>
    <div class="dropdown">
        <button class="btn btn-sm btn-light dropdown-toggle d-flex align-items-center gap-2" data-bs-toggle="dropdown" aria-expanded="false">
            <i class="bi bi-person-circle"></i><span class="d-none d-sm-inline"><?= e($user['nombre'] ?? '') ?></span>
        </button>
        <ul class="dropdown-menu dropdown-menu-end">
            <li><span class="dropdown-item-text small text-body-secondary"><?= e($user['email'] ?? '') ?></span></li>
            <li><a class="dropdown-item" href="<?= e(url('/perfil')) ?>"><i class="bi bi-person me-2"></i><?= e(t('profile.title')) ?></a></li>
            <li>
                <form method="post" action="<?= e(url('/preferencias/letra')) ?>">
                    <?= csrf_field() ?>
                    <input type="hidden" name="grande" value="<?= !empty($user['letra_grande']) ? '0' : '1' ?>">
                    <input type="hidden" name="volver" value="<?= e(Core\Request::path()) ?>">
                    <button class="dropdown-item" type="submit"><i class="bi bi-type me-2"></i><?= e(t(!empty($user['letra_grande']) ? 'nav.font_normal' : 'nav.font_large')) ?></button>
                </form>
            </li>
            <li><hr class="dropdown-divider"></li>
            <li>
                <form method="post" action="<?= e(url('/logout')) ?>">
                    <?= csrf_field() ?>
                    <button class="dropdown-item" type="submit"><i class="bi bi-box-arrow-right me-2"></i><?= e(t('auth.logout')) ?></button>
                </form>
            </li>
        </ul>
    </div>
    </div>
</nav>
<div class="app-shell d-flex">
    <aside class="offcanvas-lg offcanvas-start sidebar border-end" tabindex="-1" id="sidebar" aria-label="<?= e(t('nav.menu')) ?>">
        <div class="offcanvas-header d-lg-none">
            <span class="offcanvas-title fw-semibold"><?= e(app_name()) ?></span>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" data-bs-target="#sidebar" aria-label="<?= e(t('common.close')) ?>"></button>
        </div>
        <div class="offcanvas-body p-2 d-block">
            <?php require BASE_PATH . '/views/partials/sidebar.php'; ?>
        </div>
    </aside>
    <main class="app-main flex-grow-1 p-3 p-lg-4">
        <?php require BASE_PATH . '/views/partials/flash.php'; ?>
        <?= $content ?>
    </main>
</div>
<div class="toast-container position-fixed bottom-0 end-0 p-3" id="toasts"></div>
<script src="<?= e(asset('vendor/bootstrap/js/bootstrap.bundle.min.js')) ?>"></script>
<?php foreach ($scripts ?? [] as $extraScript): ?><script src="<?= e(asset($extraScript)) ?>"></script>
<?php endforeach; ?>
<script src="<?= e(asset('js/app.js')) ?>"></script>
</body>
</html>
