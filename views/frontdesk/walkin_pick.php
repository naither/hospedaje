<?php /** @var array $properties @var int $propertyId @var array $rooms @var int $guestId */ ?>
<nav aria-label="breadcrumb"><ol class="breadcrumb"><li class="breadcrumb-item"><a href="<?= e(url('/')) ?>"><?= e(t('desk.title')) ?></a></li><li class="breadcrumb-item active"><?= e(t('desk.walkin')) ?></li></ol></nav>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h1 class="h3 mb-1"><?= e(t('desk.walkin')) ?></h1>
        <p class="lead mb-0"><span class="badge text-bg-primary me-2">1</span><?= e(t('desk.pick_room')) ?></p>
    </div>
    <?php $action = '/alojar'; require __DIR__ . '/_property.php'; ?>
</div>
<div class="room-grid">
    <?php foreach ($rooms as $r): ?>
        <a class="room-tile state-<?= e($r['estado'] === 'reservado' ? 'disponible' : $r['estado']) ?>" href="<?= e(url('/alojar/' . $r['id'] . ($guestId ? '?huesped=' . $guestId : ''))) ?>">
            <span class="room-number"><?= e($r['numero']) ?></span>
            <span class="room-state"><?= e(t('room.type.' . $r['tipo'])) ?></span>
            <?php if (in_array($r['estado'], ['limpieza', 'inspeccion'], true)): ?><span class="room-meta"><?= e(t('room.state.' . $r['estado'])) ?></span><?php endif; ?>
            <span class="room-meta"><?= e(t('desk.capacity', ['n' => (int) $r['capacidad_max']])) ?></span>
            <?php if ($r['sector_nombre']): ?><span class="room-meta"><?= e($r['sector_nombre']) ?></span><?php endif; ?>
        </a>
    <?php endforeach; ?>
</div>
<?php if (!$rooms): ?><div class="alert alert-warning"><?= e(t('desk.no_free_rooms')) ?></div><?php endif; ?>
