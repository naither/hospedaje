<?php
/**
 * Pruebas automáticas del núcleo.
 *   php tests/run.php          pruebas unitarias (no necesitan base de datos)
 *   php tests/run.php --db     además pruebas contra la base configurada en config/.env
 *
 * Las pruebas con base crean datos con el prefijo "prueba_" y los eliminan al terminar
 * (salvo la auditoría, que por diseño no admite borrados).
 */
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require dirname(__DIR__) . '/bootstrap.php';

use Core\Audit;
use Core\Base32;
use Core\Config;
use Core\Crypto;
use Core\Database;
use Core\Router;
use Core\Totp;
use Core\Validator;
use Core\FileVault;
use Models\Booking;
use Models\Charge;
use Models\Credential;
use Models\Inventory;
use Modules\StayService;
use Modules\SecurityService;
use Modules\OperationsService;
use Models\Cleaning;
use Models\Maintenance;
use Models\Visit;
use Models\Alert;
use Models\Incident;
use Models\RightsRequest;
use Models\Consent;
use Models\Payment;
use Models\Rate;
use Modules\BookingService;
use Modules\PricingService;
use Models\Guest;
use Models\GuestDocument;
use Models\LoginAttempt;
use Models\Finance;
use Modules\RetentionService;
use Modules\FrontDeskService;
use Modules\GuestRiskService;
use Modules\ReportService;
use Modules\BackupService;
use Core\XlsxWriter;
use Core\PdfWriter;
use Models\Setting;
use Models\Property;
use Models\Room;
use Models\User;

$passed = 0;
$failed = 0;
function check(string $name, bool $ok, string $extra = ''): void
{
    global $passed, $failed;
    $ok ? $passed++ : $failed++;
    echo ($ok ? "  OK    " : "  FALLA ") . $name . ($extra !== '' && !$ok ? " → $extra" : '') . PHP_EOL;
}

echo "Pruebas unitarias\n";

// TOTP: vectores oficiales del RFC 6238 (SHA-1, clave "12345678901234567890")
$key = '12345678901234567890';
check('TOTP RFC 6238, t=59 → 94287082', Totp::codeFromKey($key, intdiv(59, 30), 8) === '94287082');
check('TOTP RFC 6238, t=1111111109 → 07081804', Totp::codeFromKey($key, intdiv(1111111109, 30), 8) === '07081804');
check('TOTP RFC 6238, t=1234567890 → 89005924', Totp::codeFromKey($key, intdiv(1234567890, 30), 8) === '89005924');
check('TOTP RFC 6238, t=20000000000 → 65353130', Totp::codeFromKey($key, intdiv(20000000000, 30), 8) === '65353130');

$secret = Base32::encode($key);
check('Base32 ida y vuelta', Base32::decode($secret) === $key && $secret === 'GEZDGNBVGY3TQOJQGEZDGNBVGY3TQOJQ');
$now = 1_800_000_000;
$code = Totp::code($secret, intdiv($now, 30));
check('TOTP acepta el código vigente', Totp::verify($secret, $code, null, $now) === intdiv($now, 30));
check('TOTP acepta ±30 s de desfase', Totp::verify($secret, $code, null, $now + 30) !== null);
check('TOTP rechaza un código viejo (90 s)', Totp::verify($secret, $code, null, $now + 90) === null);
check('TOTP rechaza reutilizar el mismo paso', Totp::verify($secret, $code, intdiv($now, 30), $now) === null);
check('TOTP detecta reloj atrasado 3 min (diagnóstico)', Totp::clockOffset($secret, Totp::code($secret, intdiv($now, 30) + 6), 20, $now) === 180);
check('TOTP detecta reloj adelantado 5 min (diagnóstico)', Totp::clockOffset($secret, Totp::code($secret, intdiv($now, 30) - 10), 20, $now) === -300);
check('TOTP diagnóstico no acusa desfase con clave equivocada', Totp::clockOffset($secret, '000000', 20, $now) === null || Totp::code($secret, intdiv($now, 30)) === '000000');
check('TOTP rechaza formato inválido', Totp::verify($secret, '12ab56', null, $now) === null);

// Cifrado
Config::set('app.key', Crypto::generateKey());
$enc = Crypto::encrypt('CI 1234567 LP');
check('Cifrado ida y vuelta', Crypto::decrypt($enc) === 'CI 1234567 LP');
check('Cifrado no determinista', Crypto::encrypt('x') !== Crypto::encrypt('x'));
$tampered = substr($enc, 0, -4) . (substr($enc, -4) === 'AAAA' ? 'BBBB' : 'AAAA');
try {
    Crypto::decrypt($tampered);
    check('Cifrado detecta alteraciones', false);
} catch (RuntimeException) {
    check('Cifrado detecta alteraciones', true);
}
check('Índice ciego normaliza (puntos, guiones, mayúsculas)', Crypto::blindIndex('ab-12.345') === Crypto::blindIndex('AB12345'));
check('Índice ciego distingue valores', Crypto::blindIndex('123') !== Crypto::blindIndex('124'));

// Archivos cifrados y numeración de ambientes
$bin = random_bytes(3000);
check('Cifrado de archivos ida y vuelta', Crypto::decryptBinary(Crypto::encryptBinary($bin)) === $bin);
$blob = Crypto::encryptBinary($bin);
$blob[40] = $blob[40] === 'a' ? 'b' : 'a';
try { Crypto::decryptBinary($blob); check('Cifrado de archivos detecta alteraciones', false); } catch (RuntimeException) { check('Cifrado de archivos detecta alteraciones', true); }
check('Numeración: pisos 1-3, 4 por piso → 101…304', Room::lotNumbers(1, 3, 4) === [1 => ['101', '102', '103', '104'], 2 => ['201', '202', '203', '204'], 3 => ['301', '302', '303', '304']]);
check('Numeración: planta baja → 001…', Room::lotNumbers(0, 0, 2) === [0 => ['001', '002']]);
check('Numeración: correlativo inicial 5', Room::lotNumbers(12, 12, 2, 5) === [12 => ['1205', '1206']]);
check('Alcance SQL: todas, ninguna y lista', (function () { $p = []; $a = Property::scopeSql('x', null, $p); $b = Property::scopeSql('x', [], $p); $c = Property::scopeSql('x', [3, 5], $p); return $a === '' && $b === ' AND 1 = 0' && $c === ' AND x IN (?,?)' && $p === [3, 5]; })());

// Huéspedes
check('Huésped: número limpio (mayúsculas, sin espacios)', Guest::cleanNumber(' ab 123 45 ') === 'AB12345');
check('Huésped: número enmascarado', Guest::masked('567') === '•••567');
check('Huésped: edad', Guest::age((new DateTimeImmutable('-20 years'))->format('Y-m-d')) === 20 && Guest::age(null) === null);
check('Validador: fecha real y no futura', Validator::make(['a' => '1990-02-28'], ['a' => 'date'])->passes() && Validator::make(['a' => '1990-02-30'], ['a' => 'date'])->fails() && Validator::make(['a' => '2999-01-01'], ['a' => 'date'])->fails());

// Validación
check('Validador: obligatorio', Validator::make(['a' => ''], ['a' => 'required'])->fails());
check('Validador: correo', Validator::make(['a' => 'x@y.com'], ['a' => 'required|email'])->passes());
check('Validador: país ISO', Validator::make(['a' => 'BO'], ['a' => 'iso2'])->passes() && Validator::make(['a' => 'Bol'], ['a' => 'iso2'])->fails());
check('Validador: moneda ISO', Validator::make(['a' => 'PEN'], ['a' => 'iso4217'])->passes() && Validator::make(['a' => 'S/'], ['a' => 'iso4217'])->fails());
check('Validador: zona horaria', Validator::make(['a' => 'America/Lima'], ['a' => 'timezone'])->passes() && Validator::make(['a' => 'Marte/Base'], ['a' => 'timezone'])->fails());
check('Validador: contraseña débil rechazada', Validator::passwordError('corta1') !== null && Validator::passwordError('solamenteletras') !== null);
check('Validador: contraseña aceptable', Validator::passwordError('Hospedaje2026seguro') === null);
check('Validador: opcional vacío pasa', Validator::make(['a' => ''], ['a' => 'email'])->passes());

// Enrutador
$r = new Router();
$r->get('/usuarios/{id}', 'UserController@edit', 'usuarios.gestionar');
$r->post('/usuarios/{id}', 'UserController@update', 'usuarios.gestionar');
$m = $r->match('GET', '/usuarios/15');
check('Router: parámetro numérico', is_array($m) && $m['params'] === ['id' => 15] && $m['route']['permission'] === 'usuarios.gestionar');
check('Router: rechaza parámetro no numérico', $r->match('GET', '/usuarios/abc') === null);
check('Router: método no permitido', $r->match('DELETE', '/usuarios/15') === 'method');
check('Router: ruta inexistente', $r->match('GET', '/nada') === null);

// Hash de auditoría
$h1 = Audit::hash(Audit::GENESIS, '2026-01-01 00:00:00.000000', 1, 'login', 'usuario', 1, null, '127.0.0.1');
$h2 = Audit::hash(Audit::GENESIS, '2026-01-01 00:00:00.000000', 1, 'login', 'usuario', 1, null, '127.0.0.2');
check('Auditoría: el hash cambia con cualquier campo', $h1 !== $h2 && strlen($h1) === 64);

// Traducciones
$es = require BASE_PATH . '/lang/es.php';
$en = require BASE_PATH . '/lang/en.php';
foreach (glob(BASE_PATH . '/lang/es/*.php') as $f) { $es += require $f; }
foreach (glob(BASE_PATH . '/lang/en/*.php') as $f) { $en += require $f; }
check('Idiomas: inglés cubre todas las claves del español', array_diff_key($es, $en) === [], implode(', ', array_keys(array_diff_key($es, $en))));

if (in_array('--db', $argv, true)) {
    echo "\nPruebas con base de datos\n";
    Core\Env::load(BASE_PATH . '/config/.env');
    Config::load(require BASE_PATH . '/config/app.php');
    Database::setConnection(null);
    $pdo = Database::pdo();

    check('Conexión sin usuario root', strtolower((string) Config::get('db.username')) !== 'root');

    $grants = implode(' ', array_map(static fn ($g) => implode(' ', $g), $pdo->query('SHOW GRANTS')->fetchAll(PDO::FETCH_NUM)));
    check('Usuario de la aplicación sin permisos de DDL', !preg_match('/\b(ALL PRIVILEGES|CREATE|DROP|ALTER)\b/', $grants), $grants);

    Audit::log('prueba_automatica', null, null, ['ok' => true], null);
    $last = Database::fetch('SELECT id FROM auditoria ORDER BY id DESC LIMIT 1');
    try {
        Database::query('UPDATE auditoria SET accion = ? WHERE id = ?', ['alterada', $last['id']]);
        check('Auditoría impide UPDATE', false);
    } catch (PDOException) {
        check('Auditoría impide UPDATE', true);
    }
    try {
        Database::query('DELETE FROM auditoria WHERE id = ?', [$last['id']]);
        check('Auditoría impide DELETE', false);
    } catch (PDOException) {
        check('Auditoría impide DELETE', true);
    }
    $v = Audit::verify();
    check('Cadena de auditoría íntegra', $v['ok'], json_encode($v));

    $email = 'prueba_' . bin2hex(random_bytes(4)) . '@ejemplo.invalid';
    $ip = '198.51.100.' . random_int(1, 254);
    for ($i = 0; $i < 4; $i++) {
        LoginAttempt::record($email, $ip, false);
    }
    check('Bloqueo: 4 fallos aún permite intentar', !LoginAttempt::isLocked($email, $ip));
    LoginAttempt::record($email, $ip, false);
    check('Bloqueo: 5 fallos bloquea el correo', LoginAttempt::isLocked($email, $ip));
    Database::query('DELETE FROM intento_acceso WHERE email = ?', [$email]);

    $roles = (int) Database::value("SELECT COUNT(*) FROM rol WHERE es_sistema = 1");
    check('Semillas: 9 roles del diseño', $roles === 9, (string) $roles);
    $recep = Database::fetchAll("SELECT p.codigo FROM rol r JOIN rol_permiso rp ON rp.rol_id = r.id JOIN permiso p ON p.id = rp.permiso_id WHERE r.codigo = 'recepcionista'");
    $codes = array_column($recep, 'codigo');
    check('Matriz: recepcionista no gestiona usuarios ni valida incidentes', !in_array('usuarios.gestionar', $codes, true) && !in_array('incidentes.validar', $codes, true));
    $adm = array_column(Database::fetchAll("SELECT p.codigo FROM rol r JOIN rol_permiso rp ON rp.rol_id = r.id JOIN permiso p ON p.id = rp.permiso_id WHERE r.codigo = 'admin_general'"), 'codigo');
    $seg = array_column(Database::fetchAll("SELECT p.codigo FROM rol r JOIN rol_permiso rp ON rp.rol_id = r.id JOIN permiso p ON p.id = rp.permiso_id WHERE r.codigo = 'seguridad'"), 'codigo');
    check('Matriz: seguridad propone y no aprueba; administración aprueba y no propone',
        in_array('alertas.proponer', $seg, true) && !in_array('alertas.aprobar', $seg, true)
        && in_array('alertas.aprobar', $adm, true) && !in_array('alertas.proponer', $adm, true));

    // Entrega 2: propiedades, ambientes, alcance y archivos
    $code = 'PZ' . strtoupper(bin2hex(random_bytes(2)));
    $pid = Property::create(['codigo' => $code, 'nombre_comercial' => 'Prueba ' . $code, 'tipo' => 'edificio', 'direccion' => 'Calle de prueba', 'ciudad' => 'Ciudad', 'pais' => 'BO', 'estado' => 'activa'], null);
    $rid = Room::create($pid, $code, '101', ['tipo' => 'departamento', 'capacidad_max' => 2, 'camas' => 1, 'banos' => 1], null);
    check('Ambiente: código = propiedad + número', Database::value('SELECT codigo FROM ambiente WHERE id = ?', [$rid]) === $code . '-101');
    try {
        Room::create($pid, $code, '101', ['tipo' => 'departamento', 'capacidad_max' => 2, 'camas' => 1, 'banos' => 1], null);
        check('Ambiente: la base impide números repetidos en la propiedad', false);
    } catch (PDOException) {
        check('Ambiente: la base impide números repetidos en la propiedad', true);
    }
    $uid = User::create(['nombre' => 'prueba alcance', 'email' => 'prueba_' . bin2hex(random_bytes(4)) . '@ejemplo.invalid', 'password_hash' => 'x', 'idioma' => null], null);
    $rec = (int) Database::value("SELECT id FROM rol WHERE codigo = 'recepcionista'");
    User::syncRoles($uid, [$rec], [$pid]);
    check('Alcance: usuario limitado a una propiedad', User::propertyScope($uid) === [$pid]);
    User::syncRoles($uid, [$rec], []);
    check('Alcance: sin propiedades = todas', User::propertyScope($uid) === null);

    $png = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==');
    $tmp = tempnam(sys_get_temp_dir(), 'img');
    file_put_contents($tmp, $png);
    $fid = FileVault::storeImage(['name' => 'prueba.png', 'tmp_name' => $tmp, 'error' => UPLOAD_ERR_OK, 'size' => strlen($png)], false);
    $row = Database::fetch('SELECT ruta_interna FROM archivo WHERE id = ?', [$fid]);
    $onDisk = (string) file_get_contents(BASE_PATH . '/uploads/' . $row['ruta_interna']);
    check('Archivos: se guardan cifrados (no es un PNG en disco)', !str_contains($onDisk, 'PNG') && str_starts_with($onDisk, 'HSV1'));
    check('Archivos: se leen descifrados e íntegros', FileVault::read($fid)[1] === $png);
    file_put_contents($tmp, '<?php echo "no";');
    try {
        FileVault::storeImage(['name' => 'falso.jpg', 'tmp_name' => $tmp, 'error' => UPLOAD_ERR_OK, 'size' => 20], false);
        check('Archivos: rechaza lo que no es imagen aunque diga .jpg', false);
    } catch (RuntimeException) {
        check('Archivos: rechaza lo que no es imagen aunque diga .jpg', true);
    }
    @unlink($tmp);

    // Entrega 3: huéspedes
    $tipo = (int) Database::value("SELECT id FROM tipo_documento WHERE codigo = 'ci'");
    $num = '9' . random_int(1000000, 9999999);
    $gdata = ['nombres' => 'Prueba', 'apellidos' => 'Huésped ' . $num, 'tipo_documento_id' => $tipo, 'numero_documento' => $num,
              'pais_emisor' => 'BO', 'nacionalidad' => 'BO', 'fecha_nacimiento' => '1990-05-04', 'direccion' => 'Calle Secreta 123'];
    $gid = Guest::create($gdata, null);
    $raw = Database::fetch('SELECT numero_documento, fecha_nacimiento, direccion FROM persona WHERE id = ?', [$gid]);
    check('Huésped: documento, nacimiento y dirección cifrados en la base', !str_contains($raw['numero_documento'], $num) && !str_contains((string) $raw['direccion'], 'Secreta') && !str_contains((string) $raw['fecha_nacimiento'], '1990'));
    $g = Guest::find($gid);
    check('Huésped: se leen descifrados', $g['numero_documento'] === $num && $g['fecha_nacimiento'] === '1990-05-04' && $g['direccion'] === 'Calle Secreta 123');
    $formatted = substr($num, 0, 2) . '.' . substr($num, 2, 3) . '-' . substr($num, 5);
    check('Huésped: detecta duplicado aunque se escriba con puntos y guiones', (int) (Guest::findDuplicate($tipo, 'BO', $formatted)['id'] ?? 0) === $gid);
    check('Huésped: mismo número de otro país no es duplicado', Guest::findDuplicate($tipo, 'PE', $num) === null);
    try {
        Guest::create($gdata, null);
        check('Huésped: la base impide expedientes duplicados', false);
    } catch (PDOException) {
        check('Huésped: la base impide expedientes duplicados', true);
    }
    [$found] = Guest::search($num, 1);
    check('Huésped: búsqueda exacta por número cifrado', count($found) === 1 && (int) $found[0]['id'] === $gid);
    [$found] = Guest::search('Huésped ' . $num, 1);
    check('Huésped: búsqueda por nombre', count($found) === 1);

    $tmp = tempnam(sys_get_temp_dir(), 'img');
    file_put_contents($tmp, $png);
    $f1 = FileVault::storeImage(['name' => 'a.png', 'tmp_name' => $tmp, 'error' => UPLOAD_ERR_OK, 'size' => 1], false, 'sensible');
    GuestDocument::add($gid, 'foto_rostro', $f1, 'camara', null, null);
    $f2 = FileVault::storeImage(['name' => 'b.png', 'tmp_name' => $tmp, 'error' => UPLOAD_ERR_OK, 'size' => 1], false, 'sensible');
    GuestDocument::add($gid, 'foto_rostro', $f2, 'camara', null, null);
    @unlink($tmp);
    $docs = GuestDocument::forGuest($gid);
    check('Identificación: la foto nueva reemplaza a la anterior', count($docs) === 1 && (int) $docs[0]['archivo_id'] === $f2 && Database::value('SELECT COUNT(*) FROM archivo WHERE id = ?', [$f1]) == 0);
    check('Identificación: se guarda como archivo sensible', Database::value('SELECT clasificacion FROM archivo WHERE id = ?', [$f2]) === 'sensible');

    Consent::record($gid, 'presencial', null);
    check('Consentimiento: vigente tras registrarlo', Consent::isCurrent($gid));
    $oldVersion = (string) Setting::get('aviso_privacidad_version', '1');
    Setting::set('aviso_privacidad_version', (string) ((int) $oldVersion + 1000), null);
    check('Consentimiento: queda pendiente si cambia la versión del aviso', !Consent::isCurrent($gid));
    Setting::set('aviso_privacidad_version', $oldVersion, null);
    Database::query('DELETE FROM persona WHERE id = ?', [$gid]);
    FileVault::delete($f2);

    // Entrega 4: tarifas, reservas, solapamientos y cobros
    $tipo4 = (int) Database::value("SELECT id FROM tipo_documento WHERE codigo = 'pasaporte'");
    $num4 = 'T4' . strtoupper(bin2hex(random_bytes(4)));
    $gid4 = Guest::create(['nombres' => 'Prueba', 'apellidos' => 'Reserva ' . $num4, 'tipo_documento_id' => $tipo4, 'numero_documento' => $num4,
        'pais_emisor' => 'BO', 'nacionalidad' => 'BO', 'fecha_nacimiento' => '1985-01-01', 'direccion' => ''], null);
    Database::query('UPDATE ambiente SET tarifa_referencial = 100, moneda = ? WHERE id = ?', ['USD', $rid]);
    $room = Room::find($rid);
    $d1 = hoy(30); $d2 = hoy(33); $d3 = hoy(35);
    $q = PricingService::quote($room, $d1, $d2);
    check('Tarifas: sin reglas usa el precio referencial', $q['ok'] && $q['total'] === 300.0 && count($q['nights']) === 3, json_encode($q));
    Rate::create(['nombre' => 'Base tipo', 'propiedad_id' => $pid, 'ambiente_id' => null, 'tipo_ambiente' => 'departamento', 'temporada_id' => null,
        'desde' => null, 'hasta' => null, 'monto' => 120, 'moneda' => 'USD', 'minimo_noches' => 1], null);
    Rate::create(['nombre' => 'Especial', 'propiedad_id' => $pid, 'ambiente_id' => null, 'tipo_ambiente' => null, 'temporada_id' => null,
        'desde' => hoy(31), 'hasta' => hoy(31), 'monto' => 200, 'moneda' => 'USD', 'minimo_noches' => 2], null);
    $q = PricingService::quote($room, $d1, $d2);
    check('Tarifas: la fecha especial gana sobre la regla por tipo', $q['ok'] && $q['total'] === 440.0 && $q['nights'][1]['monto'] === 200.0, json_encode($q['nights']));
    check('Tarifas: se respeta el mínimo de noches de la regla', $q['minimo_noches'] === 2);

    $base = ['canal_id' => (int) Database::value("SELECT id FROM canal WHERE codigo = 'directo'"), 'codigo_externo' => '', 'titular_id' => $gid4,
        'ambiente_id' => $rid, 'hora_ingreso' => '14:00', 'hora_salida' => '11:00', 'num_huespedes' => 1, 'moneda' => 'USD',
        'deposito' => 0, 'observaciones' => ''];
    $bid = BookingService::create($base + ['fecha_ingreso' => $d1, 'fecha_salida' => $d2, 'noches' => 3, 'tarifa_noche' => 146.67, 'total' => 440], null);
    check('Reserva: código asignado y noches ocupadas', (bool) preg_match('/^R\d{4}-\d{5}$/', (string) Booking::find($bid)['codigo'])
        && (int) Database::value('SELECT COUNT(*) FROM ocupacion WHERE reserva_id = ?', [$bid]) === 3);
    try {
        BookingService::create($base + ['fecha_ingreso' => hoy(32), 'fecha_salida' => $d3, 'noches' => 3, 'tarifa_noche' => 100, 'total' => 300], null);
        check('Reserva: impide solapar fechas en el mismo ambiente', false);
    } catch (DomainException $e) {
        check('Reserva: impide solapar fechas en el mismo ambiente', str_starts_with($e->getMessage(), 'bookings.err_overlap'));
    }
    $b2 = BookingService::create($base + ['fecha_ingreso' => $d2, 'fecha_salida' => $d3, 'noches' => 2, 'tarifa_noche' => 120, 'total' => 240], null);
    check('Reserva: se puede llegar el mismo día que sale la anterior', $b2 > 0);
    try {
        BookingService::create(array_merge($base, ['fecha_ingreso' => hoy(40), 'fecha_salida' => hoy(41), 'noches' => 1, 'num_huespedes' => 5, 'tarifa_noche' => 100, 'total' => 100]), null);
        check('Reserva: respeta la capacidad del ambiente', false);
    } catch (DomainException $e) {
        check('Reserva: respeta la capacidad del ambiente', $e->getMessage() === 'bookings.err_capacity');
    }
    try {
        BookingService::changeState(Booking::find($bid), 'en_alojamiento', '', null);
        check('Reserva: no permite saltos de estado no previstos', false);
    } catch (DomainException) {
        check('Reserva: no permite saltos de estado no previstos', true);
    }
    try {
        BookingService::changeState(Booking::find($bid), 'cancelada', '', null);
        check('Reserva: cancelar exige motivo', false);
    } catch (DomainException $e) {
        check('Reserva: cancelar exige motivo', $e->getMessage() === 'bookings.err_reason');
    }
    $p1 = Payment::add($bid, 'anticipo', 100, 'USD', 'efectivo', null, null);
    $sum = Payment::summary(Booking::find($bid));
    check('Cobros: anticipo deja saldo pendiente', $sum['cobrado'] === 100.0 && $sum['saldo'] === 340.0 && $sum['estado_pago'] === 'parcial');
    Payment::void($p1, 'prueba', null);
    $sum = Payment::summary(Booking::find($bid));
    check('Cobros: un cobro anulado no cuenta', $sum['cobrado'] === 0.0 && $sum['estado_pago'] === 'pendiente');
    BookingService::changeState(Booking::find($bid), 'cancelada', 'prueba automática', null);
    check('Reserva: al cancelar libera las noches', (int) Database::value('SELECT COUNT(*) FROM ocupacion WHERE reserva_id = ?', [$bid]) === 0);
    check('Reserva: queda en el historial del huésped', count(Booking::forGuest($gid4, null)) === 2);
    check('Reserva: historial de cambios registrado', count(Booking::history($bid)) >= 2);
    foreach (array_column(Database::fetchAll('SELECT id FROM reserva WHERE titular_id = ?', [$gid4]), 'id') as $x) {
        foreach (['ocupacion', 'pago', 'reserva_historial', 'reserva_huesped'] as $tbl) {
            Database::query("DELETE FROM $tbl WHERE reserva_id = ?", [$x]);
        }
        Database::query('DELETE FROM reserva WHERE id = ?', [$x]);
    }
    Database::query('DELETE FROM tarifa WHERE propiedad_id = ?', [$pid]);
    Database::query('DELETE FROM persona WHERE id = ?', [$gid4]);

    // Entrega 5: check-in, check-out, llaves, inventario y cargos
    Database::query("UPDATE ambiente SET estado = 'disponible' WHERE id = ?", [$rid]);
    $num5 = 'T5' . strtoupper(bin2hex(random_bytes(4)));
    $gid5 = Guest::create(['nombres' => 'Prueba', 'apellidos' => 'Estadía ' . $num5, 'tipo_documento_id' => $tipo4, 'numero_documento' => $num5,
        'pais_emisor' => 'BO', 'nacionalidad' => 'BO', 'fecha_nacimiento' => '', 'direccion' => ''], null);
    $item5 = Inventory::createItem($rid, ['descripcion' => 'Silla', 'categoria' => 'mobiliario', 'cantidad' => 2, 'estado' => 'bueno',
        'valor_referencial' => '50', 'moneda' => 'USD', 'fecha_incorporacion' => '', 'observaciones' => '']);
    $key5 = Credential::create($rid, 'llave', 'K-' . $num5, null, null);
    $b5 = BookingService::create(array_merge($base, ['titular_id' => $gid5, 'fecha_ingreso' => hoy(), 'fecha_salida' => hoy(2), 'noches' => 2,
        'tarifa_noche' => 100, 'total' => 200, 'estado' => 'confirmada']), null);
    $inv = [$item5 => ['cantidad' => 2, 'estado' => 'bueno', 'observacion' => '']];
    $blockers = array_column(StayService::checkinBlockers(Booking::find($b5), Booking::guests($b5), Room::find($rid)), 0);
    check('Check-in: exige el aviso de privacidad informado', $blockers === ['stays.err_consent'], json_encode($blockers));
    Consent::record($gid5, 'presencial', null);
    try {
        StayService::checkIn(Booking::find($b5), [], [$key5], $inv, null, null);
        check('Check-in: exige verificar el documento de cada huésped', false);
    } catch (DomainException $e) {
        check('Check-in: exige verificar el documento de cada huésped', str_starts_with($e->getMessage(), 'stays.err_unverified'));
    }
    StayService::checkIn(Booking::find($b5), [$gid5], [$key5], $inv, 'prueba', null);
    $bk = Booking::find($b5);
    check('Check-in: reserva en alojamiento y ambiente ocupado', $bk['estado'] === 'en_alojamiento' && $bk['checkin_en'] !== null && Room::find($rid)['estado'] === 'ocupado');
    check('Check-in: llave entregada e inventario de recepción registrado', Credential::find($key5)['estado'] === 'entregada' && Inventory::control($b5, 'recepcion') !== null);
    try {
        StayService::checkIn(Booking::find($b5), [$gid5], [], $inv, null, null);
        check('Check-in: no se repite', false);
    } catch (DomainException) {
        check('Check-in: no se repite', true);
    }
    $out = ['entregado_por' => 'Prueba', 'observaciones' => null, 'pago_monto' => 0.0, 'pago_metodo' => 'efectivo',
        'deposito_accion' => '', 'deposito_metodo' => 'efectivo', 'motivo_deposito' => '', 'motivo_saldo' => ''];
    try {
        StayService::checkOut(Booking::find($b5), $inv, [], $out, null);
        check('Check-out: exige decidir sobre cada llave entregada', false);
    } catch (DomainException $e) {
        check('Check-out: exige decidir sobre cada llave entregada', str_starts_with($e->getMessage(), 'stays.err_credential_decision'));
    }
    $lost = [$key5 => ['accion' => 'perdida', 'cargo' => '20']];
    $damaged = [$item5 => ['cantidad' => 1, 'estado' => 'bueno', 'observacion' => 'falta una', 'cargo' => '50']];
    try {
        StayService::checkOut(Booking::find($b5), $damaged, $lost, $out, null);
        check('Check-out: con saldo exige pago o motivo, sin dejar nada a medias', false);
    } catch (DomainException $e) {
        check('Check-out: con saldo exige pago o motivo, sin dejar nada a medias', str_starts_with($e->getMessage(), 'stays.err_balance')
            && Credential::find($key5)['estado'] === 'entregada' && Charge::total($b5) === 0.0 && Inventory::control($b5, 'entrega') === null);
    }
    StayService::checkOut(Booking::find($b5), $damaged, $lost, array_merge($out, ['pago_monto' => 270.0]), null);
    $bk = Booking::find($b5);
    $sum = Payment::summary($bk);
    check('Check-out: reserva finalizada y ambiente en limpieza', $bk['estado'] === 'finalizada' && Room::find($rid)['estado'] === 'limpieza');
    check('Check-out: faltante y llave perdida se cargan a la cuenta', Charge::total($b5) === 70.0 && $sum['total'] === 270.0 && $sum['saldo'] === 0.0, json_encode($sum));
    check('Check-out: llave no devuelta queda perdida', Credential::find($key5)['estado'] === 'perdida');
    check('Check-out: inventario actualizado con lo entregado', (int) Inventory::item($item5)['cantidad'] === 1);
    check('Check-out: salida anticipada libera las noches restantes', (int) $bk['salida_anticipada'] === 1
        && (int) Database::value('SELECT COUNT(*) FROM ocupacion WHERE reserva_id = ?', [$b5]) === 0);
    $inc5 = Incident::forBooking($b5);
    check('Check-out: las diferencias registran un incidente (no grave), no una alerta', count($inc5) === 1 && $inc5[0]['estado'] === 'validado' && (int) $inc5[0]['grave'] === 0
        && $inc5[0]['origen'] === 'checkout' && Incident::isInvolved((int) $inc5[0]['id'], $gid5) && Alert::forPerson($gid5) === []);
    foreach ($inc5 as $i5) {
        Database::query('DELETE FROM incidente_historial WHERE incidente_id = ?', [$i5['id']]);
        Database::query('DELETE FROM incidente_persona WHERE incidente_id = ?', [$i5['id']]);
        Database::query('DELETE FROM incidente WHERE id = ?', [$i5['id']]);
    }
    $clean5 = Database::fetch('SELECT * FROM tarea_limpieza WHERE reserva_id = ?', [$b5]);
    check('Check-out: programa sola la limpieza de salida', $clean5 !== null && $clean5['tipo'] === 'salida' && $clean5['estado'] === 'pendiente');
    Database::query('DELETE FROM tarea_limpieza WHERE reserva_id = ?', [$b5]);
    foreach (['cargo', 'pago', 'reserva_historial', 'reserva_huesped', 'ocupacion', 'credencial_movimiento'] as $tbl) {
        Database::query("DELETE FROM $tbl WHERE reserva_id = ?", [$b5]);
    }
    Database::query('DELETE FROM inventario_control WHERE reserva_id = ?', [$b5]);
    Database::query('DELETE FROM reserva WHERE id = ?', [$b5]);
    Database::query('DELETE FROM persona WHERE id = ?', [$gid5]);

    // Entrega 6: incidentes, alertas con doble aprobación, aviso en check-in e impugnación.
    // El historial de alertas no admite borrados, así que todo este bloque corre en una
    // transacción que se revierte al final: no queda ningún dato de prueba en la base.
    $pdo->beginTransaction();
    $uid2 = User::create(['nombre' => 'prueba aprobador', 'email' => 'prueba_' . bin2hex(random_bytes(4)) . '@ejemplo.invalid', 'password_hash' => 'x', 'idioma' => null], null);
    $num6 = 'T6' . strtoupper(bin2hex(random_bytes(4)));
    $gid6 = Guest::create(['nombres' => 'Prueba', 'apellidos' => 'Seguridad ' . $num6, 'tipo_documento_id' => $tipo4, 'numero_documento' => $num6,
        'pais_emisor' => 'BO', 'nacionalidad' => 'BO', 'fecha_nacimiento' => '', 'direccion' => ''], null);
    $inc = Incident::create(['fecha_hecho' => gmdate('Y-m-d H:i:s'), 'propiedad_id' => $pid, 'ambiente_id' => $rid, 'reserva_id' => null,
        'categoria' => 'dano', 'descripcion' => 'Se rompió la puerta del ambiente de prueba; lo vio el conserje.', 'danos' => '', 'medidas' => ''], $uid);
    $expect = static function (callable $fn, string $key): bool {
        try { $fn(); return false; } catch (DomainException $e) { return str_starts_with($e->getMessage(), $key); }
    };
    $summary = 'El 10/12 rompió la puerta del ambiente; constatado con testigo.';
    check('Incidente: queda registrado al reportarlo, sin investigación previa', Incident::find($inc)['estado'] === 'validado');
    check('Incidente: anular exige motivo', $expect(fn () => SecurityService::changeIncidentState(Incident::find($inc), 'desestimado', 'corto', $uid), 'incidents.err_dismiss_reason'));
    check('Alerta: la persona debe estar involucrada', $expect(fn () => SecurityService::proposeAlert(Incident::find($inc), $gid6, 'incidente_documentado', $summary, false, $uid), 'alerts.err_not_involved'));
    Incident::addPerson($inc, $gid6, 'involucrado');
    check('Alerta: riesgo alto exige evidencia', $expect(fn () => SecurityService::proposeAlert(Incident::find($inc), $gid6, 'riesgo_alto_validado', $summary, false, $uid), 'alerts.err_needs_evidence'));
    check('Alerta: el resumen debe describir hechos (largo mínimo)', $expect(fn () => SecurityService::proposeAlert(Incident::find($inc), $gid6, 'incidente_documentado', 'malo', false, $uid), 'alerts.err_summary'));
    $al = SecurityService::proposeAlert(Incident::find($inc), $gid6, 'incidente_documentado', $summary, false, $uid);
    check('Alerta: nace propuesta y con alcance en la propiedad del hecho', Alert::find($al)['estado'] === 'propuesta' && (int) Alert::find($al)['propiedad_alcance_id'] === $pid);
    $b6 = BookingService::create(array_merge($base, ['titular_id' => $gid6, 'fecha_ingreso' => hoy(50), 'fecha_salida' => hoy(52), 'noches' => 2,
        'tarifa_noche' => 100, 'total' => 200, 'estado' => 'confirmada']), null);
    check('Aviso: una alerta propuesta no se muestra en el check-in', SecurityService::noticesForBooking(Booking::find($b6)) === []);
    check('Alerta: nadie aprueba su propia propuesta', $expect(fn () => SecurityService::approveAlert(Alert::find($al), $uid), 'alerts.err_self_approve'));
    try {
        Database::query('UPDATE alerta SET aprobada_por = creada_por WHERE id = ?', [$al]);
        check('Alerta: la base impide que propone y aprueba sean la misma persona', false);
    } catch (PDOException) {
        check('Alerta: la base impide que propone y aprueba sean la misma persona', true);
    }
    SecurityService::approveAlert(Alert::find($al), $uid2);
    check('Alerta: aprobada por otra persona queda vigente con revisión y vencimiento', Alert::find($al)['estado'] === 'vigente' && Alert::find($al)['vence_en'] !== null);
    $notices = SecurityService::noticesForBooking(Booking::find($b6));
    $blk = array_column(StayService::checkinBlockers(Booking::find($b6), Booking::guests($b6), Room::find($rid)), 0);
    check('Aviso: se muestra en el check-in y pide registrar que se vio', count($notices) === 1 && in_array('stays.err_alert_review', $blk, true));
    SecurityService::markNoticesSeen(Booking::find($b6), 'consultado', $uid);
    $blk = array_column(StayService::checkinBlockers(Booking::find($b6), Booking::guests($b6), Room::find($rid)), 0);
    check('Aviso: visto, ya no frena el check-in (nunca lo bloquea)', !in_array('stays.err_alert_review', $blk, true));
    $last = Database::fetch('SELECT id FROM alerta_historial WHERE alerta_id = ? ORDER BY id DESC LIMIT 1', [$al]);
    try {
        Database::query('UPDATE alerta_historial SET motivo = ? WHERE id = ?', ['x', $last['id']]);
        check('Alerta: el historial no admite cambios', false);
    } catch (PDOException) {
        check('Alerta: el historial no admite cambios', true);
    }
    check('Alerta: no se duplica una alerta abierta por el mismo incidente', $expect(fn () => SecurityService::proposeAlert(Incident::find($inc), $gid6, 'observacion', 'Observación menor validada sobre el uso del ambiente.', false, $uid), 'alerts.err_duplicate'));
    $ap = SecurityService::fileAppeal($gid6, Alert::find($al), 'presencial', 'La persona afirma que la puerta ya estaba dañada.', $uid);
    check('Impugnación: deja la alerta en revisión y con plazo', Alert::find($al)['estado'] === 'en_revision' && RightsRequest::appeal($ap)['plazo'] >= hoy());
    SecurityService::resolveAppeal(RightsRequest::appeal($ap), 'retirada', 'Las fotos de ingreso muestran daño previo; se retira.', null, null, $uid2);
    check('Impugnación: resuelta con retiro, la alerta deja de mostrarse', Alert::find($al)['estado'] === 'retirada'
        && SecurityService::noticesForBooking(Booking::find($b6)) === [] && RightsRequest::appeal($ap)['estado'] === 'resuelta');

    // Entrega 7: limpieza con inspección, mantenimiento y visitas (también dentro de una transacción revertida)
    Database::query("UPDATE ambiente SET estado = 'disponible' WHERE id = ?", [$rid]);
    $tpl = (int) Database::insert("INSERT INTO checklist_plantilla (nombre, tipo_ambiente, activo, creado_en) VALUES ('Prueba', 'departamento', 1, UTC_TIMESTAMP())");
    $it1 = (int) Database::insert("INSERT INTO checklist_item (plantilla_id, texto, orden, obligatorio) VALUES (?, 'Baño', 1, 1)", [$tpl]);
    $it2 = (int) Database::insert("INSERT INTO checklist_item (plantilla_id, texto, orden, obligatorio) VALUES (?, 'Plantas', 2, 0)", [$tpl]);
    $tk = OperationsService::createTask(['ambiente_id' => $rid, 'tipo' => 'repaso', 'plantilla_id' => '', 'asignado_a' => $uid, 'programada' => hoy(), 'prioridad' => 'normal', 'observaciones' => '', 'reserva_id' => null], $uid2);
    check('Limpieza: usa la lista del tipo de ambiente y pone el ambiente en limpieza', (int) Cleaning::find($tk)['plantilla_id'] === $tpl && Room::find($rid)['estado'] === 'limpieza');
    check('Limpieza: el personal solo ve sus tareas', count(Cleaning::board([$pid], $uid, hoy())) === 1 && count(Cleaning::board([$pid], $uid2, hoy())) === 0);
    OperationsService::start(Cleaning::find($tk), $uid);
    check('Limpieza: un ítem obligatorio sin marcar exige explicación', $expect(fn () => OperationsService::finish(Cleaning::find($tk), [$it2 => ['cumplido' => '1']], null, $uid), 'cleaning.err_checklist'));
    OperationsService::finish(Cleaning::find($tk), [$it1 => ['cumplido' => '1']], null, $uid);
    check('Limpieza: al terminar, el ambiente queda en inspección (no disponible)', Cleaning::find($tk)['estado'] === 'terminada' && Room::find($rid)['estado'] === 'inspeccion');
    check('Limpieza: devolver exige nota', $expect(fn () => OperationsService::inspect(Cleaning::find($tk), false, '', $uid2), 'cleaning.err_reject_note'));
    OperationsService::inspect(Cleaning::find($tk), false, 'Falta el espejo', $uid2);
    check('Limpieza: devuelta vuelve a curso y el ambiente a limpieza', Cleaning::find($tk)['estado'] === 'en_curso' && Room::find($rid)['estado'] === 'limpieza');
    OperationsService::finish(Cleaning::find($tk), [$it1 => ['cumplido' => '1']], null, $uid);
    OperationsService::inspect(Cleaning::find($tk), true, '', $uid2);
    check('Limpieza: la inspección aprobada deja el ambiente disponible', Cleaning::find($tk)['estado'] === 'aprobada' && Room::find($rid)['estado'] === 'disponible');
    $ord = OperationsService::openOrder(['ambiente_id' => $rid, 'origen' => 'manual', 'incidente_id' => '', 'prioridad' => 'alta',
        'descripcion' => 'Fuga de agua bajo el lavaplatos.', 'asignado_a' => '', 'programada' => hoy(), 'bloquea_ambiente' => '1'], $uid2);
    check('Mantenimiento: una orden que bloquea pone el ambiente en mantenimiento', Room::find($rid)['estado'] === 'mantenimiento');
    check('Mantenimiento: cerrar exige describir la solución', $expect(fn () => OperationsService::resolveOrder(Maintenance::find($ord), 'ok', null, null, $uid), 'maintenance.err_solution'));
    OperationsService::resolveOrder(Maintenance::find($ord), 'Se cambió el sifón y se probó sin fugas.', 35.5, 'USD', $uid);
    $rep = Cleaning::openForRoom($rid);
    check('Mantenimiento: al resolver, el ambiente vuelve a limpieza con una tarea de repaso', Room::find($rid)['estado'] === 'limpieza' && $rep !== null && $rep['tipo'] === 'repaso');
    $vis = Visit::create(['persona_id' => $gid6 ?? $uid, 'tipo' => 'visitante', 'propiedad_id' => $pid, 'ambiente_destino_id' => $rid, 'reserva_id' => '',
        'autoriza_persona_id' => '', 'empresa' => '', 'motivo' => 'Prueba', 'credencial_temporal' => '', 'hora_limite' => gmdate('Y-m-d H:i:s', time() - 60), 'observaciones' => ''], $uid);
    check('Visitas: figura dentro y con permanencia vencida', Visit::isInside((int) Visit::find($vis)['persona_id'], $pid) && Visit::countOverdue([$pid]) === 1);
    Visit::checkOut($vis, null, $uid);
    check('Visitas: al registrar la salida deja de figurar dentro', !Visit::isInside((int) Visit::find($vis)['persona_id'], $pid) && Visit::countOverdue([$pid]) === 0);

    // Entrega 8: finanzas. Se usa la moneda de prueba XTS (ISO 4217) para no mezclarse con datos reales.
    $b8 = BookingService::create(array_merge($base, ['titular_id' => $gid6, 'fecha_ingreso' => hoy(60), 'fecha_salida' => hoy(62), 'noches' => 2,
        'tarifa_noche' => 100, 'total' => 200, 'estado' => 'confirmada', 'moneda' => 'XTS']), null);
    Database::query("UPDATE reserva SET estado = 'en_alojamiento' WHERE id = ?", [$b8]);
    Payment::add($b8, 'anticipo', 50, 'XTS', 'efectivo', null, $uid);
    Payment::add($b8, 'pago', 30, 'XTS', 'tarjeta', 'voucher 1', $uid);
    Payment::add($b8, 'deposito', 20, 'XTS', 'efectivo', null, $uid);
    Payment::add($b8, 'reembolso', 5, 'XTS', 'efectivo', null, $uid);
    $voided = Payment::add($b8, 'pago', 999, 'XTS', 'efectivo', null, $uid);
    Database::query('UPDATE pago SET anulado_en = UTC_TIMESTAMP(), anulado_por = ?, motivo_anulacion = ? WHERE id = ?', [$uid, 'prueba', $voided]);
    Charge::add($b8, 'Toalla faltante', 'faltante', 10, 'XTS', $uid);
    $col = Finance::collected(hoy(), hoy(), 'XTS', null);
    check('Finanzas: cobrado neto = anticipos + pagos − reembolsos (sin anulados ni garantías)', $col['ingresos'] == 80.0 && $col['reembolsos'] == 5.0 && $col['neto'] == 75.0 && $col['depositos'] == 20.0);
    check('Finanzas: la serie diaria suma lo mismo que el total', round(array_sum(Finance::collectedByDay(hoy(-3), hoy(), 'XTS', null)), 2) == 75.0);
    $recv = array_values(array_filter(Finance::receivables('XTS', null), static fn ($r) => (int) $r['id'] === $b8));
    $sum8 = Payment::summary(Booking::find($b8));
    check('Finanzas: saldo por cobrar = alojamiento + cargos − cobrado (igual que en la reserva)', count($recv) === 1
        && round($recv[0]['total_cuenta'] - $recv[0]['cobrado'], 2) == 135.0 && $sum8['saldo'] == 135.0);
    $methods = Finance::byMethod(hoy(), hoy(), 'XTS', null);
    check('Finanzas: cobrado por medio de pago', ($methods['efectivo'] ?? 0) == 45.0 && ($methods['tarjeta'] ?? 0) == 30.0);
    check('Finanzas: garantía en custodia hasta devolverla', round(array_sum(array_column(Finance::depositsHeld('XTS', null), 'retenido')), 2) == 20.0);
    Payment::add($b8, 'devolucion_deposito', 20, 'XTS', 'efectivo', null, $uid);
    check('Finanzas: devuelta la garantía, deja de figurar', Finance::depositsHeld('XTS', null) === []);
    $n8 = Finance::nights(hoy(60), hoy(61), 'XTS', null);
    check('Finanzas: noches ocupadas e ingreso por alojamiento del período', $n8['noches_moneda'] === 2 && array_sum($n8['ingreso']) == 200.0
        && array_sum($n8['ocupadas']) >= 2);
    $cash = Finance::cashDay(hoy(), $uid, 'XTS');
    check('Caja: efectivo esperado = cobros − reembolsos − garantías devueltas en efectivo', $cash['efectivo'] == 45.0 && $cash['otros'] == 30.0);
    $cl = Finance::saveClosing(hoy(), $uid, 'XTS', $cash['efectivo'], 40, $cash['otros'], 'Faltan 5', $uid);
    check('Caja: el cierre guarda la diferencia', (float) Finance::closing(hoy(), $uid, 'XTS')['diferencia'] == -5.0 && $cl > 0);
    try {
        Finance::saveClosing(hoy(), $uid, 'XTS', 0, 0, 0, null, $uid);
        check('Caja: no se cierra dos veces el mismo día', false);
    } catch (PDOException) {
        check('Caja: no se cierra dos veces el mismo día', true);
    }

    // Entrega 9: retención, reportes y respaldos
    $num9 = 'T9' . strtoupper(bin2hex(random_bytes(4)));
    $gid9 = Guest::create(['nombres' => 'Prueba', 'apellidos' => 'Retención ' . $num9, 'tipo_documento_id' => $tipo4, 'numero_documento' => $num9,
        'pais_emisor' => 'BO', 'nacionalidad' => 'BO', 'fecha_nacimiento' => '', 'direccion' => ''], null);
    Database::query("UPDATE persona SET creado_en = UTC_TIMESTAMP() - INTERVAL 8 YEAR, observaciones = 'nota interna' WHERE id = ?", [$gid9]);
    Database::query("UPDATE persona SET creado_en = UTC_TIMESTAMP() - INTERVAL 8 YEAR WHERE id = ?", [$gid6]);
    $cand = RetentionService::candidates('huespedes', 60);
    check('Retención: candidata la persona sin actividad pasado el plazo', in_array($gid9, $cand, true));
    check('Retención: nunca quien tiene una reserva activa o futura', !in_array($gid6, $cand, true));
    check('Retención: observaciones vencidas detectadas', in_array($gid9, RetentionService::candidates('observaciones', 12), true));
    check('Retención: desactivada no se ejecuta', $expect(fn () => RetentionService::run('manual', $uid), 'retention.err_inactive'));
    RetentionService::anonymize($gid9);
    $an = Guest::find($gid9);
    check('Retención: anonimizar quita nombre, documento y contacto', $an['nombres'] === 'Persona' && $an['numero_documento'] === 'ANONIMO-' . $gid9
        && $an['observaciones'] === null && $an['anonimizado_en'] !== null && !Guest::findDuplicate($tipo4, 'BO', $num9));
    check('Retención: una persona anonimizada no vuelve a ser candidata', !in_array($gid9, RetentionService::candidates('huespedes', 60), true));
    $repOk = true;
    foreach (array_keys(ReportService::REPORTS) as $rc) {
        $rep = ReportService::run($rc, ['desde' => hoy(-30), 'hasta' => hoy(70), 'propiedad' => 0], null);
        foreach ($rep['rows'] as $row) {
            $repOk = $repOk && count($row) === count($rep['columns']);
        }
    }
    check('Reportes: los 9 reportes generan filas con todas sus columnas', $repOk);
    $cob = ReportService::run('cobros', ['desde' => hoy(), 'hasta' => hoy(), 'propiedad' => 0], null);
    $xts = array_filter($cob['rows'], static fn ($r) => $r[8] === 'XTS' && $r[9] === '');
    check('Reportes: cobros con reembolsos en negativo suman el neto', round(array_sum(array_column($xts, 7)), 2) == 75.0);

    // Entrega 10: alojar ahora (sin reserva) y mostrador
    $r10 = Room::create($pid, $code, '910', ['tipo' => 'departamento', 'capacidad_max' => 2, 'camas' => 1, 'banos' => 1], null);
    $r11 = Room::create($pid, $code, '911', ['tipo' => 'departamento', 'capacidad_max' => 2, 'camas' => 1, 'banos' => 1], null);
    $room10 = Room::find($r10);
    $q10 = PricingService::quote($room10, hoy(), hoy(2));
    $night10 = $q10['ok'] ? round($q10['total'] / 2, 2) : 100.0;
    $num10 = 'T10' . strtoupper(bin2hex(random_bytes(3)));
    $w = ['noches' => 2, 'personas' => 1, 'precio_noche' => $night10, 'cobro' => $night10, 'metodo' => 'efectivo', 'motivo_precio' => $q10['ok'] ? '' : 'sin tarifa',
        'documento_visto' => '1', 'consentimiento' => '1', 'huesped_id' => 0, 'nombres' => 'Ana', 'apellidos' => 'Mostrador ' . $num10,
        'tipo_documento_id' => $tipo4, 'numero_documento' => $num10, 'pais_emisor' => 'BO', 'nacionalidad' => 'BO', 'genero' => 'femenino', 'telefono' => ''];
    check('Alojar ahora: exige marcar que se vio el documento', $expect(fn () => FrontDeskService::walkIn($room10, array_merge($w, ['documento_visto' => '']), $uid), 'desk.err_document_seen'));
    check('Alojar ahora: un precio distinto a la tarifa pide motivo', !$q10['ok'] || $expect(fn () => FrontDeskService::walkIn($room10, array_merge($w, ['precio_noche' => $night10 + 7]), $uid), 'desk.err_price_reason'));
    check('Alojar ahora: no se cobra más que el total', $expect(fn () => FrontDeskService::walkIn($room10, array_merge($w, ['cobro' => $night10 * 3]), $uid), 'desk.err_payment'));
    $wr = FrontDeskService::walkIn($room10, $w, $uid);
    $b10 = Booking::find($wr['reserva']);
    check('Alojar ahora: crea huésped, reserva de hoy, cobro y check-in en un paso', $wr['alojado'] && $b10['estado'] === 'en_alojamiento'
        && $b10['fecha_ingreso'] === hoy() && $b10['fecha_salida'] === hoy(2) && Room::find($r10)['estado'] === 'ocupado'
        && Consent::isCurrent((int) $b10['titular_id']));
    check('Alojar ahora: el saldo pendiente es el total menos lo cobrado', (FrontDeskService::balances([$wr['reserva']])[$wr['reserva']] ?? -1) == round($night10, 2));
    check('Alojar ahora: la misma persona no se registra dos veces', $expect(fn () => FrontDeskService::walkIn(Room::find($r11), $w, $uid), 'desk.err_duplicate'));
    check('Mostrador: la habitación ocupada ya no figura como libre', !in_array($r10, array_map('intval', array_column(FrontDeskService::freeTonight($pid), 'id')), true)
        && in_array($r11, array_map('intval', array_column(FrontDeskService::freeTonight($pid), 'id')), true));
    $wr2 = FrontDeskService::walkIn(Room::find($r11), array_merge($w, ['huesped_id' => (int) $b10['titular_id'], 'personas' => 2, 'noches' => 1, 'cobro' => 0]), $uid);
    check('Alojar ahora: con acompañantes deja la reserva lista y pide completar la llegada', !$wr2['alojado'] && Booking::find($wr2['reserva'])['estado'] === 'confirmada');
    $board = array_merge(...array_values(FrontDeskService::board($pid)));
    $tile = array_values(array_filter($board, static fn ($r) => (int) $r['id'] === $r10))[0] ?? null;
    $tile2 = array_values(array_filter($board, static fn ($r) => (int) $r['id'] === $r11))[0] ?? null;
    $gidR = (int) $b10['titular_id'];
    check('Consulta: buscar por número de documento con espacios o minúsculas encuentra a la persona',
        in_array($gidR, array_map('intval', array_column(Guest::search(' ' . strtolower(substr($num10, 0, 4)) . ' ' . substr($num10, 4), 1)[0], 'id')), true));
    check('Consulta: sin antecedentes comprobados el nivel es "ninguno"', GuestRiskService::forPerson($gidR)['nivel'] === 'ninguno');
    $incR = Incident::create(['fecha_hecho' => gmdate('Y-m-d H:i:s'), 'propiedad_id' => $pid, 'ambiente_id' => $r10, 'reserva_id' => null,
        'categoria' => 'dano', 'descripcion' => 'Rompió el espejo del baño; lo vio el personal de limpieza.', 'danos' => '', 'medidas' => ''], $uid);
    Incident::addPerson($incR, $gidR, 'involucrado');
    check('Consulta: un incidente registrado aparece como antecedente al instante', GuestRiskService::forPerson($gidR)['nivel'] === 'incidente' && GuestRiskService::forPerson($gidR)['validados'] === 1);
    check('Consulta: un incidente no grave no convierte a la persona en huésped de riesgo', !GuestRiskService::isRisk($gidR));
    $r12 = Room::create($pid, $code, '912', ['tipo' => 'departamento', 'capacidad_max' => 2, 'camas' => 1, 'banos' => 1], null);
    $tk12 = OperationsService::createTask(['ambiente_id' => $r12, 'tipo' => 'repaso', 'plantilla_id' => '', 'asignado_a' => null, 'programada' => hoy(), 'prioridad' => 'normal', 'observaciones' => '', 'reserva_id' => null], $uid);
    check('Limpieza: una habitación "en limpieza" sigue libre para alojar', Room::find($r12)['estado'] === 'limpieza'
        && in_array($r12, array_map('intval', array_column(FrontDeskService::freeTonight($pid), 'id')), true));
    $wr3 = FrontDeskService::walkIn(Room::find($r12), array_merge($w, ['huesped_id' => $gidR, 'noches' => 1, 'cobro' => 0]), $uid);
    check('Limpieza: al alojar se cierra la limpieza pendiente y la habitación queda ocupada', $wr3['alojado'] && Room::find($r12)['estado'] === 'ocupado'
        && Cleaning::find($tk12)['estado'] === 'cancelada');
    // Incidente grave: huésped de riesgo
    $num11 = 'T11' . strtoupper(bin2hex(random_bytes(3)));
    $gidX = Guest::create(['nombres' => 'Riesgo', 'apellidos' => 'Prueba ' . $num11, 'tipo_documento_id' => $tipo4, 'numero_documento' => $num11,
        'pais_emisor' => 'BO', 'nacionalidad' => 'BO', 'fecha_nacimiento' => '', 'direccion' => ''], null);
    Consent::record($gidX, 'presencial', $uid);
    $incX = Incident::create(['fecha_hecho' => gmdate('Y-m-d H:i:s'), 'propiedad_id' => $pid, 'ambiente_id' => null, 'reserva_id' => null, 'grave' => '1',
        'categoria' => 'agresion', 'descripcion' => 'Golpeó al conserje en la recepción; lo vieron dos personas.', 'danos' => '', 'medidas' => ''], $uid);
    Incident::addPerson($incX, $gidX, 'involucrado');
    check('Riesgo: un incidente grave marca a la persona como huésped de riesgo', GuestRiskService::isRisk($gidX) && GuestRiskService::forPerson($gidX)['nivel'] === 'riesgo');
    $r13 = Room::create($pid, $code, '913', ['tipo' => 'departamento', 'capacidad_max' => 2, 'camas' => 1, 'banos' => 1], null);
    $wX = array_merge($w, ['huesped_id' => $gidX, 'noches' => 1, 'cobro' => 0]);
    check('Riesgo: no se aloja sin la aceptación del propietario', $expect(fn () => FrontDeskService::walkIn(Room::find($r13), $wX, $uid), 'risk.err_need_acceptance')
        && !Database::value("SELECT COUNT(*) FROM reserva WHERE ambiente_id = ?", [$r13]));
    $wrX = FrontDeskService::walkIn(Room::find($r13), array_merge($wX, ['acepta_confirmo' => '1', 'acepta_responsable' => 'Don Propietario', 'acepta_medio' => 'telefono']), $uid);
    check('Riesgo: con la aceptación del propietario se aloja y queda registrada', $wrX['alojado'] && count(GuestRiskService::acceptances($wrX['reserva'])) === 1);
    $bX = BookingService::create(array_merge($base, ['titular_id' => $gidX, 'ambiente_id' => $r13, 'fecha_ingreso' => hoy(20), 'fecha_salida' => hoy(21), 'noches' => 1,
        'tarifa_noche' => 10, 'total' => 10, 'estado' => 'confirmada']), null);
    check('Riesgo: en una llegada con reserva, el check-in queda bloqueado hasta la aceptación', in_array('stays.err_risk_guest', array_column(
        StayService::checkinBlockers(Booking::find($bX), Booking::guests($bX), Room::find($r13)), 0), true));
    SecurityService::changeIncidentState(Incident::find($incX), 'desestimado', 'Se cargó en la persona equivocada.', $uid);
    check('Riesgo: si el incidente se anula, deja de ser huésped de riesgo', !GuestRiskService::isRisk($gidX));
    check('Mostrador: cada habitación muestra quién está, cuánto debe y quién llega', $tile && $tile['estadia'] && (float) $tile['estadia']['saldo'] == round($night10, 2)
        && $tile2 && $tile2['llegada'] && (int) $tile2['llegada']['id'] === $wr2['reserva']);
    $pdo->rollBack();
    check('Pruebas de seguridad y operaciones revertidas sin dejar datos', !Database::value('SELECT COUNT(*) FROM persona WHERE id = ?', [$gid6]));

    // Entrega 9: archivos Excel, PDF y cifrado de respaldos (sin tocar la base)
    $xlsx = XlsxWriter::build('Prueba', [['Fecha', 'date'], ['Nombre', 'text'], ['Monto', 'money']], [['2026-12-01', 'Ñandú & <Cía>', 12.5], ['2026-12-02', '=1+1', -3]], ['Título'], 'America/La_Paz');
    $tmpx = tempnam(sys_get_temp_dir(), 'tx');
    file_put_contents($tmpx, $xlsx);
    $zx = new ZipArchive();
    $okx = $zx->open($tmpx) === true;
    $sheet = $okx ? (string) $zx->getFromName('xl/worksheets/sheet1.xml') : '';
    $okx = $okx && simplexml_load_string($sheet) !== false && str_contains($sheet, 'Ñandú &amp; &lt;Cía&gt;') && str_contains($sheet, '<v>12.5</v>') && str_contains($sheet, '<v>46357</v>')
        && str_contains($sheet, 't="inlineStr"><is><t xml:space="preserve">=1+1');
    $zx->close();
    unlink($tmpx);
    check('Excel: XML válido, fechas como número, montos numéricos y fórmulas tratadas como texto', $okx);
    $pdf = PdfWriter::table([['Nombre', false], ['Monto', true]], array_fill(0, 120, ['Peña (año) \\ ñ', '1.234,50']), ['Título', 'Subtítulo'], 'pie');
    preg_match('/startxref\n(\d+)\n/', $pdf, $mx);
    check('PDF: estructura válida, varias páginas y referencias correctas', str_starts_with($pdf, '%PDF-1.4') && isset($mx[1]) && substr($pdf, (int) $mx[1], 4) === 'xref'
        && (int) preg_match_all('#/Type /Page /#', $pdf) >= 2);
    $tmpDir = BackupService::tempDir();
    $plain = random_bytes(3 * 1048576 + 123);
    file_put_contents($tmpDir . '/a', $plain);
    BackupService::encryptFile($tmpDir . '/a', $tmpDir . '/a.hbk');
    BackupService::decryptFile($tmpDir . '/a.hbk', $tmpDir . '/b');
    check('Respaldo: cifrado por bloques ida y vuelta', file_get_contents($tmpDir . '/b') === $plain && !str_contains((string) file_get_contents($tmpDir . '/a.hbk'), substr($plain, 0, 64)));
    $raw = (string) file_get_contents($tmpDir . '/a.hbk');
    $raw[2000000] = chr(ord($raw[2000000]) ^ 1);
    file_put_contents($tmpDir . '/c.hbk', $raw);
    $tamper = false;
    try { BackupService::decryptFile($tmpDir . '/c.hbk', $tmpDir . '/d'); } catch (RuntimeException) { $tamper = true; }
    file_put_contents($tmpDir . '/e.hbk', substr((string) file_get_contents($tmpDir . '/a.hbk'), 0, 1048576 + 200));
    $cut = false;
    try { BackupService::decryptFile($tmpDir . '/e.hbk', $tmpDir . '/f'); } catch (RuntimeException) { $cut = true; }
    check('Respaldo: detecta un archivo alterado o cortado', $tamper && $cut);
    $counts = BackupService::dumpDatabase(Database::pdo(), $tmpDir . '/db.sql');
    $lines = array_filter(file($tmpDir . '/db.sql', FILE_IGNORE_NEW_LINES), static fn ($l) => $l !== '' && !str_starts_with($l, '--'));
    check('Respaldo: el volcado incluye todas las tablas, una sentencia INSERT por línea', $counts['persona'] === (int) Database::value('SELECT COUNT(*) FROM persona')
        && $counts['auditoria'] > 0 && !array_filter($lines, static fn ($l) => !str_starts_with($l, 'INSERT INTO `')));
    BackupService::removeDir($tmpDir);

    // limpieza
    FileVault::delete($fid);
    Database::query('DELETE FROM usuario WHERE id = ?', [$uid]);
    Database::query('DELETE FROM ambiente WHERE propiedad_id = ?', [$pid]);
    Database::query('DELETE FROM propiedad WHERE id = ?', [$pid]);
}

echo PHP_EOL . "Resultado: $passed correctas, $failed fallidas" . PHP_EOL;
exit($failed === 0 ? 0 : 1);
