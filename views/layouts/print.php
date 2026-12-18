<?php /** @var string $content @var string $title */ ?>
<!doctype html>
<html lang="<?= e(Core\I18n::locale()) ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title><?= e($title ?? '') ?></title>
    <link rel="icon" type="image/svg+xml" href="<?= e(asset('img/favicon.svg')) ?>">
    <link rel="stylesheet" href="<?= e(asset('vendor/bootstrap/css/bootstrap.min.css')) ?>">
    <link rel="stylesheet" href="<?= e(asset('vendor/bootstrap-icons/bootstrap-icons.min.css')) ?>">
    <link rel="stylesheet" href="<?= e(asset('css/app.css')) ?>">
</head>
<body class="print-body">
<div class="print-toolbar no-print">
    <button class="btn btn-primary btn-sm" type="button" data-print><i class="bi bi-printer me-1"></i><?= e(t('guests.print_now')) ?></button>
    <span class="small text-body-secondary ms-2"><?= e(t('guests.print_hint')) ?></span>
</div>
<main class="print-page"><?= $content ?></main>
<script src="<?= e(asset('js/app.js')) ?>"></script>
</body>
</html>
