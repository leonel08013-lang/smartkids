SMARTKIDS ASSIST - IMPLEMENTACIÓN DE LOGGING
=============================================

Archivos agregados
------------------
1. logger.php
   Función central smartkids_log() con niveles INFO, WARNING, ERROR y CRITICAL.

2. logs/.htaccess
   Bloquea el acceso web directo a los archivos .log.

3. logs/index.php
   Respuesta 403 adicional si alguien intenta abrir la carpeta desde el navegador.

Módulos instrumentados
----------------------
- login.php: accesos exitosos, credenciales inválidas y campos vacíos.
- auth.php: sesiones inválidas y accesos bloqueados por rol.
- guardar_estudiante.php: validaciones, registros exitosos y errores SQL.
- asistencia.php: permisos, fechas no válidas, duplicados, guardado y errores.
- cerrar_sesion.php: cierre de sesión.
- conexion.php: fallo crítico de conexión MySQL.

Ubicación de los registros
--------------------------
/logs/smartkids_YYYY-MM-DD.log

Cómo generar evidencias
-----------------------
1. Inicia sesión correctamente para generar un evento INFO.
2. Intenta iniciar sesión con una clave incorrecta para generar WARNING.
3. Registra un estudiante válido para generar INFO.
4. Intenta guardar asistencia en fin de semana o duplicada para generar WARNING.
5. Abre el Gestor de Archivos de ProFreeHost y entra a /htdocs/logs.
6. Edita o descarga el archivo smartkids_YYYY-MM-DD.log y toma una captura.

Importante
----------
- El sistema no registra contraseñas, tokens ni secretos.
- Si ProFreeHost no permite escribir en /logs, logger.php enviará el evento al
  error_log del servidor como mecanismo de respaldo.
- No publiques el contenido completo de los logs si incluye datos personales.
