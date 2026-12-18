<?php /** @var array $summary @var string $currency */ ?>
<table class="table table-sm table-bordered align-middle mb-3">
    <thead class="table-light small"><tr><th><?= e(t('finance.method')) ?></th><?php foreach (Models\Payment::TYPES as $tp): ?><th class="text-end"><?= e(t('payment.type.' . $tp)) ?></th><?php endforeach; ?><th class="text-end"><?= e(t('finance.net')) ?></th></tr></thead>
    <tbody>
    <?php foreach ($summary['por_medio'] as $m => $types): $net = 0.0; ?>
        <tr><td><?= e(t('payment.method.' . $m)) ?></td>
            <?php foreach (Models\Payment::TYPES as $tp): $v = $types[$tp] ?? 0; $net += in_array($tp, ['reembolso', 'devolucion_deposito'], true) ? -$v : $v; ?>
                <td class="text-end small"><?= $v ? e(money($v, $currency)) : '' ?></td>
            <?php endforeach; ?>
            <td class="text-end fw-semibold"><?= e(money($net, $currency)) ?></td></tr>
    <?php endforeach; ?>
    <?php if (!$summary['por_medio']): ?><tr><td colspan="<?= count(Models\Payment::TYPES) + 2 ?>" class="text-center text-body-secondary"><?= e(t('finance.no_movements')) ?></td></tr><?php endif; ?>
    </tbody>
</table>
