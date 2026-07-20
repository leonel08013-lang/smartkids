<?php
session_start();
require_once __DIR__ . "/logger.php";
include("conexion.php");

if($_SERVER['REQUEST_METHOD'] !== 'POST'){
    header("Location: index.php");
    exit();
}

$correo   = trim($_POST['correo'] ?? '');
$password = trim($_POST['password'] ?? '');

if($correo === '' || $password === ''){
    smartkids_log('WARNING', 'LOGIN', 'Inicio de sesión rechazado por campos vacíos', ['correo' => $correo]);
    header("Location: index.php?error=1");
    exit();
}

$stmt = $conexion->prepare("SELECT * FROM docentes WHERE correo = ? LIMIT 1");
$stmt->bind_param("s", $correo);
$stmt->execute();
$resultado = $stmt->get_result();

if($resultado->num_rows > 0){
    $docente = $resultado->fetch_assoc();

    // Soporta contraseñas ya migradas a hash (password_hash) y, como respaldo,
    // las contraseñas antiguas guardadas en texto plano.
    $hash_valido = password_verify($password, $docente['password']);
    $texto_plano_valido = !$hash_valido && hash_equals((string)$docente['password'], $password);

    if($hash_valido || $texto_plano_valido){

        // Si todavía estaba en texto plano, la migramos a hash de forma transparente.
        if($texto_plano_valido){
            $nuevo_hash = password_hash($password, PASSWORD_DEFAULT);
            $upd = $conexion->prepare("UPDATE docentes SET password = ? WHERE id = ?");
            $upd->bind_param("si", $nuevo_hash, $docente['id']);
            $upd->execute();
            $upd->close();
        }

        session_regenerate_id(true);

        $_SESSION['docente_id']     = $docente['id'];
        $_SESSION['docente_nombre'] = $docente['nombre'];
        $_SESSION['docente_correo'] = $docente['correo'];
        $_SESSION['rol']            = $docente['rol'];
        $_SESSION['seccion_asignada'] = $docente['seccion_asignada'] ?? '';
        $_SESSION['logueado']       = true;

        smartkids_log('INFO', 'LOGIN', 'Inicio de sesión exitoso', [
            'correo' => $docente['correo'],
            'rol' => $docente['rol']
        ]);

        $stmt->close();
        $conexion->close();
        header("Location: dashboard.php");
        exit();
    }
}

$stmt->close();
smartkids_log('WARNING', 'LOGIN', 'Intento de inicio de sesión rechazado', [
    'correo' => $correo,
    'motivo' => 'Credenciales inválidas o usuario inexistente'
]);
$conexion->close();
header("Location: index.php?error=1");
exit();
?>
