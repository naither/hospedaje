<div class="card shadow-sm">
    <div class="card-body p-4 text-center">
        <div class="display-6 fw-semibold text-body-secondary"><?= e($code) ?></div>
        <h1 class="h5 mt-2"><?= e($title) ?></h1>
        <p class="text-body-secondary mb-4"><?= e($message) ?></p>
        <a class="btn btn-primary" href="<?= e(url('/')) ?>"><?= e(t('error.back_home')) ?></a>
    </div>
</div>
