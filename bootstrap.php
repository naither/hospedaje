<?php
/**
 * Arranque común para la web (public/index.php) y los scripts de consola.
 * Carga el autoloader, la configuración y los manejadores de errores.
 */
declare(strict_types=1);

define('BASE_PATH', __DIR__);

spl_autoload_register(static function (string $class): void {
    $map = [
        'Core\\'        => 'core/',
        'Controllers\\' => 'controllers/',
        'Models\\'      => 'models/',
        'Modules\\'     => 'modules/',
        'Api\\'         => 'api/',
    ];
    foreach ($map as $prefix => $dir) {
        if (str_starts_with($class, $prefix)) {
            $file = BASE_PATH . '/' . $dir . str_replace('\\', '/', substr($class, strlen($prefix))) . '.php';
            if (is_file($file)) {
                require $file;
            }
            return;
        }
    }
});

require BASE_PATH . '/core/helpers.php';

Core\Env::load(BASE_PATH . '/config/.env');
Core\Config::load(require BASE_PATH . '/config/app.php');

// La base de datos y PHP trabajan siempre en UTC; la interfaz convierte a la zona configurada.
date_default_timezone_set('UTC');
mb_internal_encoding('UTF-8');

$debug = (bool) Core\Config::get('app.debug', false);
ini_set('display_errors', $debug ? '1' : '0');
error_reporting(E_ALL);

set_error_handler(static function (int $severity, string $message, string $file, int $line): bool {
    if (!(error_reporting() & $severity)) {
        return false;
    }
    // Los avisos de obsolescencia de versiones nuevas de PHP se registran, pero no detienen el sistema.
    if ($severity === E_DEPRECATED || $severity === E_USER_DEPRECATED) {
        Core\Logger::info('Aviso de PHP ' . PHP_VERSION . ': ' . $message, ['archivo' => $file . ':' . $line]);
        return true;
    }
    throw new ErrorException($message, 0, $severity, $file, $line);
});

set_exception_handler(static function (Throwable $e) use ($debug): void {
    Core\Logger::error($e->getMessage(), [
        'archivo' => $e->getFile() . ':' . $e->getLine(),
        'traza'   => $e->getTraceAsString(),
    ]);
    if (PHP_SAPI === 'cli') {
        fwrite(STDERR, 'Error: ' . $e->getMessage() . PHP_EOL);
        exit(1);
    }
    if (!headers_sent()) {
        http_response_code(500);
    }
    if ($debug) {
        echo '<pre>' . htmlspecialchars((string) $e, ENT_QUOTES, 'UTF-8') . '</pre>';
    } else {
        echo Core\View::renderError(500);
    }
});
