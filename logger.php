<?php
declare(strict_types=1);

/**
 * Logging centralizado para SmartKids Assist.
 *
 * Niveles permitidos: INFO, WARNING, ERROR y CRITICAL.
 * Los registros se guardan en /logs/smartkids_YYYY-MM-DD.log.
 */
function smartkids_log(
    string $nivel,
    string $modulo,
    string $mensaje,
    array $contexto = []
): bool {
    $nivelesPermitidos = ['INFO', 'WARNING', 'ERROR', 'CRITICAL'];
    $nivel = strtoupper(trim($nivel));
    $modulo = strtoupper(trim($modulo));

    if (!in_array($nivel, $nivelesPermitidos, true)) {
        $nivel = 'INFO';
    }

    if ($modulo === '') {
        $modulo = 'GENERAL';
    }

    // Enmascara datos sensibles antes de escribirlos en el archivo.
    $camposSensibles = [
        'password', 'contrasena', 'contraseña', 'token', 'csrf_token',
        'cookie', 'db_password', 'clave', 'secret'
    ];

    foreach ($contexto as $clave => $valor) {
        $claveNormalizada = function_exists('mb_strtolower')
            ? mb_strtolower((string) $clave, 'UTF-8')
            : strtolower((string) $clave);

        if (in_array($claveNormalizada, $camposSensibles, true)) {
            $contexto[$clave] = '********';
        }
    }

    $usuarioId = $_SESSION['docente_id'] ?? $_SESSION['id'] ?? 'invitado';
    $rol = $_SESSION['rol'] ?? 'sin_rol';
    $ip = $_SERVER['REMOTE_ADDR'] ?? 'desconocida';

    $contextoTexto = '';
    if ($contexto !== []) {
        $json = json_encode(
            $contexto,
            JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PARTIAL_OUTPUT_ON_ERROR
        );
        $contextoTexto = ' | contexto=' . ($json !== false ? $json : '{}');
    }

    $linea = sprintf(
        "[%s] [%s] [%s] usuario=%s rol=%s ip=%s | %s%s%s",
        date('Y-m-d H:i:s'),
        $nivel,
        $modulo,
        (string) $usuarioId,
        (string) $rol,
        $ip,
        str_replace(["\r", "\n"], ' ', $mensaje),
        $contextoTexto,
        PHP_EOL
    );

    $directorio = __DIR__ . DIRECTORY_SEPARATOR . 'logs';
    if (!is_dir($directorio) && !@mkdir($directorio, 0755, true) && !is_dir($directorio)) {
        error_log('[SMARTKIDS-LOG-FALLBACK] ' . trim($linea));
        return false;
    }

    $archivo = $directorio . DIRECTORY_SEPARATOR . 'smartkids_' . date('Y-m-d') . '.log';
    $resultado = @file_put_contents($archivo, $linea, FILE_APPEND | LOCK_EX);

    if ($resultado === false) {
        error_log('[SMARTKIDS-LOG-FALLBACK] ' . trim($linea));
        return false;
    }

    return true;
}
