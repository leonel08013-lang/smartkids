<?php
require_once __DIR__ . "/logger.php";

$conexion = mysqli_connect(
    'HOST_MYSQL',
    'USUARIO_MYSQL',
    'CONTRASEÑA_MYSQL',
    'NOMBRE_BASE_DATOS',
    3306
);

if (!$conexion) {
    smartkids_log('CRITICAL', 'BASE_DATOS', 'No fue posible establecer conexión con MySQL', [
        'codigo_error' => mysqli_connect_errno()
    ]);
    error_log("Error de conexión MySQL: " . mysqli_connect_error());
    die("No se pudo conectar a la base de datos. Intenta de nuevo más tarde.");
}

mysqli_set_charset($conexion, "utf8mb4");

?>
