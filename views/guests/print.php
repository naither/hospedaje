<?php
/** @var array $guest @var bool $full @var array $documents @var array $consents */
$age = Models\Guest::age($guest['fecha_nacimiento']);
$docs = [];
foreach ($documents as $d) {
    if ($d['tipo'] !== 'otro') {
        $docs[$d['tipo']] = $d;
    }
}
$cell = static fn (string $label, ?string $value) => '<tr><th>' . e($label) . '</th><td>' . e($value === null || $value === '' ? '—' : $value) . '</td></tr>';
$hidden = t('guests.restricted');
?>
<header class="d-flex justify-content-between align-items-start border-bottom pb-2 mb-3">
    <div>
        <div class="fw-semibold"><?= e(app_name()) ?></div>
        <h1 class="h4 mb-0"><?= e(t('guests.sheet')) ?></h1>
    </div>
    <div class="text-end small">
        <?= e(t('guests.printed_on', ['date' => fecha(gmdate('Y-m-d H:i:s'))])) ?><br>
        <?= e(t('guests.printed_by', ['name' => auth_user()['nombre'] ?? ''])) ?>
    </div>
</header>

<div class="d-flex gap-3 mb-3">
    <?php if ($full && isset($docs['foto_rostro'])): ?>
        <img class="print-photo border" src="<?= e(url('/archivos/' . $docs['foto_rostro']['archivo_id'])) ?>" alt="<?= e(t('guestdoc.foto_rostro')) ?>">
    <?php endif; ?>
    <div>
        <div class="h5 mb-1"><?= e($guest['apellidos'] . ', ' . $guest['nombres']) ?></div>
        <?php if ($age !== null && $age < 18): ?><div class="fw-semibold">⚠ <?= e(t('guests.minor')) ?></div><?php endif; ?>
    </div>
</div>

<table class="table table-sm table-bordered print-table">
    <?= $cell(t('guests.doc_type'), Models\DocumentType::label($guest)) ?>
    <?= $cell(t('guests.doc_number'), $full ? $guest['numero_documento'] : Models\Guest::masked($guest['numero_documento_fin'])) ?>
    <?= $cell(t('guests.issuing_country'), $guest['pais_emisor']) ?>
    <?= $cell(t('guests.nationality'), $guest['nacionalidad']) ?>
    <?= $cell(t('guests.birth_date'), $full ? ($guest['fecha_nacimiento'] ? fecha_dia($guest['fecha_nacimiento']) . ($age !== null ? ' (' . t('guests.age', ['n' => $age]) . ')' : '') : null) : $hidden) ?>
    <?= $cell(t('guests.gender'), $guest['genero'] ? t('gender.' . $guest['genero']) : null) ?>
    <?= $cell(t('guests.phone'), $guest['telefono']) ?>
    <?= $cell(t('field.email'), $guest['email']) ?>
    <?= $cell(t('guests.address'), $full ? $guest['direccion'] : $hidden) ?>
    <?= $cell(t('guests.city'), $guest['ciudad_residencia']) ?>
    <?= $cell(t('properties.emergency'), trim(($guest['emergencia_nombre'] ?? '') . ' ' . ($guest['emergencia_telefono'] ?? ''))) ?>
    <?= $cell(t('properties.notes'), $guest['observaciones']) ?>
</table>

<?php if ($full && (isset($docs['doc_anverso']) || isset($docs['doc_reverso']))): ?>
    <div class="row g-2 mb-3">
        <?php foreach (['doc_anverso', 'doc_reverso'] as $slot): if (!isset($docs[$slot])) { continue; } ?>
            <div class="col-6">
                <div class="small fw-semibold"><?= e(t('guestdoc.' . $slot)) ?></div>
                <img class="print-doc border" src="<?= e(url('/archivos/' . $docs[$slot]['archivo_id'])) ?>" alt="<?= e(t('guestdoc.' . $slot)) ?>">
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<p class="small mb-1"><strong><?= e(t('guests.privacy')) ?>:</strong>
    <?= $consents ? e(t('guests.consent_line', ['v' => $consents[0]['version'], 'date' => fecha($consents[0]['fecha']), 'by' => $consents[0]['registrado_por_nombre'] ?? '—'])) : '—' ?></p>

<div class="row mt-5 pt-4 small text-center">
    <div class="col-6"><div class="border-top pt-1"><?= e(t('guests.signature_guest')) ?></div></div>
    <div class="col-6"><div class="border-top pt-1"><?= e(t('guests.signature_staff')) ?></div></div>
</div>
<p class="small text-body-secondary mt-4"><?= e(t('guests.confidential')) ?></p>
