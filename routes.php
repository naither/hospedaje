<?php
/**
 * Rutas de la aplicación. Formato:
 *   $router->get|post(ruta, 'Controlador@acción', permiso|null, opciones)
 * El enrutador verifica sesión, CSRF y permiso antes de llamar al controlador.
 *
 * @var Core\Router $router
 */
declare(strict_types=1);

$guest   = ['auth' => false, 'guest' => true];
$pending = ['allow_pending' => true];

// Acceso
$router->get('/login', 'AuthController@showLogin', null, $guest);
$router->post('/login', 'AuthController@login', null, $guest);
$router->get('/login/2fa', 'AuthController@showTwoFactor', null, $guest);
$router->post('/login/2fa', 'AuthController@verifyTwoFactor', null, $guest);
$router->post('/logout', 'AuthController@logout', null, $pending);

// Panel
$router->get('/', 'DashboardController@index');

// Perfil propio (accesible aunque falte cambiar la contraseña o activar 2FA)
$router->get('/perfil', 'ProfileController@show', null, $pending);
$router->post('/perfil/password', 'ProfileController@changePassword', null, $pending);
$router->post('/perfil/idioma', 'ProfileController@changeLanguage', null, $pending);
$router->get('/perfil/2fa', 'ProfileController@twoFactor', null, $pending);
$router->post('/perfil/2fa', 'ProfileController@enableTwoFactor', null, $pending);
$router->post('/perfil/2fa/nueva', 'ProfileController@newTwoFactorSecret', null, $pending);
$router->post('/perfil/2fa/desactivar', 'ProfileController@disableTwoFactor');
$router->post('/perfil/sesiones/cerrar', 'ProfileController@closeOtherSessions');

// Propiedades y sectores (entrega 2)
$router->get('/propiedades', 'PropertyController@index', 'propiedades.ver');
$router->get('/propiedades/nueva', 'PropertyController@create', 'propiedades.gestionar');
$router->post('/propiedades', 'PropertyController@store', 'propiedades.gestionar');
$router->get('/propiedades/{id}', 'PropertyController@show', 'propiedades.ver');
$router->get('/propiedades/{id}/editar', 'PropertyController@edit', 'propiedades.gestionar');
$router->post('/propiedades/{id}', 'PropertyController@update', 'propiedades.gestionar');
$router->post('/propiedades/{id}/sectores', 'PropertyController@storeSector', 'propiedades.gestionar');
$router->post('/propiedades/{id}/fotos', 'PropertyController@uploadPhotos', 'propiedades.gestionar');
$router->post('/sectores/{id}', 'PropertyController@updateSector', 'propiedades.gestionar');
$router->post('/sectores/{id}/eliminar', 'PropertyController@deleteSector', 'propiedades.gestionar');

// Ambientes (entrega 2)
$router->get('/ambientes', 'RoomController@index', 'ambientes.ver');
$router->get('/ambientes/nuevo', 'RoomController@create', 'ambientes.gestionar');
$router->post('/ambientes', 'RoomController@store', 'ambientes.gestionar');
$router->get('/ambientes/lote', 'RoomController@lot', 'ambientes.gestionar');
$router->post('/ambientes/lote', 'RoomController@storeLot', 'ambientes.gestionar');
$router->get('/ambientes/{id}', 'RoomController@show', 'ambientes.ver');
$router->post('/ambientes/{id}', 'RoomController@update', 'ambientes.gestionar');
$router->post('/ambientes/{id}/estado', 'RoomController@changeState', 'ambientes.gestionar');
$router->post('/ambientes/{id}/fotos', 'RoomController@uploadPhotos', 'ambientes.gestionar');
$router->post('/ambientes/{id}/eliminar', 'RoomController@delete', 'ambientes.gestionar');

// Archivos protegidos (el permiso se verifica según a qué pertenecen)
$router->get('/archivos/{id}', 'FileController@show');
$router->post('/fotos/{id}/eliminar', 'FileController@deletePhoto');

// Huéspedes (entrega 3)
$router->get('/huespedes', 'GuestController@index', 'huespedes.ver');
$router->get('/huespedes/nuevo', 'GuestController@create', 'huespedes.gestionar');
$router->post('/huespedes', 'GuestController@store', 'huespedes.gestionar');
$router->get('/huespedes/{id}', 'GuestController@show', 'huespedes.ver');
$router->get('/huespedes/{id}/editar', 'GuestController@edit', 'huespedes.gestionar');
$router->post('/huespedes/{id}', 'GuestController@update', 'huespedes.gestionar');
$router->post('/huespedes/{id}/consentimiento', 'GuestController@consent', 'huespedes.gestionar');
$router->post('/huespedes/{id}/documentos', 'GuestController@uploadDocument', 'huespedes.documentos');
$router->post('/documentos/{id}/eliminar', 'GuestController@deleteDocument', 'huespedes.documentos');
$router->get('/huespedes/{id}/ficha', 'GuestController@printSheet', 'huespedes.imprimir');

// Reservas y tarifas (entrega 4)
$router->get('/reservas', 'BookingController@index', 'reservas.ver');
$router->get('/reservas/calendario', 'BookingController@calendar', 'reservas.ver');
$router->get('/reservas/nueva', 'BookingController@create', 'reservas.gestionar');
$router->post('/reservas', 'BookingController@store', 'reservas.gestionar');
$router->get('/reservas/{id}', 'BookingController@show', 'reservas.ver');
$router->get('/reservas/{id}/editar', 'BookingController@edit', 'reservas.gestionar');
$router->post('/reservas/{id}', 'BookingController@update', 'reservas.gestionar');
$router->post('/reservas/{id}/estado', 'BookingController@changeState', 'reservas.gestionar');
$router->post('/reservas/{id}/huespedes', 'BookingController@addGuest', 'reservas.gestionar');
$router->post('/reservas/{id}/huespedes/quitar', 'BookingController@removeGuest', 'reservas.gestionar');
$router->post('/reservas/{id}/pagos', 'BookingController@addPayment', 'finanzas.cobrar');
$router->post('/pagos/{id}/anular', 'BookingController@voidPayment', 'finanzas.gestionar');
$router->post('/reservas/{id}/cargos', 'BookingController@addCharge', 'finanzas.cobrar');
$router->post('/cargos/{id}/anular', 'BookingController@voidCharge', 'finanzas.gestionar');
$router->get('/tarifas', 'RateController@index', 'finanzas.gestionar');
$router->post('/tarifas', 'RateController@store', 'finanzas.gestionar');
$router->post('/tarifas/{id}/estado', 'RateController@toggle', 'finanzas.gestionar');
$router->post('/temporadas', 'RateController@storeSeason', 'finanzas.gestionar');
$router->post('/temporadas/{id}/eliminar', 'RateController@deleteSeason', 'finanzas.gestionar');
$router->get('/api/disponibilidad', 'Api\\BookingApi@availability', 'reservas.gestionar');
$router->get('/api/huespedes', 'Api\\BookingApi@guests', 'huespedes.ver');
$router->get('/api/huespedes/verificar', 'Api\\BookingApi@verifyDocument', 'huespedes.ver');
$router->get('/consultar', 'SimpleController@lookup', 'huespedes.ver');

// Usuarios
$router->get('/usuarios', 'UserController@index', 'usuarios.ver');
$router->get('/usuarios/nuevo', 'UserController@create', 'usuarios.gestionar');
$router->post('/usuarios', 'UserController@store', 'usuarios.gestionar');
$router->get('/usuarios/{id}', 'UserController@edit', 'usuarios.gestionar');
$router->post('/usuarios/{id}', 'UserController@update', 'usuarios.gestionar');
$router->post('/usuarios/{id}/estado', 'UserController@toggleActive', 'usuarios.gestionar');
$router->post('/usuarios/{id}/password', 'UserController@resetPassword', 'usuarios.gestionar');
$router->post('/usuarios/{id}/2fa', 'UserController@resetTwoFactor', 'usuarios.gestionar');
$router->post('/usuarios/{id}/sesiones', 'UserController@closeSessions', 'usuarios.gestionar');

// Roles y permisos
$router->get('/roles', 'RoleController@index', 'roles.gestionar');
$router->get('/roles/nuevo', 'RoleController@create', 'roles.gestionar');
$router->post('/roles', 'RoleController@store', 'roles.gestionar');
$router->get('/roles/{id}', 'RoleController@edit', 'roles.gestionar');
$router->post('/roles/{id}', 'RoleController@update', 'roles.gestionar');

// Auditoría
$router->get('/auditoria', 'AuditController@index', 'auditoria.ver');
$router->post('/auditoria/verificar', 'AuditController@verify', 'auditoria.verificar');

// Configuración general y regional
$router->get('/configuracion', 'SettingsController@index', 'configuracion.ver');
$router->post('/configuracion', 'SettingsController@update', 'configuracion.gestionar');
$router->post('/configuracion/aviso', 'SettingsController@updateNotice', 'configuracion.gestionar');

// Check-in, check-out e inventario (entrega 5)
$router->get('/checkin', 'StayController@checkinIndex', 'checkin.operar');
$router->get('/checkin/{id}', 'StayController@checkin', 'checkin.operar');
$router->post('/checkin/{id}', 'StayController@doCheckin', 'checkin.operar');
$router->post('/checkin/{id}/riesgo', 'StayController@acceptRisk', 'checkin.operar');
$router->get('/checkin/{id}/constancia', 'StayController@certificate', 'reservas.ver');
$router->get('/checkout', 'StayController@checkoutIndex', 'checkout.operar');
$router->get('/checkout/{id}', 'StayController@checkout', 'checkout.operar');
$router->post('/checkout/{id}', 'StayController@doCheckout', 'checkout.operar');
$router->get('/checkout/{id}/acta', 'StayController@record', 'reservas.ver');
$router->get('/inventario', 'InventoryController@index', 'inventario.ver');
$router->get('/inventario/ambiente/{id}', 'InventoryController@room', 'inventario.ver');
$router->post('/inventario/ambiente/{id}/items', 'InventoryController@storeItem', 'inventario.gestionar');
$router->post('/inventario/ambiente/{id}/copiar', 'InventoryController@copyItems', 'inventario.gestionar');
$router->post('/inventario/items/{id}', 'InventoryController@updateItem', 'inventario.gestionar');
$router->post('/inventario/items/{id}/estado', 'InventoryController@toggleItem', 'inventario.gestionar');
$router->post('/inventario/ambiente/{id}/credenciales', 'InventoryController@storeCredential', 'llaves.gestionar');
$router->post('/credenciales/{id}/estado', 'InventoryController@credentialState', 'llaves.gestionar');

// Seguridad: incidentes, alertas y derechos (entrega 6)
$router->get('/seguridad', 'AlertController@dashboard', 'incidentes.reportar');
$router->get('/incidentes', 'IncidentController@index', 'incidentes.reportar');
$router->get('/incidentes/nuevo', 'IncidentController@create', 'incidentes.reportar');
$router->post('/incidentes', 'IncidentController@store', 'incidentes.reportar');
$router->get('/incidentes/{id}', 'IncidentController@show', 'incidentes.reportar');
$router->post('/incidentes/{id}/estado', 'IncidentController@changeState', 'incidentes.validar');
$router->post('/incidentes/{id}/grave', 'IncidentController@setGrave', 'incidentes.validar');
$router->post('/incidentes/{id}/personas', 'IncidentController@addPerson', 'incidentes.reportar');
$router->post('/incidentes/{id}/personas/quitar', 'IncidentController@removePerson', 'incidentes.validar');
$router->post('/incidentes/{id}/evidencias', 'IncidentController@addEvidence', 'incidentes.reportar');
$router->post('/incidentes/{id}/alertas', 'AlertController@propose', 'alertas.proponer');
$router->get('/alertas', 'AlertController@index', null);
$router->get('/alertas/{id}', 'AlertController@show', null);
$router->post('/alertas/{id}/aprobar', 'AlertController@approve', 'alertas.aprobar');
$router->post('/alertas/{id}/rechazar', 'AlertController@reject', 'alertas.aprobar');
$router->post('/alertas/{id}/retirar', 'AlertController@retire', null);
$router->post('/alertas/{id}/rectificar', 'AlertController@rectify', 'alertas.proponer');
$router->post('/alertas/{id}/revisar', 'AlertController@review', 'alertas.aprobar');
$router->post('/checkin/{id}/avisos', 'AlertController@seenAtCheckin', 'checkin.operar');
$router->get('/derechos', 'RightsController@index', 'derechos.recibir');
$router->get('/derechos/nueva', 'RightsController@create', 'derechos.recibir');
$router->post('/derechos', 'RightsController@store', 'derechos.recibir');
$router->get('/impugnaciones/{id}', 'RightsController@showAppeal', 'derechos.recibir');
$router->post('/impugnaciones/{id}/vincular', 'RightsController@linkAppeal', 'alertas.proponer');
$router->post('/impugnaciones/{id}/resolver', 'RightsController@resolveAppeal', 'derechos.resolver');
$router->get('/solicitudes/{id}', 'RightsController@showRequest', 'derechos.recibir');
$router->post('/solicitudes/{id}', 'RightsController@updateRequest', 'derechos.resolver');
$router->get('/huespedes/{id}/informe-datos', 'RightsController@accessReport', 'derechos.resolver');

// Operaciones: visitantes, limpieza y mantenimiento (entrega 7)
$router->get('/visitantes', 'VisitController@index', 'visitantes.ver');
$router->get('/visitantes/nuevo', 'VisitController@create', 'visitantes.gestionar');
$router->post('/visitantes', 'VisitController@store', 'visitantes.gestionar');
$router->post('/visitantes/{id}/salida', 'VisitController@checkOut', 'visitantes.gestionar');
$router->get('/limpieza', 'CleaningController@index', 'limpieza.ver');
$router->post('/limpieza', 'CleaningController@store', 'limpieza.gestionar');
$router->get('/limpieza/listas', 'CleaningController@templates', 'limpieza.gestionar');
$router->post('/limpieza/listas', 'CleaningController@storeTemplate', 'limpieza.gestionar');
$router->post('/limpieza/listas/{id}/items', 'CleaningController@addItem', 'limpieza.gestionar');
$router->post('/limpieza/listas/{id}/estado', 'CleaningController@toggleTemplate', 'limpieza.gestionar');
$router->post('/limpieza/items/{id}/estado', 'CleaningController@toggleItem', 'limpieza.gestionar');
$router->get('/limpieza/{id}', 'CleaningController@show', 'limpieza.ver');
$router->post('/limpieza/{id}/asignar', 'CleaningController@assign', 'limpieza.gestionar');
$router->post('/limpieza/{id}/iniciar', 'CleaningController@start', 'limpieza.ver');
$router->post('/limpieza/{id}/terminar', 'CleaningController@finish', 'limpieza.ver');
$router->post('/limpieza/{id}/inspeccion', 'CleaningController@inspect', 'limpieza.gestionar');
$router->post('/limpieza/{id}/cancelar', 'CleaningController@cancel', 'limpieza.gestionar');
$router->post('/limpieza/{id}/desperfecto', 'CleaningController@reportIssue', 'limpieza.ver');
$router->post('/limpieza/{id}/materiales', 'CleaningController@addMaterial', 'limpieza.ver');
$router->get('/mantenimiento', 'MaintenanceController@index', null);
$router->get('/mantenimiento/nueva', 'MaintenanceController@create', 'mantenimiento.ver');
$router->post('/mantenimiento', 'MaintenanceController@store', 'mantenimiento.ver');
$router->get('/mantenimiento/{id}', 'MaintenanceController@show', null);
$router->post('/mantenimiento/{id}/asignar', 'MaintenanceController@assign', 'mantenimiento.gestionar');
$router->post('/mantenimiento/{id}/iniciar', 'MaintenanceController@start', null);
$router->post('/mantenimiento/{id}/resolver', 'MaintenanceController@resolve', null);
$router->post('/mantenimiento/{id}/cancelar', 'MaintenanceController@cancel', 'mantenimiento.gestionar');
$router->post('/mantenimiento/{id}/materiales', 'MaintenanceController@addMaterial', null);

// Finanzas y caja (entrega 8)
$router->get('/finanzas', 'FinanceController@index', 'finanzas.ver');
$router->get('/finanzas/movimientos', 'FinanceController@movements', 'finanzas.ver');
$router->get('/finanzas/caja', 'FinanceController@cash', null);
$router->post('/finanzas/caja/cerrar', 'FinanceController@closeCash', null);

// Reportes, respaldos y retención (entrega 9)
$router->get('/reportes', 'ReportController@index', 'reportes.ver');
$router->get('/reportes/ver', 'ReportController@show', 'reportes.ver');
$router->get('/respaldos', 'BackupController@index', 'respaldos.gestionar');
$router->post('/respaldos', 'BackupController@store', 'respaldos.gestionar');
$router->post('/respaldos/configuracion', 'BackupController@settings', 'respaldos.gestionar');
$router->post('/respaldos/depurar', 'BackupController@purge', 'respaldos.gestionar');
$router->get('/respaldos/{id}/descargar', 'BackupController@download', 'respaldos.gestionar');
$router->post('/respaldos/{id}/verificar', 'BackupController@verify', 'respaldos.gestionar');

// Uso sencillo (entrega 10): mostrador, alojar ahora, recibos, ayuda y letra grande
$router->get('/resumen', 'DashboardController@summary', null);
$router->get('/mostrador/ambiente/{id}', 'FrontDeskController@room', 'reservas.ver');
$router->get('/alojar', 'FrontDeskController@walkInPick', 'reservas.gestionar');
$router->get('/alojar/{id}', 'FrontDeskController@walkInForm', 'reservas.gestionar');
$router->post('/alojar/{id}', 'FrontDeskController@walkInStore', 'reservas.gestionar');
$router->get('/pagos/{id}/recibo', 'SimpleController@receipt', 'reservas.ver');
$router->get('/ayuda', 'SimpleController@help', null);
$router->post('/preferencias/letra', 'SimpleController@fontSize', null);

// API interna (JSON)
$router->get('/api/sesion', 'Api\\SessionApi@status', null, ['passive' => true, 'allow_pending' => true]);
