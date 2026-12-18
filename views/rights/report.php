<?php
/** @var array $guest @var array $documents @var array $consents @var array $stays @var array $incidents @var array $alerts @var array $appeals @var array $requests */
$cell = static fn (string $label, ?string $value) => '<tr><th>' . e($label) . '</th><td>' . e($value === null || $value === '' ? '—' : $value) . '</td></tr>';
?>
<header class="d-flex justify-content-between align-items-start border-bottom pb-2 mb-3">
    <div>
        <div class="fw-semibold"><?= e(app_name()) ?></div>
        <h1 class="h4 mb-0"><?= e(t('rights.report')) ?></h1>
        <div class="small text-body-secondary"><?= e(t('rights.report_sub')) ?></div>
    </div>
    <div class="text-end small"><?= e(t('guests.printed_on', ['date' => fecha(gmdate('Y-m-d H:i:s'))])) ?><br><?= e(t('guests.printed_by', ['name' => auth_user()['nombre'] ?? ''])) ?></div>
</header>

<h2 class="h6"><?= e(t('rights.r_identity')) ?></h2>
<table class="table table-sm table-bordered print-table mb-3">
    <?= $cell(t('guests.full_name'), $guest['apellidos'] . ', ' . $guest['nombres']) ?>
    <?= $cell(t('guests.doc_type'), Models\DocumentType::label($guest)) ?>
    <?= $cell(t('guests.doc_number'), $guest['numero_documento']) ?>
    <?= $cell(t('guests.issuing_country'), $guest['pais_emisor']) ?>
    <?= $cell(t('guests.nationality'), $guest['nacionalidad']) ?>
    <?= $cell(t('guests.birth_date'), $guest['fecha_nacimiento'] ? fecha_dia($guest['fecha_nacimiento']) : null) ?>
    <?= $cell(t('guests.phone'), $guest['telefono']) ?>
    <?= $cell(t('field.email'), $guest['email']) ?>
    <?= $cell(t('guests.address'), $guest['direccion']) ?>
    <?= $cell(t('guests.city'), $guest['ciudad_residencia']) ?>
    <?= $cell(t('properties.emergency'), trim(($guest['emergencia_nombre'] ?? '') . ' ' . ($guest['emergencia_telefono'] ?? ''))) ?>
    <?= $cell(t('properties.notes'), $guest['observaciones']) ?>
</table>

<h2 class="h6"><?= e(t('rights.r_images')) ?></h2>
<p class="small"><?= $documents ? e(implode(', ', array_map(static fn ($d) => t('guestdoc.' . $d['tipo']) . ' (' . fecha($d['creado_en'] ?? $d['fecha'] ?? '') . ')', $documents))) : '—' ?></p>

<h2 class="h6"><?= e(t('guests.privacy')) ?></h2>
<ul class="small mb-3"><?php foreach ($consents as $c): ?><li><?= e(t('guests.consent_line', ['v' => $c['version'], 'date' => fecha($c['fecha']), 'by' => $c['registrado_por_nombre'] ?? '—'])) ?></li><?php endforeach; ?><?php if (!$consents): ?><li>—</li><?php endif; ?></ul>

<h2 class="h6"><?= e(t('rights.r_stays')) ?></h2>
<table class="table table-sm table-bordered mb-3 small">
    <thead><tr><th><?= e(t('bookings.code')) ?></th><th><?= e(t('bookings.room')) ?></th><th><?= e(t('bookings.stay')) ?></th><th><?= e(t('stays.status')) ?></th></tr></thead>
    <tbody><?php foreach ($stays as $s): ?><tr><td><?= e($s['codigo']) ?></td><td><?= e($s['propiedad_nombre'] . ' · ' . $s['ambiente_numero']) ?></td><td><?= e(fecha_dia($s['fecha_ingreso']) . ' → ' . fecha_dia($s['fecha_salida'])) ?></td><td><?= e(t('booking.state.' . $s['estado'])) ?></td></tr><?php endforeach; ?>
    <?php if (!$stays): ?><tr><td colspan="4">—</td></tr><?php endif; ?></tbody>
</table>

<h2 class="h6"><?= e(t('rights.r_incidents')) ?></h2>
<table class="table table-sm table-bordered mb-3 small">
    <thead><tr><th><?= e(t('bookings.code')) ?></th><th><?= e(t('incidents.when')) ?></th><th><?= e(t('incidents.category')) ?></th><th><?= e(t('stays.status')) ?></th></tr></thead>
    <tbody><?php foreach ($incidents as $i): ?><tr><td><?= e($i['codigo']) ?></td><td><?= e(fecha($i['fecha_hecho'])) ?></td><td><?= e(t('incident.cat.' . $i['categoria'])) ?></td><td><?= e(t('incident.state.' . $i['estado'])) ?></td></tr><?php endforeach; ?>
    <?php if (!$incidents): ?><tr><td colspan="4">—</td></tr><?php endif; ?></tbody>
</table>

<h2 class="h6"><?= e(t('rights.r_alerts')) ?></h2>
<table class="table table-sm table-bordered mb-3 small">
    <thead><tr><th><?= e(t('alerts.level')) ?></th><th><?= e(t('alerts.summary')) ?></th><th><?= e(t('stays.status')) ?></th><th><?= e(t('alerts.expires')) ?></th></tr></thead>
    <tbody><?php foreach ($alerts as $a): if (in_array($a['estado'], ['propuesta', 'rechazada'], true)) { continue; } ?><tr><td><?= e(t('alert.level.' . $a['nivel'])) ?></td><td><?= e($a['resumen']) ?></td><td><?= e(t('alert.state.' . $a['estado'])) ?></td><td><?= $a['vence_en'] ? e(fecha_dia($a['vence_en'])) : '—' ?></td></tr><?php endforeach; ?>
    <?php if (!array_filter($alerts, static fn ($a) => !in_array($a['estado'], ['propuesta', 'rechazada'], true))): ?><tr><td colspan="4">—</td></tr><?php endif; ?></tbody>
</table>

<h2 class="h6"><?= e(t('rights.r_requests')) ?></h2>
<ul class="small mb-3">
    <?php foreach ($appeals as $m): ?><li><?= e(t('rights.kind.impugnacion')) ?> #<?= (int) $m['id'] ?> · <?= e(fecha($m['fecha'])) ?> · <?= e(t('rights.state.' . $m['estado'])) ?></li><?php endforeach; ?>
    <?php foreach ($requests as $r): ?><li><?= e(t('rights.kind.' . $r['tipo'])) ?> #<?= (int) $r['id'] ?> · <?= e(fecha($r['fecha'])) ?> · <?= e(t('rights.state.' . $r['estado'])) ?></li><?php endforeach; ?>
    <?php if (!$appeals && !$requests): ?><li>—</li><?php endif; ?>
</ul>
<p class="small text-body-secondary"><?= e(t('rights.report_footer')) ?></p>
