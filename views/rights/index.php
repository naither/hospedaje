<?php /** @var array $appeals @var array $requests @var bool $all */
$today = hoy(); ?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h1 class="h4 mb-1"><?= e(t('rights.title')) ?></h1>
        <p class="text-body-secondary small mb-0"><?= e(t('rights.intro')) ?></p>
    </div>
    <div class="d-flex gap-2">
        <a class="btn btn-outline-secondary btn-sm" href="<?= e(url('/derechos' . ($all ? '' : '?todas=1'))) ?>"><?= e(t($all ? 'rights.show_open' : 'rights.show_all')) ?></a>
        <a class="btn btn-primary btn-sm" href="<?= e(url('/derechos/nueva')) ?>"><i class="bi bi-plus-lg me-1"></i><?= e(t('rights.new')) ?></a>
    </div>
</div>
<?php foreach ([['rights.appeals', $appeals, 'impugnaciones', 'fundamentos'], ['rights.requests', $requests, 'solicitudes', 'detalle']] as [$title, $rows, $path, $field]): ?>
    <div class="card mb-3">
        <div class="card-header bg-body fw-semibold"><?= e(t($title)) ?></div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 small">
                <thead class="table-light"><tr><th>#</th><th><?= e(t('rights.person')) ?></th><th><?= e(t('rights.type')) ?></th><th><?= e(t('rights.received')) ?></th><th><?= e(t('rights.deadline')) ?></th><th><?= e(t('stays.status')) ?></th></tr></thead>
                <tbody>
                <?php foreach ($rows as $r): $closed = in_array($r['estado'], ['resuelta', 'atendida', 'rechazada'], true); ?>
                    <tr>
                        <td><a href="<?= e(url('/' . $path . '/' . $r['id'])) ?>">#<?= (int) $r['id'] ?></a></td>
                        <td><?= e($r['persona_nombre']) ?><div class="text-body-secondary"><?= e(mb_strimwidth(str_replace("\n", ' ', $r[$field]), 0, 80, '…')) ?></div></td>
                        <td><?= e(t('rights.kind.' . ($r['tipo'] ?? 'impugnacion'))) ?></td>
                        <td class="text-nowrap"><?= e(fecha($r['fecha'])) ?></td>
                        <td class="text-nowrap <?= !$closed && $r['plazo'] < $today ? 'text-danger fw-semibold' : '' ?>"><?= e(fecha_dia($r['plazo'])) ?></td>
                        <td><?= e(t('rights.state.' . $r['estado'])) ?></td>
                    </tr>
                <?php endforeach; ?>
                <?php if (!$rows): ?><tr><td colspan="6" class="text-center text-body-secondary py-3"><?= e(t('rights.empty')) ?></td></tr><?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php endforeach; ?>
