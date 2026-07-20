<?php
/**
 * Funciones de validación extraídas y organizadas a partir del código real de SmartKids Assist.
 * Se separan para poder probarlas sin depender de sesiones, headers ni conexión externa a MySQL.
 */

function sk_grados_validos(): array {
    return ['Inicial 3 años', 'Inicial 4 años', 'Inicial 5 años'];
}

function sk_roles_validos_docente(): array {
    return ['profesor', 'auxiliar', 'directora'];
}

function sk_validar_texto_persona_estudiante(string $valor): bool {
    return preg_match("/^[\p{L}\s'-]{2,60}$/u", $valor) === 1;
}

function sk_validar_texto_persona_docente(string $valor): bool {
    $valor = trim(preg_replace('/\s+/u', ' ', $valor));
    if (preg_match("/^[\p{L}\s'-]{2,60}$/u", $valor) !== 1) {
        return false;
    }
    $compacto = preg_replace("/[^\p{L}]/u", '', $valor);
    $compacto = function_exists('mb_strtolower') ? mb_strtolower($compacto, 'UTF-8') : strtolower($compacto);
    if (preg_match('/[aeiouáéíóúü]/iu', $compacto) !== 1) {
        return false;
    }
    if (preg_match('/(.)\1{2,}/u', $compacto) === 1) {
        return false;
    }
    $patrones_invalidos = ['xxx', 'asdf', 'qwer', 'zxcv', 'test', 'prueba', 'nombre', 'apellido', 'asd', 'aaaa', 'bbbb', 'cccc'];
    foreach ($patrones_invalidos as $patron) {
        if (strpos($compacto, $patron) !== false) {
            return false;
        }
    }
    return true;
}

function sk_validar_correo_smartkids(string $correo): bool {
    return preg_match('/^[a-zA-Z0-9._%+\-]+@smartkids\.pe$/', $correo) === 1;
}

function sk_validar_estudiante(string $nombre, string $apellido, int $edad, string $grado, string $whatsapp_padre = ''): array {
    $errores = [];
    $nombre = trim($nombre);
    $apellido = trim($apellido);
    $grado = trim($grado);
    $whatsapp_padre = preg_replace('/[^0-9]/', '', $whatsapp_padre);

    if (!sk_validar_texto_persona_estudiante($nombre)) {
        $errores[] = 'nombre';
    }
    if (!sk_validar_texto_persona_estudiante($apellido)) {
        $errores[] = 'apellido';
    }
    if ($edad < 3 || $edad > 6) {
        $errores[] = 'edad';
    }
    if (!in_array($grado, sk_grados_validos(), true)) {
        $errores[] = 'grado';
    }
    if ($whatsapp_padre !== '' && preg_match('/^9[0-9]{8}$/', $whatsapp_padre) !== 1) {
        $errores[] = 'whatsapp';
    }

    return [
        'valido' => count($errores) === 0,
        'errores' => $errores,
        'whatsapp_normalizado' => $whatsapp_padre,
    ];
}

function sk_validar_docente(string $nombre, string $apellido, string $correo, string $password, string $rol, ?string $seccion, int $directoras_existentes = 0): array {
    $errores = [];
    $nombre = trim(preg_replace('/\s+/u', ' ', $nombre));
    $apellido = trim(preg_replace('/\s+/u', ' ', $apellido));
    $correo = strtolower(trim($correo));
    $password = trim($password);
    $rol = in_array($rol, sk_roles_validos_docente(), true) ? $rol : 'profesor';
    $seccion = $rol === 'profesor' ? trim((string)$seccion) : null;

    if (!sk_validar_texto_persona_docente($nombre)) {
        $errores[] = 'nombre';
    }
    if (!sk_validar_texto_persona_docente($apellido)) {
        $errores[] = 'apellido';
    }
    if (!sk_validar_correo_smartkids($correo)) {
        $errores[] = 'correo';
    }
    if (strlen($password) < 6 || strlen($password) > 50) {
        $errores[] = 'password';
    }
    if ($rol === 'profesor' && !in_array($seccion, sk_grados_validos(), true)) {
        $errores[] = 'seccion';
    }
    if ($rol === 'directora' && $directoras_existentes > 0) {
        $errores[] = 'directora_duplicada';
    }

    return [
        'valido' => count($errores) === 0,
        'errores' => $errores,
        'rol' => $rol,
        'seccion' => $seccion,
        'correo' => $correo,
    ];
}

function sk_validar_login(?array $docente, string $correo, string $password): array {
    $correo = trim($correo);
    $password = trim($password);

    if ($docente === null || ($docente['correo'] ?? '') !== $correo) {
        return ['acceso' => false, 'mensaje' => 'Credenciales incorrectas', 'sesion' => null];
    }

    if ($password !== ($docente['password'] ?? '')) {
        return ['acceso' => false, 'mensaje' => 'Credenciales incorrectas', 'sesion' => null];
    }

    return [
        'acceso' => true,
        'mensaje' => 'Acceso autorizado',
        'sesion' => sk_crear_sesion_docente($docente),
    ];
}

function sk_crear_sesion_docente(array $docente): array {
    return [
        'docente_id' => $docente['id'] ?? null,
        'docente_nombre' => $docente['nombre'] ?? '',
        'docente_correo' => $docente['correo'] ?? '',
        'rol' => $docente['rol'] ?? '',
        'seccion_asignada' => $docente['seccion_asignada'] ?? '',
        'logueado' => true,
    ];
}

function sk_es_admin(array $sesion): bool {
    return ($sesion['rol'] ?? '') === 'admin';
}

function sk_es_profesor(array $sesion): bool {
    return ($sesion['rol'] ?? '') === 'profesor';
}

function sk_es_directora(array $sesion): bool {
    return ($sesion['rol'] ?? '') === 'directora';
}

function sk_es_auxiliar(array $sesion): bool {
    return ($sesion['rol'] ?? '') === 'auxiliar';
}

function sk_puede_gestionar_estudiantes(array $sesion): bool {
    return sk_es_admin($sesion) || sk_es_auxiliar($sesion);
}

function sk_es_dia_habil(string $fecha): bool {
    $timestamp = strtotime($fecha);
    if ($timestamp === false) {
        return false;
    }
    $dow = date('N', $timestamp);
    return $dow >= 1 && $dow <= 5;
}

function sk_normalizar_estado_asistencia(string $estado): string {
    return in_array($estado, ['presente', 'ausente', 'tardanza'], true) ? $estado : 'ausente';
}

function sk_razon_bloqueo_asistencia(string $rol, string $fecha, string $fecha_hoy, bool $ya_registrado): string {
    if ($rol !== 'profesor') {
        return '';
    }
    if (!sk_es_dia_habil($fecha)) {
        return 'finde';
    }
    if ($fecha < $fecha_hoy) {
        return 'pasado';
    }
    if ($ya_registrado) {
        return 'yaregistrado';
    }
    return '';
}

function sk_puede_guardar_asistencia(string $rol, string $fecha, string $fecha_hoy, bool $ya_registrado): bool {
    return sk_es_dia_habil($fecha) && (
        $rol === 'admin' ||
        ($rol === 'profesor' && $fecha === $fecha_hoy && !$ya_registrado)
    );
}

function sk_calcular_porcentaje_asistencia(int $presentes, int $total_dias): float {
    if ($total_dias <= 0) {
        return 0.0;
    }
    return round(($presentes / $total_dias) * 100, 2);
}

function sk_detectar_riesgo_inasistencia(int $ausencias): bool {
    return $ausencias >= 3;
}

function sk_generar_link_whatsapp(string $numero, string $mensaje): string {
    $numero = preg_replace('/[^0-9]/', '', $numero);
    return 'https://wa.me/51' . $numero . '?text=' . rawurlencode($mensaje);
}
?>
