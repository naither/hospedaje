<?php /** @var string $content @var string $title */ ?>
<!doctype html>
<html lang="<?= e(Core\I18n::locale()) ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e(($title ?? '') . ' · ' . app_name()) ?></title>
    <link rel="icon" type="image/svg+xml" href="<?= e(asset('img/favicon.svg')) ?>">
    <link rel="stylesheet" href="<?= e(asset('vendor/bootstrap/css/bootstrap.min.css')) ?>">
    <link rel="stylesheet" href="<?= e(asset('vendor/bootstrap-icons/bootstrap-icons.min.css')) ?>">
    <link rel="stylesheet" href="<?= e(asset('css/app.css')) ?>">
</head>
<body class="auth-body">
<div class="auth-wrap">
    <div class="auth-card">
        <div class="text-center mb-4">
            <i class="bi bi-buildings auth-logo text-primary"></i>
            <div class="fw-semibold fs-5 mt-1"><?= e(app_name()) ?></div>
        </div>
        <?php require BASE_PATH . '/views/partials/flash.php'; ?>
        <?= $content ?>
    </div>
</div>
<script src="<?= e(asset('vendor/bootstrap/js/bootstrap.bundle.min.js')) ?>"></script>
<script src="<?= e(asset('js/app.js')) ?>"></script>
</body>
</html>
