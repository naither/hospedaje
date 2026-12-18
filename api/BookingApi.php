<?php
declare(strict_types=1);

namespace Api;

use Core\Auth;
use Core\Request;
use Core\Response;
use Core\Validator;
use Models\Guest;
use Models\DocumentType;
use Modules\PricingService;

/** Servicios JSON del formulario de reservas (consultados con Fetch). */
final class BookingApi
{
    /** GET /api/disponibilidad?propiedad=&desde=&hasta=&huespedes=&reserva= */
    public function availability(): void
    {
        $pid = (int) Request::input('propiedad', 0);
        $from = (string) Request::input('desde', '');
        $to = (string) Request::input('hasta', '');
        $guests = max(1, (int) Request::input('huespedes', 1));
        if (!Auth::canAccessProperty($pid)) {
            Response::json(['error' => t('error.403.title')], 403);
        }
        if (!Validator::validYmd($from) || !Validator::validYmd($to) || $to <= $from) {
            Response::json(['error' => t('bookings.err_dates')], 422);
        }
        $rooms = PricingService::availability($pid, $from, $to, $guests, (int) Request::input('reserva', 0) ?: null);
        Response::json(['noches' => count(PricingService::nights($from, $to)), 'ambientes' => $rooms]);
    }

    /** GET /api/huespedes?q= : nombre o número exacto. Devuelve el documento enmascarado. */
    public function guests(): void
    {
        $q = trim(mb_substr((string) Request::input('q', ''), 0, 60));
        if (mb_strlen($q) < 2) {
            Response::json(['huespedes' => []]);
        }
        [$rows] = Guest::search($q, 1);
        Response::json(['huespedes' => array_map(static fn ($g) => [
            'id' => (int) $g['id'],
            'nombre' => $g['apellidos'] . ', ' . $g['nombres'],
            'documento' => DocumentType::label($g) . ' ' . Guest::masked($g['numero_documento_fin']) . ' (' . $g['pais_emisor'] . ')',
            'riesgo' => \Modules\GuestRiskService::forPerson((int) $g['id'])['nivel'],
        ], array_slice($rows, 0, 10))]);
    }

    /**
     * Verificar un documento antes de registrar: ¿ya existe la persona? ¿tiene avisos
     * o incidentes validados? Queda en auditoría.
     */
    public function verifyDocument(): void
    {
        $number = Guest::cleanNumber(mb_substr((string) Request::input('numero', ''), 0, 40));
        if (mb_strlen($number) < 3) {
            Response::json(['ok' => false, 'mensaje' => t('risk.err_number')]);
        }
        $type = (int) Request::input('tipo', 0);
        $country = strtoupper(mb_substr((string) Request::input('pais', ''), 0, 2));
        $person = ($type && $country) ? Guest::findDuplicate($type, $country, $number) : null;
        if ($person === null) {
            $id = \Core\Database::value('SELECT id FROM persona WHERE numero_documento_hash = ? ORDER BY id LIMIT 1', [\Core\Crypto::blindIndex($number)]);
            $person = $id ? Guest::find((int) $id) : null;
        }
        \Core\Audit::log('consulta_antecedentes', 'persona', $person ? (int) $person['id'] : null, ['busqueda' => 'verificar_documento', 'encontrado' => (bool) $person]);
        if ($person === null) {
            Response::json(['ok' => true, 'existe' => false, 'mensaje' => t('risk.not_registered')]);
        }
        $r = \Modules\GuestRiskService::forPerson((int) $person['id']);
        Response::json([
            'ok' => true, 'existe' => true, 'id' => (int) $person['id'],
            'nombre' => $person['apellidos'] . ', ' . $person['nombres'],
            'nivel' => $r['nivel'],
            'titulo' => t('risk.level.' . $r['nivel']),
            'detalles' => array_merge(
                array_map(static fn ($g) => t('risk.grave_item', ['cat' => t('incident.cat.' . $g['categoria']), 'date' => fecha($g['fecha_hecho'])]), $r['graves']),
                array_map(static fn ($a) => t('alert.level.' . $a['nivel']) . ': ' . $a['resumen'], $r['avisos']),
                $r['validados'] ? [t('risk.validated_incidents', ['n' => $r['validados']])] : []
            ),
            'nota' => $r['nivel'] === 'ninguno' ? t('risk.note_clean') : ($r['nivel'] === 'riesgo' ? t('risk.note_risk') : t('risk.note_decide')),
            'usar' => t('risk.use_person'),
            'ficha' => url('/huespedes/' . $person['id']),
        ]);
    }
}
