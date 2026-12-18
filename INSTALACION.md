# Sistema de Gestión de Hospedajes — Entregas 1 a 10

Esta entrega deja funcionando la base sobre la que se montan los demás módulos:

- Inicio de sesión con contraseñas Argon2id, bloqueo tras 5 intentos fallidos (15 minutos) y cierre por inactividad (30 minutos, con aviso 2 minutos antes).
- Verificación en dos pasos con aplicación de autenticación: **desactivada por defecto**, para no depender de aplicaciones externas. Se puede activar en Configuración → Seguridad.
- Usuarios, los 9 roles del diseño y la matriz de permisos editable.
- Auditoría encadenada con hash: la base impide modificar o borrar registros y un botón verifica la integridad.
- Configuración internacional: país, idioma (español e inglés), zona horaria, formato de fecha, moneda base, otras monedas y nombre del identificador tributario.
- Interfaz Bootstrap 5 con menú lateral, adaptable a móvil. Bootstrap va incluido en el proyecto: funciona sin internet.

Los módulos de las entregas 2 a 9 aparecen en el menú deshabilitados, con su número de entrega.

## Entrega 2: propiedades y ambientes

- Propiedades de cualquier tipo (edificio, condominio, casa, cabaña, otro) con datos legales, contacto, administrador responsable, contacto de emergencia y fotografías.
- Pisos, bloques, torres o zonas, y ambientes (departamentos, habitaciones, estudios, casas, cabañas) con capacidad, camas, baños, tarifa referencial, propietario, servicios y fotos.
- **Crear varios:** genera de una vez los ambientes de varios pisos (piso 3, ambiente 4 → 304) y omite los números que ya existen.
- **Mapa de ocupación** por piso o bloque, con colores por estado: disponible, reservado, ocupado, en limpieza, en inspección, mantenimiento y fuera de servicio. Pasar a mantenimiento o fuera de servicio exige un motivo, que queda en la auditoría.
- **Propiedades asignadas por usuario:** en Usuarios → Editar se marcan las propiedades donde trabaja cada persona; sin marcar ninguna, trabaja en todas.
- Las fotografías se guardan cifradas en `uploads/` y solo se ven a través del sistema, con permiso.

## Entrega 3: huéspedes y expediente digital

- Ficha de cada huésped: nombres, documento (tipo, número y país emisor), nacionalidad, fecha de nacimiento, contacto, dirección y contacto de emergencia. Avisa si es menor de edad.
- **Sin duplicados:** tipo + país emisor + número identifican a la persona; si ya existe, el sistema abre su expediente. Detecta el mismo número aunque se escriba con puntos o guiones, y advierte si ya existe con otro país emisor.
- **Datos cifrados:** número de documento, fecha de nacimiento y dirección se guardan cifrados; la búsqueda por número funciona sin descifrar (número completo y exacto).
- **Fotos de identificación** (rostro, anverso y reverso del documento, otros) desde la **cámara** o desde un archivo, guardadas cifradas. La cámara del navegador funciona en `localhost` o con `https`; en el teléfono, "Elegir archivo" abre la cámara.
- **Acceso restringido:** quien no tiene el permiso "Ver documentos de identidad" ve el número enmascarado (•••891) y no ve fotos, fecha de nacimiento ni dirección. Cada consulta de un expediente completo queda en la auditoría.
- **Aviso de privacidad:** se muestra al registrar y se guarda la constancia con su versión. Se edita en Configuración; al cambiarlo sube la versión y el sistema pide informar de nuevo.
- **Ficha imprimible** con espacio para firmas; desde la ventana de impresión se puede guardar como PDF.

## Entrega 4: reservas y tarifas

- **Reservas** con titular, acompañantes, propiedad, ambiente, fechas y horas de ingreso y salida, canal (directo, Airbnb, Booking.com, Expedia, agencia u otro) y código del canal.
- **Ambientes libres con su precio:** al elegir fechas y cantidad de huéspedes, el formulario muestra solo los ambientes libres y el total calculado noche por noche.
- **Sin doble reserva:** la base de datos impide que dos reservas activas ocupen el mismo ambiente la misma noche. Se puede llegar el día que sale el anterior.
- **Tarifas:** reglas por ambiente o tipo de ambiente, por temporada o por fechas especiales, con mínimo de noches. Gana la regla más específica; sin reglas se usa el precio referencial del ambiente. El precio puede fijarse a mano con un motivo, que queda registrado.
- **Estados:** pendiente → confirmada → en preparación (automático la víspera de la llegada) → en alojamiento → finalizada; o cancelada / no presentado, con motivo obligatorio. Al cancelar se liberan las noches. El ingreso y la salida se registran en la entrega 5.
- **Cuenta de la reserva:** anticipos, pagos, reembolsos y garantía; saldo y estado de pago. Un cobro no se borra: se anula con motivo.
- **Calendario de ocupación** de 14 o 30 días por propiedad, historial de cambios de cada reserva, estadías en la ficha del huésped y llegadas/salidas de hoy en el panel.
- Horas de ingreso y salida predeterminadas en Configuración.

## Entrega 5: check-in, check-out, llaves e inventario

- **Inventario por ambiente** (menú Inventario): bienes con cantidad, estado y valor de reposición, y la opción de copiar los bienes de un ambiente igual.
- **Llaves y credenciales** (llaves, tarjetas, controles, códigos, dispositivos) con su historial de movimientos. Para los códigos se guarda solo una etiqueta, nunca el código secreto.
- **Check-in** en una sola pantalla: aviso de privacidad informado y documento original verificado para cada huésped, entrega de llaves e inventario al recibir. No se completa si falta algo, si la llegada aún no corresponde o si el ambiente no está listo. Genera la **constancia de ingreso** para firmar o guardar en PDF.
- **Check-out:** quién entrega el ambiente, inventario comparado con lo recibido (las diferencias se resaltan), devolución de llaves, cargos por daños, faltantes o llaves no devueltas, pago final y garantía (devolver o retener con motivo). Si queda saldo, pide el pago o un motivo. Genera el **acta de entrega**.
- El check-out deja el ambiente **en limpieza**, nunca directo en disponible. Se crea sola la tarea de limpieza de salida; al aprobar su inspección el ambiente queda disponible (entrega 7).
- **Cargos adicionales** en la cuenta de cada reserva (consumos, servicios), que se anulan con motivo y nunca se borran.
- Una salida anticipada libera las noches que quedan para que se puedan reservar.
- Todo el check-in y el check-out ocurre en una transacción: si algo falla, no queda nada a medias.

## Entrega 6: seguridad, alertas y derechos sobre los datos

- **Incidentes** (menú Seguridad e incidentes): cualquiera con permiso reporta hechos, con fotos como evidencia (guardadas cifradas). Quien solo reporta ve únicamente sus reportes. Seguridad investiga y **valida** (con la resolución escrita) o **desestima** (con el motivo).
- **El check-out documenta solo las diferencias**: si faltan bienes, hay daños o una llave no vuelve, se crea un incidente "reportado" vinculado a la reserva. No es una alerta.
- **Alertas con doble firma:** solo desde un incidente validado, sobre una persona "involucrada", con un resumen de hechos. Las propone seguridad y las aprueba otra persona (administración); la base de datos impide que la misma persona proponga y apruebe. "Riesgo alto validado" exige evidencia.
- **Aviso en el check-in:** recepción ve el nivel y el resumen de las alertas vigentes de los huéspedes (no las de nivel "observación"). El aviso **no bloquea**: solo pide registrar que se vio; si un administrador decide no alojar, se cancela la reserva con ese motivo.
- **Nada se borra:** las alertas se rectifican (vuelven a pedir aprobación), se retiran o vencen; su historial no admite cambios. Hay revisión periódica y vencimiento configurables.
- **Derechos de las personas** (menú Seguridad → Solicitudes): impugnación de alertas y solicitudes de acceso, rectificación, eliminación u oposición, con plazo de respuesta. Mientras se revisa una impugnación, la alerta queda marcada "en revisión". El **informe de datos personales** reúne todo lo que el sistema guarda de una persona.
- En Configuración: alcance de las alertas (por defecto solo la propiedad donde ocurrió el hecho), meses de revisión y vigencia, y días de plazo de respuesta. **Revísalos con un asesor legal** antes de usar el sistema con huéspedes reales.

## Entrega 7: visitantes, limpieza y mantenimiento

- **Visitantes** (menú Visitantes): registro de ingreso de visitas, servicios, proveedores y técnicos, con destino (una estadía en curso o un ambiente), hora límite y salida. Se puede registrar a la persona ahí mismo si no existe. Las permanencias vencidas se resaltan y aparecen en el panel. Si la persona tiene un aviso de alerta, se pide marcar que se vio; nunca impide el ingreso.
- **Limpieza con lista de verificación:** el check-out crea sola la limpieza de salida (con prioridad alta si hay una llegada próxima). El supervisor asigna las tareas; el personal de limpieza **solo ve las suyas**. Al terminar, un ítem obligatorio sin marcar exige una explicación, y el ambiente queda **en inspección**. El supervisor aprueba (el ambiente queda disponible) o devuelve la tarea con una nota.
- **Listas de verificación** editables por tipo de ambiente (Limpieza → Listas de verificación). Se incluye una lista general de ejemplo que puedes modificar.
- **Mantenimiento:** órdenes con prioridad, asignación, solución, costo y materiales. Se crean a mano, desde un incidente o desde una tarea de limpieza ("Reportar un desperfecto"). Si la orden bloquea el ambiente, este pasa a mantenimiento; al resolverla vuelve a limpieza con una tarea de repaso. El técnico ve solo sus órdenes.
- Permisos nuevos: "Asignar e inspeccionar tareas de limpieza" y "Crear, asignar y cerrar órdenes de mantenimiento" (administración general y de propiedad).
- En Configuración: hora límite por defecto de las visitas.

## Entrega 8: finanzas, gráficos y cierre de caja

- **Finanzas** (menú Gestión → Finanzas): por período, propiedad y moneda muestra cobrado neto, ingreso por alojamiento, cargos adicionales, saldo por cobrar, ocupación, tarifa media (ADR), RevPAR y costo de mantenimiento. Nunca suma monedas distintas.
- **Gráficos:** cobrado neto por día, ocupación por día, cobros por medio de pago e ingreso por canal de venta (Chart.js incluido en el proyecto, sin conexión externa).
- **Cuentas por cobrar** (estadías en curso o terminadas con saldo) y **garantías en custodia** (recibidas y aún no devueltas; no cuentan como ingreso).
- **Movimientos:** todos los cobros, reembolsos y garantías con filtro por medio de pago; los anulados aparecen tachados y no suman.
- **Cierre de caja:** cada cajero ve sus cobros del día por medio de pago, cuenta el efectivo y cierra. Si hay diferencia, debe explicarla. El cierre no se edita y queda en Auditoría; si después hubo cobros, se avisa. Reporte imprimible con firmas. La recepción ve "Mi caja" en el menú; quien tiene "Ver información económica" puede revisar la caja de cualquier cajero.
- La administración de propiedad recibe el permiso "Registrar cobros" para poder cerrar caja.
- **Género del huésped:** solo Masculino o Femenino, obligatorio al registrar o editar. También se pide en el registro rápido de visitantes. Los registros con otro valor quedan como "Sin registrar".
- **Estados del ambiente:** "Ocupado" se muestra como "Ocupado (alquilado)" y "Fuera de servicio" como "No disponible".

## Entrega 9: reportes, respaldos y retención

- **Reportes** (menú Gestión → Reportes): ocupación por día, llegadas y salidas, registro de huéspedes alojados, cobros, cuentas por cobrar, cierres de caja, incidentes, mantenimiento y visitas. Se filtran por período y propiedad, se ven en pantalla y se descargan en **Excel (.xlsx)** o **PDF**. Ambos formatos se generan sin programas ni librerías externas. Cada reporte exige además el permiso del módulo de origen (por ejemplo, los cobros piden "Ver información económica"). Descargar un reporte con datos personales queda en Auditoría. El número de documento completo solo aparece si el rol puede ver documentos.
- **Respaldos cifrados** (Administración → Respaldos y retención): copia completa de la base y de los archivos subidos, cifrada con una clave derivada de `APP_KEY`. La tarea diaria crea uno y se conservan los últimos 14 (configurable). Desde esa pantalla también puedes respaldar al momento, verificar que un respaldo se abre y descargarlo.
- **Restauración** por consola en una base vacía, con comprobación de filas y de la cadena de auditoría (sección 8).
- **Depuración por retención:** plazos en meses para fotos de documentos, observaciones internas, registro de visitas y datos personales (anonimización). Muestra cuántos registros afectaría hoy. **Viene desactivada**: para activarla hay que confirmarlo explícitamente. Nunca toca a personas con reservas activas o futuras, incidentes o alertas abiertos, solicitudes pendientes o que estén dentro como visitantes. Las estadías y los cobros se conservan siempre.
- Permiso nuevo: "Crear y descargar respaldos; configurar y ejecutar la depuración" (administración general).
- Guía de paso a Linux completa (sección 9).

## Entrega 10: uso sencillo

Pensada para que el sistema lo use una persona sin capacitación técnica.

- **Mostrador** (pantalla de inicio de recepción): todas las habitaciones como cuadros de colores, agrupadas por piso. Cada cuadro dice quién está alojado, cuándo sale y cuánto debe. Arriba están las llegadas y salidas del día y cuatro botones grandes: Alojar ahora, Nueva reserva, Buscar huésped y Mi caja.
- **Al tocar una habitación** aparecen solo las acciones que corresponden a su estado: registrar llegada, registrar salida, cobrar, agregar noches, alojar, reservar, ver la limpieza o la reparación, y reportar un problema.
- **Alojar ahora:** para quien llega sin reserva. En una sola pantalla se elige la habitación, se busca o registra a la persona, se indican las noches, el precio y lo cobrado, y queda alojada. Se aplican los mismos controles de siempre: documento visto, consentimiento, precio distinto a la tarifa con motivo y auditoría. Si vienen acompañantes, la reserva queda creada y se completa en "Registrar llegada".
- **Incidentes sin vueltas:** el reporte queda **registrado al guardarlo**. No hay investigación ni validación previa, porque no es un trámite policial. Desde la habitación del Mostrador se abre ya vinculado a la estadía, y se marca a la persona alojada que participó (o se busca a otra). Si se cargó por error, seguridad o la administración lo **anulan** con un motivo. Los incidentes antiguos "reportado" o "en investigación" pasan a registrados (migración 011).
- **Huésped de riesgo:** al reportar, la casilla roja "Es grave o peligroso" (violencia, amenazas, robo, daño serio…) marca a las personas involucradas como **huésped de riesgo**. Una persona así **no se aloja**: "Alojar ahora" y "Registrar llegada" se bloquean hasta registrar que **el propietario acepta ser responsable** (quién, cómo lo aceptó y quién lo anotó). La aceptación vale para esa reserva y queda en el historial y en Auditoría. Al crearle una reserva se muestra un aviso. Si el incidente se anula o se le quita la marca de grave, deja de ser huésped de riesgo.
- **Recibo imprimible** de cada cobro, con la aclaración de que no es una factura.
- **Consultar persona:** se busca por número de documento (o por nombre) antes de registrar o alojar. Muestra si la persona ya está registrada y si tiene avisos de seguridad vigentes o incidentes **validados** por seguridad. Los reportes sin validar no se muestran a recepción. El mismo control está en el botón "Verificar este documento" de Alojar ahora y de Nuevo huésped, y en la búsqueda de personas aparece la marca "Revisar antecedentes". Un aviso nunca impide alojar, y cada consulta queda en Auditoría.
- **Ayuda "¿Cómo hago…?"**: pasos cortos para cada tarea diaria y el significado de los colores. Se abre con el botón Ayuda de arriba.
- **Menú ordenado por tareas** ("Todos los días" y "Más opciones") y con palabras simples: Llegadas (check-in), Salidas (check-out), Habitaciones, Visitas.
- **"En limpieza" y "En inspección" ya no bloquean la habitación:** se puede alojar o hacer el check-in igual, porque es un dato interno que recepción puede no conocer. Al alojar, la limpieza pendiente se cierra sola y queda registrada. Solo bloquean "Mantenimiento" (una reparación que impide el uso) y "No disponible".
- **Letra grande** opcional para cada usuario: se activa desde el menú con su nombre, arriba a la derecha.
- El personal de limpieza o de mantenimiento entra directo a su lista de trabajo. La administración ve "Primeros pasos" en Resumen y números mientras falte configurar algo.
- En "Nueva reserva", los datos que casi no se usan (canal de venta, garantía, precio especial) quedan en "Más opciones", y la reserva se confirma al guardarla salvo que se desmarque.
- Se quitó del panel la lista de entregas del desarrollo.

## Actualizar a una entrega nueva

Después de copiar los archivos nuevos, ejecuta el instalador para crear las tablas nuevas (pide los datos del administrador de MySQL, igual que la primera vez):

```
C:\xampp\php\php.exe install\instalar.php
```

Responde `n` a la configuración regional. Solo se aplican las migraciones que faltan; tus datos se conservan.

## Requisitos

- XAMPP con PHP 8.1 o superior (probado con PHP 8.3 y MariaDB 10.11).
- Extensiones PHP: `pdo_mysql`, `sodium`, `mbstring` y `zip` (Excel y respaldos). En `C:\xampp\php\php.ini` quita el `;` de `extension=sodium` y `extension=zip` si lo tienen.
- **XAMPP en Windows:** para que Apache cargue `sodium`, copia `C:\xampp\php\libsodium.dll` a `C:\xampp\apache\bin\` y reinicia Apache. Si falta, el sistema muestra la página "Falta configurar PHP en el servidor web" en lugar de funcionar a medias.
- Recomendada: `intl` (el instalador la usa para sugerir la moneda del país).

## 1. Copiar el proyecto

Descomprime la carpeta `hospedaje` en `C:\xampp\htdocs\hospedaje`.

## 2. Iniciar los servicios

En el panel de XAMPP, inicia **Apache** y **MySQL**.

## 3. Ejecutar el instalador

Abre una terminal (PowerShell o la *Shell* del panel de XAMPP) y ejecuta:

```
cd C:\xampp\htdocs\hospedaje
C:\xampp\php\php.exe install\instalar.php
```

El instalador pregunta:

1. Datos del administrador de MySQL: en XAMPP, usuario `root` y contraseña vacía. **No se guardan**; solo se usan para crear la base.
2. Crea la base `hospedaje` y el usuario `hospedaje_app` con una contraseña aleatoria y solo permisos `SELECT, INSERT, UPDATE, DELETE`. La aplicación nunca usa `root`.
3. Aplica las migraciones y carga roles, permisos y configuración inicial.
4. Escribe `config\.env` con la clave de cifrado (`APP_KEY`). **Haz una copia segura de este archivo**: sin la clave no se pueden leer los datos cifrados.
5. Pide la configuración regional. Sugiere zona horaria, moneda e identificador tributario según el país (por ejemplo, para `PE`: America/Lima, PEN y RUC).
6. Crea el primer superadministrador. Si dejas la contraseña vacía, genera una temporal que se pide cambiar al ingresar.

Volver a ejecutarlo es seguro: conserva la clave y solo aplica migraciones nuevas. Es el mismo comando que se usará para instalar las próximas entregas.

## 4. Abrir el sistema

**Opción rápida:** entra a `http://localhost/hospedaje/`. El archivo `.htaccess` de la raíz bloquea las carpetas internas y envía todo a `public/`.

**Opción recomendada (VirtualHost):** apunta un dominio local directamente a `public/`, así ninguna carpeta interna queda dentro del sitio web.

1. Agrega al final de `C:\xampp\apache\conf\extra\httpd-vhosts.conf`:

   ```
   <VirtualHost *:80>
       ServerName hospedaje.test
       DocumentRoot "C:/xampp/htdocs/hospedaje/public"
       <Directory "C:/xampp/htdocs/hospedaje/public">
           AllowOverride All
           Require all granted
       </Directory>
   </VirtualHost>
   ```

2. Agrega `127.0.0.1 hospedaje.test` al archivo `C:\Windows\System32\drivers\etc\hosts` (abre el Bloc de notas como administrador).
3. Reinicia Apache y entra a `http://hospedaje.test`.

## 5. Primer ingreso

1. Ingresa con el correo y la contraseña del superadministrador.
2. Si la contraseña era temporal, el sistema te lleva a **Mi perfil** para cambiarla (mínimo 12 caracteres, con letras y números).
3. Crea los usuarios del personal en **Usuarios**. Cada uno recibe una contraseña temporal que se muestra una sola vez.

## Si no puedes ingresar

Si olvidaste la contraseña, la cuenta quedó bloqueada o se borró de la base, ejecuta:

```
C:\xampp\php\php.exe install\restablecer_acceso.php
```

Muestra los usuarios registrados, pide el correo y una contraseña nueva, reactiva la cuenta, quita el bloqueo y cierra sus sesiones. Si el correo no existe, lo crea como superadministrador. No necesita la contraseña de root y queda registrado en la auditoría.

## 6. Pruebas de funcionamiento

Pruebas automáticas (170 en total):

```
C:\xampp\php\php.exe tests\run.php --db
```

Comprueban los vectores oficiales de TOTP, el cifrado, el validador, el enrutador, que la aplicación no usa root ni tiene permisos para alterar tablas, que la auditoría rechaza `UPDATE` y `DELETE`, que la cadena está íntegra, el bloqueo por intentos la matriz de permisos, el cifrado de expedientes, la prioridad de las tarifas, el bloqueo de reservas superpuestas, los estados, la cuenta de cobros, las reglas del check-in y el check-out, las de incidentes, alertas e impugnaciones, los cálculos de finanzas y caja (saldo = alojamiento + cargos − cobrado), la retención, los reportes, los archivos Excel y PDF y el cifrado de los respaldos (detecta un respaldo alterado o cortado). Las pruebas de seguridad y de operaciones corren dentro de una transacción que se revierte: no dejan datos en la base.

Prueba manual sugerida:

| Paso | Resultado esperado |
| --- | --- |
| Ingresar 5 veces con contraseña incorrecta | Al sexto intento, aun con la contraseña correcta, aparece "Demasiados intentos fallidos" |
| Crear un usuario Recepcionista e ingresar con él | Ve el panel, pero no la sección Administración |
| Con la recepcionista, abrir `/usuarios` en la barra de direcciones | Página "Acceso denegado" y el intento queda en Auditoría |
| Dejar la sesión quieta 28 minutos | Aparece el aviso de que la sesión está por expirar |
| Cambiar el idioma en Mi perfil a English | Toda la interfaz pasa a inglés |
| Cambiar la zona horaria en Configuración | Las fechas de Auditoría se muestran en la nueva zona |
| Auditoría → Verificar integridad | "Auditoría íntegra: N registros revisados" |
| Reservas → Nueva reserva, elegir fechas | Lista de ambientes libres con total y precio por noche |
| Crear dos reservas del mismo ambiente con fechas que se cruzan | La segunda no ofrece ese ambiente; si se fuerza, aparece "El ambiente ya está reservado en esas fechas" |
| Cancelar una reserva sin escribir motivo | Pide el motivo |
| Registrar un anticipo y luego anularlo | El saldo vuelve al total y el cobro queda tachado con su motivo |
| Inventario → un ambiente: agregar bienes y una llave | Aparecen en la lista; la llave queda "Disponible" |
| Check-in sin marcar "Documento original verificado" | No se completa e indica a quién falta verificar |
| Check-in completo | Reserva "En alojamiento", ambiente "Ocupado", constancia lista para imprimir |
| Check-out marcando un bien como dañado con un cargo, sin pago | Pide registrar el pago o el motivo del saldo; lo escrito se conserva |
| Check-out completo | Reserva "Finalizada", ambiente "En limpieza" y acta de entrega |
| Reportar un incidente con un usuario de recepción | Queda "Reportado"; ese usuario solo ve sus reportes |
| Con seguridad: validar el incidente, agregar a la persona como "Involucrado" y proponer una alerta | La alerta queda "Propuesta"; quien la propuso no ve el botón Aprobar |
| Con administración: aprobar la alerta | Queda "Vigente"; en el check-in de esa persona aparece el aviso y se pide registrar que se vio |
| Hacer un check-out | Aparece una tarea de "Limpieza de salida" en Limpieza |
| Con un usuario de limpieza: abrir su tarea, empezar y terminar sin marcar un ítem obligatorio | Pide marcarlo o explicar por qué no se hizo |
| Terminar la tarea y, con el supervisor, aprobar la inspección | El ambiente pasa de "En inspección" a "Disponible" |
| Reportar un desperfecto que bloquea el ambiente y resolver la orden | El ambiente pasa a "Mantenimiento" y luego a "En limpieza" con una tarea de repaso |
| Registrar una visita con hora límite ya pasada | Aparece resaltada como permanencia vencida hasta registrar su salida |
| Finanzas con el mes en curso y la moneda de tus reservas | Indicadores y cuatro gráficos; el saldo por cobrar coincide con el de cada reserva |
| Con recepción: Mi caja, escribir un efectivo distinto del esperado sin observación | Pide explicar la diferencia; con observación queda cerrada y no se puede cerrar otra vez |
| Registrar un huésped sin elegir género | Lo pide; solo ofrece Masculino y Femenino |
| Con recepción: Mostrador → Alojar ahora → elegir una habitación verde → persona nueva, 1 noche, cobrar | Queda alojada; la habitación se ve azul con el saldo, y el cobro tiene su recibo |
| Alojar ahora con un precio distinto al de la tarifa y sin motivo | Pide escribir por qué se cambió |
| Reportar un problema desde una habitación ocupada, marcando "Es grave" y a la persona alojada | Queda registrado al instante; al consultar a esa persona sale en rojo "HUÉSPED DE RIESGO" |
| Alojar ahora a esa persona sin anotar al propietario | No la deja; con el nombre del propietario y la confirmación, la aloja y queda registrado quién aceptó |
| Consultar persona con el número de documento de alguien que tiene un aviso | Sale en amarillo o rojo con el resumen del aviso; con un número nuevo dice que es la primera vez |
| Entrar con el usuario de limpieza | Abre directamente su lista de limpieza |
| Reportes → Cobros → Excel y PDF | Se descargan y abren en Excel y en el lector de PDF, con las mismas filas que en pantalla |
| Respaldos y retención → Respaldar ahora → Verificar | "El respaldo se abrió correctamente" con la cantidad de tablas, filas y archivos |
| Restaurar ese respaldo en una base nueva (sección 8) | "Cantidad de filas: coincide" y "Auditoría íntegra" |
| Activar la depuración sin marcar la confirmación | Pide confirmar |
| Registrar una impugnación y resolverla | La alerta pasa a "en revisión" y luego se confirma, rectifica o retira, con la respuesta registrada |

## 7. Tarea diaria

Programa una vez al día (Programador de tareas de Windows):

```
C:\xampp\php\php.exe C:\xampp\htdocs\hospedaje\cron\mantenimiento_diario.php
```

Cierra sesiones abandonadas, borra intentos de acceso de más de 90 días, verifica la auditoría, vence alertas, actualiza estados de reservas y ambientes, aplica la depuración por retención (si está activada) y crea el respaldo cifrado del día. Termina con código 2 si la auditoría fue alterada y con código 3 si el respaldo falló.

Para crearla en Windows: Programador de tareas → Crear tarea básica → Diariamente (por ejemplo, 03:15) → Iniciar un programa: `C:\xampp\php\php.exe` con el argumento `C:\xampp\htdocs\hospedaje\cron\mantenimiento_diario.php`. MySQL tiene que estar iniciado a esa hora.

## 8. Respaldos y restauración

Los respaldos quedan en la carpeta `backups\` del proyecto (archivos `.hbk`). Están cifrados: **sin el `APP_KEY` de `config\.env` no se pueden abrir**.

1. **Guarda una copia de `config\.env` fuera del equipo** (memoria USB, gestor de contraseñas). Hazlo una vez; el archivo no cambia.
2. **Copia los respaldos a otro lugar** con regularidad (disco externo, otra computadora o una carpeta sincronizada con la nube). Un respaldo que solo está en el mismo disco no sirve si ese disco falla.
3. Para guardarlos en otra carpeta, agrega a `config\.env` la línea `BACKUP_PATH=D:\RespaldosHospedaje`.

**Restaurar** (por ejemplo, en una computadora nueva):

1. Copia el proyecto (el zip de la misma entrega o de una posterior) y el `config\.env` original.
2. Ejecuta:

   ```
   C:\xampp\php\php.exe install\restaurar.php D:\RespaldosHospedaje\respaldo-20261217-031500-a1b2c3.hbk
   ```

3. El programa pide un administrador de MySQL y el nombre de la base de destino. **Solo restaura en una base nueva o vacía**: nunca escribe sobre datos existentes.
4. Recrea la estructura, carga los datos, comprueba que cada tabla tiene las mismas filas que al respaldar y que la cadena de auditoría está íntegra, y copia los archivos que falten en `uploads\`.
5. Si la base restaurada tiene otro nombre, cambia `DB_DATABASE` en `config\.env`. Luego ejecuta `install\instalar.php` para aplicar las migraciones de entregas posteriores, si las hay.

Conviene probar una restauración en una base aparte (por ejemplo `hospedaje_prueba`) una vez al mes.

## Estructura

```
hospedaje/
├── public/          Único DocumentRoot: index.php, .htaccess y assets (Bootstrap incluido)
├── config/          app.php y .env (generado; nunca subirlo a un repositorio)
├── core/            Router, Database (PDO), Auth, Csrf, Crypto, Totp, Audit, Validator, I18n, View
├── controllers/     Un controlador por pantalla
├── models/          Acceso a datos con consultas preparadas
├── views/           Plantillas; toda salida pasa por e()
├── api/             Servicios JSON internos
├── lang/            es.php y en.php (para otro idioma: copiar es.php y sumarlo en config/app.php)
├── database/        migrations/ y seeds/
├── install/         instalar.php, restaurar.php y restablecer_acceso.php
├── cron/            Tareas programadas
├── tests/           run.php
├── uploads/, logs/, backups/  Fuera del sitio web
└── modules/         Servicios de negocio de las próximas entregas
```

## Seguridad aplicada en esta entrega

- Consultas preparadas en todo acceso a datos (`PDO::ATTR_EMULATE_PREPARES = false`).
- Token CSRF en todo formulario y en las llamadas Fetch (cabecera `X-CSRF-Token`).
- Content-Security-Policy sin scripts ni estilos en línea, más `X-Frame-Options`, `nosniff` y `Referrer-Policy`.
- Cookies de sesión `HttpOnly` y `SameSite=Strict`; con HTTPS se marcan `Secure` y se envía HSTS.
- Cada sesión queda registrada y puede cerrarse a distancia; cambiar la contraseña cierra las demás.
- Verificación en dos pasos opcional (desactivada por defecto); si se activa, su clave se guarda cifrada con libsodium (XChaCha20-Poly1305).
- Solo un superadministrador asigna ese rol; siempre queda al menos uno activo; nadie puede desactivarse a sí mismo.
- Todo acceso denegado queda en auditoría.

## 9. Paso a producción (Linux)

El mismo código funciona en Linux sin cambios. Ejemplo con Ubuntu Server 24.04, Apache, PHP 8.3 y MariaDB; en otras distribuciones cambian los nombres de los paquetes.

**1. Paquetes**

```
sudo apt update
sudo apt install apache2 mariadb-server php8.3 libapache2-mod-php8.3 php8.3-mysql php8.3-mbstring php8.3-intl php8.3-zip php8.3-xml unzip
sudo mysql_secure_installation
```

`sodium` viene incluido en PHP 8.3. Comprueba con `php -m | grep -E "sodium|pdo_mysql|mbstring|zip"`.

**2. Archivos y permisos**

```
sudo unzip hospedaje-entrega9.zip -d /var/www/
sudo chown -R root:www-data /var/www/hospedaje
sudo find /var/www/hospedaje -type d -exec chmod 750 {} \;
sudo find /var/www/hospedaje -type f -exec chmod 640 {} \;
sudo chown -R www-data:www-data /var/www/hospedaje/uploads /var/www/hospedaje/logs /var/www/hospedaje/backups
sudo chmod 770 /var/www/hospedaje/uploads /var/www/hospedaje/logs /var/www/hospedaje/backups
```

El servidor web solo puede escribir en `uploads/`, `logs/` y `backups/`.

**3. Instalar o migrar los datos**

- **Instalación nueva:** `sudo php /var/www/hospedaje/install/instalar.php`. En Ubuntu el `root` de MariaDB entra sin contraseña cuando el comando se ejecuta con `sudo`.
- **Traer los datos desde Windows:** copia tu `config/.env` a `/var/www/hospedaje/config/.env` (cámbiale los permisos: `sudo chown root:www-data .env && sudo chmod 640 .env`). Luego copia el último respaldo `.hbk` y ejecuta `sudo php install/restaurar.php /ruta/respaldo.hbk` con la base de destino `hospedaje`. Después ejecuta `sudo php install/instalar.php`, que crea el usuario `hospedaje_app` con su contraseña y aplica lo pendiente.
- En ambos casos, al terminar devuelve los permisos: `sudo chown root:www-data /var/www/hospedaje/config/.env && sudo chmod 640 /var/www/hospedaje/config/.env && sudo chown -R www-data:www-data /var/www/hospedaje/uploads /var/www/hospedaje/logs /var/www/hospedaje/backups`.

En `.env` revisa: `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://tu-dominio` y, si quieres, `BACKUP_PATH=/var/backups/hospedaje` (créala con dueño `www-data` y permisos 700).

**4. Apache** (`/etc/apache2/sites-available/hospedaje.conf`)

```
<VirtualHost *:80>
    ServerName hospedaje.tu-dominio.com
    DocumentRoot /var/www/hospedaje/public
    <Directory /var/www/hospedaje/public>
        AllowOverride All
        Require all granted
    </Directory>
    ErrorLog ${APACHE_LOG_DIR}/hospedaje_error.log
    CustomLog ${APACHE_LOG_DIR}/hospedaje_access.log combined
</VirtualHost>
```

```
sudo a2enmod rewrite headers
sudo a2ensite hospedaje && sudo a2dissite 000-default
sudo systemctl reload apache2
```

El DocumentRoot es `public/`, así que ninguna carpeta interna queda expuesta.

**5. HTTPS** (obligatorio fuera de una red local)

```
sudo apt install certbot python3-certbot-apache
sudo certbot --apache -d hospedaje.tu-dominio.com
```

Con HTTPS el sistema marca las cookies como `Secure` y envía HSTS.

**6. PHP** (`/etc/php/8.3/apache2/php.ini`): `expose_php = Off`, `display_errors = Off`, `upload_max_filesize = 10M`, `post_max_size = 12M`, `date.timezone = UTC`. Después reinicia Apache: `sudo systemctl restart apache2`.

**7. Tarea diaria**

```
sudo crontab -u www-data -e
15 3 * * * /usr/bin/php /var/www/hospedaje/cron/mantenimiento_diario.php >> /var/www/hospedaje/logs/cron.log 2>&1
```

**8. Copia fuera del servidor:** sincroniza a diario la carpeta de respaldos con otro equipo o almacenamiento (por ejemplo `rsync -a /var/backups/hospedaje/ usuario@otro-servidor:/respaldos/hospedaje/` desde cron, o rclone hacia un almacenamiento en la nube). Guarda `config/.env` aparte de los respaldos.

**9. Cortafuegos:** `sudo ufw allow OpenSSH && sudo ufw allow 'Apache Full' && sudo ufw enable`. MariaDB escucha solo en `127.0.0.1` por defecto; no lo abras a internet.

**10. Actualizaciones:** `sudo apt upgrade` con regularidad. Para una entrega nueva del sistema: respaldar, copiar los archivos nuevos y ejecutar `sudo php install/instalar.php`.
