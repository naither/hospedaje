<?php /** @var string $action @var string $from @var string $to @var array $properties @var int $propertyId @var array $currencies @var string $currency @var ?string $method */ ?>
<form class="card card-body mb-3" method="get" action="<?= e(url($action)) ?>">
    <div class="row g-2 align-items-end">
        <div class="col-6 col-md-2"><label class="form-label small" for="desde"><?= e(t('common.from')) ?></label><input class="form-control" type="date" id="desde" name="desde" value="<?= e($from) ?>"></div>
        <div class="col-6 col-md-2"><label class="form-label small" for="hasta"><?= e(t('common.to')) ?></label><input class="form-control" type="date" id="hasta" name="hasta" value="<?= e($to) ?>"></div>
        <div class="col-md-3"><label class="form-label small" for="propiedad"><?= e(t('rooms.map_select')) ?></label>
            <select class="form-select" id="propiedad" name="propiedad"><option value="0"><?= e(t('common.all')) ?></option>
                <?php foreach ($properties as $p): ?><option value="<?= (int) $p['id'] ?>" <?= (int) $p['id'] === $propertyId ? 'selected' : '' ?>><?= e($p['nombre_comercial']) ?></option><?php endforeach; ?>
            </select></div>
        <div class="col-6 col-md-2"><label class="form-label small" for="moneda"><?= e(t('finance.currency')) ?></label>
            <select class="form-select" id="moneda" name="moneda"><?php foreach ($currencies as $c): ?><option <?= $c === $currency ? 'selected' : '' ?>><?= e($c) ?></option><?php endforeach; ?></select></div>
        <?php if (isset($method)): ?>
        <div class="col-6 col-md-2"><label class="form-label small" for="metodo"><?= e(t('finance.method')) ?></label>
            <select class="form-select" id="metodo" name="metodo"><option value=""><?= e(t('common.all')) ?></option>
                <?php foreach (Models\Payment::METHODS as $m): ?><option value="<?= e($m) ?>" <?= $m === $method ? 'selected' : '' ?>><?= e(t('payment.method.' . $m)) ?></option><?php endforeach; ?>
            </select></div>
        <?php endif; ?>
        <div class="col d-flex justify-content-end"><button class="btn btn-secondary" type="submit"><?= e(t('common.filter')) ?></button></div>
    </div>
</form>
