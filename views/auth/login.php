<div class="card shadow-sm">
    <div class="card-body p-4">
        <h1 class="h5 mb-3"><?= e(t('auth.login')) ?></h1>
        <form method="post" action="<?= e(url('/login')) ?>" novalidate>
            <?= csrf_field() ?>
            <div class="mb-3">
                <label class="form-label" for="email"><?= e(t('field.email')) ?></label>
                <input class="form-control" type="email" id="email" name="email" value="<?= e(old('email')) ?>" autocomplete="username" required autofocus>
            </div>
            <div class="mb-4">
                <label class="form-label" for="password"><?= e(t('field.password')) ?></label>
                <input class="form-control" type="password" id="password" name="password" autocomplete="current-password" required>
            </div>
            <button class="btn btn-primary w-100" type="submit"><?= e(t('auth.enter')) ?></button>
        </form>
    </div>
</div>
<p class="text-center small text-body-secondary mt-3"><?= e(t('auth.forgot_hint')) ?></p>
