<div class="card shadow-sm">
    <div class="card-body p-4">
        <h1 class="h5 mb-2"><?= e(t('auth.2fa_title')) ?></h1>
        <p class="text-body-secondary small"><?= e(t('auth.2fa_prompt')) ?></p>
        <form method="post" action="<?= e(url('/login/2fa')) ?>">
            <?= csrf_field() ?>
            <input class="form-control form-control-lg text-center mb-3 code-input" name="codigo" inputmode="numeric" pattern="[0-9 ]*" maxlength="7" autocomplete="one-time-code" required autofocus aria-label="<?= e(t('field.code')) ?>">
            <button class="btn btn-primary w-100" type="submit"><?= e(t('auth.verify')) ?></button>
        </form>
        <div class="text-center mt-3"><a class="small" href="<?= e(url('/login')) ?>"><?= e(t('auth.back_to_login')) ?></a></div>
    </div>
</div>
