<?php /** @var array $properties @var array $filters @var bool $canCreate */ ?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h1 class="h4 mb-0"><?= e(t('nav.properties')) ?></h1>
    <?php if ($canCreate): ?>
        <a class="btn btn-primary" href="<?= e(url('/propiedades/nueva')) ?>"><i class="bi bi-plus-lg me-1"></i><?= e(t('properties.new')) ?></a>
    <?php endif; ?>
</div>

<form class="row g-2 mb-3" method="get" action="<?= e(url('/propiedades')) ?>" role="search">
    <div class="col-md-5">
        <div class="input-group">
            <span class="input-group-text"><i class="bi bi-search"></i></span>
            <input class="form-control" type="search" name="q" value="<?= e($filters['q']) ?>" placeholder="<?= e(t('properties.search')) ?>" aria-label="<?= e(t('properties.search')) ?>">
        </div>
    </div>
    <div class="col-6 col-md-3">
        <select class="form-select" name="tipo" aria-label="<?= e(t('properties.type')) ?>" data-autosubmit>
            <option value=""><?= e(t('properties.all_types')) ?></option>
            <?php foreach (Models\Property::TYPES as $tp): ?>
                <option value="<?= e($tp) ?>" <?= $filters['tipo'] === $tp ? 'selected' : '' ?>><?= e(t('property.type.' . $tp)) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="col-6 col-md-2">
        <select class="form-select" name="estado" aria-label="<?= e(t('properties.state')) ?>" data-autosubmit>
            <option value=""><?= e(t('properties.all_states')) ?></option>
            <?php foreach (Models\Property::STATES as $st): ?>
                <option value="<?= e($st) ?>" <?= $filters['estado'] === $st ? 'selected' : '' ?>><?= e(t('property.state.' . $st)) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="col-md-2 d-grid"><button class="btn btn-secondary" type="submit"><?= e(t('common.filter')) ?></button></div>
</form>

<?php if (!$properties): ?>
    <div class="card card-body text-center py-5">
        <i class="bi bi-building fs-1 text-body-tertiary"></i>
        <p class="mt-2 mb-1 fw-semibold"><?= e(t('properties.empty')) ?></p>
        <?php if ($canCreate && $filters === ['q' => '', 'tipo' => '', 'estado' => '']): ?>
            <p class="text-body-secondary small"><?= e(t('properties.empty_hint')) ?></p>
            <div><a class="btn btn-primary" href="<?= e(url('/propiedades/nueva')) ?>"><?= e(t('properties.new')) ?></a></div>
        <?php endif; ?>
    </div>
<?php else: ?>
<div class="row g-3">
    <?php foreach ($properties as $p): ?>
        <div class="col-md-6 col-xxl-4">
            <div class="card h-100 property-card <?= $p['estado'] === 'inactiva' ? 'opacity-75' : '' ?>">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start gap-2">
                        <div>
                            <h2 class="h6 mb-1"><a class="stretched-link text-decoration-none" href="<?= e(url('/propiedades/' . $p['id'])) ?>"><?= e($p['nombre_comercial']) ?></a></h2>
                            <div class="small text-body-secondary"><?= e(t('property.type.' . $p['tipo'])) ?> · <?= e($p['ciudad']) ?>, <?= e($p['pais']) ?></div>
                        </div>
                        <span class="badge text-bg-light border font-monospace"><?= e($p['codigo']) ?></span>
                    </div>
                    <?php if ($p['estado'] === 'inactiva'): ?>
                        <span class="badge text-bg-secondary mt-2"><?= e(t('property.state.inactiva')) ?></span>
                    <?php endif; ?>
                    <div class="d-flex gap-3 mt-3 small">
                        <div><div class="fw-semibold fs-5"><?= (int) $p['ambientes'] ?></div><div class="text-body-secondary"><?= e(t('properties.rooms_total')) ?></div></div>
                        <div><div class="fw-semibold fs-5 text-success"><?= (int) $p['disponibles'] ?></div><div class="text-body-secondary"><?= e(t('properties.available')) ?></div></div>
                        <div><div class="fw-semibold fs-5 text-primary"><?= (int) $p['ocupados'] ?></div><div class="text-body-secondary"><?= e(t('properties.occupied')) ?></div></div>
                        <div><div class="fw-semibold fs-5 text-warning-emphasis"><?= (int) $p['no_disponibles'] ?></div><div class="text-body-secondary"><?= e(t('properties.unavailable')) ?></div></div>
                    </div>
                </div>
                <?php if ($p['administrador']): ?>
                    <div class="card-footer bg-body small text-body-secondary"><i class="bi bi-person me-1"></i><?= e($p['administrador']) ?></div>
                <?php endif; ?>
            </div>
        </div>
    <?php endforeach; ?>
</div>
<?php endif; ?>
