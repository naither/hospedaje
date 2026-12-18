<?php
declare(strict_types=1);

namespace Api;

use Core\Auth;
use Core\Response;

/**
 * Estado de la sesión, consultado por assets/js/app.js cada minuto para avisar
 * antes de que expire. No renueva el tiempo de inactividad (ruta "passive").
 */
final class SessionApi
{
    public function status(): void
    {
        Response::json(['activo' => true, 'restante' => max(0, Auth::secondsLeft())]);
    }
}
